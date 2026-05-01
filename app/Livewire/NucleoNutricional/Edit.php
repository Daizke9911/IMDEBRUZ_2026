<?php

namespace App\Livewire\NucleoNutricional;

use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\NucleoNutricional as NutricionModel;
use App\Models\Persona;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Edit extends Component
{
    public int $nutricionId;

    // ── Formulario ───────────────────────────────────────────────────────────
    public ?int   $atleta_id        = null;
    public ?int   $entrenador_id    = null;
    public string $titulo_plan      = '';
    public string $tipo_dieta       = 'Mantenimiento';
    public string $calorias_diarias = '';
    public string $fecha_inicio     = '';
    public string $fecha_fin        = '';
    public string $observaciones    = '';

    // ── Modal Atleta Rápido ──────────────────────────────────────────────────
    public bool   $modalNuevoAtleta      = false;
    public string $nuevo_atleta_nombre   = '';
    public string $nuevo_atleta_apellido = '';
    public string $nuevo_atleta_cedula   = '';

    // ── Mount ────────────────────────────────────────────────────────────────
    public function mount(int $id): void
    {
        $this->nutricionId = $id;
        $registro = NutricionModel::findOrFail($id);

        $this->atleta_id        = $registro->atleta_id;
        $this->entrenador_id    = $registro->entrenador_id;
        $this->titulo_plan      = $registro->titulo_plan;
        $this->tipo_dieta       = $registro->tipo_dieta;
        $this->calorias_diarias = (string) $registro->calorias_diarias;
        $this->fecha_inicio     = $registro->fecha_inicio->format('Y-m-d');
        $this->fecha_fin        = $registro->fecha_fin->format('Y-m-d');
        $this->observaciones    = $registro->observaciones ?? '';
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
        'entrenador_id.required'    => 'Debe seleccionar un entrenador.',
        'tipo_dieta.required'       => 'Debe seleccionar un tipo de dieta.',
        'calorias_diarias.required' => 'Las calorías diarias son obligatorias.',
        'calorias_diarias.integer'  => 'Las calorías deben ser un número entero.',
        'calorias_diarias.min'      => 'Las calorías deben ser mayores a 1000 kcal.',
        'fecha_inicio.required'     => 'La fecha de inicio es obligatoria.',
        'fecha_fin.required'        => 'La fecha de finalización es obligatoria.',
        'fecha_fin.after_or_equal'  => 'La fecha fin debe ser igual o posterior a la fecha de inicio.',
    ];

    // ── Actualizar ────────────────────────────────────────────────────────────
    public function actualizar(): void
    {
        $this->validate();

        NutricionModel::findOrFail($this->nutricionId)->update([
            'atleta_id'        => $this->atleta_id,
            'entrenador_id'    => $this->entrenador_id,
            'titulo_plan'      => $this->titulo_plan,
            'tipo_dieta'       => $this->tipo_dieta,
            'calorias_diarias' => $this->calorias_diarias,
            'fecha_inicio'     => $this->fecha_inicio,
            'fecha_fin'        => $this->fecha_fin,
            'observaciones'    => $this->observaciones,
        ]);

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Perfil nutricional actualizado correctamente.');
        $this->redirect(route('nucleo-nutricional.show', $this->nutricionId), navigate: true);
    }

    // ── Atleta Rápido ─────────────────────────────────────────────────────────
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
        return view('livewire.nucleo-nutricional.edit', [
            'atletas'      => Atleta::with('persona')->get(),
            'entrenadores' => Entrenador::with('persona')->get(),
        ])->layout('layouts.app');
    }
}
