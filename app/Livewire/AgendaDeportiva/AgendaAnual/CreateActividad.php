<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use App\Models\Actividad;
use App\Models\ActividadNomenclatura;
use App\Models\Disciplina;
use Livewire\Attributes\Validate;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;

class CreateActividad extends Component
{
    public $agendaId;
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

    #[Validate('nullable|exists:actividades,id', message: 'El evento principal seleccionado no es válido.')]
    public $actividad_padre_id = null;

    public $agendaAnio;
    public $busquedaDisciplina = '';
    public $disciplinasSeleccionadas = [];

#[On('abrir-modal-crear-actividad')]
    public function abrirModal($agendaId, $actividadPadreId = null)
    {
        $this->agendaId = $agendaId;
        $this->actividad_padre_id = $actividadPadreId;
        $this->agendaAnio = \App\Models\AgendaAnual::find($agendaId)?->anio;

        $this->reset(['titulo', 'descripcion', 'nomenclatura_id', 'fecha_inicio', 'fecha_fin', 'requiere_asistencia', 'busquedaDisciplina', 'disciplinasSeleccionadas']);
        $this->resetValidation(); 
        $this->open = true;
    }

    #[Computed]
    public function actividadesPrincipales()
    {
        if (!$this->agendaId) return collect();
        
        return Actividad::where('agenda_anual_id', $this->agendaId)
            ->whereNull('actividad_padre_id')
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

    public function seleccionarTodasLasDisciplinas()
    {
        $this->disciplinasSeleccionadas = Disciplina::pluck('id')->toArray();
        $this->busquedaDisciplina = '';
    }

    public function removerTodasLasDisciplinas()
    {
        $this->disciplinasSeleccionadas = [];
    }

    // Escucha el evento del modal de CreateDisciplinas
    #[On('disciplina-creada')]
    public function disciplinaCreada($id)
    {
        $this->agregarDisciplina($id);
    }

    #[Computed]
    public function disciplinasDisponibles()
    {
        return Disciplina::whereNotIn('id', $this->disciplinasSeleccionadas)
            ->when($this->busquedaDisciplina, fn($q) => $q->where('nombre_disciplina', 'ilike', '%' . $this->busquedaDisciplina . '%'))
            ->orderBy('nombre_disciplina')->take(6)->get();
    }

    #[Computed]
    public function disciplinasSeleccionadasDatos()
    {
        if (empty($this->disciplinasSeleccionadas)) return collect();
        return Disciplina::whereIn('id', $this->disciplinasSeleccionadas)->get();
    }

    public function save()
    {
        $this->validate();

        if ($this->fecha_inicio && \Carbon\Carbon::parse($this->fecha_inicio)->year != $this->agendaAnio) {
            $this->addError('fecha_inicio', "La fecha debe estar dentro del año {$this->agendaAnio}.");
            return;
        }

        if (!$this->agendaId) {
            $this->addError('titulo', 'Error interno: No se detectó la agenda.');
            return;
        }

        if ($this->requiere_asistencia && empty($this->disciplinasSeleccionadas)) {
            $this->addError('disciplinasSeleccionadas', 'Debe seleccionar al menos una disciplina para habilitar el control de asistencia.');
            return;
        }

        $actividad = Actividad::create([
            'agenda_anual_id'     => $this->agendaId,
            'actividad_padre_id'  => $this->actividad_padre_id, // Se guardará automáticamente el padre si lo hay
            'nomenclatura_id'     => $this->nomenclatura_id,
            'titulo'              => $this->titulo,
            'descripcion'         => $this->descripcion,
            'fecha_inicio'        => $this->fecha_inicio,
            'fecha_fin'           => $this->fecha_fin,
            'requiere_asistencia' => $this->requiere_asistencia,
        ]);

        if ($this->requiere_asistencia) {
            $actividad->disciplinas()->sync($this->disciplinasSeleccionadas);
        }

        $this->open = false;
        $this->dispatch('actividad-creada');
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.agenda-anual.create-actividad', [
            'nomenclaturas' => ActividadNomenclatura::all()
        ]);
    }
}