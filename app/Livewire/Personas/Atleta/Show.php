<?php

namespace App\Livewire\Personas\Atleta;

use App\Models\User;
use Livewire\Component;

class Show extends Component
{
    public $atleta;

    public function mount($id)
    {
        $this->atleta = User::with(['persona.prefijo', 'persona.atleta', 'rol'])
            ->whereHas('rol', function ($query) {
                $query->where('sigla_rol', 'atl');
            })
            ->findOrFail($id);
    }
    
    public function render()
    {
        return view('livewire.personas.atleta.show')->layout('layouts.app');
    }
}
