<?php

namespace App\Livewire\Personas\Trabajador;

use App\Models\Persona;
use Livewire\Component;

class Show extends Component
{
    public $admin;

    public function mount($id)
    {
        $this->admin = Persona::with(['prefijo', 'user', 'trabajador'])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.personas.trabajador.show')->layout('layouts.app');
    }
}
