<?php

namespace App\Livewire\Personas\Atleta;

use App\Services\Personas\AtletaService;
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
use App\Models\EscuelasClubes;
use App\Models\Comunidad;
use Livewire\Attributes\Computed;
use App\Models\Representante;
use Carbon\Carbon;
use Livewire\Attributes\On;

class Edit extends Component
{
    use WithFileUploads;

    protected $atletaService;
    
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

    // --- PASO 2: DEPORTIVOS ---
    public $disciplinas_atleta = []; 
    public $escuela_club_id, $observaciones;
    public $entrenadores_atleta = [];
    public $disciplinas_del_club = [];      // Nombres de disciplinas del club seleccionado
    public $disciplinas_ids_del_club = [];  // IDs de disciplinas del club seleccionado

    // --- PASO 3: ACADEMIA ---
    public $nivel_academico, $institucion_id, $grado, $turno;
    public $instituciones_educativas = [];

    // --- PASO 4: REPRESENTANTES (solo familiares, se eliminó socioeconómico) ---
    public $representantes_atleta = [];

// --- PASO 5: MORFOLOGÍA ---
    public $tipo_sangre, $lateralidad, $talla_zapato, $talla_mono, $talla_franela;
    public $talla_short, $talla_chaqueta, $alergico_medicamentos = false, $especificacion_alergia;

    public $searchComunidad = '';
    public $searchDisciplina = '';
    public $disciplina_seleccionada = '';

    public function boot(AtletaService $atletaService)
    {
        $this->atletaService = $atletaService;
    }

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
        $this->escuela_club_collection = EscuelasClubes::all();
        $this->entrenador_collection = Entrenador::with('persona', 'disciplina')->get();
        $this->instituciones_educativas = EscuelasClubes::whereHas('tipoOrganizacion', function ($q) {
            $q->where('nombre', 'Escuela Educativa'); 
        })->orderBy('nombre_escuela', 'asc')->get();
    }

    // --- Muestra las disciplinas del club seleccionado ---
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

    #[Computed]
    public function comunidades()
    {
        return Comunidad::with('parroquia')->when($this->searchComunidad, function($query) {
            $query->whereRaw('LOWER(comunidad) LIKE ?', ['%' . strtolower($this->searchComunidad) . '%']);
        })->orderBy('comunidad', 'asc')->get();
    }

    #[On('comunidad-creada')]
    public function actualizarComunidad($id)
    {
        $this->comunidad_id = $id;
        $this->searchComunidad = ''; 
    }

    #[On('disciplina-creada')]
    public function actualizarDisciplina($id)
    {
        $this->disciplina_collection = Disciplina::all();

        if (!in_array($id, $this->disciplinas_atleta)) {
            $this->disciplinas_atleta[] = (int) $id;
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

    #[On('editar-atleta')]
    public function cargarDatos($id)
    {
        $this->resetValidation();
        $this->currentStep = 1;
        $this->foto_perfil_nueva = null;

        $persona = Persona::with([
            'comunidad.parroquia',
            'telefono',
            'atleta.escuelasClubes.disciplinas', // Cargar disciplinas del club
            'atleta.disciplinas',
            'atleta.entrenadores',
            'atleta.academia',
            'atleta.morfologico',
            'atleta.representantes.persona.telefono'
        ])->findOrFail($id);

        $this->personaId = $persona->id;
        $this->atletaId = $persona->atleta->id;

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
        $primerClub = $persona->atleta->escuelasClubes->first();
        $this->escuela_club_id = $primerClub ? $primerClub->id : null;
        $this->observaciones = $persona->atleta->observaciones;
        $this->disciplinas_atleta = $persona->atleta->disciplinas->pluck('id')->toArray();

        // Cargar disciplinas del club seleccionado
        $this->updatedEscuelaClubId($this->escuela_club_id);

        $this->entrenadores_atleta = [];
        foreach ($persona->atleta->entrenadores as $ent) {
            $this->entrenadores_atleta[] = ['entrenador_id' => $ent->id, 'rol' => $ent->pivot->rol];
        }
        if (empty($this->entrenadores_atleta)) $this->addEntrenador();

        // PASO 3
        if ($aca = $persona->atleta->academia) {
            $this->fill([
                'nivel_academico' => $aca->nivel_academico,
                'institucion_id' => $aca->institucion_id,
                'grado' => $aca->grado,
                'turno' => $aca->turno,
            ]);
        } else {
            $this->reset(['nivel_academico', 'institucion_id', 'grado', 'turno']);
        }

        // PASO 4 – Representantes (se eliminó socioeconómico)
        $this->representantes_atleta = [];
        foreach ($persona->atleta->representantes as $rep) {
            $telefonoRep = $rep->persona->telefono instanceof \Illuminate\Support\Collection ? $rep->persona->telefono->first() : $rep->persona->telefono;
            $this->representantes_atleta[] = [
                'representante_id' => $rep->id,
                'personaId' => $rep->persona->id,
                'personaExiste' => true,
                'nacionalidad_id' => $rep->persona->nacionalidad_id,
                'cedula' => $rep->persona->cedula,
                'nombre' => $rep->persona->nombre,
                'apellido' => $rep->persona->apellido,
                'prefijo_id' => $telefonoRep ? $telefonoRep->prefijo_id : '',
                'telefono' => $telefonoRep ? $telefonoRep->numero : '',
                'profesion_oficio' => $rep->profesion_oficio,
                'parentesco' => $rep->pivot->parentesco,
                'es_representante_legal' => (bool)$rep->pivot->es_representante_legal,
            ];
        }
        if (empty($this->representantes_atleta)) $this->addRepresentante();

        // PASO 5
        if ($mor = $persona->atleta->morfologico) {
            $this->fill([
                'tipo_sangre' => $mor->tipo_sangre,
                'lateralidad' => $mor->lateralidad,
                'talla_zapato' => $mor->talla_zapato,
                'talla_mono' => $mor->talla_mono,
                'talla_franela' => $mor->talla_franela,
                'talla_short' => $mor->talla_short,
                'talla_chaqueta' => $mor->talla_chaqueta,
                'alergico_medicamentos' => (bool)$mor->alergico_medicamentos,
                'especificacion_alergia' => $mor->especificacion_alergia,
            ]);
        } else {
            $this->reset(['tipo_sangre', 'lateralidad', 'talla_zapato', 'talla_mono', 'talla_franela', 'talla_short', 'talla_chaqueta', 'alergico_medicamentos', 'especificacion_alergia']);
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
    public function removeRepresentante($index) 
    { 
        unset($this->representantes_atleta[$index]); 
        $this->representantes_atleta = array_values($this->representantes_atleta); 
    }

    public function buscarRepresentante($index)
    {
        $cedulaRep = $this->representantes_atleta[$index]['cedula'] ?? '';
        
        if (!empty($cedulaRep) && !empty($this->cedula) && $cedulaRep == $this->cedula) {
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
        $this->validateAllSteps();
        if ($this->currentStep < $this->totalSteps) $this->currentStep++;
    }

    public function previousStep()
    {
        $this->resetErrorBag();
        if ($this->currentStep > 1) $this->currentStep--;
    }

    // --- VALIDACIÓN ---
    public function validateAllSteps()
    {
        $reglas = [
            'nacionalidad_id' => 'required',
            'cedula' => ['nullable', 'numeric', 'digits_between:6,11', Rule::unique('personas', 'cedula')->ignore($this->personaId)->withoutTrashed()],
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'nullable|exists:generos,id',
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|numeric|digits_between:6,8',
            'comunidad_id' => 'nullable|exists:comunidades,id',
            'direccion' => 'nullable|string|max:150',
            'foto_perfil_nueva' => 'nullable|image|max:2048',

            'disciplinas_atleta' => 'required|array|min:1',
            'disciplinas_atleta.*' => 'exists:disciplinas,id',
            'entrenadores_atleta.*.entrenador_id' => 'nullable|exists:entrenadores,id',

            'institucion_id' => 'nullable|exists:escuelas_clubes,id',
            'nivel_academico' => 'nullable|string|max:30',

            'tipo_sangre' => 'nullable|string|max:3',
            'lateralidad' => 'nullable|in:Diestro,Zurdo,Ambidiestro',
            'talla_zapato'   => 'nullable|string|max:10',
            'talla_mono'     => 'nullable|string|max:10',
            'talla_franela'  => 'nullable|string|max:10',
            'talla_short'    => 'nullable|string|max:10',
            'talla_chaqueta' => 'nullable|string|max:10',
            'especificacion_alergia' => 'nullable|string|max:255',
        ];

        // Iteramos los representantes para validar cada uno dinámicamente
        foreach ($this->representantes_atleta as $index => $rep) {
            if (!empty($rep['nombre'])) {
                $reglas["representantes_atleta.{$index}.cedula"] = [
                    'nullable', 'numeric', 'digits_between:6,11',
                    Rule::unique('personas', 'cedula')->ignore($rep['personaId'])->withoutTrashed(),
                    function ($attribute, $value, $fail) {
                        if (!empty($value) && $value == $this->cedula) {
                            $fail('El atleta no puede ser registrado como su propio representante.');
                        }
                    }
                ];
                $reglas["representantes_atleta.{$index}.nombre"] = 'required|string|max:100';
                $reglas["representantes_atleta.{$index}.parentesco"] = 'required|string|max:100';
            }
        }

        $this->validate($reglas, [
            'disciplinas_atleta.required' => 'Debe seleccionar al menos una disciplina deportiva.'
        ]);
    }

    public function actualizar()
    {
        $this->update();
    }

    protected function update()
    {
        $this->validateAllSteps();

        try {
            $this->atletaService->actualizarAtleta($this->personaId, $this->all());
            $this->abierto = false;
            $this->dispatch('atleta-actualizado');
            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Expediente del atleta actualizado correctamente.');
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'Error: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.personas.atleta.edit')->layout('layouts.app');
    }
}