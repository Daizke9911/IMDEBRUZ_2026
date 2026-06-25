<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\AgendaAnual;
use App\Models\Actividad;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;

class Index extends Component
{
    use WithPagination;

    public $agendaSeleccionadaId = null;

    public $modalEliminarAgenda = false;
    public $agendaAEliminarId = null;

    public $modalEliminarActividad = false;
    public $actividadAEliminarId = null;

    public $modalPublicarAgenda = false;
    
    // Nuevas variables para reformular
    public $modalReformularAgenda = false;
    public $agendaAReformularId = null;

    public function visualizarAgenda($id)
    {
        $this->agendaSeleccionadaId = $id;
    }

    public function cerrarVisualizacion()
    {
        $this->agendaSeleccionadaId = null;
    }

    public function editarAgenda($id)
    {
        $agenda = AgendaAnual::find($id);

        if ($agenda && $agenda->estatus === 'Publicada') {
            return; 
        }

        $this->dispatch('abrir-modal-editar-agenda', agendaId: $id);
    }

    // --- MÉTODOS PARA ELIMINAR AGENDA ---
    public function confirmarEliminacionAgenda($id)
    {
        $agenda = AgendaAnual::find($id);
        
        if ($agenda && $agenda->estatus === 'Publicada') {
            return;
        }

        $this->agendaAEliminarId = $id;
        $this->modalEliminarAgenda = true;
    }

    public function eliminarAgendaConfirmada()
    {
        $agenda = AgendaAnual::find($id);
        
        if ($agenda && $agenda->estatus === 'Publicada') {
            return;
        }
        
        if ($this->agendaAEliminarId) {
            $agenda = AgendaAnual::find($this->agendaAEliminarId);
            
            if ($agenda) {
                $agenda->actividades()->delete();
                $agenda->delete();
            }

            if ($this->agendaSeleccionadaId == $this->agendaAEliminarId) {
                $this->cerrarVisualizacion();
            }
        }
        
        $this->modalEliminarAgenda = false;
        $this->agendaAEliminarId = null;
    }

    // --- MÉTODOS PARA ELIMINAR ACTIVIDAD ---
    public function confirmarEliminacionActividad($id)
    {
        $this->actividadAEliminarId = $id;
        $this->modalEliminarActividad = true;
    }

    public function eliminarActividadConfirmada()
    {
        if ($this->actividadAEliminarId) {
            $actividad = Actividad::find($this->actividadAEliminarId);
            if ($actividad) {
                $actividad->subActividades()->delete(); 
                $actividad->delete();
            }
            unset($this->agendaSeleccionada);
        }

        $this->modalEliminarActividad = false;
        $this->actividadAEliminarId = null;
    }

    #[Computed]
    public function agendaSeleccionada()
    {
        if (!$this->agendaSeleccionadaId) {
            return null;
        }
        
        return AgendaAnual::with(['actividades' => function ($query) {
            $query->whereNull('actividad_padre_id')
                  ->with('subActividades');
        }])->find($this->agendaSeleccionadaId);
    }

    // --- MÉTODOS PARA PUBLICAR ---
    public function confirmarPublicacionAgenda()
    {
        $this->modalPublicarAgenda = true;
    }

    public function publicarAgendaConfirmada()
    {
        if ($this->agendaSeleccionadaId) {
            $agenda = AgendaAnual::find($this->agendaSeleccionadaId);
            
            if ($agenda) {
                $agenda->update(['estatus' => 'Publicada']);
            }

            $this->cerrarVisualizacion();
            $this->dispatch('agenda-publicada');
        }
        
        $this->modalPublicarAgenda = false;
    }

    // --- MÉTODOS PARA REFORMULAR ---
    public function confirmarReformulacion($id)
    {
        $this->agendaAReformularId = $id;
        $this->modalReformularAgenda = true;
    }

    public function reformularAgendaConfirmada()
    {
        if ($this->agendaAReformularId) {
            $agenda = AgendaAnual::find($this->agendaAReformularId);
            
            if ($agenda) {
                $agenda->update(['estatus' => 'Reformulación']);
            }

            $this->dispatch('agenda-reformulada');
        }
        
        $this->modalReformularAgenda = false;
        $this->agendaAReformularId = null;
    }

    #[On('agenda-creada')]
    #[On('actividad-creada')]
    #[On('agenda-actualizada')]
    #[On('actividad-actualizada')]
    #[On('agenda-publicada')]
    #[On('agenda-reformulada')]
    public function render()
    {
        // Modificamos la consulta para incluir 'Reformulación' junto a 'Borrador'
        $agendasEnFormulacion = AgendaAnual::withCount('actividades')
            ->whereIn('estatus', ['Borrador', 'Reformulación'])
            ->orderBy('anio', 'desc')
            ->paginate(9, ['*'], 'borradorPage'); 

        $agendasFormuladas = AgendaAnual::withCount('actividades')
            ->where('estatus', 'Publicada')
            ->orderBy('anio', 'desc')
            ->paginate(9, ['*'], 'formuladasPage');

        return view('livewire.agenda-deportiva.agenda-anual.index', [
            'agendasEnFormulacion' => $agendasEnFormulacion,
            'agendasFormuladas'    => $agendasFormuladas,
        ])->layout('layouts.app');
    }
}