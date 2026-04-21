<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

//RUTAS PROTEGIDAS PARA LOS ADMINISTRADORES
Route::middleware(['auth', 'role:administrador|super_administrador'])->group(function () {

    //RUTA DEL DASHBOARD
    Route::view('dashboard', 'dashboard')
        ->middleware(['verified'])
        ->name('dashboard');

    Route::view('profile', 'profile')
        ->name('profile');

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

    //RUTAS DE ACTIVIDADES//////////////////////////
    //Eventos

    //Disciplinas
    Route::get('actividades/disciplinas',\App\Livewire\Actividades\Disciplina\Index::class)
        ->name('actividades.disciplinas.index');
    //Instalaciones
    Route::get('actividades/instalaciones',\App\Livewire\Actividades\Instalaciones\Index::class)
        ->name('actividades.instalaciones.index');

});

require __DIR__.'/auth.php';

