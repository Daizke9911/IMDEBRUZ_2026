<?php

namespace App\Livewire\Estadisticas\EstadisticasAdministracion;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.estadisticas.estadisticas-administracion.index')->layout('layouts.app');
    }
}
