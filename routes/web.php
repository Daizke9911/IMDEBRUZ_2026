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
    Route::get('planes-fisicos/estadisticas', \App\Livewire\PlanFisico\Estadisticas::class)
        ->name('planes-fisicos.estadisticas');
    Route::get('planes-fisicos', \App\Livewire\PlanFisico\Index::class)
        ->name('planes-fisicos.index');
    Route::get('planes-fisicos/formulario', \App\Livewire\PlanFisico\Create::class)
        ->name('planes-fisicos.create');
    Route::get('planes-fisicos/{id}/edit', \App\Livewire\PlanFisico\Edit::class)
        ->name('planes-fisicos.edit');
    Route::get('planes-fisicos/{id}', \App\Livewire\PlanFisico\Show::class)
        ->name('planes-fisicos.show');

    //NUCLEO NUTRICIONAL
    Route::get('nucleo-nutricional/estadisticas', \App\Livewire\NucleoNutricional\Estadisticas::class)
        ->name('nucleo-nutricional.estadisticas');
    Route::get('nucleo-nutricional/diccionario', \App\Livewire\NucleoNutricional\DiccionarioAlimentos::class)
        ->name('nucleo-nutricional.diccionario');
    Route::get('nucleo-nutricional', \App\Livewire\NucleoNutricional\Index::class)
        ->name('nucleo-nutricional.index');
    Route::get('nucleo-nutricional/formulario', \App\Livewire\NucleoNutricional\Create::class)
        ->name('nucleo-nutricional.create');

    //ESTADISTICAS
    Route::get('estadisticas-gestion-deportiva', \App\Livewire\Estadisticas\EstadisticasGestionDeportiva\Index::class)
        ->name('estadisticas.estadisticas-gestion-deportiva.index');
    Route::get('estadisticas-administracion', \App\Livewire\Estadisticas\EstadisticasAdministracion\Index::class)
        ->name('estadisticas.estadisticas-administracion.index');
        
    
    //RUTAS DE MOTIVACIONES//////////////////////////
    //Nucleo motivacional
    Route::get('motivacion/nucleo-motivacional', \App\Livewire\Motivacion\NucleoMotivacional\NucleoMotivacional::class)
        ->name('motivacion.nucleo-motivacional.index');
    Route::get('motivacion/nucleo-motivacional/estadisticas', \App\Livewire\Motivacion\NucleoMotivacional\Estadisticas::class)
        ->name('motivacion.nucleo-motivacional.estadisticas');
    //Gestion de frases
    Route::get('motivacion/frases', \App\Livewire\Motivacion\Frases\GestionFrases::class)
        ->name('motivacion.frases.index');
    //Gestion de logros
    Route::get('motivacion/logros/nivel-posicion', \App\Livewire\Motivacion\Logros\Clasificaciones::class)
        ->name('motivacion.logros.clasificaciones');
    Route::get('motivacion/logros/ranking', \App\Livewire\Motivacion\Logros\Ranking::class)
        ->name('motivacion.logros.ranking');
    Route::get('motivacion/logros/estadisticas', \App\Livewire\Motivacion\Logros\Estadisticas::class)
        ->name('motivacion.logros.estadisticas');
    Route::get('motivacion/logros', \App\Livewire\Motivacion\Logros\Index::class)
        ->name('motivacion.logros.index');
    Route::get('motivacion/logros/formulario', \App\Livewire\Motivacion\Logros\Create::class)
        ->name('motivacion.logros.create');
    Route::get('motivacion/logros/{id}/edit', \App\Livewire\Motivacion\Logros\Edit::class)
        ->name('motivacion.logros.edit');
    Route::get('motivacion/logros/{id}', \App\Livewire\Motivacion\Logros\Show::class)
        ->name('motivacion.logros.show');

    //RUTAS DE AGENDA DEPORTIVA//////////////////////////
    //Agenda Anual
    Route::get('agenda-deportiva/agenda-anual', \App\Livewire\AgendaDeportiva\AgendaAnual\Index::class)
        ->name('agenda-deportiva.agenda-anual.index');
    Route::get('agenda-deportiva/agenda-anual/calendario/{agenda}', \App\Livewire\AgendaDeportiva\AgendaAnual\Calendario::class)
        ->name('agenda-deportiva.agenda-anual.calendario');
    /*Route::get('agenda-deportiva/agenda-anual/{id}', \App\Livewire\AgendaDeportiva\AgendaAnual\Show::class)
        ->name('agenda-deportiva.agenda-anual.show');*/
    //Anuncion
    Route::get('agenda-deportiva/anuncios', \App\Livewire\AgendaDeportiva\Anuncio\Index::class)
        ->name('agenda-deportiva.anuncio.index');  
    Route::get('agenda-deportiva/anuncios/formulario', \App\Livewire\AgendaDeportiva\Anuncio\Create::class)
        ->name('agenda-deportiva.anuncio.create');                                                                                         

    //RUTAS DE PERSONAS//////////////////////////
    //Cargos
    Route::get('personas/trabajadores/cargos', \App\Livewire\Personas\Trabajador\Cargo\Index::class)
        ->name('personas.trabajadores.cargos.index');
    //Trabajadores
    Route::get('personas/trabajadores/estadisticas', \App\Livewire\Personas\Trabajador\Estadisticas::class)
        ->name('personas.trabajadores.estadisticas');
    Route::get('personas/trabajadores',\App\Livewire\Personas\Trabajador\Index::class)
        ->name('personas.trabajadores.index');
    Route::get('personas/trabajadores/formulario',\App\Livewire\Personas\Trabajador\Create::class)
        ->name('personas.trabajadores.create');
    Route::get('personas/trabajadores/{id}', \App\Livewire\Personas\Trabajador\Show::class)
        ->name('personas.trabajadores.show');
    //Entrenadores
    Route::get('personas/entrenadores/estadisticas', \App\Livewire\Personas\Entrenador\Estadisticas::class)
        ->name('personas.entrenadores.estadisticas');
    Route::get('personas/entrenadores',\App\Livewire\Personas\Entrenador\Index::class)
        ->name('personas.entrenadores.index');
    Route::get('personas/entrenadores/formulario',\App\Livewire\Personas\Entrenador\Create::class)
        ->name('personas.entrenadores.create');
    Route::get('personas/entrenadores/{id}', \App\Livewire\Personas\Entrenador\Show::class)
        ->name('personas.entrenadores.show');
    //Atletas
    Route::get('personas/atletas/estadisticas', \App\Livewire\Personas\Atleta\Estadisticas::class)
        ->name('personas.atletas.estadisticas');
    Route::get('personas/atletas',\App\Livewire\Personas\Atleta\Index::class)
        ->name('personas.atletas.index');
    Route::get('personas/atletas/formulario',\App\Livewire\Personas\Atleta\Create::class)
        ->name('personas.atletas.create');
    Route::get('personas/atletas/{id}', \App\Livewire\Personas\Atleta\Show::class)
        ->name('personas.atletas.show');

    //RUTAS DE ACTIVIDADES//////////////////////////
    //Escuelas y clubes
    Route::get('registros/escuelas/estadisticas', \App\Livewire\Actividades\EscuelasClubes\Estadisticas::class)
        ->name('actividades.escuelas.estadisticas');
    Route::get('registros/escuelas', \App\Livewire\Actividades\EscuelasClubes\Index::class)
        ->name('actividades.escuelas.index');
    Route::get('registros/escuelas/formulario', \App\Livewire\Actividades\EscuelasClubes\Create::class)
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
    Route::get('registros/verificaciones/estadisticas', \App\Livewire\Actividades\VerificacionesClub\Estadisticas::class)
        ->name('actividades.verificaciones.estadisticas');
    Route::get('registros/verificaciones', \App\Livewire\Actividades\VerificacionesClub\Index::class)
        ->name('actividades.verificaciones.index');
    Route::get('registros/verificaciones/formulario', \App\Livewire\Actividades\VerificacionesClub\Create::class)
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

    //RUTAS DE AUDITORIA//////////////////////////
    //Exportar e Importar Base de Datos
    Route::get('exportar_importar_base_de_datos',\App\Livewire\Auditoria\ExpImpBd::class)
        ->name('auditoria.expimpbd.index');
    //Resgitros de las Acciones Ejecutadas en el Sistema
    Route::get('registros_de_acciones',\App\Livewire\Auditoria\RegistrosAcciones::class)
        ->name('auditoria.registrosacciones.index');

});

require __DIR__.'/auth.php';

