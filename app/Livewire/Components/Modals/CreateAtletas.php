<?php

namespace App\Livewire\Components\Modals;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use App\Models\Persona;
use App\Models\Atleta;
use App\Models\Nacionalidad;
use App\Models\Disciplina;

class CreateAtletas extends Component
{
    public $abierto = false;

    public $nacionalidad_id = '';
    public $cedula = '';
    public $nombre = '';
    public $apellido = '';
    
    public $disciplinas_atleta = [];
    public $disciplina_seleccionada = '';

    public $persona_encontrada = false;
    public $persona_id = null;

    #[On('abrir-modal-atleta')]
    public function abrir()
    {
        $this->resetForm();
        $this->abierto = true;
    }

    public function resetForm()
    {
        $this->reset([
            'nacionalidad_id', 'cedula', 'nombre', 'apellido', 
            'disciplinas_atleta', 'disciplina_seleccionada', 
            'persona_encontrada', 'persona_id'
        ]);
    }

    #[Computed]
    public function nacionalidad_collection()
    {
        return Nacionalidad::all();
    }
    
    #[Computed]
    public function disciplina_collection()
    {
        return Disciplina::all();
    }

    #[Computed]
    public function disciplinasFiltradas()
    {
        return Disciplina::get();
    }

    #[On('disciplina-creada')]
    public function actualizarDisciplina($id)
    {
        $this->disciplinasFiltradas();

        if (!in_array($id, $this->disciplinas_atleta)) {
            $this->disciplinas_atleta[] = (int) $id;
        }
        
        $this->disciplina_seleccionada = '';
    }

    public function updatedCedula($value)
    {
        $this->persona_encontrada = false;
        $this->persona_id = null;

        if (!empty($value) && !empty($this->nacionalidad_id)) {
            $persona = Persona::where('cedula', $value)
                              ->where('nacionalidad_id', $this->nacionalidad_id)
                              ->first();

            if ($persona) {
                $this->persona_encontrada = true;
                $this->persona_id = $persona->id;
                $this->nombre = $persona->nombre;
                $this->apellido = $persona->apellido;
            }
        }
    }

    public function updatedDisciplinaSeleccionada($value)
    {
        if (!empty($value) && !in_array($value, $this->disciplinas_atleta)) {
            $this->disciplinas_atleta[] = (int) $value;
        }
        
        $this->disciplina_seleccionada = '';
    }

    public function removerDisciplina($id)
    {
        $this->disciplinas_atleta = array_values(array_filter($this->disciplinas_atleta, function($val) use ($id) {
            return $val != $id;
        }));
    }

    public function guardar()
    {
        $this->validate([
            'nombre' => 'required|min:2|max:100',
            'apellido' => 'required|min:2|max:100',
            'cedula' => 'nullable|numeric|digits_between:6,11|required_with:nacionalidad_id',
            'nacionalidad_id' => 'nullable|exists:nacionalidads,id|required_with:cedula',
            'disciplinas_atleta' => 'required|array',
            'disciplinas_atleta.*' => 'exists:disciplinas,id',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'apellido.required' => 'El apellido es obligatorio.',
            'cedula.required_with' => 'Si ingresas la cédula, debes seleccionar la nacionalidad.',
            'nacionalidad_id.required_with' => 'Si seleccionas nacionalidad, debes ingresar la cédula.',
            'disciplinas_atleta.*.exists' => 'Una o más disciplinas seleccionadas no existen.',
        ]);

        if (!$this->persona_encontrada) {
            $persona = Persona::create([
                'nacionalidad_id' => $this->nacionalidad_id ?: null,
                'cedula' => $this->cedula ?: null,
                'nombre' => $this->nombre,
                'apellido' => $this->apellido,
            ]);
            $this->persona_id = $persona->id;
        }

        $atleta = Atleta::firstOrCreate([
            'persona_id' => $this->persona_id
        ]);

        if (!empty($this->disciplinas_atleta)) {
            $atleta->disciplinas()->syncWithoutDetaching($this->disciplinas_atleta);
        }

        $this->abierto = false;
        $this->dispatch('atleta-creado', id: $atleta->id);
        $this->dispatch('notificacion', tipo: 'success', mensaje: 'Atleta registrado rápidamente con éxito.');
    }

    public function render()
    {
        return view('livewire.components.modals.create-atletas');
    }
}