<?php

namespace App\Services;

use App\Models\PlanFisico;
use App\Models\PlanFisicoPrueba;
use App\Models\PlanFisicoResultado;
use Illuminate\Support\Facades\DB;
use Exception;

class PlanFisicoService
{
    /**
     * Crea un nuevo plan físico, registra sus pruebas asociadas y asigna al atleta.
     *
     * @param array $data Datos del plan (nombre, descripcion, entrenador_id, atleta_id, etc)
     * @param array $pruebas Array de pruebas [['nombre_prueba' => 'Flexiones', 'unidad_medida' => 'reps'], ...]
     * @return PlanFisico
     */
    public function crearPlan(array $data, array $pruebas): PlanFisico
    {
        return DB::transaction(function () use ($data, $pruebas) {
            // 1. Crear el Plan Físico
            $plan = PlanFisico::create($data);

            // 2. Crear las pruebas asociadas
            foreach ($pruebas as $pruebaData) {
                $plan->pruebas()->create([
                    'nombre_prueba' => $pruebaData['nombre_prueba'],
                    'unidad_medida' => $pruebaData['unidad_medida'] ?? null,
                ]);
            }

            return $plan;
        });
    }

    /**
     * Registra o actualiza el resultado de un atleta en una prueba específica de un plan.
     *
     * @param int $planId
     * @param int $pruebaId
     * @param int $atletaId
     * @param string|float $resultado
     * @return PlanFisicoResultado
     * @throws Exception Si el plan está finalizado o no corresponde
     */
    public function registrarResultado(int $planId, int $pruebaId, int $atletaId, $resultado): PlanFisicoResultado
    {
        $plan = PlanFisico::findOrFail($planId);

        if ($plan->estado === 'finalizado') {
            throw new Exception("El plan está bloqueado (finalizado). No se pueden registrar ni editar resultados.");
        }

        // Validar que la prueba pertenezca a este plan
        $prueba = PlanFisicoPrueba::where('id', $pruebaId)->where('plan_fisico_id', $planId)->first();
        if (!$prueba) {
            throw new Exception("La prueba indicada no pertenece al plan físico.");
        }

        // Validar que el atleta sea el dueño de este plan
        if ($plan->atleta_id !== $atletaId) {
            throw new Exception("El atleta no está asignado a este plan físico.");
        }

        // Usamos updateOrCreate para permitir que si se vuelve a enviar, se actualice en vez de duplicar
        return PlanFisicoResultado::updateOrCreate(
            [
                'atleta_id' => $atletaId,
                'plan_fisico_prueba_id' => $pruebaId,
            ],
            [
                'resultado' => $resultado,
                'fecha_registro' => now(),
            ]
        );
    }

    /**
     * Finaliza el plan, bloqueando cualquier edición futura.
     *
     * @param int $planId
     * @return PlanFisico
     */
    public function finalizarPlan(int $planId): PlanFisico
    {
        $plan = PlanFisico::findOrFail($planId);
        
        $plan->update(['estado' => 'finalizado']);

        return $plan;
    }

    /**
     * Obtiene el historial de planes y resultados de un atleta específico.
     * 
     * @param int $atletaId
     * @return array
     */
    public function obtenerResultadosAtleta(int $atletaId): array
    {
        // Obtenemos los planes del atleta, incluyendo pruebas y resultados
        $planes = PlanFisico::where('atleta_id', $atletaId)
        ->with(['pruebas' => function ($query) use ($atletaId) {
            $query->with(['resultados' => function ($q) use ($atletaId) {
                $q->where('atleta_id', $atletaId);
            }]);
        }])
        ->orderBy('fecha_inicio', 'desc')
        ->get();

        return $planes->toArray();
    }

    /**
     * Actualiza un plan físico existente.
     */
    public function actualizarPlan(int $planId, array $data): PlanFisico
    {
        $plan = PlanFisico::findOrFail($planId);
        $plan->update($data);
        return $plan;
    }

    /**
     * Elimina un plan físico y sus relaciones.
     */
    public function eliminarPlan(int $planId): bool
    {
        $plan = PlanFisico::findOrFail($planId);
        return $plan->delete();
    }

    /**
     * Agrega una nueva prueba a un plan físico existente.
     */
    public function agregarPrueba(int $planId, array $data): PlanFisicoPrueba
    {
        $plan = PlanFisico::findOrFail($planId);
        return $plan->pruebas()->create([
            'nombre_prueba' => $data['nombre_prueba'],
            'unidad_medida' => $data['unidad_medida'] ?? null,
        ]);
    }

    /**
     * Elimina una prueba de un plan físico.
     */
    public function eliminarPrueba(int $pruebaId): bool
    {
        $prueba = PlanFisicoPrueba::findOrFail($pruebaId);
        return $prueba->delete();
    }
}
