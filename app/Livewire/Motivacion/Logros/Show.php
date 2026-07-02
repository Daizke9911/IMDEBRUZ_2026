<?php

namespace App\Livewire\Motivacion\Logros;

use Livewire\Component;
use App\Models\Logro;

class Show extends Component
{
    public $logro;

    // Recibimos el ID desde la ruta web.php
    public function mount($id)
    {
        // Cargamos todas las relaciones necesarias de un solo golpe
        $this->logro = Logro::with([
            'atleta.persona.nacionalidad',
            'entrenador.persona',
            'actividad.agendaAnual',
            'nivel',
            'posicion'
        ])->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.motivacion.logros.show')->layout('layouts.app');
    }
}