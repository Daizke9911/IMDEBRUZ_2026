<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletaAcademia extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $fillable = [
        'atleta_id',
        'nivel_academico',
        'nombre_institucion',
        'grado',
        'turno',
        'maestro_guia',
    ];

    protected function casts(): array
    {
        return [
            'nivel_academico' => 'string',
            'nombre_institucion' => 'string',
            'grado' => 'string',
            'turno' => 'string',
            'maestro_guia' => 'string',
        ];
    }

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }
}
