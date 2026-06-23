<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;

use App\Models\EscuelasClubes;
use App\Models\TipoOrganizacion;
use App\Models\NaturalezaJuridica;
use App\Models\Instalaciones;
use App\Models\Comunidad;
use App\Models\Parroquia;
use App\Models\Disciplina;
use App\Models\User;
use App\Models\ClubVerificacion;

class EscuelasClubesPruebaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_VE');

        // 1. Aseguramos que exista una Parroquia y varias Comunidades
        // (Asumiendo que tienes un modelo Parroquia, si no, puedes obviar la parroquia_id o ajustarlo a tu BD)
        $parroquiaId = DB::table('parroquias')->value('id') ?? DB::table('parroquias')->insertGetId(['nombre' => 'Bruzual', 'municipio_id' => 1]);

        $nombresComunidades = ['Centro', 'La Ceiba', 'San José', 'El Parque', 'Las Flores'];
        $comunidadesIds = [];
        foreach ($nombresComunidades as $nombre) {
            $comunidad = Comunidad::firstOrCreate(
                ['comunidad' => strtoupper($nombre)],
                ['descripcion' => "Comunidad $nombre", 'parroquia_id' => $parroquiaId]
            );
            $comunidadesIds[] = $comunidad->id;
        }

        // 2. Aseguramos que existan Instalaciones en esas Comunidades
        $instalacionesIds = [];
        foreach ($comunidadesIds as $cId) {
            $instalacion = Instalaciones::firstOrCreate(
                ['nombre_instalacion' => 'Cancha Principal ' . $faker->word, 'comunidad_id' => $cId],
                ['descripcion' => 'Cancha de usos múltiples', 'direccion' => $faker->address]
            );
            $instalacionesIds[] = $instalacion->id;
        }

        // 3. Tipos de Organización
        $nombresTipos = ['Club Deportivo', 'Escuela de Iniciación', 'Liga Municipal', 'Academia Privada'];
        $tiposIds = [];
        foreach ($nombresTipos as $nombre) {
            $tipo = TipoOrganizacion::firstOrCreate(['nombre' => $nombre], ['descripcion' => "Tipo: $nombre"]);
            $tiposIds[] = $tipo->id;
        }

        // 4. Naturaleza Jurídica
        $naturaleza = NaturalezaJuridica::firstOrCreate(['nombre' => 'Asociación Civil'], ['descripcion' => 'A.C.']);
        
        // 5. Usuario y Disciplina Base (Para las verificaciones)
        $user = User::first(); 
        $disciplina = Disciplina::firstOrCreate(['nombre_disciplina' => 'Multideportivo'], ['descripcion' => 'General']);

        for ($i = 0; $i < 15; $i++) {
            
            // Probabilidad de 70% de estar legal y 80% de estar activo
            $esLegal = $faker->boolean(70);
            $estatus = $faker->boolean(80) ? 'activo' : 'inactivo';
            $instalacionAsignada = $faker->randomElement($instalacionesIds);

            $club = EscuelasClubes::create([
                'tipo_organizacion_id' => $faker->randomElement($tiposIds),
                'naturaleza_juridica_id' => $naturaleza->id,
                'nombre_escuela' => "Deportivo " . $faker->city . " FC",
                'identificador_legal' => $esLegal ? 'J-' . $faker->numerify('########-#') : null,
                'descripcion' => $faker->sentence(),
                'instalacion_id' => $instalacionAsignada,
                'direccion' => $faker->address,
                'telefono_contacto' => $faker->phoneNumber,
                'correo_contacto' => $faker->safeEmail,
                'club_legal' => $esLegal,
                'fecha_fundacion' => $faker->date('Y-m-d', 'now'),
                'estatus' => $estatus,
                'created_at' => Carbon::now()->subMonths(rand(1, 12)),
            ]);

            // Generamos de 1 a 4 visitas de verificación (auditorías) para alimentar la línea de tiempo
            $numeroVisitas = rand(1, 4);
            $comunidadDelClub = Instalaciones::find($instalacionAsignada)->comunidad_id;

            for ($v = 0; $v < $numeroVisitas; $v++) {
                ClubVerificacion::create([
                    'escuela_club_id' => $club->id,
                    'fecha_visita' => Carbon::now()->subMonths(rand(0, 11))->subDays(rand(1, 28)),
                    'comunidad_id' => $comunidadDelClub,
                    'disciplina_id' => $disciplina->id,
                    'observaciones' => $faker->sentence(),
                    'visitador_nombre' => $faker->name,
                    'representante_club_nombre' => $faker->name,
                    'registrado_por_id' => $user->id ?? 1,
                ]);
            }
        }

    }
}