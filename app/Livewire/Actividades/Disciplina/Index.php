<?php

namespace App\Livewire\Actividades\Disciplina;

use App\Services\Registros\DisciplinaServices;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';
    public $modo = 'crear';
    public $modalEliminar = false;

    public $disciplina_id;
    public $nombre_disciplina;
    public $descripcion;
    public $disciplinaAEliminar;

    protected $disciplinaService;

    public function boot(DisciplinaServices $disciplinaService)
    {
        $this->disciplinaService = $disciplinaService;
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

    public function guardar()
    {
        $this->validate();
        $this->disciplinaService->crearDisciplina([
            'nombre_disciplina' => $this->nombre_disciplina,
            'descripcion' => $this->descripcion,
        ]);
        $this->cancelar();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Disciplina creada correctamente.');
    }

    public function editar($id)
    {
        $this->resetValidation();
        $disciplina = $this->disciplinaService->obtenerDisciplina($id);
        $this->disciplina_id = $disciplina->id;
        $this->nombre_disciplina = $disciplina->nombre_disciplina;
        $this->descripcion = $disciplina->descripcion;
        $this->modo = 'editar';
    }

    public function actualizar()
    {
        $this->validate();
        $this->disciplinaService->actualizarDisciplina($this->disciplina_id, [
            'nombre_disciplina' => $this->nombre_disciplina,
            'descripcion' => $this->descripcion,
        ]);
        $this->cancelar();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Disciplina actualizada correctamente.');
    }

    public function ver($id)
    {
        $this->resetValidation();
        $disciplina = $this->disciplinaService->obtenerDisciplina($id);
        $this->nombre_disciplina = $disciplina->nombre_disciplina;
        $this->descripcion = $disciplina->descripcion;
        $this->modo = 'ver';
    }

    public function cancelar()
    {
        $this->reset(['disciplina_id', 'nombre_disciplina', 'descripcion']);
        $this->resetValidation();
        $this->modo = 'crear';
    }

    public function confirmarEliminacion($id)
    {
        $this->disciplinaAEliminar = $id;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        $this->disciplinaService->eliminarDisciplina($this->disciplinaAEliminar);
        $this->modalEliminar = false;
        $this->disciplinaAEliminar = null;
        $this->cancelar();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Disciplina eliminada correctamente.');
    }

    public function render()
    {
        $filtros = [
            'search' => $this->search,
            'sortField' => $this->sortField,
            'sortDirection' => $this->sortDirection,
            'perPage' => 10,
        ];
        $disciplinas = $this->disciplinaService->listarDisciplinas($filtros);
        return view('livewire.actividades.disciplina.index', compact('disciplinas'))->layout('layouts.app');
    }
}