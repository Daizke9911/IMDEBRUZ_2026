<?php

namespace App\Livewire\Actividades\Ubicacion;

use Livewire\Component;
use App\Models\Parroquia;
use Illuminate\Validation\Rule;

class IndexParroquia extends Component
{
    public $parroquia_id, $parroquia, $descripcion;

    public $sortField = 'id';
    public $sortDirection = 'asc';

    public $modoEdicion = false;
    public $modalEliminar = false;
    public $parroquiaAEliminar = null;
    public $nombreParroquiaAEliminar = '';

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
            'parroquia' => [
                'required', 'string', 'max:100',
                Rule::unique('parroquias', 'parroquia')->ignore($this->parroquia_id)
            ],
            'descripcion' => 'nullable|string|max:255',
        ];
    }

    public function guardar()
    {
        $this->validate($this->reglas());

        if ($this->modoEdicion) {
            $registro = Parroquia::findOrFail($this->parroquia_id);
            $registro->update([
                'parroquia' => strtolower($this->parroquia), 
                'descripcion' => $this->descripcion
            ]);
            $mensaje = 'Parroquia actualizada exitosamente.';
        } else {
            Parroquia::create([
                'parroquia' => strtolower($this->parroquia), 
                'descripcion' => $this->descripcion
            ]);
            $mensaje = 'Nueva parroquia registrada exitosamente.';
        }

        $this->cancelarEdicion();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensaje);
    }

    public function editar($id)
    {
        $registro = Parroquia::findOrFail($id);
        $this->parroquia_id = $registro->id;
        $this->parroquia = $registro->parroquia;
        $this->descripcion = $registro->descripcion;
        $this->modoEdicion = true;
        $this->resetErrorBag();
    }

    public function cancelarEdicion()
    {
        $this->reset(['parroquia_id', 'parroquia', 'descripcion', 'modoEdicion']);
        $this->resetErrorBag();
    }

    public function confirmarEliminacion($id)
    {
        $registro = Parroquia::withCount('comunidades')->findOrFail($id);

        if ($registro->comunidades_count > 0) {
            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: "No puedes eliminar esta parroquia porque tiene {$registro->comunidades_count} comunidad(es) asociada(s).");
            return;
        }

        $this->parroquiaAEliminar = $registro->id;
        $this->nombreParroquiaAEliminar = $registro->parroquia;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        Parroquia::findOrFail($this->parroquiaAEliminar)->delete();
        $this->modalEliminar = false;
        if ($this->parroquia_id === $this->parroquiaAEliminar) $this->cancelarEdicion();
        $this->reset(['parroquiaAEliminar', 'nombreParroquiaAEliminar']);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Parroquia eliminada correctamente.');
    }

    public function render()
    {
        // Se entrega la colección completa para paginación y búsqueda en memoria con Alpine
        $parroquias = Parroquia::withCount('comunidades')
            ->orderBy($this->sortField, $this->sortDirection)
            ->get();
    
        return view('livewire.actividades.ubicacion.index-parroquia', compact('parroquias'))
            ->layout('layouts.app');
    }
}