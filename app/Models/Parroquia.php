<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parroquia extends Model
{
    protected $fillable = [
        'parroquia',
        'descripcion'
    ];

    public function comunidades()
    {
        return $this->hasMany(Comunidad::class);
    }
}
