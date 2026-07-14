<?php

namespace App\Livewire\Components\Modals;

use App\Models\Disciplina;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Str;

class CreateDisciplinas extends Component
{
    public $abierto = false;
    public $nombre_disciplina = '';

    #[On('abrir-modal-disciplina')]
    public function abrir()
    {
        $this->reset(['nombre_disciplina']);
        $this->resetErrorBag();
        $this->abierto = true;
    }

    public function guardar()
    {
        $this->nombre_disciplina = ucfirst(strtolower(trim($this->nombre_disciplina)));
        
        $this->validate([
            'nombre_disciplina' => 'required|string|max:100|unique:disciplinas,nombre_disciplina',
        ], [
            'nombre_disciplina.required' => 'El nombre de la disciplina es obligatorio.',
            'nombre_disciplina.unique' => 'Esta disciplina ya se encuentra registrada en el sistema.',
        ]);

        $disciplina = Disciplina::create([
            'nombre_disciplina' => Str::lower($this->nombre_disciplina),
        ]);

        $this->abierto = false;

        $this->dispatch('disciplina-creada', id: $disciplina->id);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Disciplina registrada exitosamente.');
    }
    
    public function render()
    {
        return view('livewire.components.modals.create-disciplinas');
    }
}
