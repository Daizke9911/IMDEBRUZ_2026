<?php

namespace App\Livewire\Motivacion\Logros;

use App\Models\NivelesLogro;
use App\Models\PosicionesLogro;
use App\Services\Motivacion\Logros\RankingService;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\App; // Para inyectar el Service en Computed

class Ranking extends Component
{
    use WithPagination;

    public $filtroAnio = '';
    public $filtroNivelRank = '';
    public $filtroPosicionRank = '';
    public $tipoRanking = 'atletas'; 

    // Modales
    public $modalAtletasEntrenador = false;
    public $entrenadorSeleccionadoId = null;
    public $entrenadorSeleccionadoNombre = '';

    public $modalLogrosAtleta = false;
    public $atletaSeleccionadoId = null;
    public $atletaSeleccionadoNombre = '';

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
        return App::make(RankingService::class)->getDetallesAtletasEntrenador($this->entrenadorSeleccionadoId, $this->filtroAnio, $this->filtroNivelRank, $this->filtroPosicionRank);
    }

    #[Computed]
    public function detallesClubesEntrenador()
    {
        if (!$this->entrenadorSeleccionadoId) return collect();
        return App::make(RankingService::class)->getDetallesClubesEntrenador($this->entrenadorSeleccionadoId, $this->filtroAnio, $this->filtroNivelRank, $this->filtroPosicionRank);
    }

    #[Computed]
    public function detallesLogrosAtleta()
    {
        if (!$this->atletaSeleccionadoId) return collect();
        return App::make(RankingService::class)->getDetallesLogrosAtleta($this->atletaSeleccionadoId, $this->filtroAnio, $this->filtroNivelRank, $this->filtroPosicionRank);
    }

    #[Computed]
    public function detallesLogrosClub()
    {
        if (!$this->clubSeleccionadoId) return collect();
        return App::make(RankingService::class)->getDetallesLogrosClub($this->clubSeleccionadoId, $this->filtroAnio, $this->filtroNivelRank, $this->filtroPosicionRank);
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

    public function updatingFiltroAnio() { $this->resetPages(); }
    public function updatingFiltroNivelRank() { $this->resetPages(); }
    public function updatingFiltroPosicionRank() { $this->resetPages(); }

    private function resetPages()
    {
        $this->resetPage('atletasPage'); $this->resetPage('entrenadoresPage'); $this->resetPage('clubesPage');
    }

    // --- COMPUTADOS DE RANKING MATEMÁTICO ---

    #[Computed]
    public function rankingAtletas()
    {
        return App::make(RankingService::class)->getRankingAtletas($this->filtroAnio, $this->filtroNivelRank, $this->filtroPosicionRank);
    }

    #[Computed]
    public function rankingEntrenadores()
    {
        return App::make(RankingService::class)->getRankingEntrenadores($this->filtroAnio, $this->filtroNivelRank, $this->filtroPosicionRank);
    }

    #[Computed]
    public function rankingClubes()
    {
        return App::make(RankingService::class)->getRankingClubes($this->filtroAnio, $this->filtroNivelRank, $this->filtroPosicionRank);
    }

    // --- REPORTE PDF ---

    public function generarReportePdf($tipo, RankingService $rankingService)
    {
        $datos = collect();
        $tituloReporte = '';

        if ($tipo === 'atletas') {
            $datos = $rankingService->getRankingAtletas($this->filtroAnio, $this->filtroNivelRank, $this->filtroPosicionRank, false); // false para no paginar
            $tituloReporte = 'Ranking de Atletas';
        } elseif ($tipo === 'entrenadores') {
            $datos = $rankingService->getRankingEntrenadores($this->filtroAnio, $this->filtroNivelRank, $this->filtroPosicionRank, false);
            $tituloReporte = 'Ranking de Entrenadores';
        } elseif ($tipo === 'clubes') {
            $datos = $rankingService->getRankingClubes($this->filtroAnio, $this->filtroNivelRank, $this->filtroPosicionRank, false);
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