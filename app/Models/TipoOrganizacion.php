<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoOrganizacion extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $table = 'tipo_organizaciones';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function escuelas_clubes()
    {
        return $this->hasMany(EscuelasClubes::class, 'tipo_organizacion_id');
    }
}
