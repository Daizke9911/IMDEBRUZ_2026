<?php

namespace App\Livewire\Personas\Usuario;

use App\Models\User;
use Livewire\Component;

class Show extends Component
{
    public $admin;

    public function mount($id)
    {
        $this->admin = User::with(['persona.prefijo', 'rol'])
            ->whereHas('rol', function ($query) {
                $query->where('nombre_rol', 'admin');
            })
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.personas.usuario.show')->layout('layouts.app');
    }
}
