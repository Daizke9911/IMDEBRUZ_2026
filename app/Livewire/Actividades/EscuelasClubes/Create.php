<?php

namespace App\Livewire\Actividades\EscuelasClubes;

use App\Models\Escuelas_Clubes;
use App\Models\Comunidad;
use App\Models\Parroquia;
use App\Models\Disciplina;
use App\Models\Entrenador;
use App\Models\Instalaciones;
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
    public $instalacion_id; // <-- CAMBIO APLICADO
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

    // --- VARIABLES MODAL INSTALACIÓN RÁPIDA ---
    public $searchInstalacion = '';
    public $modalInstalacion = false;
    public $comunidades_collection = []; // Para el select dentro del modal
    public $nueva_instalacion_nombre = '';
    public $nueva_instalacion_comunidad_id = '';
    public $nueva_instalacion_direccion = '';
    public $nueva_instalacion_descripcion = '';

    public function mount()
    {
        $this->disciplinas_collection = Disciplina::orderBy('nombre_disciplina', 'asc')->get();
        $this->entrenadores_collection = Entrenador::with(['persona', 'disciplina'])->get();
        
        // Iniciamos con un entrenador vacío por defecto
        $this->entrenadores_club = [['entrenador_id' => '', 'rol' => 'Entrenador Principal']];
    }

    // Buscador en tiempo real de Instalaciones
    #[Computed]
    public function instalaciones()
    {
        return Instalaciones::with('comunidad.parroquia')->when($this->searchInstalacion, function($query) {
            $query->whereRaw('LOWER(nombre_instalacion) LIKE ?', ['%' . strtolower($this->searchInstalacion) . '%']);
        })->orderBy('nombre_instalacion', 'asc')->get();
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
                'instalacion_id' => 'nullable|exists:instalaciones,id', // <-- VALIDACIÓN ACTUALIZADA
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
                'instalacion_id' => $this->instalacion_id ?: null, // <-- GUARDADO ACTUALIZADO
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

    // --- MÉTODOS DEL MODAL DE INSTALACIÓN RÁPIDA ---
    public function abrirModalInstalacion()
    {
        $this->comunidades_collection = Comunidad::orderBy('comunidad', 'asc')->get();
        $this->reset(['nueva_instalacion_nombre', 'nueva_instalacion_comunidad_id', 'nueva_instalacion_direccion', 'nueva_instalacion_descripcion']);
        $this->resetErrorBag();
        $this->modalInstalacion = true;
    }

    public function guardarInstalacionRapida()
    {
        $this->validate([
            'nueva_instalacion_nombre' => 'required|string|max:255',
            'nueva_instalacion_comunidad_id' => 'required|exists:comunidads,id',
            'nueva_instalacion_direccion' => 'nullable|string|max:255',
            'nueva_instalacion_descripcion' => 'nullable|string',
        ]);

        $instalacion = Instalaciones::create([
            'nombre_instalacion' => $this->nueva_instalacion_nombre,
            'comunidad_id' => $this->nueva_instalacion_comunidad_id,
            'direccion' => $this->nueva_instalacion_direccion,
            'descripcion' => $this->nueva_instalacion_descripcion,
        ]);

        $this->instalacion_id = $instalacion->id;
        $this->searchInstalacion = ''; 
        $this->modalInstalacion = false;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Instalación registrada y autoseleccionada.');
    }

    public function render()
    {
        return view('livewire.actividades.escuelas-clubes.create')->layout('layouts.app');
    }
}
