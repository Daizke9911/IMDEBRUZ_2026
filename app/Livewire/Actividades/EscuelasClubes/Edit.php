<?php

namespace App\Livewire\Actividades\EscuelasClubes;

use App\Models\Escuelas_Clubes;
use App\Models\Instalaciones;
use App\Models\Comunidad;
use App\Models\Disciplina;
use App\Models\Entrenador;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;

    public $abierto = false;
    public $currentStep = 1;
    public $totalSteps = 3;

    public $escuelaId;

    // --- PASO 1: CLASIFICACIÓN E IDENTIFICACIÓN ---
    public $tipo;
    public $sector;
    public $nombre_escuela;
    public $identificador_legal;
    public $descripcion;
    public $fecha_fundacion;
    public $logo_url;
    public $logo_url_nuevo;

    // --- PASO 2: UBICACIÓN Y CONTACTO ---
    public $instalacion_id; // <-- CAMBIO APLICADO
    public $direccion;
    public $telefono_contacto;
    public $correo_contacto;

    // --- PASO 3: PERFIL DEPORTIVO (Múltiples) ---
    public $encargado_id;
    public $disciplinas_club = []; 
    public $entrenadores_club = []; 

    // --- COLECCIONES ---
    public $disciplinas_collection = [];
    public $entrenadores_collection = [];

    // --- VARIABLES MODAL INSTALACIÓN RÁPIDA ---
    public $searchInstalacion = '';
    public $modalInstalacion = false;
    public $comunidades_collection = []; 
    public $nueva_instalacion_nombre = '';
    public $nueva_instalacion_comunidad_id = '';
    public $nueva_instalacion_direccion = '';
    public $nueva_instalacion_descripcion = '';

    public function mount()
    {
        $this->collections();
    }

    protected function collections()
    {
        $this->disciplinas_collection = Disciplina::orderBy('nombre_disciplina', 'asc')->get();
        $this->entrenadores_collection = Entrenador::with(['persona', 'disciplina'])->get();
    }

    #[Computed]
    public function instalaciones()
    {
        return Instalaciones::with('comunidad.parroquia')->when($this->searchInstalacion, function($query) {
            $query->whereRaw('LOWER(nombre_instalacion) LIKE ?', ['%' . strtolower($this->searchInstalacion) . '%']);
        })->orderBy('nombre_instalacion', 'asc')->get();
    }

    #[On('editar-escuela')]
    public function cargarDatos($id)
    {
        $this->resetValidation();
        $this->currentStep = 1;
        $this->logo_url_nuevo = null;
        $this->searchInstalacion = '';

        $escuela = Escuelas_Clubes::with(['disciplinas', 'entrenadores'])->findOrFail($id);
        
        $this->escuelaId = $escuela->id;

        // PASO 1 y 2
        $this->fill([
            'tipo' => $escuela->tipo,
            'sector' => $escuela->sector,
            'nombre_escuela' => $escuela->nombre_escuela,
            'identificador_legal' => $escuela->identificador_legal,
            'descripcion' => $escuela->descripcion,
            'fecha_fundacion' => $escuela->fecha_fundacion,
            'logo_url' => $escuela->logo_url,
            'instalacion_id' => $escuela->instalacion_id, // <-- CARGA ACTUALIZADA
            'direccion' => $escuela->direccion,
            'telefono_contacto' => $escuela->telefono_contacto,
            'correo_contacto' => $escuela->correo_contacto,
            'encargado_id' => $escuela->encargado_id,
        ]);

        // PASO 3: Extracción de Relaciones Muchos a Muchos
        $this->disciplinas_club = $escuela->disciplinas->pluck('id')->toArray();

        $this->entrenadores_club = [];
        foreach ($escuela->entrenadores as $ent) {
            $this->entrenadores_club[] = [
                'entrenador_id' => $ent->id,
                'rol' => $ent->pivot->rol
            ];
        }
        if (empty($this->entrenadores_club)) {
            $this->addEntrenador();
        }

        $this->collections();
        $this->abierto = true;
    }

    // --- GESTIÓN DINÁMICA DE ENTRENADORES ---
    public function addEntrenador() { $this->entrenadores_club[] = ['entrenador_id' => '', 'rol' => '']; }
    public function removeEntrenador($index) { 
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
                'logo_url_nuevo' => 'nullable|image|max:2048',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'instalacion_id' => 'nullable|exists:instalacions,id', // <-- VALIDACIÓN ACTUALIZADA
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

    public function actualizar()
    {
        $this->validateStep();

        DB::transaction(function () {
            $escuela = Escuelas_Clubes::findOrFail($this->escuelaId);

            if ($this->logo_url_nuevo) {
                if ($escuela->logo_url) { Storage::disk('public')->delete($escuela->logo_url); }
                $rutaLogo = $this->logo_url_nuevo->store('logos/instituciones', 'public');
                $escuela->logo_url = $rutaLogo;
            }

            // 1. Actualizar Datos Generales
            $escuela->update([
                'tipo' => $this->tipo,
                'sector' => $this->sector,
                'nombre_escuela' => $this->nombre_escuela,
                'identificador_legal' => $this->identificador_legal,
                'descripcion' => $this->descripcion,
                'instalacion_id' => $this->instalacion_id ?: null, // <-- ACTUALIZACIÓN APLICADA
                'direccion' => $this->direccion,
                'telefono_contacto' => $this->telefono_contacto,
                'correo_contacto' => $this->correo_contacto,
                'fecha_fundacion' => $this->fecha_fundacion,
                'encargado_id' => $this->encargado_id ?: null,
            ]);

            // 2. Sincronizar Disciplinas
            $escuela->disciplinas()->sync($this->disciplinas_club);

            // 3. Sincronizar Entrenadores y sus Roles
            $entrenadoresSync = [];
            foreach ($this->entrenadores_club as $ent) {
                if (!empty($ent['entrenador_id'])) {
                    $entrenadoresSync[$ent['entrenador_id']] = ['rol' => $ent['rol'] ?? 'Entrenador'];
                }
            }
            $escuela->entrenadores()->sync($entrenadoresSync);
        });

        $this->abierto = false;
        $this->dispatch('escuela-actualizada');
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Institución actualizada correctamente.');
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
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Instalación registrada y seleccionada.');
    }

    public function render()
    {
        return view('livewire.actividades.escuelas-clubes.edit')->layout('layouts.app');
    }
}
