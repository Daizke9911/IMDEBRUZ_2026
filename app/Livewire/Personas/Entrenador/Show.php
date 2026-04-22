<?php

namespace App\Livewire\Personas\Entrenador;

use App\Models\Persona;
use Livewire\Component;
use Livewire\Attributes\On;

class Show extends Component
{
    public $entrenadorId;

    public function mount($id)
    {
        $this->entrenadorId = $id;
    }

    #[On('entrenador-actualizado')]
    public function render()
    {
        $entrenador = Persona::with([
                'prefijo', 
                'nacionalidad', 
                'genero',
                'entrenador.disciplina',
                'user' => function ($query) {
                    $query->withTrashed();
                }
            ])
            ->whereHas('entrenador') 
            ->findOrFail($this->entrenadorId);

        $camposRequeridos = ['experiencia_anios', 'fecha_ingreso', 'certificaciones'];
        $completo = true;

        if ($entrenador->entrenador) {
            foreach ($camposRequeridos as $campo) {
                if (empty($entrenador->entrenador->{$campo})) {
                    $completo = false;
                    break;
                }
            }
        } else {
            $completo = false;
        }

        $entrenador->perfil_completo = $completo;
        $entrenador->sin_cuenta = $entrenador->user === null;
        $entrenador->cuenta_suspendida = $entrenador->user && $entrenador->user->trashed();
        $entrenador->primer_inicio = $entrenador->user && $entrenador->user->cambiar_contrasena;

        return view('livewire.personas.entrenador.show', [
            'entrenador' => $entrenador
        ])->layout('layouts.app');
    }
}