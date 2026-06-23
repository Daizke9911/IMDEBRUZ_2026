<?php

namespace App\Livewire\Personas\Atleta;

use Livewire\Component;

class Estadisticas extends Component
{
    public function render()
    {
        return view('livewire.personas.atleta.estadisticas')->layout('layouts.app');
    }
}
