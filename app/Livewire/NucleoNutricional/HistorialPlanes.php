<?php

namespace App\Livewire\NucleoNutricional;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;
use App\Services\NucleoNutricional\NucleoNutricionalService;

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

        return app(NucleoNutricionalService::class)->getPlanesPasados($this->atleta_id);
    }

    public function render()
    {
        return view('livewire.nucleo-nutricional.historial-planes');
    }
}