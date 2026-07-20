<?php

namespace App\Livewire\PlanFisico;

use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\PlanFisico;
use App\Models\Persona;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Create extends Component
{
    // ── Formulario ───────────────────────────────────────────────────────────
    public ?int $atleta_id = null;
    public ?int $entrenador_id = null;
    public string $nombre_plan = '';
    public string $descripcion = '';
    public string $objetivos = '';
    public string $fecha_inicio = '';
    public string $fecha_fin = '';
    public string $estado = 'activo';
    public string $observaciones = '';

    // ── Pruebas dinámicas ────────────────────────────────────────────────────
    public array $pruebas = [
        ['nombre_prueba' => '', 'unidad_medida' => '']
    ];

    public function addPrueba()
    {
        $this->pruebas[] = ['nombre_prueba' => '', 'unidad_medida' => ''];
    }

    public function removePrueba($index)
    {
        unset($this->pruebas[$index]);
        $this->pruebas = array_values($this->pruebas);
    }

    // ── Reutilización de Planes Genéricos en Memoria (Plantillas Estilo Hoja de Word) ──
    public static array $planesGenericos = [
        1 => [
            'titulo_plan' => 'Plan de Acondicionamiento Base y Movilidad - Fase I',
            'descripcion' => "Programa de acondicionamiento físico inicial orientado a la adaptación anatómica, corrección postural y mejora de los patrones de movimiento básicos.\n\n- Enfoque: Estabilidad articular, fortalecimiento del core y resistencia cardiovascular base.\n- Frecuencia recomendada: 3 días por semana (Lunes, Miércoles, Viernes).\n- Duración de sesión: 60 minutos.",
            'objetivos' => "1. Incrementar la movilidad de cadera y tobillos.\n2. Desarrollar la fuerza y resistencia del core (zona media).\n3. Establecer una base de capacidad aeróbica general (zona 2).\n4. Reducir el riesgo de lesiones futuras mediante la correcta técnica.",
            'observaciones' => "- Realizar calentamiento dinámico de 10 minutos antes de comenzar.\n- Mantener una hidratación constante durante toda la sesión.\n- NOTA DEL ENTRENADOR: [Ajustar el volumen de trabajo según el nivel de fatiga diario del atleta]",
        ],
        2 => [
            'titulo_plan' => 'Plan de Desarrollo de Fuerza Máxima e Hipertrofia',
            'descripcion' => "Programa de entrenamiento estructurado para la mejora de la fuerza absoluta, hipertrofia muscular y potencia neuromuscular mediante levantamientos multiarticulares básicos.\n\n- Enfoque: Progresión de cargas (RPE 7-9), tensión mecánica y volumen acumulado.\n- Frecuencia recomendada: 4 días por semana (Lunes, Martes, Jueves, Viernes).\n- Estructura: Torso / Pierna o Empuje / Tirón.",
            'objetivos' => "1. Aumentar el RM (Repetición Máxima) en Sentadilla, Peso Muerto y Press Banca.\n2. Estimular la hipertrofia muscular mediante rangos de 6-12 repeticiones.\n3. Mejorar la tasa de desarrollo de fuerza (RFD).\n4. Optimizar la coordinación inter e intramuscular.",
            'observaciones' => "- Descansos completos de 2 a 3 minutos entre series pesadas.\n- Registrar rigurosamente los pesos levantados en cada sesión.\n- AJUSTES DEL ENTRENADOR: [Colocar aquí si el atleta presenta molestias en hombros o rodillas]",
        ],
        3 => [
            'titulo_plan' => 'Plan de Resistencia Cardiovascular y Capacidad Aeróbica',
            'descripcion' => "Programa de entrenamiento orientado a la optimización del umbral anaeróbico, VO2 máx y resistencia muscular localizada, alternando entrenamientos de fondo con intervalos de alta intensidad.\n\n- Enfoque: Capacidad aeróbica (LSD), entrenamiento fraccionado (HIIT) y potencia láctica.\n- Frecuencia recomendada: 3-5 días por semana.",
            'objetivos' => "1. Incrementar el consumo máximo de oxígeno (VO2 máx).\n2. Elevar el umbral de lactato para retrasar la aparición de fatiga.\n3. Mejorar la eficiencia del sistema glucolítico y oxidativo.\n4. Fortalecer la resistencia a la fatiga en esfuerzos prolongados.",
            'observaciones' => "- Controlar la intensidad mediante monitor de frecuencia cardíaca (mantener en zonas 3 y 4 en días intensos).\n- Indispensable una sesión completa de estiramientos al finalizar.\n- CONTROL INDIVIDUAL: [Adaptar ritmos de carrera según el test de 2K o 5K]",
        ],
    ];

    /**
     * Carga el plan genérico seleccionado en memoria y sobrescribe todas las variables del formulario (estilo plantilla médica).
     */
    public function reutilizarPlan($id): void
    {
        if (isset(self::$planesGenericos[$id])) {
            $plan = self::$planesGenericos[$id];

            // Sobrescribimos todos los campos de texto del formulario
            $this->nombre_plan = $plan['titulo_plan'];
            $this->descripcion = $plan['descripcion'] ?? '';
            $this->objetivos = $plan['objetivos'] ?? '';
            $this->observaciones = $plan['observaciones'] ?? '';

            // Limpiamos errores de validación de todos estos campos
            $this->resetValidation(['nombre_plan', 'descripcion', 'objetivos', 'observaciones']);

            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Plantilla de plan base cargada. ¡Ya puedes personalizarla!');
        }
    }

    // ── Modal Atleta Rápido ─────────────────────────────────────────────────
    public bool $modalNuevoAtleta = false;
    public string $nuevo_atleta_nombre = '';
    public string $nuevo_atleta_apellido = '';
    public string $nuevo_atleta_cedula = '';

    // ── Validaciones ─────────────────────────────────────────────────────────
    public function rules(): array
    {
        return [
            'nombre_plan' => 'required|string|max:255',
            'entrenador_id' => 'required|integer|exists:entrenadores,id',
            'atleta_id' => 'required|exists:atletas,id',
            'pruebas' => 'required|array|min:1',
            'pruebas.*.nombre_prueba' => 'required|string|max:255',
            'pruebas.*.unidad_medida' => 'nullable|string|max:50',
            'descripcion' => 'nullable|string',
            'objetivos' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'estado' => 'required|in:activo,inactivo,completado,finalizado',
            'observaciones' => 'nullable|string',
        ];
    }

    protected $messages = [
        'nombre_plan.required' => 'El nombre del plan es obligatorio.',
        'entrenador_id.required' => 'Debe seleccionar un entrenador.',
        'entrenador_id.exists' => 'El entrenador seleccionado no es válido.',
        'atleta_id.required' => 'Debe seleccionar un atleta.',
        'atleta_id.exists' => 'El atleta seleccionado no es válido.',
        'pruebas.required' => 'Debe agregar al menos una prueba.',
        'pruebas.min' => 'Debe agregar al menos una prueba.',
        'pruebas.*.nombre_prueba.required' => 'El nombre de la prueba es obligatorio.',
        'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',
        'fecha_fin.required' => 'La fecha de finalización es obligatoria.',
        'fecha_fin.after' => 'La fecha fin debe ser posterior a la fecha de inicio.',
    ];

    // ── Guardar ───────────────────────────────────────────────────────────────
    public function guardar(\App\Services\PlanFisicoService $planFisicoService): void
    {
        // Regla de Exclusividad de Creación: doble validación (frontend @can + backend authorize)
        $this->authorize('crear-plan-fisico');

        $this->validate();

        $data = [
            'entrenador_id' => $this->entrenador_id,
            'atleta_id' => $this->atleta_id,
            'nombre_plan' => $this->nombre_plan,
            'descripcion' => $this->descripcion,
            'objetivos' => $this->objetivos,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'estado' => $this->estado,
            'observaciones' => $this->observaciones,
        ];

        $planFisicoService->crearPlan($data, $this->pruebas);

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
            'nuevo_atleta_nombre' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\-\']+$/u'],
            'nuevo_atleta_apellido' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\-\']+$/u'],
            'nuevo_atleta_cedula' => ['required', 'digits_between:6,10', 'unique:personas,cedula'],
        ], [
            'nuevo_atleta_nombre.required' => 'El nombre es obligatorio.',
            'nuevo_atleta_nombre.regex' => 'El nombre solo puede contener letras y espacios.',
            'nuevo_atleta_apellido.required' => 'El apellido es obligatorio.',
            'nuevo_atleta_apellido.regex' => 'El apellido solo puede contener letras y espacios.',
            'nuevo_atleta_cedula.required' => 'La cédula es obligatoria.',
            'nuevo_atleta_cedula.digits_between' => 'La cédula debe tener entre 6 y 10 dígitos numéricos.',
            'nuevo_atleta_cedula.unique' => 'Ya existe una persona registrada con esa cédula.',
        ]);

        DB::transaction(function () {
            $persona = Persona::create([
                'nombre' => $this->nuevo_atleta_nombre,
                'apellido' => $this->nuevo_atleta_apellido,
                'cedula' => $this->nuevo_atleta_cedula,
            ]);
            $atleta = Atleta::create([
                'persona_id' => $persona->id,
                'fecha_ingreso' => now()->toDateString(),
            ]);
            $this->atletas_ids[] = $atleta->id;
        });

        $this->modalNuevoAtleta = false;
        $this->reset(['nuevo_atleta_nombre', 'nuevo_atleta_apellido', 'nuevo_atleta_cedula']);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Atleta registrado y seleccionado correctamente.');
    }

    // ── Render ────────────────────────────────────────────────────────────────
    public function render()
    {
        return view('livewire.plan-fisico.create', [
            'atletas' => Atleta::with('persona')->get(),
            'entrenadores' => Entrenador::with('persona')->get(),
        ])->layout('layouts.app');
    }
}
