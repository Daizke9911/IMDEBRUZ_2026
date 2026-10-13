<?php

use App\Http\Controllers\Api\V1\AgendaDeportiva\AgendaAnualController;
use App\Http\Controllers\Api\V1\AgendaDeportiva\AnuncioController;
use App\Http\Controllers\Api\V1\AgendaDeportiva\AsistenciaActividadController;
use App\Http\Controllers\Api\V1\AgendaDeportiva\EstadisticasAgendaEntrenadorController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Auth\RecuperarContrasenaController;
use App\Http\Controllers\Api\V1\Auth\SeguridadController;
use App\Http\Controllers\Api\V1\ChatBot\ChatBotController;
use App\Http\Controllers\Api\V1\Motivacion\EstadisticasAtletaController;
use App\Http\Controllers\Api\V1\Motivacion\Logros\LogrosController;
use App\Http\Controllers\Api\V1\Motivacion\Logros\RankingController;
use App\Http\Controllers\Api\V1\MotivacionController;
use App\Http\Controllers\Api\V1\NucleoNutricional\AtletaNutricionController;
use App\Http\Controllers\Api\V1\NucleoNutricional\DiccionarioAlimentosController;
use App\Http\Controllers\Api\V1\NucleoNutricional\NucleoNutricionalController;
use App\Http\Controllers\Api\V1\Personas\AtletaController;
use App\Http\Controllers\Api\V1\Personas\PerfilController;
use App\Http\Controllers\Api\V1\PlanFisico\PlanFisicoApiController;
use App\Http\Controllers\Api\V1\Registros\EscuelaClubController;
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
        Route::prefix('personas')->group(function () {
            Route::get('atletas/reportes/nomina-pdf', [AtletaController::class, 'descargarNominaPdf']);
            Route::get('atletas/{id}/reportes/expediente-pdf', [AtletaController::class, 'descargarExpedientePdf']);
            Route::get('atletas/catalogos', [AtletaController::class, 'catalogos']);
            Route::post('atletas/verificar-cedula', [AtletaController::class, 'verificarCedula']);
            Route::get('atletas', [AtletaController::class, 'index']);
            Route::get('atletas/{id}', [AtletaController::class, 'show']);
            Route::post('atletas', [AtletaController::class, 'store']);
            Route::put('atletas/{id}', [AtletaController::class, 'update']);
            Route::post('atletas/{id}', [AtletaController::class, 'update']);
            Route::apiResource('atletas', AtletaController::class)->only(['destroy']);
        });

        //RUTAS PARA AGENDA ANUAL
        Route::prefix('agenda-deportiva')->group(function () {
            Route::get('agenda-anual', [AgendaAnualController::class, 'index']);
            Route::get('agenda-anual/{id}/calendario', [AgendaAnualController::class, 'calendario']);
            Route::get('agenda-anual/actividades/{id}', [AgendaAnualController::class, 'showActividad']);
            // CONTROL DE ASISTENCIA DE ACTIVIDADES DE CAMPO
            Route::get('actividades/{id}/asistencia-formulario', [AsistenciaActividadController::class, 'formulario']);
            Route::post('actividades/{id}/asistencia', [AsistenciaActividadController::class, 'guardar']);
            Route::get('entrenador/estadisticas', [EstadisticasAgendaEntrenadorController::class, 'index']);
        });
        
        //RUTAS PARA ANUNCIOS
        Route::get('/anuncio', [AnuncioController::class, 'index']);
        
        //RUTAS PARA EL NUCLEO NUTRICIONAL
        Route::prefix('nucleo-nutricional')->group(function () {
            Route::get('entrenadores', [NucleoNutricionalController::class, 'getEntrenadores']);
            Route::get('atletas', [NucleoNutricionalController::class, 'getAtletas']);
            Route::get('atletas/{id}/dashboard', [NucleoNutricionalController::class, 'getDashboardAtleta']);
            Route::get('atletas/{id}/reporte', [NucleoNutricionalController::class, 'generarReporte']);
            Route::post('evaluaciones', [NucleoNutricionalController::class, 'storeEvaluacion']);
            Route::delete('evaluaciones/{id}', [NucleoNutricionalController::class, 'destroyEvaluacion']);
            Route::post('atletas-rapido', [NucleoNutricionalController::class, 'storeAtletaRapido']);
            Route::post('planes', [NucleoNutricionalController::class, 'storePlan']);
            Route::get('atletas/{id}/planes-pasados', [NucleoNutricionalController::class, 'getPlanesPasados']);
            Route::delete('planes/{id}', [NucleoNutricionalController::class, 'destroyPlan']);
            //RUTAS PARA DICCIONARIO DE ALIMENTOS // SUB RUTAS DEL MODULO DE NUCLE NUTRICIONAL
            Route::get('diccionario-alimentos', [DiccionarioAlimentosController::class, 'index']);
            Route::get('diccionario-alimentos/grupos-list', [DiccionarioAlimentosController::class, 'gruposList']);
            Route::post('diccionario-alimentos/grupos', [DiccionarioAlimentosController::class, 'storeGrupo']);
            Route::put('diccionario-alimentos/grupos/{id}', [DiccionarioAlimentosController::class, 'updateGrupo']);
            Route::delete('diccionario-alimentos/grupos/{id}', [DiccionarioAlimentosController::class, 'destroyGrupo']);
            Route::post('diccionario-alimentos/alimentos', [DiccionarioAlimentosController::class, 'storeAlimento']);
            Route::put('diccionario-alimentos/alimentos/{id}', [DiccionarioAlimentosController::class, 'updateAlimento']);
            Route::delete('diccionario-alimentos/alimentos/{id}', [DiccionarioAlimentosController::class, 'destroyAlimento']);
        });

        // RUTAS PARA ESCUELA Y CLUBES (OPERATIVAS PARA ENTRENADOR)
        Route::prefix('registro/escuelas-clubes')->group(function () {
            Route::get('mi-club', [EscuelaClubController::class, 'miClub']);
            Route::get('{id}', [EscuelaClubController::class, 'show']);
            Route::get('{id}/atletas', [EscuelaClubController::class, 'getAtletas']);
            Route::get('{id}/atletas-disponibles', [EscuelaClubController::class, 'getAtletasDisponibles']);
            Route::post('{id}/atletas', [EscuelaClubController::class, 'vincularAtleta']);
            Route::delete('{id}/atletas/{atletaId}', [EscuelaClubController::class, 'desvincularAtleta']);
            Route::get('{id}/estudiantes', [EscuelaClubController::class, 'getEstudiantes']);
            Route::get('{id}/pdf', [EscuelaClubController::class, 'fichaPdf']);
        });

        // RUTAS PARA LOGROS DE LOS ENTRENADORES (LOGROS PERSONALES, LOGROS DE ATLETAS Y LOGROS DEL CLUB)
        Route::prefix('motivacion/logros-entrenador')->group(function () {
            Route::get('personales', [LogrosController::class, 'personales']);
            Route::get('club', [LogrosController::class, 'club']);
            Route::get('atletas', [LogrosController::class, 'atletas']);
            Route::get('{id}', [LogrosController::class, 'show']);
        });

        Route::prefix('motivacion/ranking-entrenador')->group(function () {
            Route::get('mis-atletas', [RankingController::class, 'misAtletas']);
            Route::get('atletas-club', [RankingController::class, 'atletasClub']);
        });
    });

    //RUTAS PARA LOS ATLETAS
    Route::middleware(['role:atleta'])->group(function () {

        Route::post('/enviar-motivacion', [MotivacionController::class, 'store']);
        Route::get('/motivacion/atleta/estadisticas', [EstadisticasAtletaController::class, 'index']);
        Route::get('/frase-aleatoria', [MotivacionController::class, 'fraseAleatoria']);
        Route::get('/frases-motivacionales', [MotivacionController::class, 'indexFrases']);

        // RUTAS PARA EL NUCLEO NUTRICIONAL
        Route::prefix('atleta-nutricion')->group(function () {
            Route::get('mi-plan', [AtletaNutricionController::class, 'miPlan']);
            Route::post('consumos', [AtletaNutricionController::class, 'registrarConsumo']);
            Route::delete('consumos/{id}', [AtletaNutricionController::class, 'eliminarConsumo']);
        });

        Route::post('/chatbot/mensaje', [ChatBotController::class, 'enviarMensaje']);

        Route::get('logro/mis-logros', [LogrosController::class, 'misLogros']);
        Route::prefix('motivacion/ranking-atleta')->group(function () {
            Route::get('companeros', [RankingController::class, 'companeros']);
            Route::get('club', [RankingController::class, 'clubAtleta']);
        });
    });

    //RUTAS COMPARTIDAS ENTRENADOR / ATLETA
    Route::middleware(['role:entrenador|atleta'])->group(function () {  

        // PERFIL DE USUARIO
        Route::get('/perfil', [PerfilController::class, 'show']);
        Route::post('/perfil', [PerfilController::class, 'update']);

        //RUTAS PARA LOGROS
        Route::prefix('motivacion')->group(function () {
            Route::get('logros', [LogrosController::class, 'index'])->name('api.v1.logros.index');
            Route::get('logros/{id}', [LogrosController::class, 'show'])->name('api.v1.logros.show');
            Route::get('ranking/atletas', [RankingController::class, 'rankingAtletas']);
            Route::get('ranking/entrenadores', [RankingController::class, 'rankingEntrenadores']);
            Route::get('ranking/clubes', [RankingController::class, 'rankingClubes']);
            Route::get('ranking/entrenador/resumen', [RankingController::class, 'resumenEntrenador']);

            Route::get('ranking/anios', [RankingController::class, 'aniosDisponibles']);
        });

        Route::get('planes-fisicos', [PlanFisicoApiController::class, 'index']);
        Route::post('planes-fisicos', [PlanFisicoApiController::class, 'store']);
        Route::get('planes-fisicos/{id}', [PlanFisicoApiController::class, 'show']);
        Route::put('planes-fisicos/{id}', [PlanFisicoApiController::class, 'update']);
        Route::delete('planes-fisicos/{id}', [PlanFisicoApiController::class, 'destroy']);
        Route::post('planes-fisicos/{planId}/pruebas', [PlanFisicoApiController::class, 'agregarPrueba']);
        Route::delete('planes-fisicos/{planId}/pruebas/{pruebaId}', [PlanFisicoApiController::class, 'eliminarPrueba']);
        Route::post('planes-fisicos/{planId}/pruebas/{pruebaId}/resultados', [PlanFisicoApiController::class, 'registrarResultado']);
        Route::post('planes-fisicos/{id}/finalizar', [PlanFisicoApiController::class, 'finalizarPlan']);
        Route::get('planes-fisicos/atleta/{atletaId}/historial', [PlanFisicoApiController::class, 'historialAtleta']);
        
        // FRASES MOTIVACIONALES
        Route::get('frase-aleatoria', [MotivacionController::class, 'fraseAleatoria']);
        Route::get('frases-motivacionales', [MotivacionController::class, 'indexFrases']);
        
        Route::prefix('seguridad')->group(function () {
            Route::post('/verificar-password', [SeguridadController::class, 'verificarPassword']);
            Route::post('/cambiar-password', [SeguridadController::class, 'cambiarPassword']);
            Route::get('/preguntas', [SeguridadController::class, 'getPreguntas']);
            Route::post('/preguntas', [SeguridadController::class, 'guardarPreguntas']);
        });

    });
});