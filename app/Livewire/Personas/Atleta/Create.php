<?php

namespace App\Livewire\Personas\Atleta;

use App\Livewire\Utils\ManejaUrlAnterior;
use App\Services\Personas\AtletaService;
use App\Models\Atleta;
use App\Models\AtletaAcademia;
use App\Models\AtletaMorfologico;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\Role;
use App\Models\User;
use App\Models\Disciplina;
use App\Models\Entrenador;
use App\Models\EscuelasClubes;
use App\Models\Representante;
use App\Models\Comunidad;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;
use Carbon\Carbon;

class Create extends Component
{
    use WithFileUploads;
    use ManejaUrlAnterior;

    protected $atletaService;

    public $currentStep = 1;
    public $totalSteps = 5;

    public $nacionalidad_collection, $genero_collection, $prefijo_collection;
    public $disciplina_collection, $escuela_club_collection, $entrenador_collection;

    // PASO 1
    public $nacionalidad_id, $cedula, $nombre, $apellido, $correo, $fecha_nacimiento;
    public $genero_id, $prefijo_id, $telefono, $comunidad_id, $direccion;
    public $foto_perfil, $foto_perfil_existente;
    public $personaExiste = false, $personaId = null;

    // PASO 2
    public $disciplinas_atleta = [];
    public $escuela_club_id, $observaciones;
    public $entrenadores_atleta = [];

    // PASO 3
    public $omitir_academia = false;
    public $nivel_academico, $nombre_institucion, $grado, $turno, $maestro_guia;

    // PASO 4 (Solo representantes)
    public $omitir_socioeconomico = false;
    public $representantes_atleta = [];

    // PASO 5
    public $omitir_morfologia = false;
    public $estatura, $peso, $talla_zapato, $talla_mono, $talla_franela;
    public $talla_short, $talla_chaqueta, $alergico_medicamentos = false, $especificacion_alergia;

    public $crearUsuario = false;
    public $searchComunidad = '';
    public $searchDisciplina = '';
    public $disciplina_seleccionada = '';

    public $mostrarFormulario = false;
    public $rolesExistentes = [];
    public $mensajeBusqueda = '';
    public $tipoMensaje = '';
    public $tipoRegistro = null;
    public $disciplinas_del_club = [];
    public $disciplinas_ids_del_club = [];

    public function boot(AtletaService $atletaService)
    {
        $this->atletaService = $atletaService;
    }

    public function mount()
    {
        $this->collections();
        $this->entrenadores_atleta = [['entrenador_id' => '', 'rol' => 'Principal']];
        $this->addRepresentante();
    }

    protected function collections()
    {
        $this->nacionalidad_collection = Nacionalidad::all();
        $this->genero_collection = Genero::all();
        $this->prefijo_collection = Prefijo::all();
        $this->disciplina_collection = Disciplina::all();
        $this->escuela_club_collection = EscuelasClubes::all();
        $this->entrenador_collection = Entrenador::with(['persona', 'disciplina'])->get();
    }

    public function updatedEscuelaClubId($value)
    {
        if ($value) {
            $club = EscuelasClubes::with('disciplinas')->find($value);
            if ($club && $club->disciplinas->count()) {
                $this->disciplinas_del_club = $club->disciplinas->pluck('nombre_disciplina')->toArray();
                $this->disciplinas_ids_del_club = $club->disciplinas->pluck('id')->toArray();
            } else {
                $this->disciplinas_del_club = [];
                $this->disciplinas_ids_del_club = [];
            }
        } else {
            $this->disciplinas_del_club = [];
            $this->disciplinas_ids_del_club = [];
        }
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
        if (!in_array($id, $this->disciplinas_atleta)) {
            $this->disciplinas_atleta[] = $id;
        }
        $this->disciplina_seleccionada = '';
    }

    #[Computed]
    public function disciplinasFiltradas()
    {
        return Disciplina::when($this->searchDisciplina, function($query) {
            $query->whereRaw('LOWER(nombre_disciplina) LIKE ?', ['%' . strtolower($this->searchDisciplina) . '%']);
        })->orderBy('nombre_disciplina', 'asc')->get();
    }

    #[On('entrenador-creado')]
    public function agregarNuevoEntrenador($id)
    {
        $this->entrenador_collection = Entrenador::with(['persona', 'disciplina'])->get();

        $slotVacioIndex = null;
        foreach ($this->entrenadores_atleta as $index => $ent) {
            if (empty($ent['entrenador_id'])) {
                $slotVacioIndex = $index;
                break;
            }
        }

        if ($slotVacioIndex !== null) {
            $this->entrenadores_atleta[$slotVacioIndex]['entrenador_id'] = (string) $id;
            $this->entrenadores_atleta[$slotVacioIndex]['rol'] = 'Principal';
        } else {
            $this->entrenadores_atleta[] = ['entrenador_id' => (string) $id, 'rol' => 'Principal'];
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
        $this->disciplinas_atleta = array_filter($this->disciplinas_atleta, function($val) use ($id) {
            return $val != $id;
        });
        $this->disciplinas_atleta = array_values($this->disciplinas_atleta);
    }

    public function getEsMayorDeEdadProperty()
    {
        if (!$this->fecha_nacimiento) return false;
        return Carbon::parse($this->fecha_nacimiento)->age >= 18;
    }

    public function getTieneEdadParaCuentaProperty()
    {
        if (!$this->fecha_nacimiento) return false;
        return Carbon::parse($this->fecha_nacimiento)->age > 12;
    }

    public function setTipoRegistro($tipo)
    {
        $this->resetPersonaData(true);
        $this->tipoRegistro = $tipo;

        if ($tipo === 'no_cedulado') {
            $this->mostrarFormulario = true;
            $this->tipoMensaje = 'info';
            $this->mensajeBusqueda = 'Registro de atleta sin cédula. Los datos del representante (Paso 4) son obligatorios.';
        } else {
            $this->mostrarFormulario = false;
            $this->tipoMensaje = null;
            $this->mensajeBusqueda = null;
        }
    }

    public function cambiarTipoRegistro()
    {
        $this->resetPersonaData(true);
        $this->tipoRegistro = null;
        $this->mostrarFormulario = false;
        $this->currentStep = 1;
    }

    public function buscarPersona()
    {
        $this->validate([
            'nacionalidad_id' => 'required',
            'cedula' => 'required|numeric|digits_between:6,11'
        ]);

        $persona = Persona::with(['atleta', 'telefono', 'user.roles'])->where('cedula', $this->cedula)->first();

        $this->rolesExistentes = [];
        $this->mensajeBusqueda = '';
        $this->tipoMensaje = '';

        if ($persona) {
            if ($persona->atleta) {
                $this->resetPersonaData(false);
                $this->addError('cedula', 'Esta persona ya se encuentra registrada como Atleta en el sistema.');
                $this->mostrarFormulario = false;
                return;
            }

            $this->personaExiste = true;
            $this->personaId = $persona->id;

            $telefonoPrincipal = $persona->telefono instanceof \Illuminate\Support\Collection ? $persona->telefono->first() : $persona->telefono;

            $this->fill([
                'nacionalidad_id' => $persona->nacionalidad_id,
                'nombre' => $persona->nombre,
                'apellido' => $persona->apellido,
                'correo' => $persona->correo,
                'fecha_nacimiento' => $persona->fecha_nacimiento ? $persona->fecha_nacimiento->format('Y-m-d') : null,
                'genero_id' => $persona->genero_id,
                'prefijo_id' => $telefonoPrincipal ? $telefonoPrincipal->prefijo_id : '',
                'telefono' => $telefonoPrincipal ? $telefonoPrincipal->numero : '',
                'comunidad_id' => $persona->comunidad_id,
                'direccion' => $persona->direccion,
                'foto_perfil_existente' => $persona->foto_perfil,
            ]);

            $this->searchComunidad = '';

            if ($persona->user) {
                if ($persona->user->hasRole('administrador')) $this->rolesExistentes[] = 'Administrador/Trabajador';
                if ($persona->user->hasRole('entrenador')) $this->rolesExistentes[] = 'Entrenador';
            }

            $this->tipoMensaje = 'info';
            $this->mensajeBusqueda = 'Persona encontrada. Sus datos han sido autocompletados.';
            if (count($this->rolesExistentes) > 0) {
                $this->mensajeBusqueda .= ' Esta persona ya tiene un perfil activo como: ' . implode(' y ', $this->rolesExistentes) . '.';
            }
            $this->mostrarFormulario = true;
        } else {
            $this->resetPersonaData(false);
            $this->tipoMensaje = 'success';
            $this->mensajeBusqueda = 'Documento disponible. Por favor, complete los datos para registrar al nuevo atleta.';
            $this->mostrarFormulario = true;
        }
    }

    protected function resetPersonaData($resetCedula = true)
    {
        $this->personaExiste = false;
        $this->personaId = null;
        $this->rolesExistentes = [];

        $camposAResetear = [
            'nombre', 'apellido', 'correo', 'fecha_nacimiento', 'genero_id',
            'comunidad_id', 'direccion', 'prefijo_id', 'telefono', 'foto_perfil', 'foto_perfil_existente'
        ];

        if ($resetCedula) {
            $camposAResetear[] = 'nacionalidad_id';
            $camposAResetear[] = 'cedula';
            $this->mostrarFormulario = false;
        }

        $this->reset($camposAResetear);
        $this->resetErrorBag('cedula');
    }

    // --- GESTIÓN DINÁMICA DE ENTRENADORES ---
    public function addEntrenador()
    {
        $this->entrenadores_atleta[] = ['entrenador_id' => '', 'rol' => ''];
    }

    public function removeEntrenador($index)
    {
        unset($this->entrenadores_atleta[$index]);
        $this->entrenadores_atleta = array_values($this->entrenadores_atleta);
    }

    // --- GESTIÓN DINÁMICA DE REPRESENTANTES ---
    public function addRepresentante()
    {
        $this->representantes_atleta[] = [
            'nacionalidad_id' => '', 'cedula' => '', 'nombre' => '', 'apellido' => '',
            'prefijo_id' => '', 'telefono' => '', 'parentesco' => '',
            'profesion_oficio' => '', 'es_representante_legal' => false,
            'personaExiste' => false, 'personaId' => null
        ];
    }

    public function removeRepresentante($index)
    {
        unset($this->representantes_atleta[$index]);
        $this->representantes_atleta = array_values($this->representantes_atleta);
    }

    public function buscarRepresentante($index)
    {
        $cedulaRep = $this->representantes_atleta[$index]['cedula'] ?? '';

        if (!empty($cedulaRep) && !empty($this->cedula) && $cedulaRep === $this->cedula) {
            $this->addError("representantes_atleta.{$index}.cedula", 'Error lógico: El atleta no puede ser su propio representante.');
            $this->limpiarDatosRepresentante($index);
            return;
        }

        if (empty($cedulaRep)) {
            $this->limpiarDatosRepresentante($index);
            return;
        }

        $persona = Persona::with('telefono')->where('cedula', $cedulaRep)->first();

        if ($persona) {
            $telefonoRep = $persona->telefono instanceof \Illuminate\Support\Collection ? $persona->telefono->first() : $persona->telefono;

            $this->representantes_atleta[$index]['personaExiste'] = true;
            $this->representantes_atleta[$index]['personaId'] = $persona->id;
            $this->representantes_atleta[$index]['nacionalidad_id'] = $persona->nacionalidad_id;
            $this->representantes_atleta[$index]['nombre'] = $persona->nombre;
            $this->representantes_atleta[$index]['apellido'] = $persona->apellido;
            $this->representantes_atleta[$index]['prefijo_id'] = $telefonoRep ? $telefonoRep->prefijo_id : '';
            $this->representantes_atleta[$index]['telefono'] = $telefonoRep ? $telefonoRep->numero : '';
        } else {
            $this->representantes_atleta[$index]['personaExiste'] = false;
            $this->representantes_atleta[$index]['personaId'] = null;
        }
    }

    protected function limpiarDatosRepresentante($index)
    {
        $this->representantes_atleta[$index]['personaExiste'] = false;
        $this->representantes_atleta[$index]['personaId'] = null;
        $this->representantes_atleta[$index]['nacionalidad_id'] = '';
        $this->representantes_atleta[$index]['nombre'] = '';
        $this->representantes_atleta[$index]['apellido'] = '';
        $this->representantes_atleta[$index]['prefijo_id'] = '';
        $this->representantes_atleta[$index]['telefono'] = '';
    }

    public function nextStep()
    {
        $this->validateStep();
        
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep()
    {
        $this->resetErrorBag();
        if ($this->currentStep > 1) $this->currentStep--;
    }

    public function omitirPaso()
    {
        if ($this->currentStep === 3) $this->omitir_academia = true;
        if ($this->currentStep === 4) $this->omitir_socioeconomico = true;
        if ($this->currentStep === 5) $this->omitir_morfologia = true;

        $this->resetErrorBag();
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        } else {
            $this->guardar();
        }
    }

    public function validateAllSteps()
    {
        $reglas = [
            'nacionalidad_id' => $this->tipoRegistro === 'cedulado' ? 'required|exists:nacionalidads,id' : 'nullable|exists:nacionalidads,id',
            'cedula' => $this->tipoRegistro === 'cedulado' ? ['required', 'numeric', 'digits_between:6,11', Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()] : 'nullable',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'nullable|exists:generos,id',
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|numeric|digits_between:6,8',
            'comunidad_id' => 'nullable|exists:comunidads,id',
            'direccion' => 'nullable|string|max:150',
            'foto_perfil' => 'nullable|image|max:2048',

            'disciplinas_atleta' => 'required|array|min:1',
            'disciplinas_atleta.*' => 'exists:disciplinas,id',
            'entrenadores_atleta.*.entrenador_id' => 'nullable|exists:entrenadors,id',
        ];

        if (!$this->omitir_academia) {
            $reglas['nombre_institucion'] = 'required|string|max:100';
            $reglas['nivel_academico'] = 'required|string|max:30';
        }

        if (!$this->omitir_socioeconomico || !$this->es_mayor_de_edad) {
            foreach ($this->representantes_atleta as $index => $rep) {
                if (!empty($rep['nombre'])) {
                    $reglas["representantes_atleta.{$index}.cedula"] = [
                        'nullable', 'numeric', 'digits_between:6,11',
                        Rule::unique('personas', 'cedula')->ignore($rep['personaId'])->withoutTrashed(),
                        function ($attribute, $value, $fail) {
                            if (!empty($value) && !empty($this->cedula) && $value == $this->cedula) {
                                $fail('El atleta no puede ser registrado como su propio representante.');
                            }
                        }
                    ];
                    $reglas["representantes_atleta.{$index}.nombre"] = 'required|string|max:100';
                    $reglas["representantes_atleta.{$index}.apellido"] = 'required|string|max:100';
                    $reglas["representantes_atleta.{$index}.parentesco"] = 'required|string|max:50';
                }
            }
        }

        if (!$this->omitir_morfologia) {
            $reglas['estatura'] = 'nullable|numeric|min:0.5|max:3.0';
            $reglas['peso']     = 'nullable|numeric|min:0|max:300';
            $reglas['talla_zapato']   = 'nullable|string|max:10';
            $reglas['talla_mono']     = 'nullable|string|max:10';
            $reglas['talla_franela']  = 'nullable|string|max:10';
            $reglas['talla_short']    = 'nullable|string|max:10';
            $reglas['talla_chaqueta'] = 'nullable|string|max:10';
            $reglas['especificacion_alergia'] = 'nullable|string|max:255';
        }

        $this->validate($reglas, [
            'disciplinas_atleta.required' => 'Debe seleccionar al menos una disciplina deportiva.'
        ]);
    }

        public function validateStep()
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'nacionalidad_id' => $this->tipoRegistro === 'cedulado' ? 'required|exists:nacionalidads,id' : 'nullable|exists:nacionalidads,id',
                'cedula' => $this->tipoRegistro === 'cedulado' ? ['required', 'numeric', 'digits_between:6,11', Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()] : 'nullable',
                'nombre' => 'required|string|max:100',
                'apellido' => 'required|string|max:100',
                'fecha_nacimiento' => 'required|date|before:today',
                'genero_id' => 'nullable|exists:generos,id',
                'prefijo_id' => 'nullable|exists:prefijos,id',
                'telefono' => 'nullable|numeric|digits_between:6,8',
                'comunidad_id' => 'nullable|exists:comunidads,id',
                'direccion' => 'nullable|string|max:150',
                'foto_perfil' => 'nullable|image|max:2048',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'disciplinas_atleta' => 'required|array|min:1',
                'disciplinas_atleta.*' => 'exists:disciplinas,id',
                'entrenadores_atleta.*.entrenador_id' => 'nullable|exists:entrenadors,id',
            ], [
                'disciplinas_atleta.required' => 'Debe seleccionar al menos una disciplina deportiva.'
            ]);
        } elseif ($this->currentStep === 3) {
            $this->validate([
                'nombre_institucion' => 'required|string|max:100',
                'nivel_academico' => 'required|string|max:30',
            ]);
        } elseif ($this->currentStep === 4) {
            $reglas = [];
            foreach ($this->representantes_atleta as $index => $rep) {
                if (!empty($rep['nombre'])) {
                    $reglas["representantes_atleta.{$index}.cedula"] = [
                        'nullable', 'numeric', 'digits_between:6,11',
                        Rule::unique('personas', 'cedula')->ignore($rep['personaId'])->withoutTrashed(),
                        function ($attribute, $value, $fail) {
                            if (!empty($value) && !empty($this->cedula) && $value == $this->cedula) {
                                $fail('El atleta no puede ser registrado como su propio representante.');
                            }
                        }
                    ];
                    $reglas["representantes_atleta.{$index}.nombre"] = 'required|string|max:100';
                    $reglas["representantes_atleta.{$index}.apellido"] = 'required|string|max:100';
                    $reglas["representantes_atleta.{$index}.parentesco"] = 'required|string|max:50';
                }
            }
            $this->validate($reglas);
        } elseif ($this->currentStep === 5) {
            $this->validate([
                'estatura' => 'nullable|numeric|min:0.5|max:3.0',
                'peso'     => 'nullable|numeric|min:0|max:300',
                'talla_zapato'   => 'nullable|string|max:10',
                'talla_mono'     => 'nullable|string|max:10',
                'talla_franela'  => 'nullable|string|max:10',
                'talla_short'    => 'nullable|string|max:10',
                'talla_chaqueta' => 'nullable|string|max:10',
                'especificacion_alergia' => 'nullable|string|max:255',
            ]);
        }
    }

    public function verificarSalida()
    {
        $tieneDatos = $this->currentStep > 1 ||
                      !empty($this->cedula) ||
                      !empty($this->nombre) ||
                      !empty($this->apellido) ||
                      !empty($this->fecha_nacimiento);

        if ($this->tipoRegistro !== null && $tieneDatos) {
            $this->dispatch('abrir-modal-confirmar-salida', ruta: 'personas.atletas.index');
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
        try {
            $this->validateAllSteps();
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errores = array_keys($e->validator->errors()->toArray());
            
            $camposPorPaso = [
                1 => ['nacionalidad_id', 'cedula', 'nombre', 'apellido', 'fecha_nacimiento', 'genero_id', 'prefijo_id', 'telefono', 'comunidad_id', 'direccion', 'foto_perfil'],
                2 => ['disciplinas_atleta', 'entrenadores_atleta'],
                3 => ['nombre_institucion', 'nivel_academico', 'grado', 'turno', 'maestro_guia'],
                4 => ['representantes_atleta'],
                5 => ['estatura', 'peso', 'talla_zapato', 'talla_mono', 'talla_franela', 'talla_short', 'talla_chaqueta', 'alergico_medicamentos', 'especificacion_alergia'],
            ];

            foreach ($camposPorPaso as $paso => $campos) {
                foreach ($errores as $error) {
                    foreach ($campos as $campo) {
                        if (str_starts_with($error, $campo)) {
                            $this->currentStep = $paso;
                            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: "Error detectado en el Paso {$paso}. Revisa los campos marcados en rojo.");
                            throw $e;
                        }
                    }
                }
            }
            
            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: 'Existen errores de validación en el formulario.');
            throw $e;
        }

        $data = $this->all();
        $data['persona_id'] = $this->personaId; 
        
        try {
            $atleta = $this->atletaService->registrarAtleta($data);
            
            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Expediente del Atleta creado con éxito.');
            return $this->redirectRoute('personas.atletas.index', navigate: true);
            
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'Error interno al registrar: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.personas.atleta.create')->layout('layouts.app');
    }
}