<?php

namespace App\Livewire\Personas\Entrenador;

use App\Models\Disciplina;
use App\Models\Entrenador;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\User;

class Create extends Component
{
    use WithFileUploads;

    // Datos del Formulario
    public $nacionalidad_id;
    public $cedula;
    public $nombre;
    public $apellido;
    public $disciplina_id;

    // Colecciones para los Selects
    public $nacionalidad_collection;
    public $genero_collection;
    public $prefijo_collection;
    public $disciplina_collection;

    // Banderas de control
    public $personaExiste = false;
    public $personaId = null;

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

    // EL AUTOCOMPLETADO MÁGICO Y PROTEGIDO
    public function updatedCedula($value)
    {
        if (empty($value)) {
            $this->resetPersonaData();
            return;
        }

        // Buscamos a la persona y cargamos su relación de entrenador
        $persona = Persona::with('entrenador')->where('cedula', $value)->first();

        if ($persona) {
            
            // VALIDACIÓN CRÍTICA: ¿Ya es un entrenador activo?
            if ($persona->entrenador) {
                $this->resetPersonaData();
                $this->addError('cedula', 'Esta persona ya se encuentra registrada como Entrenador activo en el sistema.');
                return;
            }

            $this->personaExiste = true;
            $this->personaId = $persona->id;
            
            $this->nombre = $persona->nombre;
            $this->apellido = $persona->apellido;
            $this->nacionalidad_id = $persona->nacionalidad_id;

            $this->dispatch('mostrar-alerta', tipo: 'info', mensaje: 'Persona encontrada en el sistema. Datos autocompletados.');
        } else {
            $this->resetPersonaData();
        }
    }

    protected function resetPersonaData()
    {
        $this->personaExiste = false;
        $this->personaId = null;
        $this->reset(['nombre', 'apellido', 'nacionalidad_id']);
        $this->resetErrorBag('cedula');
    }

    public function rules()
    {
        return [
            'nacionalidad_id' => 'required|exists:nacionalidads,id',
            'cedula' => [
                'required', 
                'numeric', 
                'digits_between:6,11',
                // Ignorar el ID si la persona ya existe
                Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()
            ],
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'disciplina_id' => 'required|exists:disciplinas,id'
        ];
    }

    public function guardar()
    {
        $this->store();
    }

    protected function store()
    {
        $this->validate();

        // Usamos una transacción de base de datos para asegurar que si algo falla, no se guarde nada a medias
        DB::transaction(function () {
            
            // 1. GESTIÓN DE LA PERSONA
            if ($this->personaExiste) {
                $persona = Persona::findOrFail($this->personaId);
            } else {
                $persona = Persona::create([
                    'nacionalidad_id' => $this->nacionalidad_id,
                    'cedula' => $this->cedula,
                    'nombre' => $this->nombre,
                    'apellido' => $this->apellido,
                ]);
            }

            // 2. GESTIÓN DEL USUARIO (Blindado contra SoftDeletes)
            $user = User::withTrashed()->where('persona_id', $persona->id)->first();

            if (!$user) {
                $user = User::create([
                    'persona_id' => $persona->id,
                    'password' => Hash::make($this->cedula),
                    'primera_sesion' => false,
                    'cambiar_contrasena' => true, // SIEMPRE TRUE
                    'perfil_completo' => false // Nombre de columna corregido
                ]);
            } elseif ($user->trashed()) {
                // Si la persona ya tenía cuenta pero estaba suspendida, la restauramos
                $user->restore();
                $user->created_at = now();
                
                // Si su clave actual no es la cédula, se la reseteamos
                if (!Hash::check($this->cedula, $user->password)) {
                    $user->password = Hash::make($this->cedula);
                    $user->cambiar_contrasena = true;
                }
                $user->save();
            }

            // 3. ASIGNACIÓN DEL ROL
            if (!$user->hasRole('entrenador')) {
                $user->assignRole('entrenador');
            }

            // 4. CREACIÓN DEL PERFIL DE ENTRENADOR
            Entrenador::create([
                'persona_id' => $persona->id,
                'disciplina_id' => $this->disciplina_id
            ]);
        });

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Entrenador registrado con éxito. Su contraseña temporal es su número de cédula.');
        $this->redirectRoute('personas.entrenadores.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.personas.entrenador.create')->layout('layouts.app');
    }
}