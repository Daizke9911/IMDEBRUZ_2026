<?php

namespace App\Livewire\Motivacion\Logros;

use App\Models\Logro;
use Livewire\Component;
use Livewire\Attributes\Computed;

class Estadisticas extends Component
{
    public function render()
    {
        return view('livewire.motivacion.logros.estadisticas')->layout('layouts.app');
    }
}
