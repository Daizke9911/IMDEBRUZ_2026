<?php

namespace App\Livewire\Actividades\EscuelasClubes;

use App\Models\EscuelasClubes;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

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
        // Al escuchar el evento, el render se ejecuta automáticamente y refresca la tabla
    }

    public function confirmarEliminacion($id)
    {
        $escuela = EscuelasClubes::withCount('atletas')->findOrFail($id);

        if ($escuela->atletas_count > 0) {
            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: "No puedes eliminar esta institución porque tiene {$escuela->atletas_count} atleta(s) inscrito(s).");
            return;
        }

        $this->escuelaAEliminar = $escuela->id;
        $this->nombreEscuelaAEliminar = $escuela->nombre_escuela;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        $escuela = EscuelasClubes::findOrFail($this->escuelaAEliminar);
        $escuela->delete();

        $this->modalEliminar = false;
        $this->reset(['escuelaAEliminar', 'nombreEscuelaAEliminar']);
        
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Institución eliminada correctamente.');
    }

    public function generarReporte()
    {
        $query = EscuelasClubes::with([
                'tipoOrganizacion',
                'naturalezaJuridica',
                'encargado.persona',
                'instalacion'
            ])
            ->withCount('atletas');

        if ($this->search) {
            $termino = strtolower($this->search);
            $query->where(function ($q) use ($termino) {
                $q->whereRaw('LOWER(nombre_escuela) LIKE ?', ['%' . $termino . '%'])
                  ->orWhereRaw('LOWER(identificador_legal) LIKE ?', ['%' . $termino . '%'])
                  ->orWhereHas('tipoOrganizacion', function ($subq) use ($termino) {
                      $subq->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%']);
                  })
                  ->orWhereHas('naturalezaJuridica', function ($subq) use ($termino) {
                      $subq->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%']);
                  });
            });
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        $escuelas = $query->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.escuelasClubesPDFGeneral', [
            'escuelas' => $escuelas,
            'fecha_reporte' => now()->format('d/m/Y h:i A')
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Directorio_Instituciones_' . now()->format('d_m_Y') . '.pdf');
    }

    public function render()
    {
        $escuelas = EscuelasClubes::with([
                'tipoOrganizacion',
                'naturalezaJuridica',
                'encargado.persona',
                'instalacion'
            ])
            ->withCount('atletas')
            ->when($this->search, function ($query) {
                $termino = strtolower($this->search);
                $query->whereRaw('LOWER(nombre_escuela) LIKE ?', ['%' . $termino . '%'])
                      ->orWhereRaw('LOWER(identificador_legal) LIKE ?', ['%' . $termino . '%'])
                      ->orWhereHas('tipoOrganizacion', function ($q) use ($termino) {
                          $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%']);
                      })
                      ->orWhereHas('naturalezaJuridica', function ($q) use ($termino) {
                          $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%']);
                      });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);
            
        return view('livewire.actividades.escuelas-clubes.index', compact('escuelas'))
            ->layout('layouts.app');
    }
}