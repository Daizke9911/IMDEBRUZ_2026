<?php

use App\Http\Controllers\Api\V1\AgendaDeportiva\AgendaAnualController;
use App\Http\Controllers\Api\V1\AgendaDeportiva\AnuncioController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Motivacion\Logros\LogrosController;
use App\Http\Controllers\Api\V1\Motivacion\Logros\RankingController;
use App\Http\Controllers\Api\V1\Personas\AtletaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//RUTAS PUBLICAS    //TAMBIEN SE PUEDE UTILIZAR PARA HACER PRUEBAS DE RUTA
Route::prefix('v1')->group(function () {
    
    Route::post('/auth/login-movil', [AuthController::class, 'login']);

    
});

//RUTAS PROTEGIDAS
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {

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
        //RUTAS PARA ANUNCIOS
        Route::get('agenda-deportiva/anuncio', [AnuncioController::class, 'index']);

    });

    //RUTAS PARA LOS ATLETAS
    Route::middleware(['role:atleta'])->group(function () {

        //

    });

    //RUTAS COMPARTIDAS ENTRENADOR / ATLETA
    Route::middleware(['role:entrenador|atleta'])->group(function () {  

        Route::post('/enviar-motivacion', [App\Http\Controllers\Api\MotivacionController::class, 'store'])
            ->middleware('idempotent');

        //RUTAS PARA LOGROS
        Route::get('motivacion/logros', [LogrosController::class, 'index'])->name('api.v1.logros.index');
        Route::get('motivacion/logros/{id}', [LogrosController::class, 'show'])->name('api.v1.logros.show');
        Route::get('motivacion/ranking/atletas', [RankingController::class, 'rankingAtletas']);
        Route::get('motivacion/ranking/entrenadores', [RankingController::class, 'rankingEntrenadores']);
        Route::get('motivacion/ranking/clubes', [RankingController::class, 'rankingClubes']);
        
    });
});