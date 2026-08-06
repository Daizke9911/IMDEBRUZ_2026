<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class ReporteAnimo extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'reporte_animos';

    protected $fillable = [
        'persona_id',
        'nivel_animo',
        'nivel_id',
        'nivel_label',
        'descripcion',
        'comentario',
        'fecha_registro',
        'origen'
    ];

    /**
     * Relación con la persona (atleta).
     */
    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }
}