<?php

namespace App\Livewire\Motivacion\Logros;

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\NivelesLogro;
use App\Models\PosicionesLogro;
use Livewire\WithPagination;

class Clasificaciones extends Component
{
    use WithPagination;

    public $modalNivel = false;
    public $modalPosicion = false;
    public $modalEliminar = false;

    public $nivel_id;
    public $nivel_nombre = '';
    public $nivel_color = '#d1d5db';

    public $posicion_id;
    public $posicion_nombre = '';
    public $posicion_peso = 1;

    public $tipoEliminar = '';
    public $idAEliminar;
    public $nombreAEliminar = '';

    #[Computed]
    public function niveles()
    {
        return NivelesLogro::withCount('logros')->get();
    }

    #[Computed]
    public function posiciones()
    {
        return PosicionesLogro::withCount('logros')->orderByDesc('peso_estadistico')->get();
    }

    public function abrirModalNivel($id = null)
    {
        $this->resetErrorBag();
        $this->reset(['nivel_id', 'nivel_nombre', 'nivel_color']);

        if ($id) {
            $nivel = NivelesLogro::find($id);
            if ($nivel) {
                $this->nivel_id = $nivel->id;
                $this->nivel_nombre = $nivel->nombre;
                $this->nivel_color = $nivel->color_hex ?? '#d1d5db';
            }
        }

        $this->modalNivel = true;
    }

    public function guardarNivel()
    {
        $this->validate([
            'nivel_nombre' => 'required|min:3|max:50|unique:niveles_logro,nombre,' . $this->nivel_id,
            'nivel_color' => 'required|string|max:20',
        ]);

        NivelesLogro::updateOrCreate(
            ['id' => $this->nivel_id],
            [
                'nombre' => $this->nivel_nombre,
                'color_hex' => $this->nivel_color
            ]
        );

        $this->modalNivel = false;
        $this->dispatch('notificacion', tipo: 'success', mensaje: 'Nivel guardado correctamente.');
    }

    public function abrirModalPosicion($id = null)
    {
        $this->resetErrorBag();
        $this->reset(['posicion_id', 'posicion_nombre', 'posicion_peso']);

        if ($id) {
            $posicion = PosicionesLogro::find($id);
            if ($posicion) {
                $this->posicion_id = $posicion->id;
                $this->posicion_nombre = $posicion->nombre;
                $this->posicion_peso = $posicion->peso_estadistico;
            }
        }

        $this->modalPosicion = true;
    }

    public function guardarPosicion()
    {
        $this->validate([
            'posicion_nombre' => 'required|min:3|max:50|unique:posiciones_logro,nombre,' . $this->posicion_id,
            'posicion_peso' => 'required|numeric|min:0|max:100',
        ]);

        PosicionesLogro::updateOrCreate(
            ['id' => $this->posicion_id],
            [
                'nombre' => $this->posicion_nombre,
                'peso_estadistico' => $this->posicion_peso
            ]
        );

        $this->modalPosicion = false;
        $this->dispatch('notificacion', tipo: 'success', mensaje: 'Clasificación guardada correctamente.');
    }

    public function confirmarEliminacion($tipo, $id)
    {
        $this->tipoEliminar = $tipo;
        $this->idAEliminar = $id;

        if ($tipo === 'nivel') {
            $modelo = NivelesLogro::withCount('logros')->find($id);
            $this->nombreAEliminar = $modelo->nombre;
        } else {
            $modelo = PosicionesLogro::withCount('logros')->find($id);
            $this->nombreAEliminar = $modelo->nombre;
        }

        if ($modelo && $modelo->logros_count > 0) {
            $this->dispatch('notificacion', [
                'tipo' => 'error', 
                'mensaje' => "No se puede eliminar '{$this->nombreAEliminar}' porque hay {$modelo->logros_count} logro(s) usándolo."
            ]);
            return;
        }

        $this->modalEliminar = true;
    }

    public function ejecutarEliminacion()
    {
        if ($this->tipoEliminar === 'nivel') {
            NivelesLogro::find($this->idAEliminar)?->delete();
        } else {
            PosicionesLogro::find($this->idAEliminar)?->delete();
        }

        $this->modalEliminar = false;
        $this->dispatch('notificacion', tipo: 'success', mensaje: 'El registro fue eliminado del catálogo.');
    }

    public function render()
    {
        return view('livewire.motivacion.logros.clasificaciones')->layout('layouts.app');
    }
}