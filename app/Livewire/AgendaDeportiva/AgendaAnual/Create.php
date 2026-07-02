<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use App\Notifications\SystemAlert;
use App\Services\AgendaDeportiva\AgendaAnualService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    #[Validate('required|integer|unique:agendas_anuales,anio', message: 'Este año ya tiene una agenda registrada.')]
    public $anio;

    public $open = false; 

    public function mount()
    {
        $this->anio = date('Y');
    }

    public function save(AgendaAnualService $servicio)
    {
        $this->validate();
        
        $servicio->crearAgenda($this->anio);

        $user = Auth::user();
        $actorName = $user?->persona?->nombre ?? ($user?->name ?? 'Usuario');

        NotificationService::notifyAdmins(
            title: 'Nueva Agenda Anual',
            detailedMessage: "{$actorName} creó la agenda anual para el año {$this->anio}.",
        );

        $user->notify(new SystemAlert(
            '¡Agenda Creada!',
            "Se creó la agenda anual para el año {$this->anio}."
        ));

        $this->open = false;

        $this->dispatch('agenda-creada');
        
        $this->reset('anio');
        $this->anio = date('Y');
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.agenda-anual.create');
    }
}