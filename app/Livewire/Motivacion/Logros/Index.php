<?php

namespace App\Livewire\Motivacion\Logros;

use Livewire\Component;
use Livewire\WithPagination;
use App\Services\Motivacion\Logros\LogrosService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Index extends Component
{
    use WithPagination;

    public $sortField = 'fecha_obtencion';
    public $sortDirection = 'desc';

    public $modalEliminar = false;
    public $logroIdAEliminar;
    public $tituloLogroAEliminar = '';

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
            $this->sortField = $field;
        }
    }

    public function confirmarEliminacion($id)
    {
        $logro = \App\Models\Logro::findOrFail($id); 
        $this->logroIdAEliminar = $logro->id;
        $this->tituloLogroAEliminar = $logro->titulo ?? 'Logro sin título específico';
        $this->modalEliminar = true;
    }

    public function eliminarRedirect(LogrosService $logrosService)
    {
        if ($this->logroIdAEliminar) {
            $logrosService->deleteLogro($this->logroIdAEliminar, Auth::user());
        }

        $this->modalEliminar = false;
        $this->reset(['logroIdAEliminar', 'tituloLogroAEliminar']);
        
        $this->dispatch('notificacion', [
            'tipo' => 'success',
            'mensaje' => 'El logro ha sido eliminado de los registros.'
        ]);
    }

    public function generarReporte($tipo, $search = '', $filtroNivel = '', ?LogrosService $logrosService = null)
    {
        $logrosService = $logrosService ?? app(LogrosService::class);

        $logros = $logrosService->getLogrosParaReporte(
            $tipo, 
            $search, 
            $filtroNivel, 
            $this->sortField, 
            $this->sortDirection
        );

        $pdf = Pdf::loadView('pdf.logrosPDFGeneral', [
            'logros' => $logros,
            'fechaImpresion' => Carbon::now()->format('d/m/Y h:i A'),
            'filtroBusqueda' => $search,
            'filtroNivel' => $filtroNivel,
            'tipoReporte' => $tipo
        ]);

        $pdf->setPaper('A4', 'landscape');

        $nombreArchivo = $tipo === 'club' ? 'Logros_Clubes' : 'Logros_Atletas';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $nombreArchivo . '_IMDEBRUZ_' . date('Ymd_Hi') . '.pdf');
    }

    public function render(LogrosService $logrosService)
    {
        $logros = $logrosService->getLogrosPaginated(
            '',
            '',
            $this->sortField,
            $this->sortDirection,
            50
        );

        return view('livewire.motivacion.logros.index', [
            'logros' => $logros
        ])->layout('layouts.app');
    }
}