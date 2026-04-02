<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'cedula',
        'nacionalidad',
        'correo',
        'fecha_nacimiento',
        'genero',
        'prefijo_id',
        'telefono',
        'direccion',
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
}
