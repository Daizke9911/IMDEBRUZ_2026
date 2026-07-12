<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GrupoAlimento extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, \OwenIt\Auditing\Auditable;

    protected $table = 'grupos_alimentos';

    protected $fillable = [
        'nombre',
        'kcal_promedio',
        'proteinas_promedio',
        'carbohidratos_p',
        'grasas_promedio',
        'fibra_promedio',
    ];

    public function alimentos()
    {
        return $this->hasMany(Alimento::class, 'grupo_id');
    }
}