<?php

namespace App\Livewire\Personas\Entrenador;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Disciplina;
use App\Models\Entrenador;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\Persona;
use App\Models\Prefijo;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class Edit extends Component
{
    use WithFileUploads;

    public $abierto = false;
    public $currentStep = 1;
    public $totalSteps = 2;

    public $userId;
    public $personaId;

    // --- PASO 1: Campos Personales ---
    public $nacionalidad_id, $cedula, $nombre, $apellido, $correo;
    public $fecha_nacimiento, $genero_id, $prefijo_id, $telefono;
    public $direccion, $foto_perfil, $foto_perfil_nueva;
    
    // --- PASO 2: Campos Profesionales (Entrenador) ---
    public $disciplina_id;
    public $experiencia_anios;
    public $fecha_ingreso_entrenador; // Renombrado para no chocar con la fecha de la persona
    public $certificaciones;

    // --- Colecciones ---
    public $nacionalidad_collection, $genero_collection;
    public $prefijo_collection, $disciplina_collection;

    public function mount()
    {
        $this->collections();
    }

    protected function collections()
    {
        $this->nacionalidad_collection = Nacionalidad::all();
        $this->genero_collection = Genero::all();
        $this->prefijo_collection = Prefijo::all();
        $this->disciplina_collection = Disciplina::all();
    }

    #[On('editar-entrenador')]
    public function cargarDatos($id)
    {
        $this->resetValidation();
        $this->currentStep = 1;
        $this->reset('foto_perfil_nueva');

        $persona = Persona::with(['user', 'entrenador', 'telefono'])->findOrFail($id);
        
        if (!$persona->entrenador) {
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'El registro no pertenece a un entrenador válido.');
            return;
        }

        $this->personaId = $persona->id;
        $this->userId = $persona->user ? $persona->user->id : null; 
        
        // PASO 1: Datos Personales
        $this->nacionalidad_id = $persona->nacionalidad_id;
        $this->cedula = $persona->cedula;
        $this->nombre = $persona->nombre;
        $this->apellido = $persona->apellido;
        $this->correo = $persona->correo;
        $this->fecha_nacimiento = $persona->fecha_nacimiento ? $persona->fecha_nacimiento->format('Y-m-d') : null;
        $this->genero_id = $persona->genero_id;
        $this->direccion = $persona->direccion;
        $this->foto_perfil = $persona->foto_perfil;

        // Extracción segura del Teléfono Normalizado
        $relacionTelefono = $persona->telefono;
        $telefonoPrincipal = $relacionTelefono instanceof \Illuminate\Support\Collection 
            ? $relacionTelefono->first() 
            : $relacionTelefono;

        if ($telefonoPrincipal) {
            $this->prefijo_id = $telefonoPrincipal->prefijo_id;
            $this->telefono = $telefonoPrincipal->numero;
        } else {
            $this->prefijo_id = '';
            $this->telefono = '';
        }

        // PASO 2: Datos del Entrenador
        $this->disciplina_id = $persona->entrenador->disciplina_id;
        $this->experiencia_anios = $persona->entrenador->experiencia_anios;
        $this->fecha_ingreso_entrenador = $persona->entrenador->fecha_ingreso ? $persona->entrenador->fecha_ingreso->format('Y-m-d') : null;
        $this->certificaciones = $persona->entrenador->certificaciones;

        $this->collections();
        $this->abierto = true;
    }

    // --- NAVEGACIÓN ---
    public function nextStep()
    {
        $this->validateStep();
        if ($this->currentStep < $this->totalSteps) $this->currentStep++;
    }

    public function previousStep()
    {
        $this->resetErrorBag();
        if ($this->currentStep > 1) $this->currentStep--;
    }

    public function validateStep()
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'nacionalidad_id' => 'required|exists:nacionalidads,id',
                'cedula' => ['required', 'numeric', 'digits_between:7,11', Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()],
                'nombre' => 'required|string|max:100',
                'apellido' => 'required|string|max:100',
                'correo' => ['nullable', 'email', Rule::unique('personas', 'correo')->ignore($this->personaId)->withoutTrashed()],
                'fecha_nacimiento' => 'nullable|date|before:today',
                'genero_id' => 'nullable|exists:generos,id',
                'prefijo_id' => 'nullable|exists:prefijos,id',
                'telefono' => 'nullable|numeric|digits_between:6,8',
                'direccion' => 'nullable|string|max:150',
                'foto_perfil_nueva' => 'nullable|image|max:2048',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'disciplina_id' => 'required|exists:disciplinas,id',
                'experiencia_anios' => 'nullable|numeric|min:0|max:100',
                'fecha_ingreso_entrenador' => 'nullable|date|before_or_equal:today',
                'certificaciones' => 'nullable|string',
            ]);
        }
    }

    public function actualizar()
    {
        $this->validateStep();

        $persona = Persona::with(['user', 'entrenador'])->findOrFail($this->personaId);
        $cedulaCambiada = $persona->cedula !== $this->cedula;

        DB::transaction(function () use ($persona, $cedulaCambiada) {
            
            if ($this->foto_perfil_nueva) {
                if ($persona->foto_perfil) Storage::disk('public')->delete($persona->foto_perfil);
                $persona->foto_perfil = $this->foto_perfil_nueva->store('perfiles/entrenadores', 'public');
            }

            $persona->update([
                'nacionalidad_id' => $this->nacionalidad_id,
                'cedula' => $this->cedula,
                'nombre' => $this->nombre,
                'apellido' => $this->apellido,
                'correo' => $this->correo,
                'fecha_nacimiento' => $this->fecha_nacimiento,
                'genero_id' => $this->genero_id,
                'direccion' => $this->direccion,
            ]);

            if (!empty($this->telefono) && !empty($this->prefijo_id)) {
                $persona->telefono()->updateOrCreate(
                    ['persona_id' => $persona->id], 
                    ['prefijo_id' => $this->prefijo_id, 'numero' => $this->telefono]
                );
            } elseif (empty($this->telefono) && empty($this->prefijo_id)) {
                $persona->telefono()->delete();
            }

            $persona->entrenador->update([
                'disciplina_id' => $this->disciplina_id,
                'experiencia_anios' => $this->experiencia_anios,
                'fecha_ingreso' => $this->fecha_ingreso_entrenador,
                'certificaciones' => $this->certificaciones,
            ]);

            if ($cedulaCambiada && $persona->user && $persona->user->cambiar_contrasena) {
                $persona->user->update(['password' => Hash::make($this->cedula)]);
            }

        });

        $this->abierto = false;
        $this->dispatch('entrenador-actualizado');
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Expediente del entrenador actualizado correctamente.');
    }

    public function render()
    {
        return view('livewire.personas.entrenador.edit')->layout('layouts.app');
    }
}