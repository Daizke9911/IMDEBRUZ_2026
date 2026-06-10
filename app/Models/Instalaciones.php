<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instalaciones extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $fillable = [
        'nombre_instalacion',
        'descripcion',
        'comunidad_id',
        'direccion'
    ];

    public function escuelasClubes()
    {
        return $this->hasMany(EscuelasClubes::class, 'instalacion_id');
    }
    
    public function comunidad()
    {
        return $this->belongsTo(Comunidad::class);
    }
}
