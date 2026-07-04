<?php

namespace App\Livewire\Motivacion\Logros;

use App\Models\NivelesLogro;
use App\Models\PosicionesLogro;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class Ranking extends Component
{
    use WithPagination;

    public $filtroAnio = '';
    public $filtroNivelRank = '';
    public $filtroPosicionRank = '';

    public $tipoRanking = 'atletas'; // 'atletas', 'entrenadores' o 'clubes'

    // Modal Entrenador
    public $modalAtletasEntrenador = false;
    public $entrenadorSeleccionadoId = null;
    public $entrenadorSeleccionadoNombre = '';

    // Modal Atleta
    public $modalLogrosAtleta = false;
    public $atletaSeleccionadoId = null;
    public $atletaSeleccionadoNombre = '';

    // Modal Clubes
    public $modalLogrosClub = false;
    public $clubSeleccionadoId = null;
    public $clubSeleccionadoNombre = '';

    // --- MÉTODOS PARA MODALES ---

    public function verAtletasDelEntrenador($id, $nombre, $apellido)
    {
        $this->entrenadorSeleccionadoId = $id;
        $this->entrenadorSeleccionadoNombre = $nombre . ' ' . $apellido;
        $this->modalAtletasEntrenador = true;
    }

    public function verLogrosDelAtleta($id, $nombre, $apellido)
    {
        $this->atletaSeleccionadoId = $id;
        $this->atletaSeleccionadoNombre = $nombre . ' ' . $apellido;
        $this->modalLogrosAtleta = true;
    }

    public function verLogrosDelClub($id, $nombre)
    {
        $this->clubSeleccionadoId = $id;
        $this->clubSeleccionadoNombre = $nombre;
        $this->modalLogrosClub = true;
    }

    // --- COMPUTADOS PARA MODALES ---

    #[Computed]
    public function detallesAtletasEntrenador()
    {
        if (!$this->entrenadorSeleccionadoId) return collect();

        return \App\Models\Atleta::withTrashed()->with(['persona.nacionalidad', 'logros' => function($q) {
            $q->where('entrenador_id', $this->entrenadorSeleccionadoId)
              ->with(['posicion', 'nivel', 'actividad']);

            if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
            if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
            if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
            
            $q->orderBy('fecha_obtencion', 'desc');
        }])
        ->whereHas('logros', function ($q) {
            $q->where('entrenador_id', $this->entrenadorSeleccionadoId);
            if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
            if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
            if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
        })->get();
    }

    #[Computed]
    public function detallesClubesEntrenador()
    {
        if (!$this->entrenadorSeleccionadoId) return collect();

        return \App\Models\EscuelasClubes::withTrashed()->with(['logros' => function($q) {
            $q->where('entrenador_id', $this->entrenadorSeleccionadoId)
              ->where('tipo_logro', 'club') // Filtramos solo logros de club
              ->with(['posicion', 'nivel', 'actividad']);

            if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
            if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
            if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
            
            $q->orderBy('fecha_obtencion', 'desc');
        }])
        ->whereHas('logros', function ($q) {
            $q->where('entrenador_id', $this->entrenadorSeleccionadoId)
              ->where('tipo_logro', 'club');
            if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
            if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
            if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
        })->get();
    }

    #[Computed]
    public function detallesLogrosAtleta()
    {
        if (!$this->atletaSeleccionadoId) return collect();

        return \App\Models\Logro::with(['posicion', 'nivel', 'actividad', 'entrenador.persona'])
            ->whereHas('atletas', function($q) {
                $q->where('atletas.id', $this->atletaSeleccionadoId); // Adaptado a Many-to-Many
            })
            ->when($this->filtroAnio, fn($q) => $q->whereYear('fecha_obtencion', $this->filtroAnio))
            ->when($this->filtroNivelRank, fn($q) => $q->where('nivel_logro_id', $this->filtroNivelRank))
            ->when($this->filtroPosicionRank, fn($q) => $q->where('posicion_logro_id', $this->filtroPosicionRank))
            ->orderByDesc('fecha_obtencion')
            ->get();
    }

    #[Computed]
    public function detallesLogrosClub()
    {
        if (!$this->clubSeleccionadoId) return collect();

        return \App\Models\Logro::with(['posicion', 'nivel', 'actividad', 'entrenador.persona'])
            ->where('escuela_club_id', $this->clubSeleccionadoId)
            ->when($this->filtroAnio, fn($q) => $q->whereYear('fecha_obtencion', $this->filtroAnio))
            ->when($this->filtroNivelRank, fn($q) => $q->where('nivel_logro_id', $this->filtroNivelRank))
            ->when($this->filtroPosicionRank, fn($q) => $q->where('posicion_logro_id', $this->filtroPosicionRank))
            ->orderByDesc('fecha_obtencion')
            ->get();
    }

    // --- LISTAS MAESTRAS ---

    #[Computed]
    public function niveles() { return NivelesLogro::all(); }

    #[Computed]
    public function posiciones() { return PosicionesLogro::orderByDesc('peso_estadistico')->get(); }

    #[Computed]
    public function aniosDisponibles()
    {
        return \App\Models\Logro::selectRaw('EXTRACT(YEAR FROM fecha_obtencion) as anio')->distinct()->orderByDesc('anio')->pluck('anio');
    }

    // --- RESETEO DE PAGINACIÓN AL FILTRAR ---

    public function updatingFiltroAnio() { 
        $this->resetPage('atletasPage'); $this->resetPage('entrenadoresPage'); $this->resetPage('clubesPage');
    }
    public function updatingFiltroNivelRank() { 
        $this->resetPage('atletasPage'); $this->resetPage('entrenadoresPage'); $this->resetPage('clubesPage');
    }
    public function updatingFiltroPosicionRank() { 
        $this->resetPage('atletasPage'); $this->resetPage('entrenadoresPage'); $this->resetPage('clubesPage');
    }

    // --- COMPUTADOS DE RANKING MATEMÁTICO ---

    #[Computed]
    public function rankingAtletas()
    {
        return \App\Models\Atleta::withTrashed()->with('persona.nacionalidad')
            ->whereHas('logros', function ($q) {
                if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
                if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
                if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
            })
            ->withCount(['logros as total_logros' => function ($q) {
                if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
                if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
                if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
            }])
            ->withSum(['logros as puntos_totales' => function ($q) {
                $q->join('posiciones_logro', 'logros.posicion_logro_id', '=', 'posiciones_logro.id');
                if ($this->filtroAnio) $q->whereYear('logros.fecha_obtencion', $this->filtroAnio);
                if ($this->filtroNivelRank) $q->where('logros.nivel_logro_id', $this->filtroNivelRank);
                if ($this->filtroPosicionRank) $q->where('logros.posicion_logro_id', $this->filtroPosicionRank);
            }], 'posiciones_logro.peso_estadistico')
            ->orderByDesc('puntos_totales')
            ->paginate(15, ['*'], 'atletasPage')->onEachSide(-2);
    }

    #[Computed]
    public function rankingEntrenadores()
    {
        return \App\Models\Entrenador::withTrashed()->with('persona')
            ->whereHas('logros', function ($q) {
                if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
                if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
                if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
            })
            ->withCount(['logros as total_logros' => function ($q) {
                if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
                if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
                if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
            }])
            ->withSum(['logros as puntos_totales' => function ($q) {
                $q->join('posiciones_logro', 'logros.posicion_logro_id', '=', 'posiciones_logro.id');
                if ($this->filtroAnio) $q->whereYear('logros.fecha_obtencion', $this->filtroAnio);
                if ($this->filtroNivelRank) $q->where('logros.nivel_logro_id', $this->filtroNivelRank);
                if ($this->filtroPosicionRank) $q->where('logros.posicion_logro_id', $this->filtroPosicionRank);
            }], 'posiciones_logro.peso_estadistico')
            ->orderByDesc('puntos_totales')
            ->paginate(15, ['*'], 'entrenadoresPage')->onEachSide(-2);
    }

    #[Computed]
    public function rankingClubes()
    {
        return \App\Models\EscuelasClubes::withTrashed()
            ->whereHas('logros', function ($q) {
                if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
                if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
                if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
            })
            ->withCount(['logros as total_logros' => function ($q) {
                if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
                if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
                if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
            }])
            ->withSum(['logros as puntos_totales' => function ($q) {
                $q->join('posiciones_logro', 'logros.posicion_logro_id', '=', 'posiciones_logro.id');
                if ($this->filtroAnio) $q->whereYear('logros.fecha_obtencion', $this->filtroAnio);
                if ($this->filtroNivelRank) $q->where('logros.nivel_logro_id', $this->filtroNivelRank);
                if ($this->filtroPosicionRank) $q->where('logros.posicion_logro_id', $this->filtroPosicionRank);
            }], 'posiciones_logro.peso_estadistico')
            ->orderByDesc('puntos_totales')
            ->paginate(15, ['*'], 'clubesPage')->onEachSide(-2);
    }

    public function generarReportePdf($tipo)
    {
        $datos = collect();
        $tituloReporte = '';

        if ($tipo === 'atletas') {
            $datos = \App\Models\Atleta::withTrashed()->with('persona.nacionalidad')
                ->whereHas('logros', function ($q) {
                    if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
                    if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
                    if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
                })
                ->withCount(['logros as total_logros' => function ($q) {
                    if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
                    if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
                    if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
                }])
                ->withSum(['logros as puntos_totales' => function ($q) {
                    $q->join('posiciones_logro', 'logros.posicion_logro_id', '=', 'posiciones_logro.id');
                    if ($this->filtroAnio) $q->whereYear('logros.fecha_obtencion', $this->filtroAnio);
                    if ($this->filtroNivelRank) $q->where('logros.nivel_logro_id', $this->filtroNivelRank);
                    if ($this->filtroPosicionRank) $q->where('logros.posicion_logro_id', $this->filtroPosicionRank);
                }], 'posiciones_logro.peso_estadistico')
                ->orderByDesc('puntos_totales')
                ->get();
            $tituloReporte = 'Ranking de Atletas';

        } elseif ($tipo === 'entrenadores') {
            $datos = \App\Models\Entrenador::withTrashed()->with('persona')
                ->whereHas('logros', function ($q) {
                    if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
                    if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
                    if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
                })
                ->withCount(['logros as total_logros' => function ($q) {
                    if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
                    if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
                    if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
                }])
                ->withSum(['logros as puntos_totales' => function ($q) {
                    $q->join('posiciones_logro', 'logros.posicion_logro_id', '=', 'posiciones_logro.id');
                    if ($this->filtroAnio) $q->whereYear('logros.fecha_obtencion', $this->filtroAnio);
                    if ($this->filtroNivelRank) $q->where('logros.nivel_logro_id', $this->filtroNivelRank);
                    if ($this->filtroPosicionRank) $q->where('logros.posicion_logro_id', $this->filtroPosicionRank);
                }], 'posiciones_logro.peso_estadistico')
                ->orderByDesc('puntos_totales')
                ->get();
            $tituloReporte = 'Ranking de Entrenadores';

        } elseif ($tipo === 'clubes') {
            $datos = \App\Models\EscuelasClubes::withTrashed()
                ->whereHas('logros', function ($q) {
                    if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
                    if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
                    if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
                })
                ->withCount(['logros as total_logros' => function ($q) {
                    if ($this->filtroAnio) $q->whereYear('fecha_obtencion', $this->filtroAnio);
                    if ($this->filtroNivelRank) $q->where('nivel_logro_id', $this->filtroNivelRank);
                    if ($this->filtroPosicionRank) $q->where('posicion_logro_id', $this->filtroPosicionRank);
                }])
                ->withSum(['logros as puntos_totales' => function ($q) {
                    $q->join('posiciones_logro', 'logros.posicion_logro_id', '=', 'posiciones_logro.id');
                    if ($this->filtroAnio) $q->whereYear('logros.fecha_obtencion', $this->filtroAnio);
                    if ($this->filtroNivelRank) $q->where('logros.nivel_logro_id', $this->filtroNivelRank);
                    if ($this->filtroPosicionRank) $q->where('logros.posicion_logro_id', $this->filtroPosicionRank);
                }], 'posiciones_logro.peso_estadistico')
                ->orderByDesc('puntos_totales')
                ->get();
            $tituloReporte = 'Ranking de Organizaciones Deportivas';
        }

        $nivelNombre = $this->filtroNivelRank ? NivelesLogro::find($this->filtroNivelRank)->nombre ?? 'Todos' : 'Todos';
        $posicionNombre = $this->filtroPosicionRank ? PosicionesLogro::find($this->filtroPosicionRank)->nombre ?? 'Todas' : 'Todas';

        $pdf = Pdf::loadView('pdf.logrosRankingPDFGeneral', [
            'datos' => $datos,
            'tipo' => $tipo,
            'tituloReporte' => $tituloReporte,
            'filtroAnio' => $this->filtroAnio,
            'filtroNivel' => $nivelNombre,
            'filtroPosicion' => $posicionNombre,
            'fechaImpresion' => Carbon::now()->format('d/m/Y h:i A')
        ]);

        $pdf->setPaper('letter', 'portrait');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Ranking_' . ucfirst($tipo) . '_IMDEBRUZ_' . date('Ymd_Hi') . '.pdf');
    }

    public function render()
    {
        return view('livewire.motivacion.logros.ranking')->layout('layouts.app');
    }
}