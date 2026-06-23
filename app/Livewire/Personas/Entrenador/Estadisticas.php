<?php

namespace App\Livewire\Personas\Entrenador;

use Livewire\Component;

class Estadisticas extends Component
{
    public function render()
    {
        return view('livewire.personas.entrenador.estadisticas')->layout('layouts.app');
    }
}
