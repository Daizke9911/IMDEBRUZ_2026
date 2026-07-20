<?php

namespace App\Livewire\Personas\Trabajador;

use App\Livewire\Utils\ManejaUrlAnterior;
use App\Models\Trabajador;
use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\User;
use App\Models\Cargo;
use App\Models\Comunidad;
use App\Models\Parroquia;
use App\Notifications\SystemAlert;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;
use Livewire\Component;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;

class Create extends Component
{
    use WithFileUploads;
    use ManejaUrlAnterior;
    //datos de persona
    public $nacionalidad_id = '1';
    public $cedula;
    public $nombre;
    public $apellido;
    public $correo;
    public $fecha_nacimiento;
    public $genero_id;
    public $comunidad_id;
    public $direccion;
    public $foto_perfil, $foto_perfil_existente;
    public $prefijo_id;
    public $telefono;

    public $cargo_id;
    public $crearUsuario = false;

    public $personaExiste = false;
    public $personaId = null;
    public $existe_presidente = false;
    //colecciones
    public $nacionalidad_collection;
    public $genero_collection;
    public $prefijo_collection;
    public $cargo_collection;
    //buscador de persona por cedula
    public $mostrarFormulario = false;
    public $rolesExistentes = [];
    public $mensajeBusqueda = '';
    public $tipoMensaje = ''; // 'success' o 'info'
    // buscador de comunidades
    public $searchComunidad = '';

    // buscador de cargo
    public $searchCargo = '';
    
    public function mount()
    {
        $this->collections();
    }

    protected function collections()
    {
        $this->nacionalidad_collection = Nacionalidad::all();
        $this->genero_collection = Genero::all();
        $this->prefijo_collection = Prefijo::all();$this->cargo_collection = Cargo::all();
        $this->existe_presidente = Trabajador::where('cargo_id', 1)->exists();
    }
    
    //funciones para crear comunidades y parroquias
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

    //modal de create cargos
    #[On('cargo-creado')]
    public function actualizarCargos($id)
    {
        $this->cargo_collection = Cargo::all(); 
        $this->cargo_id = $id;
        $this->searchCargo = ''; 
    }
    #[Computed]
    public function cargosFiltrados()
    {
        return Cargo::when($this->searchCargo, function($query) {
            $query->whereRaw('LOWER(nombre_cargo) LIKE ?', ['%' . strtolower($this->searchCargo) . '%']);
        })->orderBy('nombre_cargo', 'asc')->get();
    }
    
    //reglas de validaciones
    public function rules()
    {
        return [
            'nacionalidad_id' => 'required|exists:nacionalidades,id',
            'cedula' => [
                'required',
                'numeric',
                'digits_between:6,11',
                Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()
            ],
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'correo' => [
                'required',
                'email',
                Rule::unique('personas', 'correo')->ignore($this->personaId)->withoutTrashed()
            ],
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'required|exists:generos,id',
            
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|numeric|digits_between:6,8',
            
            'comunidad_id' => 'nullable|exists:comunidades,id',
            'direccion' => 'nullable|string|max:150',
            'foto_perfil' => 'nullable|image|max:2048',

            'cargo_id' => [
                'required',
                'exists:cargos,id',
                function ($attribute, $value, $fail) {
                    if ($value == 1 && $this->existe_presidente) {
                        $fail('Ya existe un Presidente/a registrado en el sistema. Solo puede haber uno.');
                    }
                }
            ],
            'crearUsuario' => 'boolean',
        ];
    }
    
    public function messages()
    {
        return [
            // Búsqueda de Persona
            'nacionalidad_id.required' => 'Debe seleccionar una nacionalidad (V o E).',
            'nacionalidad_id.exists' => 'La nacionalidad seleccionada no es válida.',
            
            'cedula.required' => 'El número de cédula es obligatorio.',
            'cedula.numeric' => 'La cédula debe contener solo números.',
            'cedula.digits_between' => 'La cédula debe tener entre 6 y 11 dígitos.',
            'cedula.unique' => 'Esta cédula ya se encuentra registrada en el sistema.',
            
            // Datos Personales
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.max' => 'El nombre no puede exceder los 100 caracteres.',
            
            'apellido.required' => 'El apellido es obligatorio.',
            'apellido.string' => 'El apellido debe ser un texto válido.',
            'apellido.max' => 'El apellido no puede exceder los 100 caracteres.',
            
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Debe ingresar un formato de correo válido (ejemplo@correo.com).',
            'correo.unique' => 'Este correo electrónico ya está en uso por otra persona.',
            
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date' => 'La fecha de nacimiento no tiene un formato válido.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento no puede ser el día de hoy o una fecha futura.',
            
            'genero_id.required' => 'Debe seleccionar el género de la persona.',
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
            
            // Laborales
            'cargo_id.required' => 'Debe asignar un cargo o puesto de trabajo.',
            'cargo_id.exists' => 'El cargo seleccionado no es válido en el sistema.',
            
            'crearUsuario.boolean' => 'El valor para crear usuario no es válido.',
        ];
    }
    //autorellenar datos de persona si la cédula ya existe en el sistema
    public function buscarPersona()
    {
        // Validamos solo la cédula y nacionalidad para la búsqueda
        $this->validate([
            'nacionalidad_id' => 'required',
            'cedula' => 'required|numeric|digits_between:6,11'
        ]);

        $persona = Persona::withTrashed()->with([
            'trabajador', 
            'telefono' => fn($query) => $query->withTrashed(),
            'user.roles'])
            ->where('cedula', $this->cedula)
            ->first();

        $this->rolesExistentes = [];
        $this->mensajeBusqueda = '';
        $this->tipoMensaje = '';

        if ($persona) {
            // 1. Si ya es trabajador, bloqueamos y no mostramos el formulario
            if ($persona->trabajador) {
                $this->resetPersonaData(false);
                $this->addError('cedula', 'Esta persona ya se encuentra registrada como Trabajador activo en el sistema.');
                $this->mostrarFormulario = false;
                return;
            }

            // 2. Si existe pero NO es trabajador, cargamos sus datos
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

            $telefonoPrincipal = $persona->telefono instanceof \Illuminate\Support\Collection 
                ? $persona->telefono->first() 
                : $persona->telefono;

            if ($telefonoPrincipal) {
                $this->prefijo_id = $telefonoPrincipal->prefijo_id;
                $this->telefono = $telefonoPrincipal->numero;
            }

            // Validar si tiene otros roles (Atleta / Entrenador)
            if ($persona->user) {
                if ($persona->user->hasRole('entrenador')) $this->rolesExistentes[] = 'Entrenador';
                if ($persona->user->hasRole('atleta')) $this->rolesExistentes[] = 'Atleta';
            }

            $this->tipoMensaje = 'info';
            $this->mensajeBusqueda = 'Persona encontrada. Sus datos han sido autocompletados.';
            
            if (count($this->rolesExistentes) > 0) {
                $this->mensajeBusqueda .= ' Esta persona ya tiene un perfil activo como: ' . implode(' y ', $this->rolesExistentes) . '.';
            }

            $this->mostrarFormulario = true;

        } else {
            // 3. Si no existe, abrimos el formulario vacío
            $this->resetPersonaData(false); 
            $this->tipoMensaje = 'success';
            $this->mensajeBusqueda = 'Documento disponible. Por favor, complete los datos para registrar al nuevo trabajador.';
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
            'fecha_nacimiento', 'genero_id', 'comunidad_id','direccion',
            'prefijo_id', 'telefono', 'foto_perfil', 'foto_perfil_existente'
        ];

        if ($resetCedula) {
            $camposAResetear[] = 'nacionalidad_id';
            $camposAResetear[] = 'cedula';
            $this->mostrarFormulario = false;
        }

        $this->reset($camposAResetear);
        $this->resetErrorBag('cedula');
    }

    public function verificarSalida()
    {
        $tieneDatos = !empty($this->cedula) || 
                      !empty($this->nombre) || 
                      !empty($this->apellido) || 
                      !empty($this->fecha_nacimiento);

        if ($tieneDatos) {
            $this->dispatch('abrir-modal-confirmar-salida', ruta: 'personas.trabajadores.index');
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
        $this->validate();

        DB::transaction(function () {
            
            $rutaFoto = null;
            if ($this->foto_perfil) {
                $rutaFoto = $this->foto_perfil->store('fotos_perfil', 'public');
            }

            $datosPersona = [
                'nacionalidad_id' => $this->nacionalidad_id,
                'cedula' => $this->cedula,
                'nombre' => $this->nombre,
                'apellido' => $this->apellido,
                'correo' => $this->correo,
                'fecha_nacimiento' => $this->fecha_nacimiento,
                'genero_id' => $this->genero_id,
                'comunidad_id' => $this->comunidad_id,
                'direccion' => $this->direccion,
            ];

            if ($rutaFoto) {
                $datosPersona['foto_perfil'] = $rutaFoto;
            }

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

            if ($this->crearUsuario) {
                $user = $persona->user; 

                if (!$user) {
                    $user = User::create([
                        'persona_id' => $persona->id,
                        'password' => Hash::make($this->cedula),
                        'primera_sesion' => false,
                        'cambiar_contrasena' => false
                    ]);
                }
                
                if (!$user->hasRole('administrador')) {
                    $user->assignRole('administrador');
                }
            }
     
            Trabajador::create([
                'persona_id' => $persona->id,
                'cargo_id' => $this->cargo_id
            ]);

        });

        $actorName = Auth::user()->persona->nombre ?? 'Usuario';
        $workerName = $persona->nombre ?? 'un trabajador';

        // Disparar difusión a los super administradores (si el propio usuario en sesion es super_admin no recibira nada)
        NotificationService::notifyAdmins(
            title: 'Registro de Trabajador', 
            detailedMessage: "{$actorName} registró a {$workerName} en el sistema.", // Lo ven los Super Admins
        );
        // Notificación normal para el usuario en sesion
        Auth::user()->notify(new SystemAlert(
            '¡Registro Exitoso!', 
            'Se ha creado exitosamente el nuevo trabajador.'
        ));

        $mensaje = $this->crearUsuario 
            ? 'Trabajador registrado. Se le ha creado acceso al sistema (Clave: Cédula).' 
            : 'Trabajador registrado exitosamente (Sin acceso al sistema).';

        session()->flash('status', $mensaje);
        $this->redirectRoute('personas.trabajadores.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.personas.trabajador.create')->layout('layouts.app');
    }
}