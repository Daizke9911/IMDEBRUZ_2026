<?php

namespace App\Livewire\Actividades\PlanFisico;

use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\PlanFisico;
use App\Models\Persona;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Create extends Component
{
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

    // ── Modal Atleta Rápido ─────────────────────────────────────────────────
    public bool   $modalNuevoAtleta      = false;
    public string $nuevo_atleta_nombre   = '';
    public string $nuevo_atleta_apellido = '';
    public string $nuevo_atleta_cedula   = '';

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

    // ── Guardar ───────────────────────────────────────────────────────────────
    public function guardar(): void
    {
        // Regla de Exclusividad de Creación: doble validación (frontend @can + backend authorize)
        $this->authorize('crear-plan-fisico');

        $this->validate();

        PlanFisico::create([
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

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Plan físico registrado correctamente.');
        $this->redirect(route('planes-fisicos.index'), navigate: true);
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
        return view('livewire.actividades.plan-fisico.create', [
            'atletas'      => Atleta::with('persona')->get(),
            'entrenadores' => Entrenador::with('persona')->get(),
        ])->layout('layouts.app');
    }
}
