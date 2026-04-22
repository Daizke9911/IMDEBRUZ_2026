<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletaSocioEconomico extends Model
{
    protected $fillable = [
        'atleta_id',
        'numero_hermanos',
        'condicion_vivienda',
        'material_vivienda',
        'ingreso_familiar_mensual',
    ];

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }
}
