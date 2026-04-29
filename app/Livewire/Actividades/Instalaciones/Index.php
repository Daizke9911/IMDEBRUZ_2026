<?php

namespace App\Livewire\Actividades\Instalaciones;

use App\Models\Instalaciones;
use App\Models\Comunidad;
use App\Models\Parroquia;
use Livewire\Attributes\Computed;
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
    public $comunidad_id;
    public $direccion;
    public $descripcion;
    public $instalacionAEliminar;

    // Visualización ('ver')
    public $comunidad_nombre_ver;

    // Buscador Interno de Comunidad
    public $searchComunidad = '';

    // Variables del Modal de Comunidad Rápida
    public $modalComunidad = false;
    public $mostrarFormParroquia = false;
    public $parroquias_collection = [];
    public $nueva_parroquia_nombre = '';
    public $nueva_parroquia_descripcion = '';
    public $nueva_parroquia_id = '';
    public $nueva_comunidad_nombre = '';
    public $nueva_comunidad_descripcion = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    #[Computed]
    public function comunidades()
    {
        return Comunidad::with('parroquia')->when($this->searchComunidad, function($query) {
            $query->whereRaw('LOWER(comunidad) LIKE ?', ['%' . strtolower($this->searchComunidad) . '%']);
        })->orderBy('comunidad', 'asc')->get();
    }

    public function rules()
    {
        return [
            'nombre_instalacion' => 'required|string|max:255',
            'comunidad_id' => 'required|exists:comunidads,id',
            'direccion' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
        ];
    }

    // --- ACCIONES DE CREAR ---
    public function guardar()
    {
        $this->validate();

        Instalaciones::create([
            'nombre_instalacion' => $this->nombre_instalacion,
            'comunidad_id' => $this->comunidad_id,
            'direccion' => $this->direccion,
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
        $this->comunidad_id = $instalacion->comunidad_id;
        $this->direccion = $instalacion->direccion;
        $this->descripcion = $instalacion->descripcion;
        $this->searchComunidad = '';
        
        $this->modo = 'editar';
    }

    public function actualizar()
    {
        $this->validate();

        $instalacion = Instalaciones::findOrFail($this->instalacion_id);
        $instalacion->update([
            'nombre_instalacion' => $this->nombre_instalacion,
            'comunidad_id' => $this->comunidad_id,
            'direccion' => $this->direccion,
            'descripcion' => $this->descripcion,
        ]);

        $this->cancelar();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Instalación actualizada correctamente.');
    }

    // --- ACCIONES DE VER ---
    public function ver($id)
    {
        $this->resetValidation();
        $instalacion = Instalaciones::with('comunidad.parroquia')->findOrFail($id);
        
        $this->nombre_instalacion = $instalacion->nombre_instalacion;
        $this->comunidad_nombre_ver = $instalacion->comunidad ? $instalacion->comunidad->comunidad . ' (' . ($instalacion->comunidad->parroquia->parroquia ?? 'Sin parroquia') . ')' : 'No asignada';
        $this->direccion = $instalacion->direccion;
        $this->descripcion = $instalacion->descripcion;
        
        $this->modo = 'ver';
    }

    // --- UTILIDADES ---
    public function cancelar()
    {
        $this->reset([
            'instalacion_id', 'nombre_instalacion', 'comunidad_id', 'direccion', 
            'descripcion', 'searchComunidad', 'comunidad_nombre_ver'
        ]);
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

    // --- MODAL DE CREACIÓN RÁPIDA DE COMUNIDAD ---
    public function abrirModalComunidad()
    {
        $this->parroquias_collection = Parroquia::orderBy('parroquia', 'asc')->get();
        $this->reset(['nueva_parroquia_nombre', 'nueva_parroquia_descripcion', 'nueva_parroquia_id', 'nueva_comunidad_nombre', 'nueva_comunidad_descripcion', 'mostrarFormParroquia']);
        $this->resetErrorBag();
        $this->modalComunidad = true;
    }

    public function guardarParroquiaRapida()
    {
        $this->validate([
            'nueva_parroquia_nombre' => 'required|string|max:100|unique:parroquias,parroquia',
            'nueva_parroquia_descripcion' => 'nullable|string|max:255',
        ]);

        $parroquia = Parroquia::create(['parroquia' => $this->nueva_parroquia_nombre, 'descripcion' => $this->nueva_parroquia_descripcion]);

        $this->parroquias_collection = Parroquia::orderBy('parroquia', 'asc')->get();
        $this->nueva_parroquia_id = $parroquia->id;
        $this->mostrarFormParroquia = false;
        $this->reset(['nueva_parroquia_nombre', 'nueva_parroquia_descripcion']);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Parroquia creada y seleccionada.');
    }

    public function guardarComunidadRapida()
    {
        $this->validate([
            'nueva_parroquia_id' => 'required|exists:parroquias,id',
            'nueva_comunidad_nombre' => 'required|string|max:100|unique:comunidads,comunidad',
            'nueva_comunidad_descripcion' => 'nullable|string|max:255',
        ]);

        $comunidad = Comunidad::create(['parroquia_id' => $this->nueva_parroquia_id, 'comunidad' => $this->nueva_comunidad_nombre, 'descripcion' => $this->nueva_comunidad_descripcion]);

        $this->comunidad_id = $comunidad->id;
        $this->searchComunidad = ''; 
        $this->modalComunidad = false;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Comunidad registrada exitosamente.');
    }

    public function render()
    {
        $instalaciones = Instalaciones::with('comunidad')
            ->when($this->search, function ($query) {
                $query->where('nombre_instalacion', 'like', '%' . $this->search . '%')
                    ->orWhere('direccion', 'like', '%' . $this->search . '%')
                    ->orWhereHas('comunidad', function ($q) {
                        $q->whereRaw('LOWER(comunidad) LIKE ?', ['%' . strtolower($this->search) . '%']);
                    });
            })->orderBy('id', 'desc')
            ->paginate(10)->onEachSide(-2);

        return view('livewire.actividades.instalaciones.index', compact('instalaciones'))
            ->layout('layouts.app');
    }
}