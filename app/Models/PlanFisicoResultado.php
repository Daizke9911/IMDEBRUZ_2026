<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanFisicoResultado extends Model
{
    protected $table = 'plan_fisico_resultados';

    protected $fillable = [
        'atleta_id',
        'plan_fisico_prueba_id',
        'resultado',
        'fecha_registro',
    ];

    protected $casts = [
        'fecha_registro' => 'datetime',
    ];

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }

    public function prueba()
    {
        return $this->belongsTo(PlanFisicoPrueba::class, 'plan_fisico_prueba_id');
    }
}
