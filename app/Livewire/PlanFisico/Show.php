<?php

namespace App\Livewire\PlanFisico;

use App\Models\PlanFisico;
use Livewire\Component;

class Show extends Component
{
    public int $planId;

    public function mount(int $id): void
    {
        $this->planId = $id;
    }

    public function render()
    {
        $plan = PlanFisico::with(['atleta.persona', 'entrenador.persona'])
            ->findOrFail($this->planId);

        return view('livewire.plan-fisico.show', compact('plan'))
            ->layout('layouts.app');
    }
}
