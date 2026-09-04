<?php

use App\Http\Controllers\Api\V1\AgendaDeportiva\AgendaAnualController;
use App\Http\Controllers\Api\V1\AgendaDeportiva\AnuncioController;
use App\Http\Controllers\Api\V1\AgendaDeportiva\AsistenciaActividadController;
use App\Http\Controllers\Api\V1\AgendaDeportiva\EstadisticasAgendaEntrenadorController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Auth\RecuperarContrasenaController;
use App\Http\Controllers\Api\V1\Motivacion\EstadisticasAtletaController;
use App\Http\Controllers\Api\V1\Motivacion\Logros\LogrosController;
use App\Http\Controllers\Api\V1\Motivacion\Logros\RankingController;
use App\Http\Controllers\Api\V1\MotivacionController;
use App\Http\Controllers\Api\V1\NucleoNutricional\DiccionarioAlimentosController;
use App\Http\Controllers\Api\V1\NucleoNutricional\NucleoNutricionalController;
use App\Http\Controllers\Api\V1\Personas\AtletaController;
use App\Http\Controllers\Api\V1\Personas\PerfilController;
use App\Http\Controllers\Api\V1\PlanFisico\PlanFisicoApiController;
use App\Http\Controllers\Api\V1\Registros\EscuelaClubController;
use App\Livewire\Motivacion\Frases\GestionFrases;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//RUTAS PUBLICAS    //TAMBIEN SE PUEDE UTILIZAR PARA HACER PRUEBAS DE RUTA SIN AUTENTICAR NADA
Route::prefix('v1')->group(function () {
    
    Route::post('/auth/login-movil', [AuthController::class, 'login']);

    //RECUPERAR CONTRASEÑA
    Route::prefix('auth/recuperar')->group(function () {
        Route::post('/buscar-pregunta', [RecuperarContrasenaController::class, 'buscarPregunta']);
        Route::post('/verificar-respuesta', [RecuperarContrasenaController::class, 'verificarRespuesta']);
        Route::post('/restablecer-clave', [RecuperarContrasenaController::class, 'resetPassword']);
    });

});

//RUTAS PROTEGIDAS
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {

    Route::post('/auth/forzar-cambio-clave', [AuthController::class, 'forzarCambioClave']);

    Route::post('/logout', [AuthController::class, 'logout']);

    //RUTA PARA LOS DATOS DE USUARIO AL INICIAR SESION
    Route::get('/user', function (Request $request) {
        $user = $request->user()->load('persona');
        
        return response()->json([
            'usuario' => $user,
            'roles' => $user->getRoleNames(),
            'permisos' => $user->getAllPermissions()->pluck('name'),
        ]);
    });

    //RUTAS PARA LOS ENTRENADORES
    Route::middleware(['role:entrenador'])->group(function () {
        //RUTAS PARA LOS ATLETAS
        Route::get('personas/atletas/catalogos', [AtletaController::class, 'catalogos']);
        Route::get('personas/atletas', [AtletaController::class, 'index']);
        Route::get('personas/atletas/{id}', [AtletaController::class, 'show']);
        Route::post('personas/atletas', [AtletaController::class, 'store']);
        Route::put('personas/atletas/{id}', [AtletaController::class, 'update']);
        Route::apiResource('personas/atletas', AtletaController::class)->only(['destroy']);
        Route::post('personas/atletas/{id}/revocar-acceso', [AtletaController::class, 'revocarAcceso']);
        Route::post('personas/atletas/{id}/regenerar-acceso', [AtletaController::class, 'regenerarAcceso']);

        //RUTAS PARA AGENDA ANUAL
        Route::get('agenda-deportiva/agenda-anual', [AgendaAnualController::class, 'index']);
        Route::get('agenda-deportiva/agenda-anual/{id}/calendario', [AgendaAnualController::class, 'calendario']);
        Route::get('agenda-deportiva/agenda-anual/actividades/{id}', [AgendaAnualController::class, 'showActividad']);
        // CONTROL DE ASISTENCIA DE ACTIVIDADES DE CAMPO
        Route::get('agenda-deportiva/actividades/{id}/asistencia-formulario', [AsistenciaActividadController::class, 'formulario']);
        Route::post('agenda-deportiva/actividades/{id}/asistencia', [AsistenciaActividadController::class, 'guardar']);
        Route::get('agenda-deportiva/entrenador/estadisticas', [EstadisticasAgendaEntrenadorController::class, 'index']);

        //RUTAS PARA ANUNCIOS
        Route::get('agenda-deportiva/anuncio', [AnuncioController::class, 'index']);
        
        //RUTAS PARA EL NUCLEO NUTRICIONAL
        Route::get('nucleo-nutricional/entrenadores', [NucleoNutricionalController::class, 'getEntrenadores']);
        Route::get('nucleo-nutricional/atletas', [NucleoNutricionalController::class, 'getAtletas']);
        Route::get('nucleo-nutricional/atletas/{id}/dashboard', [NucleoNutricionalController::class, 'getDashboardAtleta']);
        Route::get('nucleo-nutricional/atletas/{id}/reporte', [NucleoNutricionalController::class, 'generarReporte']);
        Route::post('nucleo-nutricional/evaluaciones', [NucleoNutricionalController::class, 'storeEvaluacion']);
        Route::delete('nucleo-nutricional/evaluaciones/{id}', [NucleoNutricionalController::class, 'destroyEvaluacion']);
        Route::post('nucleo-nutricional/atletas-rapido', [NucleoNutricionalController::class, 'storeAtletaRapido']);
        Route::post('nucleo-nutricional/planes', [NucleoNutricionalController::class, 'storePlan']);
        Route::get('nucleo-nutricional/atletas/{id}/planes-pasados', [NucleoNutricionalController::class, 'getPlanesPasados']);
        Route::delete('nucleo-nutricional/planes/{id}', [NucleoNutricionalController::class, 'destroyPlan']);
        //RUTAS PARA DICCIONARIO DE ALIMENTOS // SUB RUTAS DEL MODULO DE NUCLE NUTRICIONAL
        Route::get('nucleo-nutricional/diccionario-alimentos', [DiccionarioAlimentosController::class, 'index']);
        Route::get('nucleo-nutricional/diccionario-alimentos/grupos-list', [DiccionarioAlimentosController::class, 'gruposList']);
        Route::post('nucleo-nutricional/diccionario-alimentos/grupos', [DiccionarioAlimentosController::class, 'storeGrupo']);
        Route::put('nucleo-nutricional/diccionario-alimentos/grupos/{id}', [DiccionarioAlimentosController::class, 'updateGrupo']);
        Route::delete('nucleo-nutricional/diccionario-alimentos/grupos/{id}', [DiccionarioAlimentosController::class, 'destroyGrupo']);
        Route::post('nucleo-nutricional/diccionario-alimentos/alimentos', [DiccionarioAlimentosController::class, 'storeAlimento']);
        Route::put('nucleo-nutricional/diccionario-alimentos/alimentos/{id}', [DiccionarioAlimentosController::class, 'updateAlimento']);
        Route::delete('nucleo-nutricional/diccionario-alimentos/alimentos/{id}', [DiccionarioAlimentosController::class, 'destroyAlimento']);

        //RUTAS PARA ESCUELA Y CLUBES
        Route::get('registro/escuelas-clubes', [EscuelaClubController::class, 'index'])
            ->name('api.registro.escuelas-clubes.index');
        Route::get('registro/escuelas-clubes/{id}/atletas', [EscuelaClubController::class, 'getAtletas'])
            ->name('api.registro.escuelas-clubes.atletas');
        Route::get('registro/escuelas-clubes/{id}/estudiantes', [EscuelaClubController::class, 'getEstudiantes'])
            ->name('api.registro.escuelas-clubes.estudiantes');
        Route::get('registro/escuelas-clubes/reporte', [EscuelaClubController::class, 'report'])
            ->name('api.registro.escuelas-clubes.reporte');
        Route::post('registro/escuelas-clubes', [EscuelaClubController::class, 'store'])
            ->name('api.registro.escuelas-clubes.store');
        Route::get('registro/escuelas-clubes/{id}', [EscuelaClubController::class, 'show'])
            ->name('api.registro.escuelas-clubes.show');
        Route::put('registro/escuelas-clubes/{id}', [EscuelaClubController::class, 'update'])
            ->name('api.registro.escuelas-clubes.update');
        Route::delete('registro/escuelas-clubes/{id}', [EscuelaClubController::class, 'destroy'])
            ->name('api.registro.escuelas-clubes.destroy');
    });

    //RUTAS PARA LOS ATLETAS
    Route::middleware(['role:atleta'])->group(function () {

        Route::post('/enviar-motivacion', [MotivacionController::class, 'store']);
        Route::get('/motivacion/atleta/estadisticas', [EstadisticasAtletaController::class, 'index']);
        //Route::get('/frase-aleatoria', [GestionFrases::class, 'fraseAleatoria']);
        //

    });

    //RUTAS COMPARTIDAS ENTRENADOR / ATLETA
    Route::middleware(['role:entrenador|atleta'])->group(function () {  

        // PERFIL DE USUARIO
        Route::get('/perfil', [PerfilController::class, 'show']);
        Route::post('/perfil', [PerfilController::class, 'update']);

        //RUTAS PARA LOGROS
        Route::get('motivacion/logros', [LogrosController::class, 'index'])->name('api.v1.logros.index');
        Route::get('motivacion/logros/{id}', [LogrosController::class, 'show'])->name('api.v1.logros.show');
        Route::get('motivacion/ranking/atletas', [RankingController::class, 'rankingAtletas']);
        Route::get('motivacion/ranking/entrenadores', [RankingController::class, 'rankingEntrenadores']);
        Route::get('motivacion/ranking/clubes', [RankingController::class, 'rankingClubes']);

        Route::get('planes-fisicos', [PlanFisicoApiController::class, 'index']);
        Route::get('planes-fisicos/{id}', [PlanFisicoApiController::class, 'show']);
        Route::post('planes-fisicos/{planId}/pruebas/{pruebaId}/resultados', [PlanFisicoApiController::class, 'registrarResultado']);
        Route::post('planes-fisicos/{id}/finalizar', [PlanFisicoApiController::class, 'finalizarPlan']);
        Route::get('planes-fisicos/atleta/{atletaId}/historial', [PlanFisicoApiController::class, 'historialAtleta']);
        
    });
});