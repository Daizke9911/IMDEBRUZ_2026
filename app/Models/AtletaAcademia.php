<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtletaAcademia extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $fillable = [
        'atleta_id',
        'nivel_academico',
        'institucion_id',
        'grado',
        'turno',
    ];

    protected function casts(): array
    {
        return [
            'nivel_academico' => 'string',
            'grado' => 'string',
            'turno' => 'string',
        ];
    }

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }

    public function institucion()
    {
        return $this->belongsTo(EscuelasClubes::class, 'institucion_id');
    }
}
