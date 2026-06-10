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

    public function escuelasClubes()
    {
        return $this->hasMany(EscuelasClubes::class, 'naturaleza_juridica_id');
    }
}
