<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Representante extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $fillable = [
        'persona_id',
        'profesion_oficio',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function atletas()
    {
        return $this->belongsToMany(Atleta::class, 'atleta_representantes')
                    ->withPivot('parentesco', 'es_representante_legal')
                    ->withTimestamps();
    }
}
