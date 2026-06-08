<?php

namespace Database\Seeders;

use App\Models\Disciplina;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DisciplinaSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Disciplina::insert([
            [
                'nombre_disciplina' => 'Futbol',
                'descripcion' => 'Deporte de equipo jugado con un balón en una cancha rectangular con porterías.',
            ],
            [
                'nombre_disciplina' => 'Beisbol',
                'descripcion' => 'Deporte de bate y pelota en el que dos equipos se alternan en ataque y defensa.',
            ],
            [
                'nombre_disciplina' => 'Basquet',
                'descripcion' => 'Deporte de equipo donde el objetivo es encestar el balón en un aro elevado.',
            ],
            [
                'nombre_disciplina' => 'Ajedrez',
                'descripcion' => 'Juego de estrategia sobre un tablero de 64 casillas entre dos jugadores.',
            ],
            [
                'nombre_disciplina' => 'Badminton',
                'descripcion' => 'Deporte de raqueta en el que se golpea un volante por encima de una red.',
            ],
        ]);
    }
}
