<?php

namespace App\Livewire\Motivacion\NucleoMotivacional;

use Livewire\Component;
use App\Models\ReporteAnimo;
use Livewire\WithPagination;

class NucleoMotivacional extends Component
{
    use WithPagination;

    public $search = '';

    // Este método es opcional pero ayuda a que Laravel sepa qué hacer al cargar la ruta
    public function __invoke()
    {
        return $this->render();
    }

    public function render()
    {
        $reportes = ReporteAnimo::where('nombre_atleta', 'ilike', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Verifica que 'layouts.app' sea el nombre de tu archivo en resources/views/layouts/app.blade.php
        return view('livewire.motivacion.nucleo-motivacional.nucleo-motivacional', [
            'reportes' => $reportes
        ])->layout('layouts.app'); 
    }
}
