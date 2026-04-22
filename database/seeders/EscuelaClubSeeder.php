<?php

namespace Database\Seeders;

use App\Models\Escuelas_Clubes;
use App\Models\ClubVerificacion;
use App\Models\Entrenador;
use App\Models\Disciplina;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EscuelaClubSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener entrenadores existentes
        $entrenadores = Entrenador::all();
        if ($entrenadores->isEmpty()) {
            return; // No hay entrenadores, no se puede crear escuelas
        }

        // Obtener disciplinas existentes
        $disciplinas = Disciplina::all();
        if ($disciplinas->isEmpty()) {
            return; // No hay disciplinas
        }

        // Obtener un usuario para registrado_por_id (por ejemplo, el primer super_administrador)
        $usuarioRegistrador = User::role('super_administrador')->first();

        // Datos de las escuelas
        $escuelasData = [
            [
                'nombre_escuela' => 'Escuela Deportiva Central',
                'descripcion' => 'Escuela dedicada al desarrollo integral de atletas jóvenes.',
                'direccion' => 'Calle Principal 123, Ciudad Central',
                'estatus' => 'activo',
                'tipo' => 'escuela',
                'fecha_fundacion' => '2020-01-15',
                'logo_url' => null,
                'entrenador_id' => $entrenadores->first()->id,
                'disciplina_id' => $disciplinas->where('nombre_disciplina', 'futbol')->first()->id ?? $disciplinas->first()->id,
            ],
            [
                'nombre_escuela' => 'Club Atlético Norte',
                'descripcion' => 'Club enfocado en la formación de talentos en deportes de equipo.',
                'direccion' => 'Avenida Norte 456, Zona Norte',
                'estatus' => 'activo',
                'tipo' => 'club',
                'fecha_fundacion' => '2018-05-20',
                'logo_url' => null,
                'entrenador_id' => $entrenadores->skip(1)->first()->id ?? $entrenadores->first()->id,
                'disciplina_id' => $disciplinas->where('nombre_disciplina', 'beisbol')->first()->id ?? $disciplinas->first()->id,
            ],
            [
                'nombre_escuela' => 'Academia Sur Deportiva',
                'descripcion' => 'Academia especializada en basquetbol y desarrollo físico.',
                'direccion' => 'Boulevard Sur 789, Sector Sur',
                'estatus' => 'activo',
                'tipo' => 'escuela',
                'fecha_fundacion' => '2019-09-10',
                'logo_url' => null,
                'entrenador_id' => $entrenadores->first()->id, // Reusar si no hay más
                'disciplina_id' => $disciplinas->where('nombre_disciplina', 'basquet')->first()->id ?? $disciplinas->first()->id,
            ],
        ];

        // Crear escuelas y sus verificaciones
        foreach ($escuelasData as $escuelaData) {
            $escuela = Escuelas_Clubes::create($escuelaData);

            // Crear 3 verificaciones por escuela
            for ($i = 1; $i <= 3; $i++) {
                ClubVerificacion::create([
                    'escuela_club_id' => $escuela->id,
                    'fecha_visita' => now()->subDays(rand(1, 365))->format('Y-m-d'),
                    'comunidad' => 'Comunidad ' . $i . ' de ' . $escuela->nombre_escuela,
                    'observaciones' => 'Verificación rutinaria número ' . $i . '. Todo en orden.',
                    'visitador_nombre' => 'Visitador ' . $i,
                    'representante_club_nombre' => 'Representante del ' . $escuela->nombre_escuela,
                    'registrado_por_id' => $usuarioRegistrador ? $usuarioRegistrador->id : null,
                ]);
            }
        }
    }
}