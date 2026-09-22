<?php

namespace App\Livewire\Actividades\EscuelasClubes; 

use App\Services\Registros\EscuelaClubService;
use Livewire\Component; 
use Livewire\Attributes\On; 
use Exception;

class Index extends Component 
{
    public $sortField = 'id'; 
    public $sortDirection = 'desc'; 

    // Modal de Eliminación
    public $modalEliminar = false; 
    public $escuelaAEliminar = null; 
    public $nombreEscuelaAEliminar = ''; 

    public function sortBy($field) 
    {
        if ($this->sortField === $field) { 
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc'; 
        } else { 
            $this->sortField = $field; 
            $this->sortDirection = 'asc'; 
        }
    }

    #[On('escuela-actualizada')] 
    public function renderizarTabla() 
    {
        // Refresca la tabla automáticamente al escuchar el evento
    }

    public function confirmarEliminacion($id, EscuelaClubService $service) 
    {
        $escuela = $service->getByIdWithAtletasCount($id);

        if ($escuela->atletas_count > 0) { 
            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: "No puedes eliminar esta institución porque tiene {$escuela->atletas_count} atleta(s) inscrito(s)."); 
            return; 
        }

        $this->escuelaAEliminar = $escuela->id; 
        $this->nombreEscuelaAEliminar = $escuela->nombre_escuela; 
        $this->modalEliminar = true; 
    }

    public function eliminar(EscuelaClubService $service) 
    {
        try {
            $service->delete($this->escuelaAEliminar); 

            $this->modalEliminar = false; 
            $this->reset(['escuelaAEliminar', 'nombreEscuelaAEliminar']); 
            
            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Institución eliminada correctamente.'); 

        } catch (Exception $e) {
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: $e->getMessage());
            $this->modalEliminar = false;
        }
    }

    // Recibe el término de búsqueda enviado desde Alpine
    public function generarReporte($search = '', EscuelaClubService $service = null) 
    {
        $service = $service ?? app(EscuelaClubService::class);

        $filters = [
            'search' => trim($search),
            'sort_field' => $this->sortField,
            'sort_direction' => $this->sortDirection,
        ];

        $escuelas = $service->getAllForReport($filters);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.escuelasClubesPDFGeneral', [ 
            'escuelas' => $escuelas, 
            'fecha_reporte' => now()->format('d/m/Y h:i A') 
        ]); 

        return response()->streamDownload(function () use ($pdf) { 
            echo $pdf->output(); 
        }, 'Directorio_Instituciones_' . now()->format('d_m_Y') . '.pdf'); 
    }

    public function render(EscuelaClubService $service) 
    {
        $filters = [
            'search' => '',
            'sort_field' => $this->sortField,
            'sort_direction' => $this->sortDirection,
        ];

        // Se carga el catálogo completo para paginación y búsqueda instantánea en Alpine
        $escuelas = $service->getPaginated($filters, 10000);
            
        return view('livewire.actividades.escuelas-clubes.index', compact('escuelas')) 
            ->layout('layouts.app'); 
    }
}