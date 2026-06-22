<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\EscuelasClubes;
use App\Models\Persona;
use App\Models\Atleta;
use App\Models\Disciplina;

class EscuelasClubesAtletasSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $clubs = [];

            // Crear 10 clubes
            for ($i = 1; $i <= 10; $i++) {
                $clubs[] = EscuelasClubes::create([
                    'nombre_escuela' => "Club Seed {$i}",
                    'direccion' => "Dirección de Club {$i}",
                    'telefono_contacto' => '0000' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'correo_contacto' => "club{$i}@example.com",
                    'estatus' => 'activo',
                ]);
            }

            // Obtener ids de disciplinas disponibles
            $disciplinaIds = Disciplina::pluck('id')->toArray();

            // Crear 10 atletas (persona + atleta) y vincularlos a un club aleatorio
            for ($j = 1; $j <= 10; $j++) {
                $persona = Persona::create([
                    'nombre' => "Atleta{$j}",
                    'apellido' => "Seed",
                    'cedula' => 'AT' . str_pad($j, 6, '0', STR_PAD_LEFT),
                    'correo' => "atleta{$j}@example.com",
                    'fecha_nacimiento' => Carbon::now()->subYears(18 + $j)->toDateString(),
                ]);

                $atleta = Atleta::create([
                    'persona_id' => $persona->id,
                ]);

                // Vincular con un club aleatorio
                $randomClub = $clubs[array_rand($clubs)];
                $atleta->escuelasClubes()->attach($randomClub->id);

                // Asignar una disciplina aleatoria al atleta (si existen disciplinas)
                if (!empty($disciplinaIds)) {
                    $randomDisciplinaId = $disciplinaIds[array_rand($disciplinaIds)];
                    $atleta->disciplinas()->attach($randomDisciplinaId);
                }
            }
        });
    }
}
