<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comunidad extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $table = 'comunidades';

    protected $fillable = [
        'comunidad',
        'descripcion',
        'parroquia_id'
    ];

    public function setComunidadAttribute($value)
    {
        $this->attributes['comunidad'] = mb_strtoupper(trim($value), 'UTF-8');
    }

    public function getComunidadAttribute($value)
    {
        return mb_strtoupper($value, 'UTF-8');
    }

    public function parroquia()
    {
        return $this->belongsTo(Parroquia::class);
    }

    public function instalaciones()
    {
        return $this->hasMany(Instalaciones::class);
    }

    public function personas()
    {
        return $this->hasMany(Persona::class);
    }
}
