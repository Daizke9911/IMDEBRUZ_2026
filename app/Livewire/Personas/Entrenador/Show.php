<?php

namespace App\Livewire\Personas\Entrenador;

use App\Models\Persona;
use Livewire\Component;

class Show extends Component
{
    public $entrenador;

    public function mount($id)
    {
        $this->entrenador = Persona::with([
                'prefijo', 'nacionalidad',
                'entrenador.disciplina',
                'user.rol'
            ])
            ->whereHas('entrenador') 
            ->findOrFail($id);
    }
    
    public function render()
    {
        return view('livewire.personas.entrenador.show')->layout('layouts.app');
    }
}
