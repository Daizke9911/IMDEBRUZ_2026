<?php

namespace App\Livewire\Actividades\Disciplina;

use App\Models\Disciplina;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class Index extends Component
{
    use WithPagination;

    // Buscador y Paginación
    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';

    // Estado de la Interfaz (El cerebro de la pantalla dividida)
    public $modo = 'crear'; // Puede ser: 'crear', 'editar', 'ver'
    public $modalEliminar = false;

    // Datos del Formulario
    public $disciplina_id;
    public $nombre_disciplina;
    public $descripcion;
    public $disciplinaAEliminar;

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
            // Si es un campo nuevo, ordenamos ascendente por defecto
            $this->sortDirection = 'asc';
            $this->sortField = $field;
        }
    }

    // Reglas dinámicas (Ignoran el ID al editar)
    public function rules()
    {
        return [
            'nombre_disciplina' => [
                'required',
                'string',
                'max:255',
                Rule::unique('disciplinas', 'nombre_disciplina')->ignore($this->disciplina_id)
            ],
            'descripcion' => 'nullable|string',
        ];
    }

    // --- ACCIONES DE CREAR ---
    public function guardar()
    {
        $this->validate();

        Disciplina::create([
            'nombre_disciplina' => Str::lower($this->nombre_disciplina),
            'descripcion' => $this->descripcion,
        ]);

        $this->cancelar();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Disciplina creada correctamente.');
    }

    // --- ACCIONES DE EDITAR ---
    public function editar($id)
    {
        $this->resetValidation();
        $disciplina = Disciplina::findOrFail($id);
        $this->disciplina_id = $disciplina->id;
        $this->nombre_disciplina = $disciplina->nombre_disciplina;
        $this->descripcion = $disciplina->descripcion;
        
        $this->modo = 'editar'; // Cambia el panel izquierdo
    }

    public function actualizar()
    {
        $this->validate();

        $disciplina = Disciplina::findOrFail($this->disciplina_id);
        $disciplina->update([
            'nombre_disciplina' => Str::lower($this->nombre_disciplina),
            'descripcion' => $this->descripcion,
        ]);

        $this->cancelar();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Disciplina actualizada correctamente.');
    }

    // --- ACCIONES DE VER ---
    public function ver($id)
    {
        $this->resetValidation();
        $disciplina = Disciplina::findOrFail($id);
        $this->nombre_disciplina = $disciplina->nombre_disciplina;
        $this->descripcion = $disciplina->descripcion;
        
        $this->modo = 'ver'; // Cambia el panel izquierdo a solo lectura
    }

    // --- UTILIDADES ---
    public function cancelar()
    {
        // Limpia el formulario y vuelve al estado original
        $this->reset(['disciplina_id', 'nombre_disciplina', 'descripcion']);
        $this->resetValidation();
        $this->modo = 'crear';
    }

    // --- ACCIONES DE ELIMINAR ---
    public function confirmarEliminacion($id)
    {
        $this->disciplinaAEliminar = $id;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        Disciplina::findOrFail($this->disciplinaAEliminar)->delete();
        
        $this->modalEliminar = false;
        $this->disciplinaAEliminar = null;
        $this->cancelar(); // Por si estaba viendo/editando la disciplina borrada
        
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Disciplina eliminada correctamente.');
    }

    public function render()
    {
        $disciplinas = Disciplina::when($this->search, function ($query) {
            $query->where('nombre_disciplina', 'like', '%' . $this->search . '%')
                ->orWhere('descripcion', 'like', '%' . $this->search . '%');
        })->orderBy($this->sortField, $this->sortDirection)->paginate(10)->onEachSide(-2);

        return view('livewire.actividades.disciplina.index', compact('disciplinas'))
            ->layout('layouts.app');
    }
}