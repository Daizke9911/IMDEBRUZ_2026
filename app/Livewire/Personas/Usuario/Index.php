<?php

namespace App\Livewire\Personas\Usuario;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    
    public function render()
    {
        $administradores = User::with(['persona.prefijo', 'rol'])
            ->whereHas('rol', function ($query) {
                $query->where('nombre_rol', 'admin');
            })
            ->paginate(10);

        return view('livewire.personas.usuario.index', [
            'administradores' => $administradores
        ])->layout('layouts.app');
    }
}
