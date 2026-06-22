<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use App\Models\Actividad;
use App\Models\ActividadNomenclatura;
use App\Models\AgendaAnual;
use App\Models\Disciplina;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Illuminate\Support\Carbon;
use Livewire\Attributes\On;

class Create extends Component
{
    #[Validate('required|string|max:150')]
    public $titulo = '';

    #[Validate('nullable|string|max:500')]
    public $descripcion = '';

    #[Validate('required|exists:actividad_nomenclaturas,id')]
    public $nomenclatura_id = '';

    #[Validate('required|date')]
    public $fecha_inicio = '';

    #[Validate('required|date|after_or_equal:fecha_inicio')]
    public $fecha_fin = '';

    #[Validate('boolean')]
    public $requiere_asistencia = false;

    #[Validate('array')]
    public $disciplinasSeleccionadas = [];

    public $searchDisciplina = '';
    public $disciplina_seleccionada = '';

    public function messages()
    {
        return [
            // ========== TÍTULO ==========
            'titulo.required' => 'El título es obligatorio.',
            'titulo.string'   => 'El título debe ser una cadena de texto.',
            'titulo.max'      => 'El título no puede tener más de 150 caracteres.',

            // ========== DESCRIPCIÓN ==========
            'descripcion.string' => 'La descripción debe ser una cadena de texto.',
            'descripcion.max'    => 'La descripción no puede tener más de 500 caracteres.',

            // ========== NOMENCLATURA ==========
            'nomenclatura_id.required' => 'La nomenclatura es obligatoria.',
            'nomenclatura_id.exists'   => 'La nomenclatura seleccionada no es válida.',

            // ========== FECHAS ==========
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',
            'fecha_inicio.date'     => 'La fecha de inicio debe ser una fecha válida.',

            'fecha_fin.required'           => 'La fecha de fin es obligatoria.',
            'fecha_fin.date'               => 'La fecha de fin debe ser una fecha válida.',
            'fecha_fin.after_or_equal'     => 'La fecha de fin debe ser igual o posterior a la fecha de inicio.',

            // ========== REQUIERE ASISTENCIA ==========
            'requiere_asistencia.boolean' => 'El campo "requiere asistencia" debe ser verdadero o falso.',

            // ========== DISCIPLINAS SELECCIONADAS ==========
            'disciplinasSeleccionadas.array' => 'Las disciplinas seleccionadas deben ser un arreglo de datos.',
        ];
    }

    public function mount()
    {
        $this->fecha_inicio = Carbon::now()->startOfHour()->format('Y-m-d\TH:i');
        $this->fecha_fin = Carbon::now()->startOfHour()->addHours(2)->format('Y-m-d\TH:i');
    }

    public function updatedDisciplinaSeleccionada($valorId)
    {
        if ($valorId && !in_array($valorId, $this->disciplinasSeleccionadas)) {
            $this->disciplinasSeleccionadas[] = $valorId;
        }
        
        $this->disciplina_seleccionada = ''; 
    }

    public function removerDisciplina($id)
    {
        $this->disciplinasSeleccionadas = array_diff($this->disciplinasSeleccionadas, [$id]);
    }

    public function limpiarDisciplinas()
    {
        $this->disciplinasSeleccionadas = [];
    }

    public function seleccionarTodasDisciplinas()
    {
        $this->disciplinasSeleccionadas = Disciplina::pluck('id')->toArray();
    }

    #[Computed]
    public function disciplinasFiltradas()
    {
        return Disciplina::when($this->searchDisciplina, function ($query) {
            $query->where('nombre_disciplina', 'ilike', '%' . $this->searchDisciplina . '%');
        })->orderBy('nombre_disciplina')->get();
    }

    #[On('disciplina-creada')]
    #[Computed]
    public function todasLasDisciplinas()
    {
        return Disciplina::all();
    }

    public function guardar()
    {
        $this->validate();

        $anioActual = Carbon::parse($this->fecha_inicio)->year;
        $agenda = AgendaAnual::firstOrCreate(
            ['anio' => $anioActual],
            ['estatus' => 'Borrador']
        );

        $actividad = Actividad::create([
            'agenda_anual_id' => $agenda->id,
            'nomenclatura_id' => $this->nomenclatura_id,
            'titulo' => $this->titulo,
            'descripcion' => $this->descripcion,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'requiere_asistencia' => $this->requiere_asistencia,
            'estatus_verificacion' => 'Programada',
        ]);

        if (!empty($this->disciplinasSeleccionadas)) {
            $actividad->disciplinas()->sync($this->disciplinasSeleccionadas);
        }

        $this->dispatch('notificar', tipo: 'success', mensaje: 'Actividad planificada con éxito.');
        $this->redirectRoute('agenda-deportiva.agenda-anual.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.agenda-anual.create', [
            'nomenclaturas' => ActividadNomenclatura::orderBy('descripcion')->get(),
        ])->layout('layouts.app');
    }
}
