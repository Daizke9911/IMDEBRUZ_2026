<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'cedula',
        'nacionalidad_id',
        'correo',
        'fecha_nacimiento',
        'genero_id',
        'prefijo_id',
        'telefono',
        'direccion',
        'foto_perfil'
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
        ];
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function prefijo()
    {
        return $this->belongsTo(Prefijo::class);
    }

    public function genero()
    {
        return $this->belongsTo(Genero::class);
    }

    public function nacionalidad()
    {
        return $this->belongsTo(Nacionalidad::class);
    }
}
