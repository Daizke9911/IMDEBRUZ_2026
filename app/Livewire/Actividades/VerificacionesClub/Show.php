<?php

namespace App\Livewire\Actividades\VerificacionesClub;

use Livewire\Component;
use App\Models\ClubVerificacion;

class Show extends Component
{ 
    public $acta;

    public function mount($id)
    {
        // Cargamos el acta junto con la información del club y del auditor que la registró
        $this->acta = ClubVerificacion::with(['escuelaClub', 'registradoPor.persona'])
            ->findOrFail($id);
    }
    public function render()
    {
        return view('livewire.actividades.verificaciones-club.show')->layout('layouts.app');
    }
}
