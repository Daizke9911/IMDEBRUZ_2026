<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;
use App\Models\FraseMotivacional;

class FraseMotivacionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Deportiva'],
            ['nombre' => 'Informativa']
        ];

        foreach($categorias as $categoria)
        {
            Categoria::create($categoria);
        }

        $frases = [
            [
                'frase' => 'He fallado más de 9000 tiros en mi carrera. He perdido casi 300 juegos. Y es por eso que tengo éxito.',
                'autor' => 'MICHAEL JORDAN', // Se formateará a "Michael Jordan" por el mutador
                'categoria_id' => 1,
                'activa' => true,
            ],
            [
                'frase' => 'No cuentes los días, haz que los días cuenten.',
                'autor' => 'muhammad ali', 
                'categoria_id' => 1,
                'activa' => true,
            ],
            [
                'frase' => 'El talento gana partidos, pero el trabajo en equipo y la inteligencia ganan campeonatos.',
                'autor' => 'michael jordan',
                'categoria_id' => 1,
                'activa' => true,
            ],
            [
                'frase' => 'La edad no es una barrera. Es una limitación que pones en tu mente.',
                'autor' => 'JACKIE JOYNER-KERSEE',
                'categoria_id' => 1,
                'activa' => true,
            ],
            [
                'frase' => 'Si no tienes confianza, siempre encontrarás una forma de no ganar.',
                'autor' => 'carl lewis',
                'categoria_id' => 1,
                'activa' => true,
            ],
            [
                'frase' => 'La voluntad de ganar es importante, pero la voluntad de prepararse es vital.',
                'autor' => 'JOE PATERNO',
                'categoria_id' => 1,
                'activa' => true,
            ],
            [
                'frase' => 'Un campeón es alguien que se levanta cuando no puede.',
                'autor' => 'jack dempsey',
                'categoria_id' => 1,
                'activa' => true,
            ],
            [
                'frase' => 'El éxito es donde la preparación y la oportunidad se encuentran.',
                'autor' => 'BOBBY UNSER',
                'categoria_id' => 1,
                'activa' => true,
            ],
            [
                'frase' => 'Nunca te rindas. El fracaso y el rechazo son solo el primer paso hacia el éxito.',
                'autor' => 'jim valvano',
                'categoria_id' => 1,
                'activa' => true,
            ],
            [
                'frase' => 'No te midas por lo que has logrado, sino por lo que deberías haber logrado con tu habilidad.',
                'autor' => 'JOHN WOODEN',
                'categoria_id' => 1,
                'activa' => true,
            ],
        ];

        foreach ($frases as $frase) {
            FraseMotivacional::create($frase);
        }
    }
}