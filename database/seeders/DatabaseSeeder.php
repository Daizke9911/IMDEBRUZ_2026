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

        $this->call(ParroquiaSeeder::class);
        $this->call(ComunidadesSeeder::class);
        $this->call(InstalacionesSeeder::class);
        $this->call(NaturalezaJuridicaSeeder::class);
        $this->call(TipoOrganizacionSeeder::class);
        $this->call(CargoSeeder::class);
        $this->call(GeneroSeeder::class);
        $this->call(NacionalidadSeeder::class);
        $this->call(PrefijoSeeder::class);
        $this->call(DisciplinaSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(UsuarioSeeder::class);
        $this->call(PreguntasSeguridadSeeder::class);
        $this->call(PlanFisicoPermissionsSeeder::class);
        $this->call(NucleoNutricionalPermissionsSeeder::class);
        $this->call(EscuelasClubesAtletasSeeder::class);
    }
}
