<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Personas\AtletaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//RUTAS PUBLICAS    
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
        Route::get('atletas', [AtletaController::class, 'index']);
        Route::get('atletas/{id}', [AtletaController::class, 'show']);
        Route::post('/atletas', [AtletaController::class, 'store']);
        Route::put('atletas/{id}', [AtletaController::class, 'update']);
        Route::apiResource('atletas', AtletaController::class)->only(['destroy']);
        Route::post('atletas/{id}/revocar-acceso', [AtletaController::class, 'revocarAcceso']);
        Route::post('atletas/{id}/regenerar-acceso', [AtletaController::class, 'regenerarAcceso']);
        

    });

    //RUTAS PARA LOS ATLETAS
    Route::middleware(['role:atleta'])->group(function () {

        //

    });

    //RUTAS COMPARTIDAS ENTRENADOR / ATLETA
    Route::middleware(['role:entrenador|atleta'])->group(function () {  

        Route::post('/enviar-motivacion', [App\Http\Controllers\Api\MotivacionController::class, 'store'])
            ->middleware('idempotent');
        
    });
});