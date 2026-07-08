<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RegistroConsumo extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, \OwenIt\Auditing\Auditable;

    protected $table = 'registro_consumos';

    protected $fillable = [
        'atleta_id',
        'alimento_id',
        'cantidad_gramos',
        'fecha_registro',
    ];

    protected $casts = [
        'fecha_registro' => 'datetime',
    ];

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }

    public function alimento()
    {
        return $this->belongsTo(Alimento::class)->withTrashed();
    }
}