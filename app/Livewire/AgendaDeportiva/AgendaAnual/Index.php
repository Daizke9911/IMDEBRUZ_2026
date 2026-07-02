<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use App\Notifications\SystemAlert;
use App\Services\AgendaDeportiva\AgendaAnualService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $agendaSeleccionadaId = null;

    public $modalEliminarAgenda = false;
    public $agendaAEliminarId = null;

    public $modalEliminarActividad = false;
    public $actividadAEliminarId = null;

    public $modalPublicarAgenda = false;
    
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

    public function editarAgenda($id, AgendaAnualService $servicio)
    {
        $agenda = $servicio->findAgenda($id);

        if ($agenda && $agenda->estatus === 'Publicada') {
            return; 
        }

        $this->dispatch('abrir-modal-editar-agenda', agendaId: $id);
    }

    public function confirmarEliminacionAgenda($id, AgendaAnualService $servicio)
    {
        $agenda = $servicio->findAgenda($id);
        
        if ($agenda && $agenda->estatus === 'Publicada') {
            return;
        }

        $this->agendaAEliminarId = $id;
        $this->modalEliminarAgenda = true;
    }

    public function eliminarAgendaConfirmada(AgendaAnualService $servicio)
    {
        if ($this->agendaAEliminarId) {
            
            $exito = $servicio->eliminarAgenda($this->agendaAEliminarId);

            if ($exito && $this->agendaSeleccionadaId == $this->agendaAEliminarId) {
                $this->cerrarVisualizacion();
            }
        }
        
        $this->modalEliminarAgenda = false;
        $this->agendaAEliminarId = null;
    }

    public function confirmarEliminacionActividad($id)
    {
        $this->actividadAEliminarId = $id;
        $this->modalEliminarActividad = true;
    }

    public function eliminarActividadConfirmada(AgendaAnualService $servicio)
    {
        if ($this->actividadAEliminarId) {
            $servicio->eliminarActividad($this->actividadAEliminarId);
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
        
        return app(AgendaAnualService::class)->getAgendaConActividades($this->agendaSeleccionadaId);
    }

    public function confirmarPublicacionAgenda()
    {
        $this->modalPublicarAgenda = true;
    }

    public function publicarAgendaConfirmada(AgendaAnualService $servicio)
    {
        if ($this->agendaSeleccionadaId) {
            $servicio->cambiarEstatus($this->agendaSeleccionadaId, 'Publicada');

            $user = Auth::user();
            $actorName = $user?->persona?->nombre ?? ($user?->name ?? 'Usuario');

            NotificationService::notifyAdmins(
                title: 'Agenda Publicada',
                detailedMessage: "{$actorName} publicó una agenda anual en la agenda deportiva.",
            );

            $user->notify(new SystemAlert(
                '¡Agenda Publicada!',
                'La agenda anual fue publicada correctamente.'
            ));

            $this->cerrarVisualizacion();
            $this->dispatch('agenda-publicada');
        }
        
        $this->modalPublicarAgenda = false;
    }

    public function confirmarReformulacion($id)
    {
        $this->agendaAReformularId = $id;
        $this->modalReformularAgenda = true;
    }

    public function reformularAgendaConfirmada(AgendaAnualService $servicio)
    {
        if ($this->agendaAReformularId) {
            $servicio->cambiarEstatus($this->agendaAReformularId, 'Reformulación');

            $user = Auth::user();
            $actorName = $user?->persona?->nombre ?? ($user?->name ?? 'Usuario');

            NotificationService::notifyAdmins(
                title: 'Agenda Reformulada',
                detailedMessage: "{$actorName} marcó una agenda anual para reformulación.",
            );

            $user->notify(new SystemAlert(
                '¡Agenda Reformulada!',
                'La agenda anual fue enviada a reformulación.'
            ));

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
    public function render(AgendaAnualService $servicio)
    {
        $data = $servicio->getIndexAgendas(9); 

        return view('livewire.agenda-deportiva.agenda-anual.index', [
            'agendasEnFormulacion' => $data['en_formulacion'],
            'agendasFormuladas'    => $data['formuladas'],
        ])->layout('layouts.app');
    }
}