<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanNutricional extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, \OwenIt\Auditing\Auditable;

    protected $table = 'planes_nutricionales';

    protected $fillable = [
        'titulo_plan',
        'atleta_id',
        'entrenador_id',
        'tipo_dieta',
        'calorias_objetivo',
        'proteinas_g',
        'grasas_g',
        'carbohidratos_g',
        'fecha_inicio',
        'fecha_fin',
        'observaciones',
        'activo',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean',
    ];

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }

    public function entrenador()
    {
        return $this->belongsTo(Entrenador::class);
    }
}