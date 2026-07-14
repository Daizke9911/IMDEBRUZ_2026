<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NaturalezaJuridica extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $table = 'naturaleza_juridicas';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    //ucfirst() convierte el primer carácter a mayúscula.
    //strtolower() convierte el resto a minúsculas (para evitar mayúsculas intermedias no deseadas).
    //trim() elimina espacios sobrantes al inicio y final.
    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = ucfirst(strtolower(trim($value)));
    }

    public function getNombreAttribute($value)
    {
        return mb_ucfirst($value, 'UTF-8');
    }

    public function escuelasClubes()
    {
        return $this->hasMany(EscuelasClubes::class, 'naturaleza_juridica_id');
    }
}
