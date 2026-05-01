<?php

namespace App\Livewire\NucleoNutricional;

use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\NucleoNutricional as NutricionModel;
use App\Models\Persona;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination;

    // ── UI State ─────────────────────────────────────────────────────────────
    public string $search           = '';
    public bool   $modalFormulario  = false;
    public bool   $modalEliminar    = false;
    public bool   $modalVer         = false;
    public bool   $modalNuevoAtleta = false;
    public string $modoFormulario   = 'crear'; // 'crear' | 'editar'

    // ── Formulario principal ──────────────────────────────────────────────────
    public ?int    $nutricion_id      = null;
    public ?int    $atleta_id         = null;
    public ?int    $entrenador_id     = null;
    public string  $titulo_plan       = '';
    public string  $tipo_dieta        = 'Mantenimiento';
    public string  $calorias_diarias  = '';
    public string  $fecha_inicio      = '';
    public string  $fecha_fin         = '';
    public string  $observaciones     = '';
    public ?int    $registroAEliminar = null;
    public ?string $tituloAEliminar   = null;

    // ── Vista (solo lectura) ─────────────────────────────────────────────────
    public ?array $registroVer = null;

    // ── Mini-formulario Atleta rápido ────────────────────────────────────────
    public string $nuevo_atleta_nombre   = '';
    public string $nuevo_atleta_apellido = '';
    public string $nuevo_atleta_cedula   = '';

    // ── Lifecycle ────────────────────────────────────────────────────────────
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    // ── Validaciones ─────────────────────────────────────────────────────────
    public function rules(): array
    {
        return [
            'titulo_plan'      => 'required|string|max:255',
            'atleta_id'        => 'required|integer|exists:atletas,id',
            'entrenador_id'    => 'required|integer|exists:entrenadors,id',
            'tipo_dieta'       => 'required|in:Déficit Calórico,Mantenimiento,Superávit Calórico',
            'calorias_diarias' => 'required|integer|min:1001',
            'fecha_inicio'     => 'required|date',
            'fecha_fin'        => 'required|date|after_or_equal:fecha_inicio',
            'observaciones'    => 'nullable|string',
        ];
    }

    protected $messages = [
        'titulo_plan.required'      => 'El título del plan es obligatorio.',
        'atleta_id.required'        => 'Debe seleccionar un atleta.',
        'atleta_id.exists'          => 'El atleta seleccionado no es válido.',
        'entrenador_id.required'    => 'Debe seleccionar un entrenador.',
        'entrenador_id.exists'      => 'El entrenador seleccionado no es válido.',
        'tipo_dieta.required'       => 'Debe seleccionar un tipo de dieta.',
        'tipo_dieta.in'             => 'El tipo de dieta seleccionado no es válido.',
        'calorias_diarias.required' => 'Las calorías diarias son obligatorias.',
        'calorias_diarias.integer'  => 'Las calorías deben ser un número entero.',
        'calorias_diarias.min'      => 'Las calorías deben ser mayores a 1000 kcal.',
        'fecha_inicio.required'     => 'La fecha de inicio es obligatoria.',
        'fecha_fin.required'        => 'La fecha de finalización es obligatoria.',
        'fecha_fin.after_or_equal'  => 'La fecha fin debe ser igual o posterior a la fecha de inicio.',
    ];

    // ── CRUD ─────────────────────────────────────────────────────────────────

    /**
     * Regla de Exclusividad: Solo Entrenadores pueden crear.
     * La vista oculta el botón, pero aquí validamos también en backend.
     */
    public function abrirCrear(): void
    {
        $this->resetFormulario();
        $this->modoFormulario  = 'crear';
        $this->modalFormulario = true;
    }

    public function guardar(): void
    {
        $this->authorize('crear-nucleo-nutricional');
        $this->validate();

        NutricionModel::create([
            'atleta_id'        => $this->atleta_id,
            'entrenador_id'    => $this->entrenador_id,
            'titulo_plan'      => $this->titulo_plan,
            'tipo_dieta'       => $this->tipo_dieta,
            'calorias_diarias' => $this->calorias_diarias,
            'fecha_inicio'     => $this->fecha_inicio,
            'fecha_fin'        => $this->fecha_fin,
            'observaciones'    => $this->observaciones,
        ]);

        $this->modalFormulario = false;
        $this->resetFormulario();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Perfil nutricional creado correctamente.');
    }

    public function abrirEditar(int $id): void
    {
        $this->resetFormulario();
        $registro = NutricionModel::findOrFail($id);

        $this->nutricion_id      = $registro->id;
        $this->atleta_id         = $registro->atleta_id;
        $this->entrenador_id     = $registro->entrenador_id;
        $this->titulo_plan       = $registro->titulo_plan;
        $this->tipo_dieta        = $registro->tipo_dieta;
        $this->calorias_diarias  = (string) $registro->calorias_diarias;
        $this->fecha_inicio      = $registro->fecha_inicio->format('Y-m-d');
        $this->fecha_fin         = $registro->fecha_fin->format('Y-m-d');
        $this->observaciones     = $registro->observaciones ?? '';

        $this->modoFormulario  = 'editar';
        $this->modalFormulario = true;
    }

    public function actualizar(): void
    {
        $this->validate();

        NutricionModel::findOrFail($this->nutricion_id)->update([
            'atleta_id'        => $this->atleta_id,
            'entrenador_id'    => $this->entrenador_id,
            'titulo_plan'      => $this->titulo_plan,
            'tipo_dieta'       => $this->tipo_dieta,
            'calorias_diarias' => $this->calorias_diarias,
            'fecha_inicio'     => $this->fecha_inicio,
            'fecha_fin'        => $this->fecha_fin,
            'observaciones'    => $this->observaciones,
        ]);

        $this->modalFormulario = false;
        $this->resetFormulario();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Perfil nutricional actualizado correctamente.');
    }

    public function abrirVer(int $id): void
    {
        $reg = NutricionModel::with(['atleta.persona', 'entrenador.persona'])->findOrFail($id);
        $this->registroVer = [
            'titulo_plan'      => $reg->titulo_plan,
            'atleta'           => trim(optional($reg->atleta?->persona)->nombre . ' ' . optional($reg->atleta?->persona)->apellido),
            'entrenador'       => trim(optional($reg->entrenador?->persona)->nombre . ' ' . optional($reg->entrenador?->persona)->apellido),
            'tipo_dieta'       => $reg->tipo_dieta,
            'calorias_diarias' => $reg->calorias_diarias,
            'fecha_inicio'     => $reg->fecha_inicio->format('d/m/Y'),
            'fecha_fin'        => $reg->fecha_fin->format('d/m/Y'),
            'observaciones'    => $reg->observaciones ?? 'Sin observaciones.',
        ];
        $this->modalVer = true;
    }

    public function confirmarEliminacion(int $id): void
    {
        $registro = NutricionModel::findOrFail($id);
        $this->registroAEliminar = $id;
        $this->tituloAEliminar   = $registro->titulo_plan;
        $this->modalEliminar     = true;
    }

    /**
     * Regla de Auditoría: El Trabajador puede eliminar registros.
     */
    public function eliminar(): void
    {
        NutricionModel::findOrFail($this->registroAEliminar)->delete();
        $this->modalEliminar     = false;
        $this->registroAEliminar = null;
        $this->tituloAEliminar   = null;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Perfil nutricional eliminado correctamente.');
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

    // ── Helpers ───────────────────────────────────────────────────────────────
    private function resetFormulario(): void
    {
        $this->reset([
            'nutricion_id', 'atleta_id', 'entrenador_id', 'titulo_plan',
            'calorias_diarias', 'fecha_inicio', 'fecha_fin', 'observaciones',
        ]);
        $this->tipo_dieta = 'Mantenimiento';
        $this->resetValidation();
    }

    // ── Render ────────────────────────────────────────────────────────────────
    public function render()
    {
        /**
         * Búsqueda Múltiple: filtra por título del plan, nombre del atleta o tipo de dieta.
         */
        $registros = NutricionModel::with(['atleta.persona', 'entrenador.persona'])
            ->when($this->search, function ($query) {
                $query->where('titulo_plan', 'like', '%' . $this->search . '%')
                    ->orWhere('tipo_dieta', 'like', '%' . $this->search . '%')
                    ->orWhereHas('atleta.persona', fn ($q) =>
                        $q->where('nombre', 'like', '%' . $this->search . '%')
                          ->orWhere('apellido', 'like', '%' . $this->search . '%')
                    );
            })
            ->orderBy('id', 'desc')
            ->paginate(10)->onEachSide(-2);

        $atletas      = Atleta::with('persona')->get();
        $entrenadores = Entrenador::with('persona')->get();

        return view('livewire.nucleo-nutricional.index', compact('registros', 'atletas', 'entrenadores'))
            ->layout('layouts.app');
    }
}
