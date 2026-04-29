<?php

namespace App\Livewire\Actividades\EscuelasClubes;

use App\Models\Escuelas_Clubes;
use App\Models\Comunidad;
use App\Models\Parroquia;
use App\Models\Disciplina;
use App\Models\Entrenador;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\DB;

class Create extends Component
{
    use WithFileUploads;

    public $currentStep = 1;
    public $totalSteps = 3;

    // --- PASO 1: CLASIFICACIÓN E IDENTIFICACIÓN ---
    public $tipo = 'club';
    public $sector = 'publico';
    public $nombre_escuela;
    public $identificador_legal;
    public $descripcion;
    public $fecha_fundacion;
    public $logo_url;

    // --- PASO 2: UBICACIÓN Y CONTACTO ---
    public $comunidad_id;
    public $direccion;
    public $telefono_contacto;
    public $correo_contacto;

    // --- PASO 3: PERFIL DEPORTIVO (Múltiples) ---
    public $encargado_id; // Director General
    public $disciplinas_club = []; // Arreglo para Checkboxes
    public $entrenadores_club = []; // Arreglo dinámico para múltiples entrenadores

    // --- COLECCIONES ---
    public $disciplinas_collection = [];
    public $entrenadores_collection = [];

    // --- VARIABLES MODAL COMUNIDAD ---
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
        $this->disciplinas_collection = Disciplina::orderBy('nombre_disciplina', 'asc')->get();
        $this->entrenadores_collection = Entrenador::with(['persona', 'disciplina'])->get();
        
        // Iniciamos con un entrenador vacío por defecto
        $this->entrenadores_club = [['entrenador_id' => '', 'rol' => 'Entrenador Principal']];
    }

    #[Computed]
    public function comunidades()
    {
        return Comunidad::with('parroquia')->when($this->searchComunidad, function($query) {
            $query->whereRaw('LOWER(comunidad) LIKE ?', ['%' . strtolower($this->searchComunidad) . '%']);
        })->orderBy('comunidad', 'asc')->get();
    }

    // --- GESTIÓN DINÁMICA DE ENTRENADORES ---
    public function addEntrenador() 
    { 
        $this->entrenadores_club[] = ['entrenador_id' => '', 'rol' => '']; 
    }
    
    public function removeEntrenador($index) 
    { 
        unset($this->entrenadores_club[$index]); 
        $this->entrenadores_club = array_values($this->entrenadores_club); 
    }

    // --- NAVEGACIÓN Y VALIDACIÓN DEL STEPPER ---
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
                'tipo' => 'required|in:escuela_deportiva,club,institucion_educativa,empresa,organizacion_comunal,otro',
                'sector' => 'required|in:publico,privado,mixto',
                'nombre_escuela' => 'required|string|max:255',
                'identificador_legal' => 'nullable|string|max:50',
                'descripcion' => 'nullable|string|max:500',
                'fecha_fundacion' => 'nullable|date|before_or_equal:today',
                'logo_url' => 'nullable|image|max:2048',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'comunidad_id' => 'nullable|exists:comunidads,id',
                'direccion' => 'nullable|string|max:255',
                'telefono_contacto' => 'nullable|string|max:20',
                'correo_contacto' => 'nullable|email|max:100',
            ]);
        } elseif ($this->currentStep === 3) {
            $this->validate([
                'encargado_id' => 'nullable|exists:entrenadors,id',
                'disciplinas_club' => 'nullable|array',
                'disciplinas_club.*' => 'exists:disciplinas,id',
                'entrenadores_club.*.entrenador_id' => 'nullable|exists:entrenadors,id',
                'entrenadores_club.*.rol' => 'nullable|string|max:100',
            ]);
        }
    }

    public function guardar()
    {
        $this->validateStep();

        DB::transaction(function () {
            $rutaLogo = null;
            if ($this->logo_url) {
                $rutaLogo = $this->logo_url->store('logos/instituciones', 'public');
            }

            // 1. Crear el Club/Institución
            $club = Escuelas_Clubes::create([
                'tipo' => $this->tipo,
                'sector' => $this->sector,
                'nombre_escuela' => $this->nombre_escuela,
                'identificador_legal' => $this->identificador_legal,
                'descripcion' => $this->descripcion,
                'comunidad_id' => $this->comunidad_id,
                'direccion' => $this->direccion,
                'telefono_contacto' => $this->telefono_contacto,
                'correo_contacto' => $this->correo_contacto,
                'fecha_fundacion' => $this->fecha_fundacion,
                'encargado_id' => $this->encargado_id ?: null,
                'logo_url' => $rutaLogo,
                'estatus' => 'activo'
            ]);

            // 2. Sincronizar Múltiples Disciplinas (Tabla Pivote)
            if (!empty($this->disciplinas_club)) {
                $club->disciplinas()->sync($this->disciplinas_club);
            }

            // 3. Sincronizar Múltiples Entrenadores con su Rol (Tabla Pivote)
            $entrenadoresSync = [];
            foreach ($this->entrenadores_club as $ent) {
                if (!empty($ent['entrenador_id'])) {
                    $entrenadoresSync[$ent['entrenador_id']] = ['rol' => $ent['rol'] ?? 'Entrenador'];
                }
            }
            if (count($entrenadoresSync) > 0) {
                $club->entrenadores()->sync($entrenadoresSync);
            }
        });

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Institución / Club registrado exitosamente.');
        $this->redirectRoute('actividades.escuelas.index', navigate: true);
    }

    // --- MÉTODOS DEL MODAL DE COMUNIDAD RÁPIDA ---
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
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Comunidad registrada y seleccionada.');
    }

    public function render()
    {
        return view('livewire.actividades.escuelas-clubes.create')->layout('layouts.app');
    }
}
