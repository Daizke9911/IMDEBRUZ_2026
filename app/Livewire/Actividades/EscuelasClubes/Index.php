<?php

namespace App\Livewire\Actividades\EscuelasClubes; 

use App\Services\Registros\EscuelaClubService;
use Livewire\Component; 
use Livewire\WithPagination; 
use Livewire\Attributes\On; 
use Exception;

class Index extends Component 
{
    use WithPagination; 

    public $search = ''; 
    public $sortField = 'id'; 
    public $sortDirection = 'desc'; 

    // Modal de Eliminación
    public $modalEliminar = false; 
    public $escuelaAEliminar = null; 
    public $nombreEscuelaAEliminar = ''; 

    public function updatedSearch() 
    {
        $this->resetPage(); 
    }

    public function sortBy($field) 
    {
        if ($this->sortField === $field) { 
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc'; 
        } else { 
            $this->sortField = $field; 
            $this->sortDirection = 'asc'; 
        }
        $this->resetPage(); 
    }

    #[On('escuela-actualizada')] 
    public function renderizarTabla() 
    {
        // Al escuchar el evento, el render se ejecuta automáticamente y refresca la tabla[cite: 3]
    }

    // Inyectamos el servicio en el método
    public function confirmarEliminacion($id, EscuelaClubService $service) 
    {
        // Usamos el nuevo método del servicio
        $escuela = $service->getByIdWithAtletasCount($id);

        if ($escuela->atletas_count > 0) { 
            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: "No puedes eliminar esta institución porque tiene {$escuela->atletas_count} atleta(s) inscrito(s)."); 
            return; 
        }

        $this->escuelaAEliminar = $escuela->id; 
        $this->nombreEscuelaAEliminar = $escuela->nombre_escuela; 
        $this->modalEliminar = true; 
    }

    // Inyectamos el servicio en el método
    public function eliminar(EscuelaClubService $service) 
    {
        try {
            // El servicio se encarga de buscar, validar y eliminar
            $service->delete($this->escuelaAEliminar); 

            $this->modalEliminar = false; 
            $this->reset(['escuelaAEliminar', 'nombreEscuelaAEliminar']); 
            
            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Institución eliminada correctamente.'); 

        } catch (Exception $e) {
            // Si por alguna razón el servicio lanza la excepción (doble validación), la atrapamos
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: $e->getMessage());
            $this->modalEliminar = false;
        }
    }

    // Inyectamos el servicio en el método
    public function generarReporte(EscuelaClubService $service) 
    {
        // Preparamos los filtros exactos que requiere el Service
        $filters = [
            'search' => $this->search,
            'sort_field' => $this->sortField,
            'sort_direction' => $this->sortDirection,
        ];

        // Obtenemos la colección pura desde el Service
        $escuelas = $service->getAllForReport($filters);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.escuelasClubesPDFGeneral', [ 
            'escuelas' => $escuelas, 
            'fecha_reporte' => now()->format('d/m/Y h:i A') 
        ]); 

        return response()->streamDownload(function () use ($pdf) { 
            echo $pdf->output(); 
        }, 'Directorio_Instituciones_' . now()->format('d_m_Y') . '.pdf'); 
    }

    // Inyectamos el servicio en el render
    public function render(EscuelaClubService $service) 
    {
        // Empaquetamos el estado actual del componente como un array de filtros
        $filters = [
            'search' => $this->search,
            'sort_field' => $this->sortField,
            'sort_direction' => $this->sortDirection,
        ];

        // El servicio nos devuelve directamente el Paginator
        $escuelas = $service->getPaginated($filters, 10);
            
        return view('livewire.actividades.escuelas-clubes.index', compact('escuelas')) 
            ->layout('layouts.app'); 
    }
}