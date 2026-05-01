<?php

namespace App\Livewire\NucleoNutricional;

use App\Models\NucleoNutricional as NutricionModel;
use Livewire\Component;

class Show extends Component
{
    public int $nutricionId;

    public function mount(int $id): void
    {
        $this->nutricionId = $id;
    }

    public function render()
    {
        $registro = NutricionModel::with(['atleta.persona', 'entrenador.persona'])
            ->findOrFail($this->nutricionId);

        return view('livewire.nucleo-nutricional.show', compact('registro'))
            ->layout('layouts.app');
    }
}
