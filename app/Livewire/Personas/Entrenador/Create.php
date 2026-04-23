<?php

namespace App\Livewire\Personas\Entrenador;

use App\Models\Entrenador;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\User;
use App\Models\Disciplina;

class Create extends Component
{
    use WithFileUploads;

    public $currentStep = 1;
    public $totalSteps = 2;

    public $nacionalidad_collection, $genero_collection, $prefijo_collection, $disciplina_collection;

    // --- PASO 1: DATOS PERSONALES ---
    public $nacionalidad_id, $cedula, $nombre, $apellido, $correo, $fecha_nacimiento;
    public $genero_id, $prefijo_id, $telefono, $direccion, $foto_perfil;
    public $personaExiste = false, $personaId = null;

    // --- PASO 2: PERFIL PROFESIONAL ---
    public $disciplina_id, $experiencia_anios, $fecha_ingreso_entrenador, $certificaciones;
    public $crearUsuario = false;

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

    public function updatedCedula($value)
    {
        if (empty($value)) {
            $this->resetPersonaData();
            return;
        }

        $persona = Persona::with(['entrenador', 'telefono'])->where('cedula', $value)->first();

        if ($persona) {
            if ($persona->entrenador) {
                $this->resetPersonaData();
                $this->addError('cedula', 'Esta persona ya se encuentra registrada como Entrenador activo en el sistema.');
                return;
            }

            $this->personaExiste = true;
            $this->personaId = $persona->id;

            $this->nacionalidad_id = $persona->nacionalidad_id;
            $this->nombre = $persona->nombre;
            $this->apellido = $persona->apellido;
            $this->correo = $persona->correo;
            $this->fecha_nacimiento = $persona->fecha_nacimiento ? $persona->fecha_nacimiento->format('Y-m-d') : null;
            $this->genero_id = $persona->genero_id;
            $this->direccion = $persona->direccion;

            $relacionTelefono = $persona->telefono;
            $telefonoPrincipal = $relacionTelefono instanceof \Illuminate\Support\Collection ? $relacionTelefono->first() : $relacionTelefono;

            if ($telefonoPrincipal) {
                $this->prefijo_id = $telefonoPrincipal->prefijo_id;
                $this->telefono = $telefonoPrincipal->numero;
            }

            $this->dispatch('mostrar-alerta', tipo: 'info', mensaje: 'Persona encontrada en la base de datos. Datos autocompletados.');
        } else {
            $this->resetPersonaData();
        }
    }

    protected function resetPersonaData()
    {
        $this->personaExiste = false;
        $this->personaId = null;
        $this->reset([
            'nacionalidad_id', 'nombre', 'apellido', 'correo',
            'fecha_nacimiento', 'genero_id', 'direccion',
            'prefijo_id', 'telefono'
        ]);
        $this->resetErrorBag('cedula');
    }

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
                'cedula' => ['required', 'numeric', 'digits_between:6,11', Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()],
                'nombre' => 'required|string|max:100',
                'apellido' => 'required|string|max:100',
                'correo' => ['nullable', 'email', Rule::unique('personas', 'correo')->ignore($this->personaId)->withoutTrashed()],
                'fecha_nacimiento' => 'nullable|date|before:today',
                'genero_id' => 'nullable|exists:generos,id',
                'prefijo_id' => 'nullable|exists:prefijos,id',
                'telefono' => 'nullable|numeric|digits_between:6,8',
                'direccion' => 'nullable|string|max:150',
                'foto_perfil' => 'nullable|image|max:2048',
                'crearUsuario' => 'boolean',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'disciplina_id' => 'nullable|exists:disciplinas,id', // Ahora es opcional
                'experiencia_anios' => 'nullable|numeric|min:0|max:50',
                'fecha_ingreso_entrenador' => 'nullable|date|before_or_equal:today',
                'certificaciones' => 'nullable|string',
            ]);
        }
    }

    public function guardar()
    {
        // Validamos ABSOLUTAMENTE TODO antes de guardar, sin importar en qué paso esté el usuario
        $this->validate([
            'nacionalidad_id' => 'required|exists:nacionalidads,id',
            'cedula' => ['required', 'numeric', 'digits_between:6,11', Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()],
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'correo' => ['nullable', 'email', Rule::unique('personas', 'correo')->ignore($this->personaId)->withoutTrashed()],
            'fecha_nacimiento' => 'nullable|date|before:today',
            'genero_id' => 'nullable|exists:generos,id',
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|numeric|digits_between:6,8',
            'direccion' => 'nullable|string|max:150',
            'foto_perfil' => 'nullable|image|max:2048',
            'disciplina_id' => 'required|exists:disciplinas,id',
            'experiencia_anios' => 'nullable|numeric|min:0|max:50',
            'fecha_ingreso_entrenador' => 'nullable|date|before_or_equal:today',
            'certificaciones' => 'nullable|string',
            'crearUsuario' => 'boolean',
        ]);

        DB::transaction(function () {
            
            $rutaFoto = $this->foto_perfil ? $this->foto_perfil->store('perfiles/entrenadores', 'public') : null;

            $datosPersona = [
                'nacionalidad_id' => $this->nacionalidad_id, 'cedula' => $this->cedula,
                'nombre' => $this->nombre, 'apellido' => $this->apellido,
                'correo' => $this->correo, 'fecha_nacimiento' => $this->fecha_nacimiento,
                'genero_id' => $this->genero_id, 'direccion' => $this->direccion,
            ];

            if ($rutaFoto) $datosPersona['foto_perfil'] = $rutaFoto;

            if ($this->personaExiste) {
                $persona = Persona::findOrFail($this->personaId);
                $persona->update($datosPersona);
                $persona->telefono()->delete(); 
            } else {
                $persona = Persona::create($datosPersona);
            }

            if (!empty($this->telefono) && !empty($this->prefijo_id)) {
                $persona->telefono()->create([
                    'prefijo_id' => $this->prefijo_id,
                    'numero' => $this->telefono
                ]);
            }

            // CREACIÓN DE CUENTA DE USUARIO
            if ($this->crearUsuario) {
                $user = clone clone clone User::withTrashed()->where('persona_id', $persona->id)->first();

                if (!$user) {
                    $user = clone clone User::create([
                        'persona_id' => $persona->id,
                        'password' => Hash::make($this->cedula),
                        'primera_sesion' => false,
                        'cambiar_contrasena' => true
                    ]);
                } elseif ($user->trashed()) {
                    $user->restore();
                    $user->update([
                        'password' => Hash::make($this->cedula),
                        'cambiar_contrasena' => true
                    ]);
                }

                if (!$user->hasRole('entrenador')) {
                    $user->assignRole('entrenador');
                }
            }

            // PERFIL ENTRENADOR (Permite que disciplina_id viaje nulo si no lo llenaron)
            Entrenador::create([
                'persona_id' => $persona->id,
                'disciplina_id' => $this->disciplina_id ?: null,
                'experiencia_anios' => $this->experiencia_anios,
                'fecha_ingreso' => $this->fecha_ingreso_entrenador,
                'certificaciones' => $this->certificaciones,
            ]);
        });

        $mensaje = $this->crearUsuario
            ? 'Entrenador registrado. Se le ha creado acceso al sistema (Clave: Cédula).'
            : 'Entrenador registrado exitosamente (Sin acceso al sistema).';

        session()->flash('status', $mensaje);
        $this->redirectRoute('personas.entrenadores.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.personas.entrenador.create')->layout('layouts.app');
    }
}