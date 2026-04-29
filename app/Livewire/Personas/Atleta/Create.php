<?php

namespace App\Livewire\Personas\Atleta;

use App\Models\Atleta;
use App\Models\AtletaAcademia;
use App\Models\AtletaMorfologico;
use App\Models\AtletaSocioEconomico;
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
use App\Models\Escuelas_Clubes;
use App\Models\Representante;
use App\Models\Comunidad;
use App\Models\Parroquia;
use Livewire\Attributes\Computed;
use Carbon\Carbon;

class Create extends Component
{
    use WithFileUploads;

    public $currentStep = 1;
    public $totalSteps = 5;

    public $nacionalidad_collection, $genero_collection, $prefijo_collection;
    public $disciplina_collection, $escuela_club_collection, $entrenador_collection;

    // PASO 1
    public $nacionalidad_id, $cedula, $nombre, $apellido, $correo, $fecha_nacimiento;
    public $genero_id, $prefijo_id, $telefono, $comunidad_id, $direccion, $foto_perfil;
    public $personaExiste = false, $personaId = null;

    // PASO 2 (Modificado para múltiples disciplinas)
    public $disciplinas_atleta = []; // Ahora es un Array
    public $escuela_club_id, $observaciones;
    public $entrenadores_atleta = []; 

    // PASO 3
    public $omitir_academia = false;
    public $nivel_academico, $nombre_institucion, $grado, $turno, $maestro_guia;

    // PASO 4
    public $omitir_socioeconomico = false;
    public $representantes_atleta = [];
    public $numero_hermanos = 0, $condicion_vivienda, $material_vivienda;
    public $ingreso_familiar_mensual, $numero_automoviles = 0;

    // PASO 5
    public $omitir_morfologia = false;
    public $estatura, $peso, $talla_zapato, $talla_mono, $talla_franela;
    public $talla_short, $talla_chaqueta, $alergico_medicamentos = false, $especificacion_alergia;

    public $crearUsuario = false;
    public $searchComunidad = '';

    public $modalComunidad = false;
    public $mostrarFormParroquia = false;
    public $parroquias_collection = [];
    public $nueva_parroquia_nombre = '';
    public $nueva_parroquia_descripcion = '';
    public $nueva_parroquia_id = '';
    public $nueva_comunidad_nombre = '';
    public $nueva_comunidad_descripcion = '';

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
        $this->escuela_club_collection = Escuelas_Clubes::all();
        $this->entrenador_collection = Entrenador::with(['persona', 'disciplina'])->get();
    }

    #[Computed]
    public function comunidades()
    {
        return Comunidad::with('parroquia')->when($this->searchComunidad, function($query) {
            $query->whereRaw('LOWER(comunidad) LIKE ?', ['%' . strtolower($this->searchComunidad) . '%']);
        })->orderBy('comunidad', 'asc')->get();
    }

    public function abrirModalComunidad()
    {
        $this->parroquias_collection = Parroquia::orderBy('parroquia', 'asc')->get();
        $this->reset(['nueva_parroquia_nombre', 'nueva_parroquia_descripcion', 'nueva_parroquia_id', 'nueva_comunidad_nombre', 'nueva_comunidad_descripcion', 'mostrarFormParroquia']);
        $this->resetErrorBag();
        $this->modalComunidad = true;
    }

    public function guardarParroquiaRapida()
    {
        $this->validate([
            'nueva_parroquia_nombre' => 'required|string|max:100|unique:parroquias,parroquia',
            'nueva_parroquia_descripcion' => 'nullable|string|max:255',
        ]);

        $parroquia = Parroquia::create([
            'parroquia' => $this->nueva_parroquia_nombre,
            'descripcion' => $this->nueva_parroquia_descripcion
        ]);

        $this->parroquias_collection = Parroquia::orderBy('parroquia', 'asc')->get();
        $this->nueva_parroquia_id = $parroquia->id;
        $this->mostrarFormParroquia = false;
        
        $this->reset(['nueva_parroquia_nombre', 'nueva_parroquia_descripcion']);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Parroquia creada y seleccionada.');
    }

    public function guardarComunidadRapida()
    {
        $this->validate([
            'nueva_parroquia_id' => 'required|exists:parroquias,id',
            'nueva_comunidad_nombre' => 'required|string|max:100|unique:comunidads,comunidad',
            'nueva_comunidad_descripcion' => 'nullable|string|max:255',
        ]);

        $comunidad = Comunidad::create([
            'parroquia_id' => $this->nueva_parroquia_id,
            'comunidad' => $this->nueva_comunidad_nombre,
            'descripcion' => $this->nueva_comunidad_descripcion
        ]);

        $this->comunidad_id = $comunidad->id;
        $this->searchComunidad = '';
        
        $this->modalComunidad = false;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Comunidad registrada y autoseleccionada exitosamente.');
    }

    // --- PROPIEDADES COMPUTADAS ---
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

    // --- MÉTODOS ATLETA ---
    public function updatedCedula($value)
    {
        if (empty($value)) { $this->personaExiste = false; $this->personaId = null; return; }
        $persona = Persona::with(['atleta', 'telefono'])->where('cedula', $value)->first();
        if ($persona) {
            if ($persona->atleta) {
                $this->addError('cedula', 'Esta persona ya es un Atleta activo.');
                return;
            }
            $this->personaExiste = true;
            $this->personaId = $persona->id;
            
            // Extracción segura del teléfono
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
            ]);
        }
    }

    // --- GESTIÓN DINÁMICA DE ENTRENADORES ---
    public function addEntrenador() { $this->entrenadores_atleta[] = ['entrenador_id' => '', 'rol' => '']; }
    public function removeEntrenador($index) {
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

    // --- NAVEGACIÓN Y VALIDACIÓN ---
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

    public function validateStep()
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'nacionalidad_id' => 'required|exists:nacionalidads,id',
                'cedula' => ['nullable', 'numeric', 'digits_between:6,11', Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()],
                'nombre' => 'required|string|max:100', 'apellido' => 'required|string|max:100',
                'fecha_nacimiento' => 'required|date|before:today',
                'genero_id' => 'nullable|exists:generos,id',
                'prefijo_id' => 'nullable|exists:prefijos,id',
                'telefono' => 'nullable|numeric|digits_between:6,8',
                'comunidad_id' => 'nullable|exists:comunidads,id',
                'direccion' => 'nullable|string|max:150',
                'foto_perfil' => 'nullable|image|max:2048',
            ]);
        } 
        elseif ($this->currentStep === 2) {
            $this->validate([
                'disciplinas_atleta' => 'required|array|min:1', // Obligatorio elegir al menos 1
                'disciplinas_atleta.*' => 'exists:disciplinas,id',
                'entrenadores_atleta.*.entrenador_id' => 'nullable|exists:entrenadors,id',
            ], [
                'disciplinas_atleta.required' => 'Debe seleccionar al menos una disciplina deportiva.'
            ]);
        } 
        elseif ($this->currentStep === 3) {
            $this->omitir_academia = false;
            $this->validate([
                'nombre_institucion' => 'required|string|max:100', 'nivel_academico' => 'required|string|max:30',
            ]);
        } 
        elseif ($this->currentStep === 4) {
            if (!$this->es_mayor_de_edad) { $this->omitir_socioeconomico = false; }
            
            $reglas = ['condicion_vivienda' => 'nullable|string|max:100'];
            foreach ($this->representantes_atleta as $index => $rep) {
                $reglas["representantes_atleta.{$index}.cedula"] = [
                    'nullable', 'numeric', 'digits_between:6,11', Rule::unique('personas', 'cedula')->ignore($rep['personaId'])->withoutTrashed(),
                    function ($attribute, $value, $fail) {
                        if (!empty($value) && $value === $this->cedula) {
                            $fail('El atleta no puede ser registrado como su propio representante.');
                        }
                    }
                ];
                $reglas["representantes_atleta.{$index}.nombre"] = 'required|string|max:100';
                $reglas["representantes_atleta.{$index}.apellido"] = 'required|string|max:100';
                $reglas["representantes_atleta.{$index}.parentesco"] = 'required|string|max:50';
            }
            
            $this->validate($reglas);
        } 
        elseif ($this->currentStep === 5) {
            $this->omitir_morfologia = false;
            $this->validate([
                'peso' => 'nullable|numeric', 'estatura' => 'nullable|numeric',
                'especificacion_alergia' => 'required_if:alergico_medicamentos,true',
            ]);
        }
    }

    public function guardar()
    {
        $this->validateStep();

        DB::transaction(function () {
            
            // 1. PERSONA DEL ATLETA Y TELÉFONO
            $rutaFoto = $this->foto_perfil ? $this->foto_perfil->store('perfiles/atletas', 'public') : null;
            
            $datosPersona = [
                'nacionalidad_id' => $this->nacionalidad_id, 'cedula' => $this->cedula,
                'nombre' => $this->nombre, 'apellido' => $this->apellido,
                'correo' => $this->correo, 'fecha_nacimiento' => $this->fecha_nacimiento,
                'genero_id' => $this->genero_id,
                'comunidad_id' => $this->comunidad_id, 'direccion' => $this->direccion,
            ];
            
            if ($rutaFoto) $datosPersona['foto_perfil'] = $rutaFoto;

            if ($this->personaExiste) {
                $personaAtleta = Persona::findOrFail($this->personaId);
                $personaAtleta->update($datosPersona);
            } else {
                $personaAtleta = Persona::create($datosPersona);
            }

            // Guardar Teléfono del Atleta
            if (!empty($this->telefono) && !empty($this->prefijo_id)) {
                $personaAtleta->telefono()->updateOrCreate(
                    ['persona_id' => $personaAtleta->id], 
                    ['prefijo_id' => $this->prefijo_id, 'numero' => $this->telefono]
                );
            } elseif (empty($this->telefono) && empty($this->prefijo_id)) {
                $personaAtleta->telefono()->delete();
            }

            // 2. CUENTA DE USUARIO
            if ($this->crearUsuario && $this->tiene_edad_para_cuenta && !empty($this->cedula)) {
                
                $user = User::withTrashed()->where('persona_id', $personaAtleta->id)->first();
                
                if (!$user) {
                    $user = User::create([
                        'persona_id' => $personaAtleta->id, 
                        'password' => Hash::make($this->cedula),
                        'primera_sesion' => false, 
                        'cambiar_contrasena' => false, 
                    ]);
                } elseif ($user->trashed()) {
                    $user->restore(); 
                    $user->update([
                        'password' => Hash::make($this->cedula), 
                        'cambiar_contrasena' => false
                    ]);
                }
                
                if (!$user->hasRole('atleta')) {
                    $user->assignRole('atleta');
                }
            }

            // 3. ATLETA, MÚLTIPLES DISCIPLINAS Y ENTRENADORES
            $atleta = Atleta::create([
                'persona_id' => $personaAtleta->id,
                'escuela_club_id' => $this->escuela_club_id ?: null, 
                'observaciones' => $this->observaciones,
            ]);

            // Sincronizar las disciplinas en la tabla pivote
            $atleta->disciplinas()->sync($this->disciplinas_atleta);

            // Sincronizar Entrenadores
            $entrenadoresSync = [];
            foreach ($this->entrenadores_atleta as $ent) {
                if (!empty($ent['entrenador_id'])) {
                    $entrenadoresSync[$ent['entrenador_id']] = ['rol' => $ent['rol'] ?? 'Principal'];
                }
            }
            if(count($entrenadoresSync) > 0) $atleta->entrenadores()->sync($entrenadoresSync);

            // 4. ACADEMIA
            if (!$this->omitir_academia) {
                AtletaAcademia::create([
                    'atleta_id' => $atleta->id, 'nivel_academico' => $this->nivel_academico,
                    'nombre_institucion' => $this->nombre_institucion, 'grado' => $this->grado,
                    'turno' => $this->turno, 'maestro_guia' => $this->maestro_guia,
                ]);
            }

            // 5. MÚLTIPLES REPRESENTANTES Y SUS TELÉFONOS
            if (!$this->omitir_socioeconomico) {
                
                foreach ($this->representantes_atleta as $repInput) {
                    
                    $datosRep = [
                        'nacionalidad_id' => $repInput['nacionalidad_id'], 'cedula' => $repInput['cedula'],
                        'nombre' => $repInput['nombre'], 'apellido' => $repInput['apellido'],
                    ];

                    if ($repInput['personaExiste']) {
                        $repPersona = Persona::findOrFail($repInput['personaId']);
                        $repPersona->update($datosRep);
                    } else {
                        $repPersona = Persona::create($datosRep);
                    }

                    // Guardar teléfono del Representante
                    if (!empty($repInput['telefono']) && !empty($repInput['prefijo_id'])) {
                        $repPersona->telefono()->updateOrCreate(
                            ['persona_id' => $repPersona->id], 
                            ['prefijo_id' => $repInput['prefijo_id'], 'numero' => $repInput['telefono']]
                        );
                    }

                    $representante = Representante::firstOrCreate(
                        ['persona_id' => $repPersona->id],
                        ['profesion_oficio' => $repInput['profesion_oficio']]
                    );

                    $atleta->representantes()->attach($representante->id, [
                        'parentesco' => $repInput['parentesco'],
                        'es_representante_legal' => $repInput['es_representante_legal'] ? true : false,
                    ]);
                }
            }

            // 6. MORFOLOGÍA
            if (!$this->omitir_morfologia) {
                AtletaMorfologico::create([ 
                    'atleta_id' => $atleta->id, 'estatura' => $this->estatura, 'peso' => $this->peso,
                    'talla_zapato' => $this->talla_zapato, 'talla_mono' => $this->talla_mono,
                    'talla_franela' => $this->talla_franela, 'talla_short' => $this->talla_short,
                    'talla_chaqueta' => $this->talla_chaqueta, 'alergico_medicamentos' => $this->alergico_medicamentos,
                    'especificacion_alergia' => $this->alergico_medicamentos ? $this->especificacion_alergia : null,
                ]);
            }
        });

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Expediente del Atleta creado con éxito.');
        $this->redirectRoute('personas.atletas.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.personas.atleta.create')->layout('layouts.app');
    }
}