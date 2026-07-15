<?php

namespace App\Livewire\PlanFisico;

use Livewire\Component;

class Estadisticas extends Component
{
    public function render()
    {
        return view('livewire.plan-fisico.estadisticas')->layout('layouts.app');
    }
}
