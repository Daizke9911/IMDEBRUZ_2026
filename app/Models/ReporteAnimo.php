<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReporteAnimo extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

   protected $fillable = [
        'nombre_atleta', 
        'nivel_id', 
        'nivel_label', 
        'comentario'
    ];
}
