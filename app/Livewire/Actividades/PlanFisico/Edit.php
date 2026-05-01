<?php

namespace App\Livewire\Actividades\PlanFisico;

use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\PlanFisico;
use App\Models\Persona;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Edit extends Component
{
    public int $planId;

    // ── Formulario ───────────────────────────────────────────────────────────
    public ?int   $atleta_id      = null;
    public ?int   $entrenador_id  = null;
    public string $nombre_plan    = '';
    public string $descripcion    = '';
    public string $objetivos      = '';
    public string $fecha_inicio   = '';
    public string $fecha_fin      = '';
    public string $estado         = 'activo';
    public string $observaciones  = '';

    // ── Modal Atleta Rápido ──────────────────────────────────────────────────
    public bool   $modalNuevoAtleta      = false;
    public string $nuevo_atleta_nombre   = '';
    public string $nuevo_atleta_apellido = '';
    public string $nuevo_atleta_cedula   = '';

    // ── Mount ────────────────────────────────────────────────────────────────
    public function mount(int $id): void
    {
        $this->planId = $id;
        $plan = PlanFisico::findOrFail($id);

        $this->atleta_id     = $plan->atleta_id;
        $this->entrenador_id = $plan->entrenador_id;
        $this->nombre_plan   = $plan->nombre_plan;
        $this->descripcion   = $plan->descripcion ?? '';
        $this->objetivos     = $plan->objetivos ?? '';
        $this->fecha_inicio  = $plan->fecha_inicio->format('Y-m-d');
        $this->fecha_fin     = $plan->fecha_fin->format('Y-m-d');
        $this->estado        = $plan->estado;
        $this->observaciones = $plan->observaciones ?? '';
    }

    // ── Validaciones ─────────────────────────────────────────────────────────
    public function rules(): array
    {
        return [
            'nombre_plan'   => 'required|string|max:255',
            'atleta_id'     => 'required|integer|exists:atletas,id',
            'entrenador_id' => 'required|integer|exists:entrenadors,id',
            'descripcion'   => 'nullable|string',
            'objetivos'     => 'nullable|string',
            'fecha_inicio'  => 'required|date',
            'fecha_fin'     => 'required|date|after:fecha_inicio',
            'estado'        => 'required|in:activo,inactivo,completado',
            'observaciones' => 'nullable|string',
        ];
    }

    protected $messages = [
        'nombre_plan.required'   => 'El nombre del plan es obligatorio.',
        'atleta_id.required'     => 'Debe seleccionar un atleta.',
        'atleta_id.exists'       => 'El atleta seleccionado no es válido.',
        'entrenador_id.required' => 'Debe seleccionar un entrenador.',
        'entrenador_id.exists'   => 'El entrenador seleccionado no es válido.',
        'fecha_inicio.required'  => 'La fecha de inicio es obligatoria.',
        'fecha_fin.required'     => 'La fecha de finalización es obligatoria.',
        'fecha_fin.after'        => 'La fecha fin debe ser posterior a la fecha de inicio.',
    ];

    // ── Actualizar ────────────────────────────────────────────────────────────
    public function actualizar(): void
    {
        $this->validate();

        PlanFisico::findOrFail($this->planId)->update([
            'atleta_id'     => $this->atleta_id,
            'entrenador_id' => $this->entrenador_id,
            'nombre_plan'   => $this->nombre_plan,
            'descripcion'   => $this->descripcion,
            'objetivos'     => $this->objetivos,
            'fecha_inicio'  => $this->fecha_inicio,
            'fecha_fin'     => $this->fecha_fin,
            'estado'        => $this->estado,
            'observaciones' => $this->observaciones,
        ]);

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Plan físico actualizado correctamente.');
        $this->redirect(route('planes-fisicos.show', $this->planId), navigate: true);
    }

    // ── Atleta Rápido ────────────────────────────────────────────────────────
    public function abrirModalNuevoAtleta(): void
    {
        $this->reset(['nuevo_atleta_nombre', 'nuevo_atleta_apellido', 'nuevo_atleta_cedula']);
        $this->resetValidation(['nuevo_atleta_nombre', 'nuevo_atleta_apellido', 'nuevo_atleta_cedula']);
        $this->modalNuevoAtleta = true;
    }

    public function guardarNuevoAtleta(): void
    {
        $this->validate([
            'nuevo_atleta_nombre'   => ['required', 'string', 'max:100', 'regex:/^[\pL\s\-\']+$/u'],
            'nuevo_atleta_apellido' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\-\']+$/u'],
            'nuevo_atleta_cedula'   => ['required', 'digits_between:6,10', 'unique:personas,cedula'],
        ], [
            'nuevo_atleta_nombre.required'       => 'El nombre es obligatorio.',
            'nuevo_atleta_nombre.regex'          => 'El nombre solo puede contener letras y espacios.',
            'nuevo_atleta_apellido.required'     => 'El apellido es obligatorio.',
            'nuevo_atleta_apellido.regex'        => 'El apellido solo puede contener letras y espacios.',
            'nuevo_atleta_cedula.required'       => 'La cédula es obligatoria.',
            'nuevo_atleta_cedula.digits_between' => 'La cédula debe tener entre 6 y 10 dígitos numéricos.',
            'nuevo_atleta_cedula.unique'         => 'Ya existe una persona registrada con esa cédula.',
        ]);

        DB::transaction(function () {
            $persona = Persona::create([
                'nombre'   => $this->nuevo_atleta_nombre,
                'apellido' => $this->nuevo_atleta_apellido,
                'cedula'   => $this->nuevo_atleta_cedula,
            ]);
            $atleta = Atleta::create([
                'persona_id'    => $persona->id,
                'fecha_ingreso' => now()->toDateString(),
            ]);
            $this->atleta_id = $atleta->id;
        });

        $this->modalNuevoAtleta = false;
        $this->reset(['nuevo_atleta_nombre', 'nuevo_atleta_apellido', 'nuevo_atleta_cedula']);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Atleta registrado y seleccionado correctamente.');
    }

    // ── Render ────────────────────────────────────────────────────────────────
    public function render()
    {
        return view('livewire.actividades.plan-fisico.edit', [
            'atletas'      => Atleta::with('persona')->get(),
            'entrenadores' => Entrenador::with('persona')->get(),
        ])->layout('layouts.app');
    }
}
