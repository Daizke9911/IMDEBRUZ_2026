<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Services\AgendaDeportiva\AgendaAnualService;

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