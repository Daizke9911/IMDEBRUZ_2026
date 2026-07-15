<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanFisicoPrueba extends Model
{
    protected $table = 'plan_fisico_pruebas';

    protected $fillable = [
        'plan_fisico_id',
        'nombre_prueba',
        'unidad_medida',
    ];

    public function planFisico()
    {
        return $this->belongsTo(PlanFisico::class);
    }

    public function resultados()
    {
        return $this->hasMany(PlanFisicoResultado::class);
    }
}
