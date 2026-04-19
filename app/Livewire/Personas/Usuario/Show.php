<?php

namespace App\Livewire\Personas\Usuario;

use App\Models\Persona;
use Livewire\Component;

class Show extends Component
{
    public $admin;

    public function mount($id)
    {
        $this->admin = Persona::with(['prefijo', 'user', 'administrador'])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.personas.usuario.show')->layout('layouts.app');
    }
}
