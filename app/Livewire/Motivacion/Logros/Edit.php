<?php

namespace App\Livewire\Motivacion\Logros;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;
use App\Models\Logro;
use App\Models\Atleta;
use App\Models\Actividad;
use App\Models\AgendaAnual;
use App\Models\Entrenador;
use App\Models\EscuelasClubes;
use App\Models\NivelesLogro;
use App\Models\PosicionesLogro;
use App\Notifications\SystemAlert;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class Edit extends Component
{
    public $abierto = false;
    public $logro_id;

    public $searchEntrenador = '';
    public $searchAgenda = '';
    public $searchActividad = '';

    public $tipo_logro;
    
    // Si es Club:
    public $escuela_club_id = '';
    public $escuela_club_nombre = '';
    public $disciplina_nombre = ''; 
    public $logro_institucional = false; 
    
    public $atletas_involucrados = [];
    
    public $entrenador_id = '';
    public $agenda_id = '';
    public $actividad_id = '';
    
    public $nivel_logro_id = '';
    public $posicion_logro_id = '';
    public $titulo = '';
    public $fecha_obtencion = '';
    public $descripcion = '';

    public $niveles = [];
    public $posiciones = [];

    public function mount()
    {
        $this->niveles = NivelesLogro::all();
        $this->posiciones = PosicionesLogro::all();
    }

    #[On('editar-logro')]
    public function cargarLogro($id)
    {
        $this->searchEntrenador = '';
        $this->searchAgenda = '';
        $this->searchActividad = '';

        $this->resetValidation();
        $this->logro_id = $id;
        
        $logro = Logro::with([
            'actividad', 
            'disciplina',
            'atletas' => function($q) { $q->withTrashed()->with('persona.nacionalidad'); },
            'escuelaClub' => function($q) { $q->withTrashed(); }
        ])->findOrFail($id);

        $this->tipo_logro = $logro->tipo_logro;
        
        if ($this->tipo_logro === 'club' && $logro->escuelaClub) {
            $this->escuela_club_id = (int) $logro->escuela_club_id;
            $this->escuela_club_nombre = $logro->escuelaClub->nombre_escuela;
            $this->disciplina_nombre = $logro->disciplina ? $logro->disciplina->nombre : 'General (Omitida / Aplica a todo el club)';
            $this->logro_institucional = $logro->atletas->isEmpty(); // Si no hay atletas, es puramente institucional
        }

        $this->atletas_involucrados = $logro->atletas->map(function($a) {
            return [
                'id' => $a->id,
                'nombre_completo' => $a->persona->nombre . ' ' . $a->persona->apellido,
                'cedula' => strtoupper($a->persona->nacionalidad->nombre_nacionalidad ?? 'V') . '-' . $a->persona->cedula,
            ];
        })->toArray();

        $this->entrenador_id = (int) $logro->entrenador_id;
        $this->nivel_logro_id = (int) $logro->nivel_logro_id;
        $this->posicion_logro_id = (int) $logro->posicion_logro_id;
        
        $this->titulo = $logro->titulo;
        $this->fecha_obtencion = $logro->fecha_obtencion->format('Y-m-d');
        $this->descripcion = $logro->descripcion;

        if ($logro->actividad_id) {
            $this->actividad_id = (int) $logro->actividad_id;
            $this->agenda_id = (int) $logro->actividad->agenda_anual_id;
        } else {
            $this->actividad_id = '';
            $this->agenda_id = '';
        }

        $this->abierto = true;
    }

    #[Computed]
    public function entrenadoresFiltrados()
    {
        $currentEntrenadorId = $this->entrenador_id;
        $entrenadoresActuales = collect();

        if ($this->tipo_logro === 'individual' && count($this->atletas_involucrados) > 0) {
            $atleta = Atleta::withTrashed()->with(['entrenadores' => function($q) {
                $q->withTrashed()->with('persona');
            }])->find($this->atletas_involucrados[0]['id']);
            $entrenadoresActuales = $atleta ? collect($atleta->entrenadores) : collect();
        } 
        elseif ($this->tipo_logro === 'club' && !empty($this->escuela_club_id)) {
            $club = EscuelasClubes::withTrashed()->with(['entrenadores' => function($q) {
                $q->withTrashed()->with('persona');
            }])->find($this->escuela_club_id);
            $entrenadoresActuales = $club ? collect($club->entrenadores) : collect();
        }

        if (!empty($currentEntrenadorId) && !$entrenadoresActuales->contains('id', $currentEntrenadorId)) {
            $entrenadorHistorico = Entrenador::withTrashed()->with('persona')->find($currentEntrenadorId);
            if ($entrenadorHistorico) {
                $entrenadoresActuales->push($entrenadorHistorico);
            }
        }

        return $entrenadoresActuales->filter(function ($entrenador) {
            $busqueda = strtolower($this->searchEntrenador);
            $nombreCompleto = strtolower($entrenador->persona->nombre . ' ' . $entrenador->persona->apellido);
            return empty($busqueda) || str_contains($nombreCompleto, $busqueda);
        })->values();
    }

    #[Computed]
    public function agendasFiltradas()
    {
        return AgendaAnual::where('anio', 'like', '%' . $this->searchAgenda . '%')
            ->orderBy('anio', 'desc')->get();
    }

    #[Computed]
    public function actividadesFiltradas()
    {
        $currentActividadId = $this->actividad_id;
        if (empty($this->agenda_id)) return collect();

        $actividades = Actividad::where('agenda_anual_id', $this->agenda_id)
            ->where('titulo', 'ilike', '%' . $this->searchActividad . '%')
            ->orderBy('fecha_inicio', 'desc')
            ->get();

        if (!empty($currentActividadId) && !$actividades->contains('id', $currentActividadId)) {
            $actividadActual = Actividad::find($currentActividadId);
            if ($actividadActual && $actividadActual->agenda_anual_id == $this->agenda_id) {
                $actividades->push($actividadActual);
            }
        }

        return $actividades;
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
    
    public function actualizar()
    {
        $this->validate([
            'entrenador_id' => 'required',
            'nivel_logro_id' => 'required',
            'posicion_logro_id' => 'required',
            'titulo' => 'required|min:3|max:150',
            'fecha_obtencion' => 'required|date',
        ]);

        $logro = Logro::findOrFail($this->logro_id);
        
        $logro->update([
            'entrenador_id' => $this->entrenador_id,
            'actividad_id' => empty($this->actividad_id) ? null : $this->actividad_id,
            'nivel_logro_id' => $this->nivel_logro_id,
            'posicion_logro_id' => $this->posicion_logro_id,
            'titulo' => $this->titulo,
            'fecha_obtencion' => $this->fecha_obtencion,
            'descripcion' => $this->descripcion,
        ]);

        $user = Auth::user();
        $actorName = $user?->persona?->nombre ?? ($user?->name ?? 'Usuario');

        NotificationService::notifyAdmins(
            title: 'Logro Actualizado',
            detailedMessage: "{$actorName} actualizó el logro '{$this->titulo}'.",
        );

        if ($user) {
            $user->notify(new SystemAlert(
                '¡Logro Actualizado!',
                "Se actualizó el logro deportivo '{$this->titulo}'."
            ));
        }

        $this->abierto = false;
        
        $this->dispatch('notificacion', tipo: 'success', mensaje: 'El logro deportivo fue actualizado correctamente.');
        return $this->redirectRoute('motivacion.logros.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.motivacion.logros.edit');
    }
}