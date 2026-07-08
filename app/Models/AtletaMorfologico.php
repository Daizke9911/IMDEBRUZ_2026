<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletaMorfologico extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;
    
    protected $fillable = [
        'atleta_id',
        'tipo_sangre', 
        'lateralidad', 
        'talla_zapato',
        'talla_mono',
        'talla_franela',
        'talla_short',
        'talla_chaqueta',
        'alergico_medicamentos',
        'especificacion_alergia',
    ];

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }
}