<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parroquia extends Model
{
    protected $fillable = [
        'parroquia',
        'descripcion'
    ];

    public function setParroquiaAttribute($value)
    {
        $this->attributes['parroquia'] = ucwords(strtolower(trim($value)));
    }

    public function getParroquiaAttribute($value)
    {
        return ucwords(strtolower($value));
    }

    public function comunidades()
    {
        return $this->hasMany(Comunidad::class);
    }
}
