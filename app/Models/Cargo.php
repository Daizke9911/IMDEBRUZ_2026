<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $fillable = [
        'nombre_cargo',
        'descripcion',
    ];

    //ucfirst() convierte el primer carácter a mayúscula.
    //strtolower() convierte el resto a minúsculas (para evitar mayúsculas intermedias no deseadas).
    //trim() elimina espacios sobrantes al inicio y final.
    public function setNombreCargoAttribute($value)
    {
        $this->attributes['nombre_cargo'] = ucfirst(strtolower(trim($value)));
    }

    public function trabajadores()
    {
        return $this->hasMany(Trabajador::class);
    }
}
