<?php

namespace App\Livewire\Motivacion\Logros;

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Logro;
use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\Actividad;
use App\Models\AgendaAnual;
use App\Models\NivelesLogro;
use App\Models\PosicionesLogro;

class Create extends Component
{
    // --- VARIABLES DE INTERFAZ Y PASOS ---
    public $currentStep = 1;
    public $totalSteps = 2;
    public $mostrarFormulario = true; 
    public $modalConfirmarSalida = false;

    // --- PROPIEDADES DE BUSCADORES ---
    public $searchAtleta = '';
    public $searchEntrenador = '';
    public $searchAgenda = '';
    public $searchActividad = '';

    // --- DATOS DEL FORMULARIO ---
    public $atleta_id = '';
    public $entrenador_id = '';
    public $agenda_id = '';
    public $actividad_id = '';
    
    public $nivel_logro_id = '';
    public $posicion_logro_id = '';
    public $titulo = '';
    public $fecha_obtencion = '';
    public $descripcion = '';

    // Colecciones estáticas (Niveles y Posiciones)
    public $niveles = [];
    public $posiciones = [];

    public function mount()
    {
        $this->niveles = NivelesLogro::all();
        $this->posiciones = PosicionesLogro::all();
    }

    // --- MÉTODOS COMPUTADOS PARA LOS BUSCADORES (Eager Loading + Filtros) ---

    #[Computed]
    public function atletasFiltrados()
    {
        return Atleta::with('persona')
            ->whereHas('persona', function ($query) {
                $query->where('nombre', 'ilike', '%' . $this->searchAtleta . '%')
                      ->orWhere('apellido', 'ilike', '%' . $this->searchAtleta . '%')
                      ->orWhere('cedula', 'ilike', '%' . $this->searchAtleta . '%');
            })
            ->get();
    }

    #[Computed]
    public function entrenadoresFiltrados()
    {
        if (empty($this->atleta_id)) {
            return collect(); // Retorna vacío si no hay atleta
        }

        $atleta = Atleta::with('entrenadores.persona')->find($this->atleta_id);
        
        if (!$atleta) return collect();

        // Filtramos solo los entrenadores vinculados a este atleta
        return $atleta->entrenadores->filter(function ($entrenador) {
            $busqueda = strtolower($this->searchEntrenador);
            $nombreCompleto = strtolower($entrenador->persona->nombre . ' ' . $entrenador->persona->apellido);
            return empty($busqueda) || str_contains($nombreCompleto, $busqueda);
        });
    }

    #[Computed]
    public function agendasFiltradas()
    {
        return AgendaAnual::where('anio', 'like', '%' . $this->searchAgenda . '%')
            ->orderBy('anio', 'desc')
            ->get();
    }

    #[Computed]
    public function actividadesFiltradas()
    {
        if (empty($this->agenda_id)) {
            return collect(); // Retorna vacío si no hay agenda seleccionada
        }

        return Actividad::where('agenda_anual_id', $this->agenda_id)
            ->where('titulo', 'ilike', '%' . $this->searchActividad . '%')
            ->orderBy('fecha_inicio', 'desc')
            ->get();
    }

    // --- HOOKS REACTIVOS (Autocompletado) ---

    public function updatedAtletaId($value)
    {
        $this->entrenador_id = ''; // Reseteamos al cambiar de atleta
        $this->searchEntrenador = ''; 
        
        if (!empty($value)) {
            $entrenadores = $this->entrenadoresFiltrados;
            if ($entrenadores->count() > 0) {
                $this->entrenador_id = $entrenadores->first()->id;
            }
        }
    }

    public function updatedAgendaId($value)
    {
        $this->actividad_id = ''; // Reseteamos actividad al cambiar la agenda
        $this->searchActividad = '';
    }

    public function updatedActividadId($value)
    {
        if (!empty($value)) {
            $actividad = Actividad::find($value);
            if ($actividad) {
                // Autocompletamos la fecha basados en la actividad
                $this->fecha_obtencion = $actividad->fecha_fin 
                    ? $actividad->fecha_fin->format('Y-m-d') 
                    : ($actividad->fecha_inicio ? $actividad->fecha_inicio->format('Y-m-d') : '');
            }
        }
    }

    // --- LÓGICA DEL STEPPER ---

    public function nextStep()
    {
        // Validamos solo los campos del paso actual antes de avanzar
        if ($this->currentStep == 1) {
            $this->validate([
                'atleta_id' => 'required',
                'entrenador_id' => 'required',
            ], [
                'atleta_id.required' => 'Debes seleccionar el atleta protagonista.',
                'entrenador_id.required' => 'Debes confirmar el entrenador a cargo.'
            ]);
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
        // Validación final
        $this->validate([
            'atleta_id' => 'required',
            'entrenador_id' => 'required',
            'nivel_logro_id' => 'required',
            'posicion_logro_id' => 'required',
            'titulo' => 'required|min:3|max:150',
            'fecha_obtencion' => 'required|date',
        ]);

        Logro::create([
            'atleta_id' => $this->atleta_id,
            'entrenador_id' => $this->entrenador_id,
            'actividad_id' => empty($this->actividad_id) ? null : $this->actividad_id,
            'nivel_logro_id' => $this->nivel_logro_id,
            'posicion_logro_id' => $this->posicion_logro_id,
            'titulo' => $this->titulo,
            'fecha_obtencion' => $this->fecha_obtencion,
            'descripcion' => $this->descripcion,
        ]);

        session()->flash('mensaje', 'El logro deportivo ha sido registrado con éxito.');
        return $this->redirectRoute('motivacion.logros.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.motivacion.logros.create')->layout('layouts.app');
    }
}