<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

//RUTAS PROTEGIDAS PARA LOS ADMINISTRADORES
Route::middleware(['auth', 'role:administrador|super_administrador'])->group(function () {

    //RUTA DEL DASHBOARD
    Route::get('inicio', \App\Livewire\Dashboard::class)
        ->middleware(['verified'])
        ->name('dashboard');

    Route::view('profile', 'profile')
        ->name('profile');

    //PLANES FISICOS
    Route::get('actividades/planes-fisicos', \App\Livewire\Actividades\PlanFisico\Index::class)
        ->name('actividades.planes-fisicos.index');
    Route::get('actividades/planes-fisicos/create', \App\Livewire\Actividades\PlanFisico\Create::class)
        ->name('actividades.planes-fisicos.create');
    Route::get('actividades/planes-fisicos/{id}/edit', \App\Livewire\Actividades\PlanFisico\Edit::class)
        ->name('actividades.planes-fisicos.edit');
    Route::get('actividades/planes-fisicos/{id}', \App\Livewire\Actividades\PlanFisico\Show::class)
        ->name('actividades.planes-fisicos.show');

    //NUCLEO NUTRICIONAL
    Route::get('nucleo-nutricional', \App\Livewire\NucleoNutricional\Index::class)
        ->name('nucleo-nutricional.index');
    Route::get('nucleo-nutricional/create', \App\Livewire\NucleoNutricional\Create::class)
        ->name('nucleo-nutricional.create');
    Route::get('nucleo-nutricional/{id}/edit', \App\Livewire\NucleoNutricional\Edit::class)
        ->name('nucleo-nutricional.edit');
    Route::get('nucleo-nutricional/{id}', \App\Livewire\NucleoNutricional\Show::class)
        ->name('nucleo-nutricional.show');
        
    //NUCLEO MOTIVACIONAL
    Route::get('nucleo-motivacional', \App\Livewire\NucleMotivacional::class)
        ->name('nucleo-motivacional');
    //GESTION DE FRASES
    Route::get('frases', \App\Livewire\Motivacion\GestionFrases::class)
        ->name('frases.index');

    //RUTAS DE PERSONAS//////////////////////////
    //Trabajadores
    Route::get('personas/trabajadores',\App\Livewire\Personas\Trabajador\Index::class)
        ->name('personas.trabajadores.index');
    Route::get('personas/trabajadores/create',\App\Livewire\Personas\Trabajador\Create::class)
        ->name('personas.trabajadores.create');
    //Cargos
    Route::get('personas/trabajadores/cargos', \App\Livewire\Personas\Trabajador\Cargo\Index::class)
        ->name('personas.trabajadores.cargos.index');
    Route::get('personas/trabajadores/{id}', \App\Livewire\Personas\Trabajador\Show::class)
        ->name('personas.trabajadores.show');
    //Entrenadores
    Route::get('personas/entrenadores',\App\Livewire\Personas\Entrenador\Index::class)
        ->name('personas.entrenadores.index');
    Route::get('personas/entrenadores/create',\App\Livewire\Personas\Entrenador\Create::class)
        ->name('personas.entrenadores.create');
    Route::get('personas/entrenadores/{id}', \App\Livewire\Personas\Entrenador\Show::class)
        ->name('personas.entrenadores.show');
    //Atletas
    Route::get('personas/atletas',\App\Livewire\Personas\Atleta\Index::class)
        ->name('personas.atletas.index');
    Route::get('personas/atletas/create',\App\Livewire\Personas\Atleta\Create::class)
        ->name('personas.atletas.create');
    Route::get('personas/atletas/{id}', \App\Livewire\Personas\Atleta\Show::class)
        ->name('personas.atletas.show');

    //RUTAS DE MOTIVACIONES Y LOGROS
    //motivacion
    Route::get('/logros/nucleo-motivacional', \App\Livewire\Logros\NucleoMotivacional::class)
    ->name('logros.motivacional.index');

    //RUTAS DE ACTIVIDADES//////////////////////////
    //Escuelas y clubes
    Route::get('registros/escuelas', \App\Livewire\Actividades\EscuelasClubes\Index::class)
        ->name('actividades.escuelas.index');
    Route::get('registros/escuelas/create', \App\Livewire\Actividades\EscuelasClubes\Create::class)
        ->name('actividades.escuelas.create');
    Route::get('registros/escuelas/{id}/edit', \App\Livewire\Actividades\EscuelasClubes\Edit::class)
        ->name('actividades.escuelas.edit');
    Route::get('registros/escuelas/{id}', \App\Livewire\Actividades\EscuelasClubes\Show::class)
        ->name('actividades.escuelas.show');
    //Disciplinas
    Route::get('registros/disciplinas',\App\Livewire\Actividades\Disciplina\Index::class)
        ->name('actividades.disciplinas.index');
    //Instalaciones
    Route::get('registros/instalaciones',\App\Livewire\Actividades\Instalaciones\Index::class)
        ->name('actividades.instalaciones.index');
    //Superviciones de clubes
    Route::get('registros/verificaciones', \App\Livewire\Actividades\VerificacionesClub\Index::class)
        ->name('actividades.verificaciones.index');
    Route::get('registros/verificaciones/create', \App\Livewire\Actividades\VerificacionesClub\Create::class)
        ->name('actividades.verificaciones.create');
    Route::get('registros/verificaciones/{id}/edit', \App\Livewire\Actividades\VerificacionesClub\Edit::class)
        ->name('actividades.verificaciones.edit');
    Route::get('registros/verificaciones/{id}', \App\Livewire\Actividades\VerificacionesClub\Show::class)
        ->name('actividades.verificaciones.show');
    //Parroquias
    Route::get('registros/parroquias',\App\Livewire\Actividades\Ubicacion\IndexParroquia::class)
        ->name('actividades.parroquias.index');
    //Comunidades
    Route::get('registros/comunidades',\App\Livewire\Actividades\Ubicacion\IndexComunidad::class)
        ->name('actividades.comunidades.index');

});

require __DIR__.'/auth.php';

