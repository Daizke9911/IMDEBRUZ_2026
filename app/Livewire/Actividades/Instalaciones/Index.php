<?php

namespace App\Livewire\Actividades\Instalaciones;

use App\Models\Instalaciones;
use App\Models\Comunidad;
use App\Models\Parroquia;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class Index extends Component
{
    use WithPagination;

    // Buscador y Paginación
    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';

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

    public function sortBy($field)
    {
        // Si hacemos clic en el mismo campo, invertimos la dirección
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            // Si es un campo nuevo, ordenamos de forma ascendente por defecto
            $this->sortDirection = 'asc';
            $this->sortField = $field;
        }
    }

    #[On('comunidad-creada')]
    public function actualizarComunidad($id)
    {
        $this->comunidad_id = $id;
        $this->searchComunidad = ''; 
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

    public function render()
    {
        $instalaciones = Instalaciones::with('comunidad')
            ->when($this->search, function ($query) {
                $query->where('nombre_instalacion', 'like', '%' . $this->search . '%')
                    ->orWhere('direccion', 'like', '%' . $this->search . '%')
                    ->orWhereHas('comunidad', function ($q) {
                        $q->whereRaw('LOWER(comunidad) LIKE ?', ['%' . strtolower($this->search) . '%']);
                    });
            })->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10)->onEachSide(-2);

        return view('livewire.actividades.instalaciones.index', compact('instalaciones'))
            ->layout('layouts.app');
    }
}