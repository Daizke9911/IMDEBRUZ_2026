<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre_producto' => $this->name, // Podemos cambiar el nombre para la App
            'precio' => $this->price,
            'disponibilidad' => $this->stock > 0 ? 'En inventario' : 'Agotado',
        ];
    }
}
