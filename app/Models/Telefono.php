<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Telefono extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;
    
    protected $fillable = [
        'persona_id',
        'prefijo_id',
        'numero',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function prefijo()
    {
        return $this->belongsTo(Prefijo::class);
    }
}
