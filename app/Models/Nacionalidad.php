<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Nacionalidad extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;

    protected $table = 'nacionalidades';

    protected $fillable = [
        'nombre_nacionalidad',
        'descripcion'
    ];

    public function personas()
    {
        return $this->hasMany(Persona::class);
    }
}
