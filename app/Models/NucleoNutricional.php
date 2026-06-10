<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NucleoNutricional extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'nucleo_nutricionals';

    protected $fillable = [
        'atleta_id',
        'entrenador_id',
        'titulo_plan',
        'tipo_dieta',
        'calorias_diarias',
        'fecha_inicio',
        'fecha_fin',
        'observaciones',
    ];

    protected $casts = [
        'fecha_inicio'     => 'date',
        'fecha_fin'        => 'date',
        'calorias_diarias' => 'integer',
    ];

    // ── Relaciones ────────────────────────────────────────────────────────────

    /**
     * Regla de Integridad Relacional: Pertenece a un único Atleta.
     */
    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }

    /**
     * Regla de Integridad Relacional: Pertenece a un único Entrenador responsable.
     */
    public function entrenador()
    {
        return $this->belongsTo(Entrenador::class);
    }
}
