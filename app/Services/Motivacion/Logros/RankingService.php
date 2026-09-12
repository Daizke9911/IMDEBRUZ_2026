<?php

namespace App\Services\Motivacion\Logros;

use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\EscuelasClubes;
use App\Models\Logro;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class RankingService
{
    private function applyFilters(Builder|Relation $query, ?string $anio, ?string $nivel, ?string $posicion, string $tablaPrefijo = ''): void
    {
        $prefix = $tablaPrefijo ? $tablaPrefijo . '.' : '';

        if ($anio) $query->whereYear($prefix . 'fecha_obtencion', $anio);
        if ($nivel) $query->where($prefix . 'nivel_logro_id', $nivel);
        if ($posicion) $query->where($prefix . 'posicion_logro_id', $posicion);
    }

    private function buildRankingQuery(Builder $query, ?string $anio, ?string $nivel, ?string $posicion)
    {
        return $query
            ->whereHas('logros', function ($q) use ($anio, $nivel, $posicion) {
                $this->applyFilters($q, $anio, $nivel, $posicion);
            })
            ->withCount(['logros as total_logros' => function ($q) use ($anio, $nivel, $posicion) {
                $this->applyFilters($q, $anio, $nivel, $posicion);
            }])
            ->withSum(['logros as puntos_totales' => function ($q) use ($anio, $nivel, $posicion) {
                $q->join('posiciones_logro', 'logros.posicion_logro_id', '=', 'posiciones_logro.id');
                $this->applyFilters($q, $anio, $nivel, $posicion, 'logros');
            }], 'posiciones_logro.peso_estadistico')
            ->orderByDesc('puntos_totales');
    }

    // --- RANKINGS GLOBALES ---

    public function getRankingAtletas(?string $anio, ?string $nivel, ?string $posicion, bool $paginate = true, int $perPage = 15)
    {
        $query = Atleta::withTrashed()->with('persona.nacionalidad');
        $query = $this->buildRankingQuery($query, $anio, $nivel, $posicion);
        return $paginate ? $query->paginate($perPage)->withQueryString() : $query->get();
    }

    public function getRankingClubes(?string $anio, ?string $nivel, ?string $posicion, bool $paginate = true, int $perPage = 15)
    {
        $query = EscuelasClubes::withTrashed();
        $query = $this->buildRankingQuery($query, $anio, $nivel, $posicion);
        return $paginate ? $query->paginate($perPage)->withQueryString() : $query->get();
    }

    public function getRankingEntrenadores(?string $anio, ?string $nivel, ?string $posicion, bool $paginate = true, int $perPage = 15)
    {
        $query = Entrenador::withTrashed()->with('persona');
        $query = $this->buildRankingQuery($query, $anio, $nivel, $posicion);
        return $paginate ? $query->paginate($perPage)->withQueryString() : $query->get();
    }

    // --- RANKINGS ESPECÍFICOS DEL ENTRENADOR ---

    /**
     * Ranking de los atletas a cargo directo del entrenador
     */
    public function getRankingMisAtletas(int $entrenadorId, ?string $anio, ?string $nivel, ?string $posicion, int $perPage = 15)
    {
        $query = Atleta::withTrashed()
            ->with('persona.nacionalidad')
            ->whereHas('entrenadores', function ($q) use ($entrenadorId) {
                $q->where('entrenadores.id', $entrenadorId);
            });

        $query = $this->buildRankingQuery($query, $anio, $nivel, $posicion);
        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Ranking de los atletas que pertenecen a los clubes del entrenador
     */
    public function getRankingAtletasClubEntrenador(Entrenador $entrenador, ?string $anio, ?string $nivel, ?string $posicion, int $perPage = 15)
    {
        $clubIds = $entrenador->lugaresDeTrabajo()->pluck('escuelas_clubes.id')
            ->merge($entrenador->institucionesDirigidas()->pluck('id'))
            ->unique()
            ->filter();

        $query = Atleta::withTrashed()
            ->with('persona.nacionalidad')
            ->whereHas('escuelasClubes', function ($q) use ($clubIds) {
                $q->whereIn('escuelas_clubes.id', $clubIds);
            });

        $query = $this->buildRankingQuery($query, $anio, $nivel, $posicion);
        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Catálogo dinámico de años con actividad de logros
     */
    public function getAniosDisponibles()
    {
        return Logro::selectRaw('DISTINCT EXTRACT(YEAR FROM fecha_obtencion)::integer as anio')
            ->whereNotNull('fecha_obtencion')
            ->orderByDesc('anio')
            ->pluck('anio');
    }

    // --- DETALLES DE MODALES EXISTENTES ---

    public function getDetallesAtletasEntrenador(int $entrenadorId, ?string $anio, ?string $nivel, ?string $posicion)
    {
        return Atleta::withTrashed()->with(['persona.nacionalidad', 'logros' => function($q) use ($entrenadorId, $anio, $nivel, $posicion) {
            $q->where('entrenador_id', $entrenadorId)->with(['posicion', 'nivel', 'actividad']);
            $this->applyFilters($q, $anio, $nivel, $posicion);
            $q->orderBy('fecha_obtencion', 'desc');
        }])
        ->whereHas('logros', function ($q) use ($entrenadorId, $anio, $nivel, $posicion) {
            $q->where('entrenador_id', $entrenadorId);
            $this->applyFilters($q, $anio, $nivel, $posicion);
        })->get();
    }

    public function getDetallesClubesEntrenador(int $entrenadorId, ?string $anio, ?string $nivel, ?string $posicion)
    {
        return EscuelasClubes::withTrashed()->with(['logros' => function($q) use ($entrenadorId, $anio, $nivel, $posicion) {
            $q->where('entrenador_id', $entrenadorId)->where('tipo_logro', 'club')->with(['posicion', 'nivel', 'actividad']);
            $this->applyFilters($q, $anio, $nivel, $posicion);
            $q->orderBy('fecha_obtencion', 'desc');
        }])
        ->whereHas('logros', function ($q) use ($entrenadorId, $anio, $nivel, $posicion) {
            $q->where('entrenador_id', $entrenadorId)->where('tipo_logro', 'club');
            $this->applyFilters($q, $anio, $nivel, $posicion);
        })->get();
    }

    public function getDetallesLogrosAtleta(int $atletaId, ?string $anio, ?string $nivel, ?string $posicion)
    {
        return Logro::with(['posicion', 'nivel', 'actividad', 'entrenador.persona'])
            ->whereHas('atletas', fn($q) => $q->where('atletas.id', $atletaId))
            ->when($anio, fn($q) => $q->whereYear('fecha_obtencion', $anio))
            ->when($nivel, fn($q) => $q->where('nivel_logro_id', $nivel))
            ->when($posicion, fn($q) => $q->where('posicion_logro_id', $posicion))
            ->orderByDesc('fecha_obtencion')
            ->get();
    }

    public function getDetallesLogrosClub(int $clubId, ?string $anio, ?string $nivel, ?string $posicion)
    {
        return Logro::with(['posicion', 'nivel', 'actividad', 'entrenador.persona'])
            ->where('escuela_club_id', $clubId)
            ->when($anio, fn($q) => $q->whereYear('fecha_obtencion', $anio))
            ->when($nivel, fn($q) => $q->where('nivel_logro_id', $nivel))
            ->when($posicion, fn($q) => $q->where('posicion_logro_id', $posicion))
            ->orderByDesc('fecha_obtencion')
            ->get();
    }

    //===========================================================
    //FUNCIONES PARA LA INTERFAZ DEL ATLETA
    //===========================================================

    /**
     * Ranking de compañeros de entrenamiento (atletas que comparten sus mismos entrenadores)
     */
    public function getRankingCompanerosEntrenador(Atleta $atleta, ?string $anio, ?string $nivel, ?string $posicion, int $perPage = 15): LengthAwarePaginator
    {
        $entrenadorIds = $atleta->entrenadores()->pluck('entrenadores.id')->filter();

        if ($entrenadorIds->isEmpty()) {
            return new LengthAwarePaginator([], 0, $perPage);
        }

        $query = Atleta::withTrashed()
            ->with('persona.nacionalidad')
            ->whereHas('entrenadores', function ($q) use ($entrenadorIds) {
                $q->whereIn('entrenadores.id', $entrenadorIds);
            });

        $query = $this->buildRankingQuery($query, $anio, $nivel, $posicion);
        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Ranking interno de atletas de su club o escuela deportiva
     */
    public function getRankingCompanerosClub(Atleta $atleta, ?string $anio, ?string $nivel, ?string $posicion, int $perPage = 15): LengthAwarePaginator
    {
        $clubIds = $atleta->escuelasClubes()->pluck('escuelas_clubes.id')->filter();

        if ($clubIds->isEmpty()) {
            return new LengthAwarePaginator([], 0, $perPage);
        }

        $query = Atleta::withTrashed()
            ->with('persona.nacionalidad')
            ->whereHas('escuelasClubes', function ($q) use ($clubIds) {
                $q->whereIn('escuelas_clubes.id', $clubIds);
            });

        $query = $this->buildRankingQuery($query, $anio, $nivel, $posicion);
        return $query->paginate($perPage)->withQueryString();
    }
}