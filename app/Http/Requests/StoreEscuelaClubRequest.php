<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEscuelaClubRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Cambiar a true si el usuario autenticado tiene permisos
        return true; 
    }

    public function rules(): array
    {
        return [
            // Paso 1: Clasificación
            'tipo_organizacion_id' => 'required|exists:tipo_organizacions,id',
            'naturaleza_juridica_id' => 'required|exists:naturaleza_juridicas,id',
            'nombre_escuela' => 'required|string|max:255',
            'identificador_legal' => 'nullable|string|max:50',
            'descripcion' => 'nullable|string|max:500',
            'fecha_fundacion' => 'nullable|date', // 'before_or_equal:today' dependía de tu requerimiento original
            'club_legal' => 'nullable|boolean',
            'logo_url' => 'nullable|image|max:2048', // Nota: para APIs, a veces es mejor recibir base64.
            'encargado_id' => 'required|exists:entrenadores,id',
            
            // Paso 2: Ubicación
            'instalacion_id' => 'nullable|exists:instalaciones,id',
            'direccion' => 'nullable|string|max:255',
            'telefono_contacto' => 'nullable|string|max:20',
            'correo_contacto' => 'nullable|email|max:100',
            
            // Paso 3: Perfil Deportivo
            'disciplinas_club' => 'required|array|min:1',
            'disciplinas_club.*' => 'exists:disciplinas,id',
            
            'entrenadores_club' => 'nullable|array',
            'entrenadores_club.*.entrenador_id' => 'required_with:entrenadores_club|exists:entrenadores,id',
            'entrenadores_club.*.rol' => 'nullable|string|max:100',
        ];
    }
}