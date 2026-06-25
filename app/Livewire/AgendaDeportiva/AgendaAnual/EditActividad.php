<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use App\Models\Actividad;
use App\Models\ActividadNomenclatura;
use App\Models\Disciplina;
use Livewire\Attributes\Validate;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;

class EditActividad extends Component
{
    public $actividadId;
    public $open = false;

    #[Validate('required|string|max:255', message: 'El título es obligatorio.')]
    public $titulo;
    #[Validate('nullable|string')]
    public $descripcion;
    #[Validate('required|exists:actividad_nomenclaturas,id', message: 'Selecciona un tipo de actividad válido.')]
    public $nomenclatura_id;
    #[Validate('nullable|date')]
    public $fecha_inicio;
    #[Validate('nullable|date|after_or_equal:fecha_inicio', message: 'La fecha de fin no puede ser anterior a la de inicio.')]
    public $fecha_fin;
    #[Validate('boolean')]
    public $requiere_asistencia = false;
    #[Validate('nullable|exists:actividades,id')]
    public $actividad_padre_id = null;

    public $agendaId;
    public $agendaAnio;
    public $busquedaDisciplina = '';
    public $disciplinasSeleccionadas = [];

    #[On('abrir-modal-editar-actividad')]
    public function abrirModal($actividadId)
    {
        $this->actividadId = $actividadId;
        $actividad = Actividad::with('disciplinas')->findOrFail($actividadId);

        $this->agendaId = $actividad->agenda_anual_id;
        $this->agendaAnio = $actividad->agendaAnual->anio;
        $this->actividad_padre_id = $actividad->actividad_padre_id;

        $this->titulo = $actividad->titulo;
        $this->descripcion = $actividad->descripcion;
        $this->nomenclatura_id = $actividad->nomenclatura_id;
        $this->requiere_asistencia = $actividad->requiere_asistencia;
        $this->fecha_inicio = $actividad->fecha_inicio ? $actividad->fecha_inicio->format('Y-m-d') : null;
        $this->fecha_fin = $actividad->fecha_fin ? $actividad->fecha_fin->format('Y-m-d') : null;

        // Extraemos solo los IDs de las disciplinas vinculadas para rellenar el array
        $this->disciplinasSeleccionadas = $actividad->disciplinas->pluck('id')->toArray();
        $this->busquedaDisciplina = '';

        $this->resetValidation();
        $this->open = true;
    }

    #[Computed]
    public function actividadesPrincipales()
    {
        if (!$this->agendaId) return collect();
        
        return Actividad::where('agenda_anual_id', $this->agendaId)
            ->whereNull('actividad_padre_id') 
            ->where('id', '!=', $this->actividadId)
            ->orderBy('fecha_inicio')
            ->get();
    }

    public function agregarDisciplina($id)
    {
        if (!in_array($id, $this->disciplinasSeleccionadas)) {
            $this->disciplinasSeleccionadas[] = $id;
        }
        $this->busquedaDisciplina = '';
    }

    public function removerDisciplina($id)
    {
        $this->disciplinasSeleccionadas = array_diff($this->disciplinasSeleccionadas, [$id]);
    }

    #[On('disciplina-creada')]
    public function disciplinaCreada($id)
    {
        $this->agregarDisciplina($id);
    }

    #[Computed]
    public function disciplinasDisponibles()
    {
        return Disciplina::whereNotIn('id', $this->disciplinasSeleccionadas)
            ->when($this->busquedaDisciplina, function ($query) {
                $query->where('nombre_disciplina', 'ilike', '%' . $this->busquedaDisciplina . '%');
            })
            ->orderBy('nombre_disciplina')->take(6)->get();
    }

    #[Computed]
    public function disciplinasSeleccionadasDatos()
    {
        if (empty($this->disciplinasSeleccionadas)) return collect();
        return Disciplina::whereIn('id', $this->disciplinasSeleccionadas)->get();
    }

    public function seleccionarTodasLasDisciplinas()
    {
        $this->disciplinasSeleccionadas = Disciplina::pluck('id')->toArray();
        $this->busquedaDisciplina = '';
    }

    public function removerTodasLasDisciplinas()
    {
        $this->disciplinasSeleccionadas = [];
    }


    public function update()
    {
        $this->validate();

        if ($this->fecha_inicio && \Carbon\Carbon::parse($this->fecha_inicio)->year != $this->agendaAnio) {
            $this->addError('fecha_inicio', "La fecha debe estar dentro del año {$this->agendaAnio}.");
            return;
        }

        if ($this->requiere_asistencia && empty($this->disciplinasSeleccionadas)) {
            $this->addError('disciplinasSeleccionadas', 'Debe seleccionar al menos una disciplina.');
            return;
        }

        $actividad = Actividad::findOrFail($this->actividadId);
        $actividad->update([
            'actividad_padre_id'  => $this->actividad_padre_id ?: null,
            'nomenclatura_id'     => $this->nomenclatura_id,
            'titulo'              => $this->titulo,
            'descripcion'         => $this->descripcion,
            'fecha_inicio'        => $this->fecha_inicio,
            'fecha_fin'           => $this->fecha_fin,
            'requiere_asistencia' => $this->requiere_asistencia,
        ]);

        if ($this->requiere_asistencia) {
            $actividad->disciplinas()->sync($this->disciplinasSeleccionadas);
        } else {
            // Si desactiva el switch, limpiamos la relación en la base de datos
            $actividad->disciplinas()->sync([]);
        }

        $this->open = false;
        $this->dispatch('actividad-actualizada');
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.agenda-anual.edit-actividad', [
            'nomenclaturas' => ActividadNomenclatura::all()
        ]);
    }
}