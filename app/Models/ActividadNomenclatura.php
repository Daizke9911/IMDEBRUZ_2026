<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActividadNomenclatura extends Model
{
    use HasFactory;

    protected $table = 'actividad_nomenclaturas';

    protected $fillable = [
        'codigo',
        'descripcion',
        'color_hex',
    ];

    public function actividades()
    {
        return $this->hasMany(Actividad::class, 'nomenclatura_id');
    }

}
