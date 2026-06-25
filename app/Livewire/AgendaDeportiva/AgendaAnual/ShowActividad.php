<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use App\Models\Actividad;
use Livewire\Attributes\On;

class ShowActividad extends Component
{
    public $actividad = null;
    public $open = false;

   #[On('abrir-modal-ver-actividad')]
    public function abrirModal($actividadId)
    {
        $this->actividad = Actividad::with(['nomenclatura', 'disciplinas', 'subActividades', 'padre'])->findOrFail($actividadId);
        $this->open = true;
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.agenda-anual.show-actividad');
    }
}