<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsumoDiario extends Model
{
    use HasFactory;

    protected $table = 'consumos_diarios';

    protected $fillable = [
        'atleta_id',
        'alimento_id',
        'tipo_comida',
        'cantidad_porciones',
        'fecha_consumo',
        'kcal_totales',
        'proteinas_totales',
        'carbohidratos_totales',
        'grasas_totales',
    ];

    /**
     * Relación: Un consumo pertenece a un atleta
     */
    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }

    /**
     * Relación: Un consumo contiene un alimento específico del diccionario
     */
    public function alimento()
    {
        return $this->belongsTo(Alimento::class);
    }
}