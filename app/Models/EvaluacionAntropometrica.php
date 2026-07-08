<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluacionAntropometrica extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, \OwenIt\Auditing\Auditable;

    protected $table = 'evaluaciones_antropometricas';

    protected $fillable = [
        'atleta_id',
        'peso_kg',
        'estatura_cm',
        'pliegue_tricipital',
        'pliegue_subescapular',
        'pliegue_supraespinal',
        'pliegue_abdominal',
        'porcentaje_grasa',
        'porcentaje_musculo',
        'fecha_evaluacion',
    ];

    protected $casts = [
        'fecha_evaluacion' => 'date',
    ];

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }
}