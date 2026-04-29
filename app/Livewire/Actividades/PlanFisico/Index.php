<?php

namespace App\Livewire\Actividades\PlanFisico;

use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\PlanFisico;
use App\Models\Persona;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination;

    // ── UI State ─────────────────────────────────────────────────────────────
    public string $search          = '';
    public bool   $modalFormulario = false;
    public bool   $modalEliminar   = false;
    public bool   $modalVer        = false;
    public bool   $modalNuevoAtleta = false;
    public string $modoFormulario  = 'crear'; // 'crear' | 'editar'

    // ── Formulario principal ─────────────────────────────────────────────────
    public ?int   $plan_id        = null;
    public ?int   $atleta_id      = null;
    public ?int   $entrenador_id  = null;
    public string $nombre_plan    = '';
    public string $descripcion    = '';
    public string $objetivos      = '';
    public string $fecha_inicio   = '';
    public string $fecha_fin      = '';
    public string $estado         = 'activo';
    public string $observaciones  = '';
    public ?int   $planAEliminar  = null;
    public ?string $nombrePlanAEliminar = null;

    // ── Vista (solo lectura) ─────────────────────────────────────────────────
    public ?array $planVer = null;

    // ── Mini-formulario Atleta rápido ────────────────────────────────────────
    public string $nuevo_atleta_nombre   = '';
    public string $nuevo_atleta_apellido = '';
    public string $nuevo_atleta_cedula   = '';

    // ── Lifecycle ────────────────────────────────────────────────────────────
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    // ── Validaciones ────────────────────────────────────────────────────────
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
        'estado.in'              => 'El estado seleccionado no es válido.',
    ];

    // ── CRUD ─────────────────────────────────────────────────────────────────
    public function abrirCrear(): void
    {
        $this->resetFormulario();
        $this->modoFormulario  = 'crear';
        $this->modalFormulario = true;
    }

    public function guardar(): void
    {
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

        $this->modalFormulario = false;
        $this->resetFormulario();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Plan físico creado correctamente.');
    }

    public function abrirEditar(int $id): void
    {
        $this->resetFormulario();
        $plan = PlanFisico::findOrFail($id);

        $this->plan_id       = $plan->id;
        $this->atleta_id     = $plan->atleta_id;
        $this->entrenador_id = $plan->entrenador_id;
        $this->nombre_plan   = $plan->nombre_plan;
        $this->descripcion   = $plan->descripcion ?? '';
        $this->objetivos     = $plan->objetivos ?? '';
        $this->fecha_inicio  = $plan->fecha_inicio->format('Y-m-d');
        $this->fecha_fin     = $plan->fecha_fin->format('Y-m-d');
        $this->estado        = $plan->estado;
        $this->observaciones = $plan->observaciones ?? '';

        $this->modoFormulario  = 'editar';
        $this->modalFormulario = true;
    }

    public function actualizar(): void
    {
        $this->validate();

        PlanFisico::findOrFail($this->plan_id)->update([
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

        $this->modalFormulario = false;
        $this->resetFormulario();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Plan físico actualizado correctamente.');
    }

    public function abrirVer(int $id): void
    {
        $plan = PlanFisico::with(['atleta.persona', 'entrenador.persona'])->findOrFail($id);
        $this->planVer  = [
            'nombre_plan'   => $plan->nombre_plan,
            'atleta'        => optional($plan->atleta?->persona)->nombre . ' ' . optional($plan->atleta?->persona)->apellido,
            'entrenador'    => optional($plan->entrenador?->persona)->nombre . ' ' . optional($plan->entrenador?->persona)->apellido,
            'descripcion'   => $plan->descripcion ?? 'Sin descripción.',
            'objetivos'     => $plan->objetivos ?? 'Sin objetivos definidos.',
            'fecha_inicio'  => $plan->fecha_inicio->format('d/m/Y'),
            'fecha_fin'     => $plan->fecha_fin->format('d/m/Y'),
            'estado'        => $plan->estado,
            'observaciones' => $plan->observaciones ?? 'Sin observaciones.',
        ];
        $this->modalVer = true;
    }

    public function confirmarEliminacion(int $id): void
    {
        $plan = PlanFisico::findOrFail($id);
        $this->planAEliminar        = $id;
        $this->nombrePlanAEliminar  = $plan->nombre_plan;
        $this->modalEliminar        = true;
    }

    public function eliminar(): void
    {
        PlanFisico::findOrFail($this->planAEliminar)->delete();
        $this->modalEliminar       = false;
        $this->planAEliminar       = null;
        $this->nombrePlanAEliminar = null;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Plan físico eliminado correctamente.');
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
            'nuevo_atleta_nombre'   => 'required|string|max:255',
            'nuevo_atleta_apellido' => 'required|string|max:255',
            'nuevo_atleta_cedula'   => 'required|string|max:20|unique:personas,cedula',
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

    // ── Helpers ──────────────────────────────────────────────────────────────
    private function resetFormulario(): void
    {
        $this->reset([
            'plan_id', 'atleta_id', 'entrenador_id', 'nombre_plan',
            'descripcion', 'objetivos', 'fecha_inicio', 'fecha_fin',
            'observaciones',
        ]);
        $this->estado = 'activo';
        $this->resetValidation();
    }

    // ── Render ───────────────────────────────────────────────────────────────
    public function render()
    {
        $planes = PlanFisico::with(['atleta.persona', 'entrenador.persona'])
            ->when($this->search, function ($query) {
                $query->where('nombre_plan', 'like', '%' . $this->search . '%')
                    ->orWhereHas('atleta.persona', fn ($q) =>
                        $q->where('nombre', 'like', '%' . $this->search . '%')
                          ->orWhere('apellido', 'like', '%' . $this->search . '%')
                    )
                    ->orWhereHas('entrenador.persona', fn ($q) =>
                        $q->where('nombre', 'like', '%' . $this->search . '%')
                          ->orWhere('apellido', 'like', '%' . $this->search . '%')
                    );
            })
            ->orderBy('id', 'desc')
            ->paginate(10)->onEachSide(-2);

        $atletas      = Atleta::with('persona')->get();
        $entrenadores = Entrenador::with('persona')->get();

        return view('livewire.actividades.plan-fisico.index', compact('planes', 'atletas', 'entrenadores'))
            ->layout('layouts.app');
    }
}
