<?php

namespace App\Livewire\Components\Modals;

use App\Models\Parroquia;
use App\Models\Comunidad;
use Livewire\Component;
use Livewire\Attributes\On;

class CreateComunidades extends Component
{
    public $abierto = false;
    
    public $mostrarFormParroquia = false;
    public $parroquias_collection = [];
    
    // Formulario de Parroquia
    public $nueva_parroquia_nombre = '';
    public $nueva_parroquia_descripcion = '';
    
    // Formulario de Comunidad
    public $nueva_parroquia_id = '';
    public $nueva_comunidad_nombre = '';
    public $nueva_comunidad_descripcion = '';

    #[On('abrir-modal-comunidad')]
    public function abrir()
    {
        $this->parroquias_collection = Parroquia::orderBy('parroquia', 'asc')->get();
        $this->reset([
            'nueva_parroquia_nombre', 'nueva_parroquia_descripcion', 
            'nueva_parroquia_id', 'nueva_comunidad_nombre', 'nueva_comunidad_descripcion', 
            'mostrarFormParroquia'
        ]);
        $this->resetErrorBag();
        $this->abierto = true;
    }

    public function guardarParroquia()
    {
        $this->validate([
            'nueva_parroquia_nombre' => 'required|string|max:100|unique:parroquias,parroquia',
            'nueva_parroquia_descripcion' => 'nullable|string|max:255',
        ]);

        $parroquia = Parroquia::create([
            'parroquia' => $this->nueva_parroquia_nombre,
            'descripcion' => $this->nueva_parroquia_descripcion
        ]);

        $this->parroquias_collection = Parroquia::orderBy('parroquia', 'asc')->get();
        $this->nueva_parroquia_id = $parroquia->id;
        $this->mostrarFormParroquia = false;
        
        $this->reset(['nueva_parroquia_nombre', 'nueva_parroquia_descripcion']);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Parroquia creada y seleccionada.');
    }

    public function guardarComunidad()
    {
        $this->validate([
            'nueva_parroquia_id' => 'required|exists:parroquias,id',
            'nueva_comunidad_nombre' => 'required|string|max:100|unique:comunidads,comunidad',
            'nueva_comunidad_descripcion' => 'nullable|string|max:255',
        ]);

        $comunidad = Comunidad::create([
            'parroquia_id' => $this->nueva_parroquia_id,
            'comunidad' => $this->nueva_comunidad_nombre,
            'descripcion' => $this->nueva_comunidad_descripcion
        ]);

        $this->abierto = false;

        $this->dispatch('comunidad-creada', id: $comunidad->id);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Comunidad registrada y autoseleccionada exitosamente.');
    }

    public function render()
    {
        return view('livewire.components.modals.create-comunidades');
    }
}
