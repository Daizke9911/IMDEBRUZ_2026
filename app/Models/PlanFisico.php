<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanFisico extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'planes_fisicos';

    protected $fillable = [
        'entrenador_id',
        'atleta_id',
        'nombre_plan',
        'descripcion',
        'objetivos',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin'    => 'date',
    ];

    // ── Relaciones ────────────────────────────────────────────────────────────

    /**
     * El plan físico pertenece a un único atleta asignado.
     */
    public function atleta()
    {
        return $this->belongsTo(Atleta::class, 'atleta_id');
    }

    /**
     * Relación: Un plan está compuesto por múltiples pruebas.
     */
    public function pruebas()
    {
        return $this->hasMany(PlanFisicoPrueba::class);
    }

    /**
     * Regla de Integridad Relacional: Pertenece a un único Entrenador responsable.
     */
    public function entrenador()
    {
        return $this->belongsTo(Entrenador::class);
    }
}
