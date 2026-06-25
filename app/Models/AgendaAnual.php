<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AgendaAnual extends Model
{
    use HasFactory;

    protected $table = 'agendas_anuales';

    protected $fillable = [
        'anio',
        'estatus',
    ];

    public function actividades()
    {
        return $this->hasMany(Actividad::class);
    }
}
