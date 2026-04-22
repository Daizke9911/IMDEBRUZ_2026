<?php

namespace App\Livewire\Personas\Trabajador;

use App\Models\Persona;
use Livewire\Component;
use Livewire\Attributes\On;

class Show extends Component
{
    public $trabajadorId;

    public function mount($id)
    {
        $this->trabajadorId = $id;
    }

    #[On('trabajador-actualizado')]
    public function render()
    {
        $trabajador = Persona::with([
                'prefijo', 
                'nacionalidad', 
                'genero',
                'trabajador',
                'user' => function ($query) {
                    $query->withTrashed();
                }
            ])
            ->whereHas('trabajador') 
            ->findOrFail($this->trabajadorId);

        $trabajador->sin_cuenta = $trabajador->user === null;
        $trabajador->cuenta_suspendida = $trabajador->user && $trabajador->user->trashed();
        $trabajador->primer_inicio = $trabajador->user && $trabajador->user->cambiar_contrasena;

        return view('livewire.personas.trabajador.show', [
            'trabajador' => $trabajador
        ])->layout('layouts.app');
    }
}
