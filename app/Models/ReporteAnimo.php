<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReporteAnimo extends Model
{
    use HasFactory;

   protected $fillable = [
        'nombre_atleta', 
        'nivel_id', 
        'nivel_label', 
        'comentario'
    ];
}
