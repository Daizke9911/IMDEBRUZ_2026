<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\DisciplinaSeeder;
use Database\Seeders\EscuelaClubSeeder;
use Database\Seeders\PrefijoSeeder;
use Database\Seeders\PreguntasSeguridadSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UsuarioSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        //DATOS QUE SIEMPRE DEBEN PRECARGAR
        $this->call([
            ParroquiaSeeder::class,
            ComunidadesSeeder::class,
            NaturalezaJuridicaSeeder::class,
            TipoOrganizacionSeeder::class,
            CargoSeeder::class,
            GeneroSeeder::class,
            NacionalidadSeeder::class,
            PrefijoSeeder::class,
            DisciplinaSeeder::class,
            RoleSeeder::class,
            ActividadNomenclaturaSeeder::class,
            DiccionarioAlimentosSeeder::class,
        ]);

        //DATOS DE PRUEBA PARA EL DESARROLLO DE LA APLICACION
        $this->call([
            InstalacionesSeeder::class,
            UsuarioSeeder::class,
            PreguntasSeguridadSeeder::class,
            PlanFisicoPermissionsSeeder::class,
            NucleoNutricionalPermissionsSeeder::class,
            AtletaPruebaSeeder::class,
            EscuelasClubesAtletasSeeder::class,
            EntrenadorPruebaSeeder::class,
            AnuncioSeeder::class,
            AgendaAnualSeeder::class,
            AsistenciaSeeder::class,
            LogrosSeeder::class,
            ModuloNutricionalSeeder::class,
            ConsumoSimuladoSeeder::class,
            FraseMotivacionalSeeder::class,
            DemoPlanFisicoSeeder::class,
        ]);
    }
}
