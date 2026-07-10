<?php

namespace App\Livewire\NucleoNutricional;

use Livewire\Component;

class Estadisticas extends Component
{
    public function render()
    {
        return view('livewire.nucleo-nutricional.estadisticas')->layout('layouts.app');
    }
}
