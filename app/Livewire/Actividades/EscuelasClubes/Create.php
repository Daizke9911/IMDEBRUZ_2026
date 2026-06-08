<?php

namespace App\Livewire\Actividades\EscuelasClubes;

use App\Models\EscuelasClubes;
use App\Models\Disciplina;
use App\Models\Entrenador;
use App\Models\Instalaciones;
use App\Models\NaturalezaJuridica;
use App\Models\TipoOrganizacion;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;

class Create extends Component
{
    use WithFileUploads;

    public $currentStep = 1;
    public $totalSteps = 3;

    // --- PASO 1: CLASIFICACIÓN E IDENTIFICACIÓN ---
    public $clubId;
    public $nombre_escuela;
    public $identificador_legal;
    public $tipo_organizacion_id;
    public $naturaleza_juridica_id;
    public $descripcion;
    public $fecha_fundacion;
    public $club_legal = false;
    public $logo_url;
    public $encargado_id;
    // --- PASO 2: UBICACIÓN Y CONTACTO ---
    public $instalacion_id;
    public $direccion;
    public $telefono_contacto;
    public $correo_contacto;

    // --- PASO 3: PERFIL DEPORTIVO (Múltiples) ---
    public $disciplinas_club = [];
    public $entrenadores_club = [];
    public $searchDisciplina = '';
    public $disciplina_seleccionada = '';

    // --- COLECCIONES ---
    public $disciplinas_collection = [];
    public $entrenadores_collection = [];
    public $tipos_organizacion_collection = [];
    public $naturalezas_juridicas_collection = [];

    // --- VARIABLES MODAL INSTALACIÓN RÁPIDA ---
    public $searchInstalacion = '';

    public function mount()
    {
        $this->disciplinas_collection = Disciplina::orderBy('nombre_disciplina', 'asc')->get();
        $this->entrenadores_collection = Entrenador::with(['persona', 'disciplina'])->get();
        $this->tipos_organizacion_collection = TipoOrganizacion::orderBy('nombre', 'asc')->get();
        $this->naturalezas_juridicas_collection = NaturalezaJuridica::orderBy('nombre', 'asc')->get();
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

    #[On('instalacion-creada')]
    public function instalacionCreada($id)
    {
        $this->instalacion_id = $id;
        $this->searchInstalacion = '';
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Instalación seleccionada automáticamente.');
    }

    #[On('entrenador-creado')]
    public function entrenadorCreado($id)
    {
        // Refrescar la colección de entrenadores para que aparezca en el select
        $this->entrenadores_collection = Entrenador::with(['persona', 'disciplina'])->get();
        // Seleccionar automáticamente el nuevo entrenador como encargado
        $this->encargado_id = $id;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Entrenador registrado y seleccionado como encargado.');
    }

    #[On('disciplina-creada')]
    public function actualizarDisciplina($id)
    {
        $this->searchDisciplina = '';
        if (!in_array($id, $this->disciplinas_club)) {
            $this->disciplinas_club[] = $id;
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

    public function updatedDisciplinaSeleccionada($value)
    {
        if (!empty($value) && !in_array($value, $this->disciplinas_club)) {
            $this->disciplinas_club[] = (int) $value;
        }
        $this->disciplina_seleccionada = '';
    }

    public function removerDisciplina($id)
    {
        $this->disciplinas_club = array_filter($this->disciplinas_club, function($val) use ($id) {
            return $val != $id;
        });
        $this->disciplinas_club = array_values($this->disciplinas_club);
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
                'tipo_organizacion_id' => 'required|exists:tipo_organizacions,id',
                'naturaleza_juridica_id' => 'required|exists:naturaleza_juridicas,id',
                'nombre_escuela' => 'required|string|max:255',
                'identificador_legal' => 'nullable|string|max:50',
                'descripcion' => 'nullable|string|max:500',
                'fecha_fundacion' => 'nullable|date|before_or_equal:today',
                'club_legal' => 'nullable|boolean',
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
                'encargado_id' => 'required|exists:entrenadors,id',
                'disciplinas_club' => 'required|array|min:1',
                'disciplinas_club.*' => 'exists:disciplinas,id',
                'entrenadores_club.*.entrenador_id' => 'nullable|exists:entrenadors,id',
                'entrenadores_club.*.rol' => 'nullable|string|max:100',
            ]);
        }
    }

    public function guardar()
    {
        // 1. Validaciones actualizadas con las llaves foráneas correctas
        $this->validate([
            'tipo_organizacion_id' => 'required|exists:tipo_organizacions,id',
            'naturaleza_juridica_id' => 'required|exists:naturaleza_juridicas,id',
            'nombre_escuela' => 'required|string|max:255',
            'identificador_legal' => 'nullable|string|max:50',
            'fecha_fundacion' => 'nullable|date',
            'instalacion_id' => 'nullable|exists:instalaciones,id',
            'direccion' => 'nullable|string|max:255',
            'telefono_contacto' => 'nullable|string|max:20',
            'correo_contacto' => 'nullable|email|max:255',
            'encargado_id' => 'required|exists:entrenadors,id',
            'club_legal' => 'nullable|boolean',
            'logo_url' => 'nullable|image|max:2048',
            'disciplinas_club' => 'required|array|min:1', 
            'disciplinas_club.*' => 'exists:disciplinas,id',
            'entrenadores_club.*.entrenador_id' => 'nullable|exists:entrenadors,id',
            'entrenadores_club.*.rol' => 'nullable|string|max:100',
        ]);

        try {
            DB::transaction(function () {
                
                $rutaLogo = null;
                if ($this->logo_url) {
                    $rutaLogo = $this->logo_url->store('logos_clubes', 'public');
                }

                // 3. Crear el registro insertando los IDs dinámicos de la BD
                $club = EscuelasClubes::create([
                    'tipo_organizacion_id' => $this->tipo_organizacion_id,
                    'naturaleza_juridica_id' => $this->naturaleza_juridica_id,
                    'nombre_escuela' => $this->nombre_escuela,
                    'identificador_legal' => $this->identificador_legal,
                    'descripcion' => $this->descripcion,
                    'instalacion_id' => $this->instalacion_id,
                    'direccion' => $this->direccion,
                    'telefono_contacto' => $this->telefono_contacto,
                    'correo_contacto' => $this->correo_contacto,
                    'logo_url' => $rutaLogo,
                    'fecha_fundacion' => $this->fecha_fundacion,
                    'encargado_id' => $this->encargado_id,
                    'club_legal' => $this->club_legal ? '1' : '0',
                    'estatus' => 'activo',
                ]);

                $this->clubId = $club->id;

                // 4. Relaciones Muchos a Muchos (Se mantienen idénticas)
                if (!empty($this->disciplinas_club)) {
                    $club->disciplinas()->attach($this->disciplinas_club);
                }

                foreach ($this->entrenadores_club as $entrenador) {
                    if (!empty($entrenador['entrenador_id'])) {
                        $club->entrenadores()->attach($entrenador['entrenador_id'], ['rol' => $entrenador['rol']]);
                    }
                }
            });

            session()->flash('status', 'Institución/Club registrado exitosamente con su clasificación legal.');
            return $this->redirectRoute('actividades.escuelas.show', $this->clubId, navigate: true);
            
        }catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'Error al registrar la institución/club: ' . $e->getMessage());
            return;
        }

        session()->flash('status', 'Institución/Club registrado exitosamente con su clasificación legal.');
        return $this->redirectRoute('actividades.escuelas.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.actividades.escuelas-clubes.create')->layout('layouts.app');
    }
}
