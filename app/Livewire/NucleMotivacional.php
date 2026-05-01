<?php

namespace App\Livewire;

use App\Models\ReporteAnimo;
use Livewire\Component;

class NucleMotivacional extends Component
{
    public function render()
    {
        $reportes = ReporteAnimo::paginate(10);
        return view('livewire.nucleo-motivacional', compact('reportes'))->layout('layouts.app');
    }
}
