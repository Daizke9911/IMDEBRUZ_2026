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
use App\Models\NivelesLogro;
use App\Models\PosicionesLogro;

class Edit extends Component
{
    public $abierto = false;
    public $logro_id;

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

    public $niveles = [];
    public $posiciones = [];

    public function mount()
    {
        $this->niveles = NivelesLogro::all();
        $this->posiciones = PosicionesLogro::all();
    }

    // Escucha el clic en el botón "Editar" de la tabla del Index
    #[On('editar-logro')]
    public function cargarLogro($id)
    {
        $this->resetValidation();
        $this->logro_id = $id;
        
        $logro = Logro::with('actividad')->findOrFail($id);

        // Volvemos a usar números enteros (int) que es lo nativo de la BD
        $this->atleta_id = (int) $logro->atleta_id;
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

    // --- MÉTODOS COMPUTADOS (Para los selects con buscador) ---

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
        if (empty($this->atleta_id)) return collect();

        $atleta = Atleta::with('entrenadores.persona')->find($this->atleta_id);
        
        // Usamos collect() para crear una copia fresca y no mutar la relación original
        $entrenadoresActuales = $atleta ? collect($atleta->entrenadores) : collect();

        if (!empty($this->entrenador_id) && !$entrenadoresActuales->contains('id', $this->entrenador_id)) {
            $entrenadorHistorico = Entrenador::with('persona')->find($this->entrenador_id);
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
        if (empty($this->agenda_id)) return collect();

        return Actividad::where('agenda_anual_id', $this->agenda_id)
            ->where('titulo', 'ilike', '%' . $this->searchActividad . '%')
            ->orderBy('fecha_inicio', 'desc')->get();
    }

    // --- HOOKS REACTIVOS (Para cuando el usuario cambia algo editando) ---

    public function updatedAtletaId($value)
    {
        $logroOriginal = Logro::find($this->logro_id);
        
        if ($logroOriginal && $logroOriginal->atleta_id == $value) {
            return;
        }

        $this->entrenador_id = '';
        $this->searchEntrenador = '';
        
        if (!empty($value)) {
            $entrenadores = $this->entrenadoresFiltrados;
            if ($entrenadores->count() > 0) $this->entrenador_id = $entrenadores->first()->id;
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

    // --- GUARDAR LOS CAMBIOS ---
    
    public function actualizar()
    {
        $this->validate([
            'atleta_id' => 'required',
            'entrenador_id' => 'required',
            'nivel_logro_id' => 'required',
            'posicion_logro_id' => 'required',
            'titulo' => 'required|min:3|max:150',
            'fecha_obtencion' => 'required|date',
        ]);

        $logro = Logro::findOrFail($this->logro_id);
        
        $logro->update([
            'atleta_id' => $this->atleta_id,
            'entrenador_id' => $this->entrenador_id,
            'actividad_id' => empty($this->actividad_id) ? null : $this->actividad_id,
            'nivel_logro_id' => $this->nivel_logro_id,
            'posicion_logro_id' => $this->posicion_logro_id,
            'titulo' => $this->titulo,
            'fecha_obtencion' => $this->fecha_obtencion,
            'descripcion' => $this->descripcion,
        ]);

        $this->abierto = false;
        
        // Disparamos un evento para recargar la tabla en el componente Index
        $this->dispatch('notificacion', tipo: 'success', mensaje: 'El logro deportivo fue actualizado correctamente.');
        return $this->redirectRoute('motivacion.logros.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.motivacion.logros.edit');
    }
}