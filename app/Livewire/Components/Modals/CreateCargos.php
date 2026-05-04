<?php

namespace App\Livewire\Components\Modals;

use App\Models\Cargo;
use Livewire\Component;
use Livewire\Attributes\On;

class CreateCargos extends Component
{
    public $abierto = false;
    
    public $nombre_cargo = '';
    public $descripcion = '';

    #[On('abrir-modal-cargo')]
    public function abrir()
    {
        $this->reset(['nombre_cargo', 'descripcion']);
        $this->resetErrorBag();
        $this->abierto = true;
    }

    public function guardar()
    {
        $this->validate([
            'nombre_cargo' => 'required|string|max:100|unique:cargos,nombre_cargo',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $cargo = Cargo::create([
            'nombre_cargo' => $this->nombre_cargo,
            'descripcion' => $this->descripcion
        ]);

        $this->abierto = false;

        // Disparamos un evento global avisando que se creó un cargo, pasando su ID
        $this->dispatch('cargo-creado', id: $cargo->id);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Cargo registrado exitosamente.');
    }

    public function render()
    {
        return view('livewire.components.modals.create-cargos');
    }
}
