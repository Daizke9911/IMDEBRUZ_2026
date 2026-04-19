<?php

namespace App\Livewire\Actividades\Instalaciones;

use App\Models\Instalaciones;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    // Buscador y Paginación
    public $search = '';

    // Estado de la Interfaz
    public $modo = 'crear'; // Puede ser: 'crear', 'editar', 'ver'
    public $modalEliminar = false;

    // Datos del Formulario
    public $instalacion_id;
    public $nombre_instalacion;
    public $ubicacion;
    public $descripcion;
    public $instalacionAEliminar;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function rules()
    {
        return [
            'nombre_instalacion' => 'required|string|max:255',
            'ubicacion' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ];
    }

    // --- ACCIONES DE CREAR ---
    public function guardar()
    {
        $this->validate();

        Instalaciones::create([
            'nombre_instalacion' => $this->nombre_instalacion,
            'ubicacion' => $this->ubicacion,
            'descripcion' => $this->descripcion,
        ]);

        $this->cancelar(); 
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Instalación creada correctamente.');
    }

    // --- ACCIONES DE EDITAR ---
    public function editar($id)
    {
        $this->resetValidation();
        $instalacion = Instalaciones::findOrFail($id);
        $this->instalacion_id = $instalacion->id;
        $this->nombre_instalacion = $instalacion->nombre_instalacion;
        $this->ubicacion = $instalacion->ubicacion;
        $this->descripcion = $instalacion->descripcion;
        
        $this->modo = 'editar';
    }

    public function actualizar()
    {
        $this->validate();

        $instalacion = Instalaciones::findOrFail($this->instalacion_id);
        $instalacion->update([
            'nombre_instalacion' => $this->nombre_instalacion,
            'ubicacion' => $this->ubicacion,
            'descripcion' => $this->descripcion,
        ]);

        $this->cancelar();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Instalación actualizada correctamente.');
    }

    // --- ACCIONES DE VER ---
    public function ver($id)
    {
        $this->resetValidation();
        $instalacion = Instalaciones::findOrFail($id);
        $this->nombre_instalacion = $instalacion->nombre_instalacion;
        $this->ubicacion = $instalacion->ubicacion;
        $this->descripcion = $instalacion->descripcion;
        
        $this->modo = 'ver';
    }

    // --- UTILIDADES ---
    public function cancelar()
    {
        $this->reset(['instalacion_id', 'nombre_instalacion', 'ubicacion', 'descripcion']);
        $this->resetValidation();
        $this->modo = 'crear';
    }

    // --- ACCIONES DE ELIMINAR ---
    public function confirmarEliminacion($id)
    {
        $this->instalacionAEliminar = $id;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        Instalaciones::findOrFail($this->instalacionAEliminar)->delete();
        
        $this->modalEliminar = false;
        $this->instalacionAEliminar = null;
        $this->cancelar(); 
        
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Instalación eliminada correctamente.');
    }

    public function render()
    {
        $instalaciones = Instalaciones::when($this->search, function ($query) {
            $query->where('nombre_instalacion', 'like', '%' . $this->search . '%')
                ->orWhere('ubicacion', 'like', '%' . $this->search . '%')
                ->orWhere('descripcion', 'like', '%' . $this->search . '%');
        })->orderBy('id', 'desc')->paginate(10);

        return view('livewire.actividades.instalaciones.index', compact('instalaciones'))
            ->layout('layouts.app');
    }
}
