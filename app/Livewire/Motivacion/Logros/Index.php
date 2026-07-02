<?php

namespace App\Livewire\Motivacion\Logros;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Logro;
use Illuminate\Database\Eloquent\Builder;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filtroNivel = '';

    public $sortField = 'fecha_obtencion';
    public $sortDirection = 'desc';

    public $modalEliminar = false;
    public $logroIdAEliminar;
    public $tituloLogroAEliminar = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFiltroNivel()
    {
        $this->resetPage();
    }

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
        $logro = Logro::findOrFail($id);
        $this->logroIdAEliminar = $logro->id;
        $this->tituloLogroAEliminar = $logro->titulo ?? 'Logro sin título específico';
        $this->modalEliminar = true;
    }

    public function eliminarRedirect()
    {
        if ($this->logroIdAEliminar) {
            $logro = Logro::find($this->logroIdAEliminar);
            if ($logro) {
                $logro->delete();
            }
        }

        $this->modalEliminar = false;
        $this->reset(['logroIdAEliminar', 'tituloLogroAEliminar']);
        
        $this->dispatch('notificacion', [
            'tipo' => 'success',
            'mensaje' => 'El logro ha sido eliminado de los registros.'
        ]);
    }

    public function generarReporte()
    {
        $this->dispatch('notificacion', [
            'tipo' => 'info',
            'mensaje' => 'Generando el reporte general de logros...'
        ]);
    }

    public function render()
    {
        $query = Logro::query()
            ->with(['atleta.persona.nacionalidad', 'posicion', 'nivel', 'actividad']);

        if (!empty($this->search)) {
            $query->where(function (Builder $q) {
                $q->where('titulo', 'ilike', '%' . $this->search . '%')
                  ->orWhereHas('actividad', function (Builder $qa) {
                      $qa->where('titulo', 'ilike', '%' . $this->search . '%');
                  })
                  ->orWhereHas('atleta.persona', function (Builder $qp) {
                      $qp->where('nombre', 'ilike', '%' . $this->search . '%')
                         ->orWhere('apellido', 'ilike', '%' . $this->search . '%')
                         ->orWhere('cedula', 'ilike', '%' . $this->search . '%');
                  });
            });
        }

        if (!empty($this->filtroNivel)) {
            $query->whereHas('nivel', function (Builder $q) {
                $q->where('nombre', 'ilike', '%' . $this->filtroNivel . '%');
            });
        }

        if ($this->sortField === 'atleta') {
            $query->join('atletas', 'logros.atleta_id', '=', 'atletas.id')
                  ->join('personas', 'atletas.persona_id', '=', 'personas.id')
                  ->orderBy('personas.nombre', $this->sortDirection)
                  ->select('logros.*');
        } else {
            $query->orderBy($this->sortField, $this->sortDirection);
        }

        $logros = $query->paginate(10)->onEachSide(-2);

        return view('livewire.motivacion.logros.index', [
            'logros' => $logros
        ])->layout('layouts.app');
    }
}