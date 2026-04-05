<?php

namespace App\Livewire\Personas\Entrenador;

use App\Models\User;
use Livewire\Component;

class Show extends Component
{
    public $entrenador;

    public function mount($id)
    {
        $this->entrenador = User::with(['persona.prefijo', 'persona.entrenador', 'rol'])
            ->whereHas('rol', function ($query) {
                $query->where('nombre_rol', 'entrenador');
            })
            ->findOrFail($id);
    }
    
    public function render()
    {
        return view('livewire.personas.entrenador.show')->layout('layouts.app');
    }
}
