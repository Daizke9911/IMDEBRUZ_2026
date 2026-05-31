<?php

namespace App\Livewire\Actividades\Ubicacion;

use App\Models\Comunidad;
use App\Models\Parroquia;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;

class IndexComunidad extends Component
{
    use WithPagination;

    public $comunidad_id, $comunidad, $descripcion, $parroquia_id;
    public $parroquias_collection;
    
    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';

    public $modoEdicion = false;
    public $modalEliminar = false;
    public $comunidadAEliminar = null;
    public $nombreComunidadAEliminar = '';

    public function mount()
    {
        $this->parroquias_collection = Parroquia::all();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
            $this->sortField = $field;
        }
    }

    protected function reglas()
    {
        return [
            'comunidad' => [
                'required', 'string', 'max:100',
                Rule::unique('comunidads', 'comunidad')->ignore($this->comunidad_id)
            ],
            'parroquia_id' => 'required|exists:parroquias,id',
            'descripcion' => 'nullable|string|max:255',
        ];
    }

    public function guardar()
    {
        $this->validate($this->reglas());

        if ($this->modoEdicion) {
            $registro = Comunidad::findOrFail($this->comunidad_id);
            $registro->update(['comunidad' => strtoupper($this->comunidad), 'descripcion' => $this->descripcion, 'parroquia_id' => $this->parroquia_id]);
            $mensaje = 'Comunidad actualizada exitosamente.';
        } else {
            Comunidad::create(['comunidad' => strtoupper($this->comunidad), 'descripcion' => $this->descripcion, 'parroquia_id' => $this->parroquia_id]);
            $mensaje = 'Nueva comunidad registrada exitosamente.';
        }

        $this->cancelarEdicion();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensaje);
    }

    public function editar($id)
    {
        $registro = Comunidad::findOrFail($id);
        $this->comunidad_id = $registro->id;
        $this->comunidad = $registro->comunidad;
        $this->parroquia_id = $registro->parroquia_id;
        $this->descripcion = $registro->descripcion;
        $this->modoEdicion = true;
        $this->resetErrorBag();
    }

    public function cancelarEdicion()
    {
        $this->reset(['comunidad_id', 'comunidad', 'descripcion', 'parroquia_id', 'modoEdicion']);
        $this->resetErrorBag();
    }

    public function confirmarEliminacion($id)
    {
        // Protegemos si la comunidad está siendo usada por personas en el sistema.
        $registro = Comunidad::withCount('personas')->findOrFail($id);

        if ($registro->personas_count > 0) {
            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: "No puedes eliminar esta comunidad porque hay {$registro->personas_count} persona(s) viviendo allí.");
            return;
        }

        $this->comunidadAEliminar = $registro->id;
        $this->nombreComunidadAEliminar = $registro->comunidad;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        Comunidad::findOrFail($this->comunidadAEliminar)->delete();
        $this->modalEliminar = false;
        if ($this->comunidad_id === $this->comunidadAEliminar) $this->cancelarEdicion();
        $this->reset(['comunidadAEliminar', 'nombreComunidadAEliminar']);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Comunidad eliminada correctamente.');
    }

    public function render()
    {
        $comunidades = Comunidad::with('parroquia')->withCount('personas')
            ->when($this->search, function ($query) {
                $query->whereRaw('LOWER(comunidad) LIKE ?', ['%' . strtolower($this->search) . '%'])
                      ->orWhereHas('parroquia', function($q){
                          $q->whereRaw('LOWER(parroquia) LIKE ?', ['%' . strtolower($this->search) . '%']);
                      });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(8)->onEachSide(-2);
    
        return view('livewire.actividades.ubicacion.index-comunidad', compact('comunidades'))->layout('layouts.app');
    }
}
