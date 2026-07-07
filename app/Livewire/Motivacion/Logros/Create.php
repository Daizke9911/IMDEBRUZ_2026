<?php

namespace App\Livewire\Motivacion\Logros;

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Logro;
use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\EscuelasClubes;
use App\Models\Actividad;
use App\Models\AgendaAnual;
use App\Models\NivelesLogro;
use App\Models\PosicionesLogro;
use App\Notifications\SystemAlert;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public $currentStep = 1;
    public $totalSteps = 3; // Ampliado a 3 pasos para mejor UX
    public $mostrarFormulario = true; 
    public $modalConfirmarSalida = false;

    // --- BÚSQUEDAS ---
    public $searchAtleta = '';
    public $searchEntrenador = '';
    public $searchClub = '';
    public $searchAgenda = '';
    public $searchActividad = '';

    // --- DATOS: PASO 1 (PROTAGONISTAS) ---
    public $tipo_logro = 'individual'; // 'individual' o 'club'
    
    // Si es Individual
    public $atleta_id = '';
    
    // Si es Club/Grupal
    public $escuela_club_id = '';
    public $disciplina_id = '';
    public $logro_institucional = false; 
    public $seleccionarTodos = false;
    public $atletas_seleccionados = [];
    
    // Común
    public $entrenador_id = '';

    // --- DATOS: PASO 2 (CONTEXTO) ---
    public $agenda_id = '';
    public $actividad_id = '';
    
    // --- DATOS: PASO 3 (DETALLES) ---
    public $nivel_logro_id = '';
    public $posicion_logro_id = '';
    public $titulo = '';
    public $fecha_obtencion = '';
    public $descripcion = '';

    public $niveles = [];
    public $posiciones = [];

    public $agenda_origen_id = null;

    public function mount()
    {
        $this->niveles = NivelesLogro::all();
        $this->posiciones = PosicionesLogro::all();

        if (request()->has('actividad')) {
            $actividad = Actividad::find(request()->actividad);
            
            if ($actividad) {
                $this->agenda_id = $actividad->agenda_anual_id;
                $this->actividad_id = $actividad->id;
                
                $this->fecha_obtencion = $actividad->fecha_fin 
                    ? $actividad->fecha_fin->format('Y-m-d') 
                    : ($actividad->fecha_inicio ? $actividad->fecha_inicio->format('Y-m-d') : '');
                    
                $this->agenda_origen_id = $actividad->agenda_anual_id;
            }
        }
    }

    // --- MÉTODOS COMPUTADOS ---

    #[Computed]
    public function atletasFiltrados()
    {
        return Atleta::with('persona')
            ->whereHas('persona', function ($query) {
                $query->where('nombre', 'ilike', '%' . $this->searchAtleta . '%')
                      ->orWhere('apellido', 'ilike', '%' . $this->searchAtleta . '%')
                      ->orWhere('cedula', 'ilike', '%' . $this->searchAtleta . '%');
            })->get();
    }

    #[Computed]
    public function clubesFiltrados()
    {
        return EscuelasClubes::where('nombre_escuela', 'ilike', '%' . $this->searchClub . '%')->get();
    }

    #[Computed]
    public function disciplinasClub()
    {
        if (empty($this->escuela_club_id)) return collect();
        $club = EscuelasClubes::with('disciplinas')->find($this->escuela_club_id);
        return $club ? $club->disciplinas : collect();
    }

    #[Computed]
    public function atletasClubFiltrados()
    {
        if (empty($this->escuela_club_id)) return collect();
        
        $club = EscuelasClubes::with(['atletas.persona', 'atletas.disciplinas'])->find($this->escuela_club_id);
        if (!$club) return collect();

        $atletas = collect($club->atletas);

        // Si seleccionó una disciplina, filtramos a los atletas que la practican
        if (!empty($this->disciplina_id)) {
            $atletas = $atletas->filter(function($atleta) {
                return $atleta->disciplinas->contains('id', $this->disciplina_id);
            });
        }

        return $atletas->values();
    }

    #[Computed]
    public function entrenadoresFiltrados()
    {
        if ($this->tipo_logro === 'individual') {
            if (empty($this->atleta_id)) return collect();
            $modelo = Atleta::with('entrenadores.persona')->find($this->atleta_id);
        } else {
            if (empty($this->escuela_club_id)) return collect();
            $modelo = EscuelasClubes::with('entrenadores.persona')->find($this->escuela_club_id);
        }

        if (!$modelo) return collect();

        return collect($modelo->entrenadores)->filter(function ($entrenador) {
            $busqueda = strtolower($this->searchEntrenador);
            $nombreCompleto = strtolower($entrenador->persona->nombre . ' ' . $entrenador->persona->apellido);
            return empty($busqueda) || str_contains($nombreCompleto, $busqueda);
        })->values();
    }

    #[Computed]
    public function agendasFiltradas()
    {
        return AgendaAnual::where('anio', 'like', '%' . $this->searchAgenda . '%')->orderByDesc('anio')->get();
    }

    #[Computed]
    public function actividadesFiltradas()
    {
        if (empty($this->agenda_id)) return collect();
        return Actividad::where('agenda_anual_id', $this->agenda_id)
            ->where('titulo', 'ilike', '%' . $this->searchActividad . '%')
            ->orderByDesc('fecha_inicio')->get();
    }

    // --- HOOKS REACTIVOS (Limpieza de formulario) ---

    public function updatedTipoLogro()
    {
        $this->atleta_id = '';
        $this->escuela_club_id = '';
        $this->entrenador_id = '';
        $this->disciplina_id = '';
        $this->logro_institucional = false;
        $this->seleccionarTodos = false;
        $this->atletas_seleccionados = [];
        $this->searchEntrenador = '';
    }

    public function updatedAtletaId($value)
    {
        $this->entrenador_id = '';
        $this->searchEntrenador = ''; 
        if (!empty($value)) {
            $entrenadores = $this->entrenadoresFiltrados;
            if ($entrenadores->count() > 0) $this->entrenador_id = $entrenadores->first()->id;
        }
    }

    public function updatedEscuelaClubId($value)
    {
        $this->entrenador_id = '';
        $this->disciplina_id = '';
        $this->logro_institucional = false;
        $this->seleccionarTodos = false;
        $this->atletas_seleccionados = [];
        $this->searchEntrenador = '';
        
        if (!empty($value)) {
            $entrenadores = $this->entrenadoresFiltrados;
            if ($entrenadores->count() > 0) $this->entrenador_id = $entrenadores->first()->id;
        }
    }

    public function updatedDisciplinaId()
    {
        $this->seleccionarTodos = false;
        $this->atletas_seleccionados = [];
    }

    public function updatedSeleccionarTodos($isChecked)
    {
        if ($isChecked) {
            $this->atletas_seleccionados = $this->atletasClubFiltrados->pluck('id')->map(fn($id) => (string)$id)->toArray();
        } else {
            $this->atletas_seleccionados = [];
        }
    }

    public function updatedLogroInstitucional($isChecked)
    {
        if ($isChecked) {
            $this->seleccionarTodos = false;
            $this->atletas_seleccionados = [];
        }
    }

    public function updatedAgendaId($value)
    {
        $this->actividad_id = '';
        $this->searchActividad = '';
    }

    public function updatedActividadId($value)
    {
        if (!empty($value)) {
            $actividad = Actividad::find($value);
            if ($actividad) {
                $this->fecha_obtencion = $actividad->fecha_fin 
                    ? $actividad->fecha_fin->format('Y-m-d') 
                    : ($actividad->fecha_inicio ? $actividad->fecha_inicio->format('Y-m-d') : '');
            }
        }
    }

    // --- NAVEGACIÓN Y GUARDADO ---

    public function nextStep()
    {
        if ($this->currentStep == 1) {
            if ($this->tipo_logro === 'individual') {
                $this->validate([
                    'atleta_id' => 'required',
                    'entrenador_id' => 'nullable',
                ], [
                    'atleta_id.required' => 'Debes seleccionar un atleta protagonista.',
                ]);
            } else {
                $this->validate([
                    'escuela_club_id' => 'required',
                    'entrenador_id' => 'required',
                ], [
                    'escuela_club_id.required' => 'Debes seleccionar un club o escuela.',
                    'entrenador_id.required' => 'Selecciona el entrenador a cargo.',
                ]);

                if (!$this->logro_institucional && empty($this->atletas_seleccionados)) {
                    $this->addError('atletas_seleccionados', 'Debes seleccionar al menos un atleta o marcar la casilla de "Logro Puramente Institucional".');
                    return;
                }
            }
        }

        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function verificarSalida()
    {
        return $this->redirectRoute('motivacion.logros.index', navigate: true);
    }

    public function guardar()
    {
        $this->validate([
            'nivel_logro_id' => 'required',
            'posicion_logro_id' => 'required',
            'titulo' => 'required|min:3|max:150',
            'fecha_obtencion' => 'required|date',
        ]);

        $logro = Logro::create([
            'tipo_logro' => $this->tipo_logro,
            'escuela_club_id' => !empty($this->escuela_club_id) ? $this->escuela_club_id : null,
            'disciplina_id'   => !empty($this->disciplina_id) ? $this->disciplina_id : null,
            'entrenador_id'   => !empty($this->entrenador_id) ? $this->entrenador_id : null,
            'actividad_id'    => !empty($this->actividad_id) ? $this->actividad_id : null,
            'nivel_logro_id' => $this->nivel_logro_id,
            'posicion_logro_id' => $this->posicion_logro_id,
            'titulo' => $this->titulo,
            'fecha_obtencion' => $this->fecha_obtencion,
            'descripcion' => $this->descripcion,
        ]);

        if ($this->tipo_logro === 'individual') {
            $logro->atletas()->attach($this->atleta_id);
        } else {
            if (!$this->logro_institucional && !empty($this->atletas_seleccionados)) {
                $logro->atletas()->attach($this->atletas_seleccionados);
            }
        }

        $user = Auth::user();
        $actorName = $user?->persona?->nombre ?? ($user?->name ?? 'Usuario');

        NotificationService::notifyAdmins(
            title: 'Nuevo Logro Deportivo',
            detailedMessage: "{$actorName} registró el logro '{$this->titulo}'.",
        );

        if ($user) {
            $user->notify(new SystemAlert(
                '¡Logro Registrado!',
                "Se registró el logro deportivo '{$this->titulo}'."
            ));
        }

        session()->flash('mensaje', 'El logro deportivo ha sido registrado con éxito.');
        
        if ($this->agenda_origen_id) {
            return $this->redirectRoute('agenda-deportiva.agenda-anual.calendario', $this->agenda_origen_id, navigate: true);
        }

        return $this->redirectRoute('motivacion.logros.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.motivacion.logros.create')->layout('layouts.app');
    }
}