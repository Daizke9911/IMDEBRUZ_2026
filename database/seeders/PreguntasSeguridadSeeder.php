<?php

namespace Database\Seeders;

use App\Models\PreguntasSeguridad;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PreguntasSeguridadSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questionSets = [
            1 => [
                ['pregunta' => '¿Cuál es el nombre de tu primera mascota?', 'respuesta' => 'Fluffy'],
                ['pregunta' => '¿Cuál es tu color favorito?', 'respuesta' => 'Azul'],
                ['pregunta' => '¿En qué ciudad naciste?', 'respuesta' => 'Caracas'],
            ],
            2 => [
                ['pregunta' => '¿Cuál es tu comida favorita?', 'respuesta' => 'Arepas'],
                ['pregunta' => '¿Cuál fue el nombre de tu escuela primaria?', 'respuesta' => 'San José'],
                ['pregunta' => '¿Cuál es tu película favorita?', 'respuesta' => 'Inception'],
            ],
        ];

        foreach ($questionSets as $userId => $questions) {
            $user = User::find($userId);
            if (! $user) {
                continue;
            }

            // Asegura 3 preguntas exactas por usuario (recrea para evitar duplicados). 
            PreguntasSeguridad::where('user_id', $userId)->delete();

            foreach ($questions as $item) {
                PreguntasSeguridad::create([
                    'user_id' => $userId,
                    'pregunta' => $item['pregunta'],
                    'respuesta' => Hash::make($item['respuesta']),
                ]);
            }
        }
    }
}
