<?php

namespace App\Livewire\Personas\Trabajador;

use Livewire\Component;

class Estadisticas extends Component
{
    public function render()
    {
        return view('livewire.personas.trabajador.estadisticas')->layout('layouts.app');
    }
}
