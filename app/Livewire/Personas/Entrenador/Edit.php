<?php

namespace App\Livewire\Personas\Entrenador;

use Illuminate\Support\Facades\Storage;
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

    public $userId;
    public $personaId;

    // Campos Básicos
    public $nacionalidad_id;
    public $cedula;
    public $nombre;
    public $apellido;
    public $disciplina_id;

    // Campos Extendidos
    public $correo;
    public $fecha_nacimiento;
    public $genero_id;
    public $prefijo_id;
    public $telefono;
    public $direccion;
    public $foto_perfil;
    public $foto_perfil_nueva;
    
    // Bandera lógica (Ya no viene de la base de datos)
    public $perfil_completo = false;

    public $nacionalidad_collection;
    public $genero_collection;
    public $prefijo_collection;
    public $disciplina_collection;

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
        $persona = Persona::with(['user', 'entrenador'])->findOrFail($id);
        
        $this->personaId = $persona->id;
        $this->userId = $persona->user ? $persona->user->id : null; 
        
        // Cargar datos básicos (Siempre existen)
        $this->nacionalidad_id = $persona->nacionalidad_id;
        $this->cedula = $persona->cedula;
        $this->nombre = $persona->nombre;
        $this->apellido = $persona->apellido;
        $this->disciplina_id = $persona->entrenador->disciplina_id;

        // EVALUACIÓN LÓGICA: ¿El perfil está completo?
        $camposRequeridos = ['experiencia_anios', 'fecha_ingreso', 'certificaciones'];
        $completo = true;
        
        if ($persona->entrenador) {
            foreach ($camposRequeridos as $campo) {
                if (empty($persona->entrenador->{$campo})) {
                    $completo = false;
                    break;
                }
            }
        } else {
            $completo = false;
        }

        $this->perfil_completo = $completo;

        // Cargar datos extendidos SOLO si el perfil está completo
        if ($this->perfil_completo) {
            $this->correo = $persona->correo;
            $this->fecha_nacimiento = $persona->fecha_nacimiento ? $persona->fecha_nacimiento->format('Y-m-d') : null;
            $this->genero_id = $persona->genero_id;
            $this->prefijo_id = $persona->prefijo_id;
            $this->telefono = $persona->telefono;
            $this->direccion = $persona->direccion;
            $this->foto_perfil = $persona->foto_perfil;
        } else {
            $this->reset([
                'correo', 'fecha_nacimiento', 'genero_id', 
                'prefijo_id', 'telefono', 'direccion', 'foto_perfil'
            ]);
        }

        $this->reset('foto_perfil_nueva'); // Limpiar la caché de subida de imagen
        $this->collections();
        $this->abierto = true;
    }

    public function actualizar()
    {
        // 1. Validaciones Dinámicas
        $reglas = [
            'nacionalidad_id' => 'required|exists:nacionalidads,id',
            'cedula' => [
                'required',
                'numeric',
                Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()
            ],
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'disciplina_id' => 'required|exists:disciplinas,id'
        ];

        // Solo validamos los demás si el perfil está completo
        if ($this->perfil_completo) {
            $reglas['correo'] = [
                'required',
                'email',
                Rule::unique('personas', 'correo')->ignore($this->personaId)->withoutTrashed()
            ];
            $reglas['fecha_nacimiento'] = 'required|date|before:today';
            $reglas['genero_id'] = 'required|exists:generos,id';
            $reglas['prefijo_id'] = 'nullable|exists:prefijos,id';
            $reglas['telefono'] = 'nullable|string|max:20';
            $reglas['direccion'] = 'required|string|max:255';
            $reglas['foto_perfil_nueva'] = 'nullable|image|max:2048';
        }

        $this->validate($reglas);

        $persona = Persona::with(['user', 'entrenador'])->findOrFail($this->personaId);

        if (! $persona->entrenador) {
            abort(403, 'La persona seleccionada no es un entrenador.');
        }
        
        $cedulaCambiada = $persona->cedula !== $this->cedula;

        // 2. Preparar los datos a actualizar (Guardado Dinámico)
        $datosPersona = [
            'nacionalidad_id' => $this->nacionalidad_id,
            'cedula' => $this->cedula,
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
        ];

        // Solo inyectamos los datos extendidos si el perfil está completo
        if ($this->perfil_completo) {
            if ($this->foto_perfil_nueva) {
                if ($persona->foto_perfil) {
                    Storage::disk('public')->delete($persona->foto_perfil);
                }
                $datosPersona['foto_perfil'] = $this->foto_perfil_nueva->store('perfiles/entrenadores', 'public');
            }
            $datosPersona['correo'] = $this->correo;
            $datosPersona['fecha_nacimiento'] = $this->fecha_nacimiento;
            $datosPersona['genero_id'] = $this->genero_id;
            $datosPersona['prefijo_id'] = $this->prefijo_id;
            $datosPersona['telefono'] = $this->telefono;
            $datosPersona['direccion'] = $this->direccion;
        }

        // 3. Ejecutar actualizaciones
        $persona->update($datosPersona);

        $persona->entrenador->update([
            'disciplina_id' => $this->disciplina_id
        ]);

        // Si cambió la cédula y AÚN usa la cédula como contraseña (cambiar_contrasena == true)
        if ($cedulaCambiada && $persona->user && $persona->user->cambiar_contrasena) {
            $persona->user->update([
                'password' => Hash::make($this->cedula)
            ]);
        }

        $this->abierto = false;
        $this->dispatch('entrenador-actualizado');
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Datos del entrenador actualizados correctamente.');
    }

    public function render()
    {
        return view('livewire.personas.entrenador.edit')->layout('layouts.app');
    }
}