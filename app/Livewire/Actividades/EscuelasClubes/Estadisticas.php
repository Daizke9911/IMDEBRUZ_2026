<?php

namespace App\Livewire\Actividades\EscuelasClubes;

use Livewire\Component;

class Estadisticas extends Component
{
    public function render()
    {
        return view('livewire.actividades.escuelas-clubes.estadisticas')->layout('layouts.app');
    }
}
