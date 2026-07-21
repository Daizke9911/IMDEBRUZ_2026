<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alimento extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'grupo_id',
        'nombre',
        'porcion_sugerida',
        'unidad_medida',
        'descripcion_casa',
        'kcal_reales',
        'proteinas_reales',
        'carbohidratos_r',
        'grasas_reales',
        'fibra_reales',
    ];

    public function grupo()
    {
        // withTrashed() para que si borran un grupo, el historial de este alimento no rompa la vista
        return $this->belongsTo(GrupoAlimento::class, 'grupo_id')->withTrashed();
    }

    public function preferencias()
    {
        return $this->hasMany(PreferenciaAtleta::class);
    }

    public function registroConsumos()
    {
        return $this->hasMany(RegistroConsumo::class);
    }

    public function consumoDiario()
    {
        return $this->hasMany(ConsumoDiario::class);
    }
}