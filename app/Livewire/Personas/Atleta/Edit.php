<?php

namespace App\Livewire\Personas\Atleta;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Genero;
use App\Models\Nacionalidad;
use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\Disciplina;
use App\Models\Entrenador;
use App\Models\Escuelas_Clubes;
use App\Models\Comunidad;
use App\Models\Parroquia;
use Livewire\Attributes\Computed;
use App\Models\Representante;
use Carbon\Carbon;
use Livewire\Attributes\On;

class Edit extends Component
{
    use WithFileUploads;

    public $abierto = false;
    public $currentStep = 1;
    public $totalSteps = 5;

    public $personaId, $atletaId;

    // --- COLECCIONES ---
    public $nacionalidad_collection, $genero_collection, $prefijo_collection;
    public $disciplina_collection, $escuela_club_collection, $entrenador_collection;

    // --- PASO 1: PERSONALES ---
    public $nacionalidad_id, $cedula, $nombre, $apellido, $correo, $fecha_nacimiento;
    public $genero_id, $prefijo_id, $telefono, $comunidad_id, $direccion, $foto_perfil, $foto_perfil_nueva;

    // --- PASO 2: DEPORTIVOS (Modificado a Array) ---
    public $disciplinas_atleta = []; 
    public $escuela_club_id, $observaciones;
    public $entrenadores_atleta = [];

    // --- PASO 3: ACADEMIA ---
    public $nivel_academico, $nombre_institucion, $grado, $turno, $maestro_guia;

    // --- PASO 4: SOCIOECONÓMICO Y FAMILIARES ---
    public $representantes_atleta = [];
    public $numero_hermanos = 0, $condicion_vivienda, $material_vivienda;
    public $ingreso_familiar_mensual, $numero_automoviles = 0;

    // --- PASO 5: MORFOLOGÍA ---
    public $estatura, $peso, $talla_zapato, $talla_mono, $talla_franela;
    public $talla_short, $talla_chaqueta, $alergico_medicamentos = false, $especificacion_alergia;

    public $modalComunidad = false;
    public $mostrarFormParroquia = false;
    public $parroquias_collection = [];
    public $nueva_parroquia_nombre = '';
    public $nueva_parroquia_descripcion = '';
    public $nueva_parroquia_id = '';
    public $nueva_comunidad_nombre = '';
    public $nueva_comunidad_descripcion = '';

    public $searchComunidad = '';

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
        $this->escuela_club_collection = Escuelas_Clubes::all();
        $this->entrenador_collection = Entrenador::with('persona', 'disciplina')->get();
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

        $parroquia = Parroquia::create(['parroquia' => $this->nueva_parroquia_nombre, 'descripcion' => $this->nueva_parroquia_descripcion]);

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

        $comunidad = Comunidad::create(['parroquia_id' => $this->nueva_parroquia_id, 'comunidad' => $this->nueva_comunidad_nombre, 'descripcion' => $this->nueva_comunidad_descripcion]);

        $this->comunidad_id = $comunidad->id;
        $this->searchComunidad = ''; 
        $this->modalComunidad = false;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Comunidad registrada exitosamente.');
    }

    #[On('editar-atleta')]
    public function cargarDatos($id)
    {
        $this->resetValidation();
        $this->currentStep = 1;
        $this->foto_perfil_nueva = null;

        $persona = Persona::with([
            'comunidad.parroquia',
            'telefono', // Agregamos la relación teléfono
            'atleta.escuelaClub', 
            'atleta.disciplinas', // Agregamos la relación disciplinas
            'atleta.entrenadores',
            'atleta.academia', 
            'atleta.socioeconomico', 
            'atleta.morfologico',
            'atleta.representantes.persona.telefono' // Agregamos teléfonos de representantes
        ])->findOrFail($id);

        $this->personaId = $persona->id;
        $this->atletaId = $persona->atleta->id;

        // Extracción segura del Teléfono Principal
        $telefonoPrincipal = $persona->telefono instanceof \Illuminate\Support\Collection ? $persona->telefono->first() : $persona->telefono;

        // PASO 1
        $this->fill([
            'nacionalidad_id' => $persona->nacionalidad_id, 
            'cedula' => $persona->cedula,
            'nombre' => $persona->nombre, 
            'apellido' => $persona->apellido,
            'correo' => $persona->correo, 
            'fecha_nacimiento' => $persona->fecha_nacimiento ? $persona->fecha_nacimiento->format('Y-m-d') : null,
            'genero_id' => $persona->genero_id, 
            'prefijo_id' => $telefonoPrincipal ? $telefonoPrincipal->prefijo_id : '',
            'telefono' => $telefonoPrincipal ? $telefonoPrincipal->numero : '', 
            'comunidad_id' => $persona->comunidad_id,
            'direccion' => $persona->direccion,
            'foto_perfil' => $persona->foto_perfil,
        ]);

        // PASO 2
        $this->escuela_club_id = $persona->atleta->escuela_club_id;
        $this->observaciones = $persona->atleta->observaciones;

        // Extraemos los IDs de las disciplinas a nuestro arreglo
        $this->disciplinas_atleta = $persona->atleta->disciplinas->pluck('id')->toArray();

        $this->entrenadores_atleta = [];
        foreach ($persona->atleta->entrenadores as $ent) {
            $this->entrenadores_atleta[] = ['entrenador_id' => $ent->id, 'rol' => $ent->pivot->rol];
        }
        if (empty($this->entrenadores_atleta)) $this->addEntrenador();

        // PASO 3
        if ($aca = $persona->atleta->academia) {
            $this->fill([
                'nivel_academico' => $aca->nivel_academico, 'nombre_institucion' => $aca->nombre_institucion,
                'grado' => $aca->grado, 'turno' => $aca->turno, 'maestro_guia' => $aca->maestro_guia,
            ]);
        } else {
            $this->reset(['nivel_academico', 'nombre_institucion', 'grado', 'turno', 'maestro_guia']);
        }

        // PASO 4
        if ($soc = $persona->atleta->socioeconomico) {
            $this->fill([
                'numero_hermanos' => $soc->numero_hermanos, 'condicion_vivienda' => $soc->condicion_vivienda,
                'material_vivienda' => $soc->material_vivienda, 'ingreso_familiar_mensual' => $soc->ingreso_familiar_mensual,
                'numero_automoviles' => $soc->numero_automoviles,
            ]);
        } else {
            $this->reset(['numero_hermanos', 'condicion_vivienda', 'material_vivienda', 'ingreso_familiar_mensual', 'numero_automoviles']);
        }

        $this->representantes_atleta = [];
        foreach ($persona->atleta->representantes as $rep) {
            
            // Extracción segura del Teléfono del Representante
            $telefonoRep = $rep->persona->telefono instanceof \Illuminate\Support\Collection ? $rep->persona->telefono->first() : $rep->persona->telefono;

            $this->representantes_atleta[] = [
                'representante_id' => $rep->id, 'personaId' => $rep->persona->id, 'personaExiste' => true,
                'nacionalidad_id' => $rep->persona->nacionalidad_id, 'cedula' => $rep->persona->cedula,
                'nombre' => $rep->persona->nombre, 'apellido' => $rep->persona->apellido,
                'prefijo_id' => $telefonoRep ? $telefonoRep->prefijo_id : '', 
                'telefono' => $telefonoRep ? $telefonoRep->numero : '',
                'profesion_oficio' => $rep->profesion_oficio, 'parentesco' => $rep->pivot->parentesco,
                'es_representante_legal' => (bool)$rep->pivot->es_representante_legal,
            ];
        }
        if (empty($this->representantes_atleta)) $this->addRepresentante();

        // PASO 5
        if ($mor = $persona->atleta->morfologico) {
            $this->fill([
                'estatura' => $mor->estatura, 'peso' => $mor->peso, 'talla_zapato' => $mor->talla_zapato,
                'talla_mono' => $mor->talla_mono, 'talla_franela' => $mor->talla_franela, 'talla_short' => $mor->talla_short,
                'talla_chaqueta' => $mor->talla_chaqueta, 'alergico_medicamentos' => (bool)$mor->alergico_medicamentos,
                'especificacion_alergia' => $mor->especificacion_alergia,
            ]);
        } else {
            $this->reset(['estatura', 'peso', 'talla_zapato', 'talla_mono', 'talla_franela', 'talla_short', 'talla_chaqueta', 'alergico_medicamentos', 'especificacion_alergia']);
        }

        $this->collections();
        $this->abierto = true;
    }

    // --- GESTIÓN DINÁMICA ---
    public function addEntrenador() { $this->entrenadores_atleta[] = ['entrenador_id' => '', 'rol' => '']; }
    public function removeEntrenador($index) { unset($this->entrenadores_atleta[$index]); $this->entrenadores_atleta = array_values($this->entrenadores_atleta); }
    
    public function addRepresentante() {
        $this->representantes_atleta[] = [
            'representante_id' => null, 'personaId' => null, 'personaExiste' => false,
            'nacionalidad_id' => '', 'cedula' => '', 'nombre' => '', 'apellido' => '',
            'prefijo_id' => '', 'telefono' => '', 'profesion_oficio' => '',
            'parentesco' => '', 'es_representante_legal' => false,
        ];
    }
    public function removeRepresentante($index) { unset($this->representantes_atleta[$index]); $this->representantes_atleta = array_values($this->representantes_atleta); }

    public function buscarRepresentante($index)
    {
        $cedulaRep = $this->representantes_atleta[$index]['cedula'] ?? '';
        
        if (!empty($cedulaRep) && !empty($this->cedula) && $cedulaRep === $this->cedula) {
            $this->addError("representantes_atleta.{$index}.cedula", 'El atleta no puede ser su propio representante.');
            return;
        }

        if (!empty($cedulaRep)) {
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

    // --- VALIDACIÓN ---
    public function validateStep()
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'nacionalidad_id' => 'required',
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
                'nombre_institucion' => 'nullable|string', 'nivel_academico' => 'nullable|string|max:20',
            ]);
        } elseif ($this->currentStep === 4) {
            $reglas = ['condicion_vivienda' => 'nullable|string'];
            foreach ($this->representantes_atleta as $index => $rep) {
                if(!empty($rep['nombre'])) {
                    $reglas["representantes_atleta.{$index}.cedula"] = [
                        'nullable', 'numeric', 'digits_between:6,11', Rule::unique('personas', 'cedula')->ignore($rep['personaId'])->withoutTrashed(),
                        function ($attribute, $value, $fail) { if ($value === $this->cedula) $fail('No puede ser su propio representante.'); }
                    ];
                    $reglas["representantes_atleta.{$index}.nombre"] = 'required|string|max:100';
                    $reglas["representantes_atleta.{$index}.parentesco"] = 'required|string|max:100';
                }
            }
            $this->validate($reglas);
        } elseif ($this->currentStep === 5) {
            $this->validate([
                'especificacion_alergia' => 'required_if:alergico_medicamentos,true',
            ]);
        }
    }

    public function actualizar()
    {
        $this->validateStep();

        DB::transaction(function () {
            
            $persona = Persona::findOrFail($this->personaId);
            
            if ($this->foto_perfil_nueva) {
                $rutaFoto = $this->foto_perfil_nueva->store('perfiles/atletas', 'public');
                $persona->foto_perfil = $rutaFoto;
            }

            // 1. Actualizar Datos Básicos
            $persona->update([
                'nacionalidad_id' => $this->nacionalidad_id, 'cedula' => $this->cedula,
                'nombre' => $this->nombre, 'apellido' => $this->apellido,
                'correo' => $this->correo, 'fecha_nacimiento' => $this->fecha_nacimiento,
                'genero_id' => $this->genero_id, 'comunidad_id' => $this->comunidad_id, 'direccion' => $this->direccion,
            ]);

            // Guardar Teléfono del Atleta normalizado
            if (!empty($this->telefono) && !empty($this->prefijo_id)) {
                $persona->telefono()->updateOrCreate(
                    ['persona_id' => $persona->id], 
                    ['prefijo_id' => $this->prefijo_id, 'numero' => $this->telefono]
                );
            } elseif (empty($this->telefono) && empty($this->prefijo_id)) {
                $persona->telefono()->delete();
            }

            // 2. ATLETA Y MÚLTIPLES DISCIPLINAS
            $persona->atleta->update([
                'escuela_club_id' => $this->escuela_club_id ?: null,
                'observaciones' => $this->observaciones,
            ]);

            $persona->atleta->disciplinas()->sync($this->disciplinas_atleta);

            // 2.1 ENTRENADORES (Sync)
            $entrenadoresSync = [];
            foreach ($this->entrenadores_atleta as $ent) {
                if (!empty($ent['entrenador_id'])) {
                    $entrenadoresSync[$ent['entrenador_id']] = ['rol' => $ent['rol'] ?? 'Principal'];
                }
            }
            $persona->atleta->entrenadores()->sync($entrenadoresSync);

            // 3. ACADEMIA
            if($this->nivel_academico) {
                $persona->atleta->academia()->updateOrCreate(
                    ['atleta_id' => $persona->atleta->id],
                    ['nivel_academico' => $this->nivel_academico, 'nombre_institucion' => $this->nombre_institucion, 'grado' => $this->grado, 'turno' => $this->turno, 'maestro_guia' => $this->maestro_guia]
                );
            }

            // 4. SOCIOECONÓMICO Y FAMILIARES
            if($this->condicion_vivienda || $this->ingreso_familiar_mensual) {
                $persona->atleta->socioeconomico()->updateOrCreate(
                    ['atleta_id' => $persona->atleta->id],
                    ['numero_hermanos' => $this->numero_hermanos ?: 0, 'condicion_vivienda' => $this->condicion_vivienda, 'material_vivienda' => $this->material_vivienda, 'ingreso_familiar_mensual' => $this->ingreso_familiar_mensual, 'numero_automoviles' => $this->numero_automoviles ?: 0]
                );
            }

            $representantesSync = [];
            foreach ($this->representantes_atleta as $repInput) {
                if (!empty($repInput['nombre'])) {
                    $repPersona = $repInput['personaExiste'] 
                        ? Persona::findOrFail($repInput['personaId'])->tap(function($p) use($repInput) {
                            $p->update(['nacionalidad_id' => $repInput['nacionalidad_id'], 'cedula' => $repInput['cedula'], 'nombre' => $repInput['nombre'], 'apellido' => $repInput['apellido']]);
                        })
                        : Persona::create(['nacionalidad_id' => $repInput['nacionalidad_id'], 'cedula' => $repInput['cedula'], 'nombre' => $repInput['nombre'], 'apellido' => $repInput['apellido']]);

                    // Guardar teléfono del Representante
                    if (!empty($repInput['telefono']) && !empty($repInput['prefijo_id'])) {
                        $repPersona->telefono()->updateOrCreate(
                            ['persona_id' => $repPersona->id], 
                            ['prefijo_id' => $repInput['prefijo_id'], 'numero' => $repInput['telefono']]
                        );
                    } elseif (empty($repInput['telefono']) && empty($repInput['prefijo_id'])) {
                        $repPersona->telefono()->delete();
                    }

                    $representante = Representante::firstOrCreate(
                        ['persona_id' => $repPersona->id],
                        ['profesion_oficio' => $repInput['profesion_oficio']]
                    );

                    $representantesSync[$representante->id] = ['parentesco' => $repInput['parentesco'], 'es_representante_legal' => $repInput['es_representante_legal'] ? true : false];
                }
            }
            $persona->atleta->representantes()->sync($representantesSync);

            // 5. MORFOLOGÍA
            $persona->atleta->morfologico()->updateOrCreate(
                ['atleta_id' => $persona->atleta->id],
                ['estatura' => $this->estatura, 'peso' => $this->peso, 'talla_zapato' => $this->talla_zapato, 'talla_mono' => $this->talla_mono, 'talla_franela' => $this->talla_franela, 'talla_short' => $this->talla_short, 'talla_chaqueta' => $this->talla_chaqueta, 'alergico_medicamentos' => $this->alergico_medicamentos, 'especificacion_alergia' => $this->alergico_medicamentos ? $this->especificacion_alergia : null]
            );
        });

        $this->abierto = false;
        $this->dispatch('atleta-actualizado');
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Expediente del atleta actualizado correctamente.');
    }

    public function render()
    {
        return view('livewire.personas.atleta.edit')->layout('layouts.app');
    }
}