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

    //NUCLEO MOTIVACIONAL
    Route::get('nucleo-motivacional', \App\Livewire\NucleMotivacional::class)
        ->name('nucleo-motivacional');

    //RUTAS DE PERSONAS//////////////////////////
    //Usuarios
    Route::get('personas/trabajadores',\App\Livewire\Personas\Trabajador\Index::class)
        ->name('personas.trabajadores.index');
    Route::get('personas/trabajadores/create',\App\Livewire\Personas\Trabajador\Create::class)
        ->name('personas.trabajadores.create');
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
    Route::get('/gestion-frases', \App\Livewire\Motivacion\GestionFrases::class)
    ->name('frases.index');

    //RUTAS DE ACTIVIDADES//////////////////////////
    //Escuelas y clubes
    Route::get('actividades/escuelas', \App\Livewire\Actividades\VerificacionesClub\Index::class)
        ->name('actividades.escuelas.index');
    Route::get('actividades/escuelas/create', \App\Livewire\Actividades\VerificacionesClub\Create::class)
        ->name('actividades.escuelas.create');
    Route::get('actividades/escuelas/{id}/edit', \App\Livewire\Actividades\VerificacionesClub\Edit::class)
        ->name('actividades.escuelas.edit');
    Route::get('actividades/escuelas/{id}', \App\Livewire\Actividades\VerificacionesClub\Show::class)
        ->name('actividades.escuelas.show');
    //Disciplinas
    Route::get('actividades/disciplinas',\App\Livewire\Actividades\Disciplina\Index::class)
        ->name('actividades.disciplinas.index');
    //Instalaciones
    Route::get('actividades/instalaciones',\App\Livewire\Actividades\Instalaciones\Index::class)
        ->name('actividades.instalaciones.index');
    //Superviciones de clubes
    Route::get('actividades/verificaciones', \App\Livewire\Actividades\VerificacionesClub\Index::class)
        ->name('actividades.verificaciones.index');
    Route::get('actividades/verificaciones/create', \App\Livewire\Actividades\VerificacionesClub\Create::class)
        ->name('actividades.verificaciones.create');
    Route::get('actividades/verificaciones/{id}/edit', \App\Livewire\Actividades\VerificacionesClub\Edit::class)
        ->name('actividades.verificaciones.edit');
    Route::get('actividades/verificaciones/{id}', \App\Livewire\Actividades\VerificacionesClub\Show::class)
        ->name('actividades.verificaciones.show');
});

require __DIR__.'/auth.php';

