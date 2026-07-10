<?php

namespace App\Livewire\NucleoNutricional;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;
use App\Models\PlanNutricional;

class HistorialPlanes extends Component
{
    public $modalHistorial = false;
    public $atleta_id = null;

    #[On('abrir-historial-planes')]
    public function cargarHistorial($id)
    {
        $this->atleta_id = $id;
        $this->modalHistorial = true;
    }

    #[Computed]
    public function planesPasados()
    {
        if (!$this->atleta_id) return collect();

        $hoy = date('Y-m-d');

        return PlanNutricional::where('atleta_id', $this->atleta_id)
            ->where('fecha_fin', '<', $hoy)
            ->orderBy('fecha_fin', 'desc')
            ->get();
    }

    public function render()
    {
        return view('livewire.nucleo-nutricional.historial-planes');
    }
}