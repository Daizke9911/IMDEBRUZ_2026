<?php

namespace App\Services\Motivacion\Logros;

use App\Models\Logro;
use App\Models\Entrenador;
use App\Models\Atleta;
use App\Notifications\SystemAlert;
use App\Services\NotificationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class LogrosService
{
    protected array $relacionesMovil = [
        'nivel:id,nombre,color_hex',
        'posicion:id,nombre,peso_estadistico',
        'disciplina:id,nombre_disciplina',
        'actividad:id,titulo,fecha_inicio,fecha_fin,agenda_anual_id',
        'actividad.agendaAnual:id,anio',
        'escuelaClub:id,nombre_escuela,logo_url',
        'atletas.persona:id,nombre,apellido,cedula,foto_perfil'
    ];

    /**
     * Logros Personales
     */
    public function getLogrosPersonalesEntrenador(int $entrenadorId, array $params = []): LengthAwarePaginator
    {
        $query = Logro::query()
            ->with($this->relacionesMovil)
            ->where('entrenador_id', $entrenadorId);

        return $this->procesarConsultaPaginada($query, $params);
    }

    /**
     * Logros del Club
     */
    public function getLogrosClubEntrenador(Entrenador $entrenador, array $params = []): LengthAwarePaginator
    {
        $clubIds = $entrenador->lugaresDeTrabajo()->pluck('escuelas_clubes.id')
            ->merge($entrenador->institucionesDirigidas()->pluck('id'))
            ->unique()
            ->filter();

        $query = Logro::query()
            ->with($this->relacionesMovil)
            ->where('tipo_logro', 'club')
            ->whereIn('escuela_club_id', $clubIds);

        return $this->procesarConsultaPaginada($query, $params);
    }

    /**
     * Logros de sus Atletas
     */
    public function getLogrosAtletasEntrenador(int $entrenadorId, array $params = []): LengthAwarePaginator
    {
        $query = Logro::query()
            ->with($this->relacionesMovil)
            ->where('tipo_logro', 'individual')
            ->whereHas('atletas.entrenadores', function (Builder $q) use ($entrenadorId) {
                $q->where('entrenadores.id', $entrenadorId);
            });

        return $this->procesarConsultaPaginada($query, $params);
    }

    /**
     * Detalle completo de un logro para la vista o modal de detalle.
     */
    public function getLogroById(int $id): Logro
    {
        return Logro::with([
            'atletas' => function ($q) {
                $q->withTrashed()->with('persona.nacionalidad');
            },
            'escuelaClub' => function ($q) {
                $q->withTrashed();
            },
            'disciplina',
            'entrenador' => function ($q) {
                $q->withTrashed()->with('persona');
            },
            'actividad.agendaAnual',
            'nivel',
            'posicion'
        ])->findOrFail($id);
    }

    // =========================================================================
    // MÉTODOS DE COMPATIBILIDAD WEB (LIVEWIRE / REPORTES / ADMINISTRACIÓN)
    // =========================================================================

    /**
     * Usado por el componente Livewire Index en el panel web.
     */
    public function getLogrosPaginated(
        string $search = '',
        string $filtroNivel = '',
        string $sortField = 'fecha_obtencion',
        string $sortDirection = 'desc',
        int $perPage = 10
    ): LengthAwarePaginator {
        $query = Logro::query()
            ->with(['atletas.persona.nacionalidad', 'posicion', 'nivel', 'actividad', 'escuelaClub']);

        $this->applyFilters($query, $search, $filtroNivel);
        $this->applySorting($query, $sortField, $sortDirection);

        return $query->paginate($perPage)->onEachSide(0);
    }

    /**
     * Usado por el reporte PDF en el panel web.
     */
    public function getLogrosParaReporte(
        string $tipo,
        string $search = '',
        string $filtroNivel = '',
        string $sortField = 'fecha_obtencion',
        string $sortDirection = 'desc'
    ): Collection {
        $query = Logro::with(['atletas.persona.nacionalidad', 'escuelaClub', 'actividad', 'nivel', 'posicion'])
            ->where('tipo_logro', $tipo);

        $this->applyFilters($query, $search, $filtroNivel);

        if ($sortField !== 'atleta') {
            $query->orderBy($sortField, $sortDirection);
        }

        return $query->get();
    }

    /**
     * Eliminación de logros usada por la web.
     */
    public function deleteLogro(int $id, $user = null): bool
    {
        $logro = Logro::findOrFail($id);
        $titulo = $logro->titulo ?? 'Logro sin título específico';

        $eliminado = $logro->delete();

        if ($eliminado && $user) {
            $actorName = $user->persona?->nombre ?? ($user->name ?? 'Usuario');

            NotificationService::notifyAdmins(
                title: 'Logro Eliminado',
                detailedMessage: "{$actorName} eliminó el logro '{$titulo}'."
            );

            $user->notify(new SystemAlert(
                '¡Logro Eliminado!',
                "Se eliminó el logro '{$titulo}'."
            ));
        }

        return $eliminado;
    }

    // =========================================================================
    // FILTROS Y PROCESAMIENTO INTERNO
    // =========================================================================

    protected function procesarConsultaPaginada(Builder $query, array $params): LengthAwarePaginator
    {
        $search = $params['search'] ?? '';
        $filtroNivel = $params['filtroNivel'] ?? '';
        $sortField = $params['sortField'] ?? 'fecha_obtencion';
        $sortDirection = $params['sortDirection'] ?? 'desc';
        $perPage = (int) ($params['perPage'] ?? 10);

        $this->applyFilters($query, $search, $filtroNivel);
        $this->applySorting($query, $sortField, $sortDirection);

        return $query->paginate($perPage)->withQueryString();
    }

    private function applyFilters(Builder $query, string $search, string $filtroNivel): void
    {
        if (!empty($search)) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('titulo', 'ilike', '%' . $search . '%')
                  ->orWhere('descripcion', 'ilike', '%' . $search . '%')
                  ->orWhereHas('actividad', function (Builder $qa) use ($search) {
                      $qa->where('titulo', 'ilike', '%' . $search . '%');
                  })
                  ->orWhereHas('atletas.persona', function (Builder $qp) use ($search) {
                      $qp->where('nombre', 'ilike', '%' . $search . '%')
                         ->orWhere('apellido', 'ilike', '%' . $search . '%')
                         ->orWhere('cedula', 'ilike', '%' . $search . '%');
                  })
                  ->orWhereHas('escuelaClub', function (Builder $qc) use ($search) {
                      $qc->where('nombre_escuela', 'ilike', '%' . $search . '%');
                  });
            });
        }

        if (!empty($filtroNivel)) {
            if (is_numeric($filtroNivel)) {
                $query->where('logros.nivel_logro_id', (int) $filtroNivel);
            } else {
                $query->whereHas('nivel', function (Builder $q) use ($filtroNivel) {
                    $q->where('nombre', 'ilike', '%' . $filtroNivel . '%');
                });
            }
        }
    }

    private function applySorting(Builder $query, string $sortField, string $sortDirection): void
    {
        $direccionesValidas = ['asc', 'desc'];
        $direction = in_array(strtolower($sortDirection), $direccionesValidas, true) ? $sortDirection : 'desc';

        if ($sortField === 'atleta') {
            $query->leftJoin('atleta_logro', 'logros.id', '=', 'atleta_logro.logro_id')
                ->leftJoin('atletas', 'atleta_logro.atleta_id', '=', 'atletas.id')
                ->leftJoin('personas', 'atletas.persona_id', '=', 'personas.id')
                ->select('logros.*', 'personas.nombre as sort_persona_nombre')
                ->orderBy('sort_persona_nombre', $direction)
                ->distinct();
        } else {
            $campoSeguro = in_array($sortField, ['fecha_obtencion', 'titulo', 'created_at'], true) 
                ? $sortField 
                : 'fecha_obtencion';

            $query->orderBy("logros.{$campoSeguro}", $direction);
        }
    }

    //==================================================================
    //FUNCIONES PARA LA INTERFAZ DE ATLETA
    //==================================================================

    /**
     * Logros del atleta (personales/individuales y colectivos de su club).
     */
    public function getLogrosAtleta(Atleta $atleta, array $params = []): LengthAwarePaginator
    {
        // Obtener los IDs de las escuelas o clubes a los que pertenece el atleta
        $clubIds = $atleta->escuelasClubes()->pluck('escuelas_clubes.id')->filter();

        $query = Logro::query()
            ->with($this->relacionesMovil)
            ->where(function (Builder $q) use ($atleta, $clubIds) {
                // 1. Logros donde participó directamente (individuales o grupales)
                $q->whereHas('atletas', function (Builder $qa) use ($atleta) {
                    $qa->where('atletas.id', $atleta->id);
                })
                // 2. O logros institucionales de los clubes a los que pertenece
                ->orWhere(function (Builder $qc) use ($clubIds) {
                    $qc->where('tipo_logro', 'club')
                    ->whereIn('escuela_club_id', $clubIds);
                });
            });

        return $this->procesarConsultaPaginada($query, $params);
    }
}