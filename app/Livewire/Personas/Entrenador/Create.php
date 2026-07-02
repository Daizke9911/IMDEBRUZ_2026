<?php

namespace App\Livewire\Personas\Entrenador;

use App\Livewire\Utils\ManejaUrlAnterior;
use App\Models\Entrenador;
use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\User;
use App\Models\Disciplina;
use App\Models\Comunidad;
use App\Models\Parroquia;
use App\Notifications\SystemAlert;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;
    use ManejaUrlAnterior;

    public $currentStep = 1;
    public $totalSteps = 2;

    public $nacionalidad_collection, $genero_collection, $prefijo_collection, $disciplina_collection;

    // --- PASO 1: DATOS PERSONALES ---
    public $nacionalidad_id = '1', $cedula, $nombre, $apellido, $correo, $fecha_nacimiento;
    public $genero_id, $prefijo_id, $telefono, $comunidad_id,$direccion;
    public $foto_perfil, $foto_perfil_existente;
    public $personaExiste = false, $personaId = null;

    // --- PASO 2: PERFIL PROFESIONAL ---
    public $disciplina_id, $experiencia_anios, $fecha_ingreso_entrenador, $certificaciones;

    public $crearUsuario = false;
    public $searchComunidad = '';
    public $searchDisciplina = '';

    public $mostrarFormulario = false;
    public $rolesExistentes = [];
    public $mensajeBusqueda = '';
    public $tipoMensaje = ''; // 'success' o 'info'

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

    #[On('comunidad-creada')]
    public function actualizarComunidad($id)
    {
        $this->comunidad_id = $id;
        $this->searchComunidad = ''; 
    }

    #[Computed]
    public function comunidades()
    {
        return Comunidad::with('parroquia')->when($this->searchComunidad, function($query) {
            $query->whereRaw('LOWER(comunidad) LIKE ?', ['%' . strtolower($this->searchComunidad) . '%']);
        })->orderBy('comunidad', 'asc')->get();
    }

    #[On('disciplina-creada')]
    public function actualizarDisciplina($id)
    {
        $this->searchDisciplina = ''; 
        $this->disciplina_id = $id;
    }

    #[Computed]
    public function disciplinasFiltradas()
    {
        return Disciplina::when($this->searchDisciplina, function($query) {
            $query->whereRaw('LOWER(nombre_disciplina) LIKE ?', ['%' . strtolower($this->searchDisciplina) . '%']);
        })->orderBy('nombre_disciplina', 'asc')->get();
    }

    public function buscarPersona()
    {
        $this->validate([
            'nacionalidad_id' => 'required',
            'cedula' => 'required|numeric|digits_between:6,11'
        ]);

        $persona = Persona::withTrashed()->with([
            'entrenador', 
            'telefono' => fn($query) => $query->withTrashed(), 
            'user.roles'])
            ->where('cedula', $this->cedula)
            ->first();

        $this->rolesExistentes = [];
        $this->mensajeBusqueda = '';
        $this->tipoMensaje = '';

        if ($persona) {
            if ($persona->entrenador) {
                $this->resetPersonaData(false);
                $this->addError('cedula', 'Esta persona ya se encuentra registrada como Entrenador activo en el sistema.');
                $this->mostrarFormulario = false;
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
            $this->comunidad_id = $persona->comunidad_id;
            $this->direccion = $persona->direccion;
            $this->foto_perfil_existente = $persona->foto_perfil;

            $this->searchComunidad = '';

            $telefonoPrincipal = $persona->telefono instanceof \Illuminate\Support\Collection 
                ? $persona->telefono->first() 
                : $persona->telefono;

            if ($telefonoPrincipal) {
                $this->prefijo_id = $telefonoPrincipal->prefijo_id;
                $this->telefono = $telefonoPrincipal->numero;
            }

            // Validar roles existentes
            if ($persona->user) {
                if ($persona->user->hasRole('administrador')) $this->rolesExistentes[] = 'Administrador/Trabajador';
                if ($persona->user->hasRole('atleta')) $this->rolesExistentes[] = 'Atleta';
            }

            $this->tipoMensaje = 'info';
            $this->mensajeBusqueda = 'Persona encontrada. Sus datos han sido autocompletados.';
            
            if (count($this->rolesExistentes) > 0) {
                $this->mensajeBusqueda .= ' Esta persona ya tiene un perfil activo como: ' . implode(' y ', $this->rolesExistentes) . '.';
            }

            $this->mostrarFormulario = true;

        } else {
            // 3. Si no existe, abrimos formulario vacío
            $this->resetPersonaData(false);
            $this->tipoMensaje = 'success';
            $this->mensajeBusqueda = 'Documento disponible. Por favor, complete los datos para registrar al nuevo entrenador.';
            $this->mostrarFormulario = true;
        }
    }

    protected function resetPersonaData($resetCedula = true)
    {
        $this->personaExiste = false;
        $this->personaId = null;
        $this->rolesExistentes = [];

        $camposAResetear = [
            'nombre', 'apellido', 'correo',
            'fecha_nacimiento', 'genero_id', 'comunidad_id', 'direccion',
            'prefijo_id', 'telefono', 'foto_perfil', 'foto_perfil_existente',
        ];

        if ($resetCedula) {
            $camposAResetear[] = 'nacionalidad_id';
            $camposAResetear[] = 'cedula';
            $this->mostrarFormulario = false;
        }

        $this->reset($camposAResetear);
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
                'comunidad_id' => 'nullable|exists:comunidads,id',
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

    public function messages()
    {
        return [
            'nacionalidad_id.required' => 'Debe seleccionar una nacionalidad (V o E).',
            'nacionalidad_id.exists' => 'La nacionalidad seleccionada no es válida.',
            
            'cedula.required' => 'El número de cédula es obligatorio.',
            'cedula.numeric' => 'La cédula debe contener solo números.',
            'cedula.digits_between' => 'La cédula debe tener entre 6 y 11 dígitos.',
            'cedula.unique' => 'Esta cédula ya se encuentra registrada en el sistema.',
            
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.max' => 'El nombre no puede exceder los 100 caracteres.',
            
            'apellido.required' => 'El apellido es obligatorio.',
            'apellido.string' => 'El apellido debe ser un texto válido.',
            'apellido.max' => 'El apellido no puede exceder los 100 caracteres.',
            
            'correo.email' => 'Debe ingresar un formato de correo válido (ejemplo@correo.com).',
            'correo.unique' => 'Este correo electrónico ya está en uso por otra persona.',
            
            'fecha_nacimiento.date' => 'La fecha de nacimiento no tiene un formato válido.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento no puede ser el día de hoy o una fecha futura.',
            
            'genero_id.exists' => 'El género seleccionado no es válido.',
            
            // Teléfono
            'prefijo_id.exists' => 'El código de operadora seleccionado no es válido.',
            'telefono.numeric' => 'El número de teléfono debe contener solo números.',
            'telefono.digits_between' => 'El número de teléfono debe tener entre 6 y 8 dígitos.',
            
            // Ubicación
            'comunidad_id.exists' => 'La comunidad o sector seleccionado no es válido.',
            'direccion.max' => 'La dirección es demasiado larga. Máximo 150 caracteres.',
            
            // Imagen
            'foto_perfil.image' => 'El archivo seleccionado debe ser una imagen válida (JPG, PNG).',
            'foto_perfil.max' => 'La foto de perfil es muy pesada. El tamaño máximo es 2MB.',
            
            // Perfil Profesional
            'disciplina_id.required' => 'Debe seleccionar la disciplina deportiva principal del entrenador.',
            'disciplina_id.exists' => 'La disciplina seleccionada no es válida en el sistema.',
            
            'experiencia_anios.numeric' => 'Los años de experiencia deben ser un número.',
            'experiencia_anios.min' => 'Los años de experiencia no pueden ser negativos.',
            'experiencia_anios.max' => 'Los años de experiencia indicados parecen ser irreales (Máximo 50).',
            
            'fecha_ingreso_entrenador.date' => 'La fecha de ingreso no tiene un formato válido.',
            'fecha_ingreso_entrenador.before_or_equal' => 'La fecha de ingreso no puede estar en el futuro.',
            
            // Accesos
            'crearUsuario.boolean' => 'El valor para crear usuario no es válido.',
            
            'certificaciones.string' => 'Las certificaciones deben ser un texto válido.',
        ];
    }

    public function verificarSalida()
    {
        $tieneDatos = $this->currentStep > 1 || 
                      !empty($this->cedula) || 
                      !empty($this->nombre) || 
                      !empty($this->apellido) || 
                      !empty($this->fecha_nacimiento);

        if ($tieneDatos) {
            $this->dispatch('abrir-modal-confirmar-salida', ruta: 'personas.entrenadores.index');
        } else {
            $this->volver();
        }
    }

    public function guardar()
    {
        $this->store();
    }

    protected function store()
    {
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
            'comunidad_id' => 'nullable|exists:comunidads,id',
            'direccion' => 'nullable|string|max:150',
            'foto_perfil' => 'nullable|image|max:2048',
            'disciplina_id' => 'required|exists:disciplinas,id',
            'experiencia_anios' => 'nullable|numeric|min:0|max:50',
            'fecha_ingreso_entrenador' => 'nullable|date|before_or_equal:today',
            'certificaciones' => 'nullable|string',
            'crearUsuario' => 'boolean',
        ]);

        $persona = null;

        DB::transaction(function () use (&$persona) {
            
            $rutaFoto = $this->foto_perfil ? $this->foto_perfil->store('fotos_perfil', 'public') : null;

            $datosPersona = [
                'nacionalidad_id' => $this->nacionalidad_id, 'cedula' => $this->cedula,
                'nombre' => $this->nombre, 'apellido' => $this->apellido,
                'correo' => $this->correo, 'fecha_nacimiento' => $this->fecha_nacimiento,
                'genero_id' => $this->genero_id, 
                'comunidad_id' => $this->comunidad_id, 'direccion' => $this->direccion,
            ];

            if ($rutaFoto) $datosPersona['foto_perfil'] = $rutaFoto;

            if ($this->personaExiste) {
                $persona = Persona::withTrashed()->findOrFail($this->personaId);
                if ($persona->trashed()) {
                    $persona->restore();
                }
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

        $actorName = Auth::user()?->persona?->nombre ?? (Auth::user()?->name ?? 'Usuario');
        $workerName = trim((($persona?->nombre) ?? '') . ' ' . (($persona?->apellido) ?? '')) ?: 'un entrenador';

        NotificationService::notifyAdmins(
            title: 'Registro de Entrenador',
            detailedMessage: "{$actorName} registró a {$workerName} en el sistema.",
        );

        Auth::user()?->notify(new SystemAlert(
            '¡Registro Exitoso!',
            "Se ha creado exitosamente a {$workerName} como entrenador."
        ));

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