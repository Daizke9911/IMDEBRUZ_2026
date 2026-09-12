<?php

namespace App\Http\Controllers\Api\V1\Motivacion\Logros;

use App\Http\Controllers\Controller;
use App\Models\Atleta;
use App\Models\Entrenador;
use App\Services\Motivacion\Logros\RankingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RankingController extends Controller
{
    public function __construct(
        protected RankingService $rankingService
    ) {}

    protected function getEntrenadorAutenticado(Request $request): Entrenador
    {
        $entrenador = $request->user()->persona?->entrenador;
        abort_if(!$entrenador, 403, 'El usuario autenticado no posee un perfil de entrenador asociado.');
        return $entrenador;
    }

    public function rankingAtletas(Request $request): JsonResponse
    {
        $data = $this->rankingService->getRankingAtletas(
            $request->query('anio'),
            $request->query('nivel'),
            $request->query('posicion'),
            true,
            (int) $request->query('perPage', 15)
        );
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function rankingClubes(Request $request): JsonResponse
    {
        $data = $this->rankingService->getRankingClubes(
            $request->query('anio'),
            $request->query('nivel'),
            $request->query('posicion'),
            true,
            (int) $request->query('perPage', 15)
        );
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function rankingEntrenadores(Request $request): JsonResponse
    {
        $data = $this->rankingService->getRankingEntrenadores(
            $request->query('anio'),
            $request->query('nivel'),
            $request->query('posicion'),
            true,
            (int) $request->query('perPage', 15)
        );
        return response()->json(['success' => true, 'data' => $data]);
    }

    /**
     * Ranking exclusivo de los atletas a cargo del entrenador
     */
    public function misAtletas(Request $request): JsonResponse
    {
        $entrenador = $this->getEntrenadorAutenticado($request);
        $data = $this->rankingService->getRankingMisAtletas(
            $entrenador->id,
            $request->query('anio'),
            $request->query('nivel'),
            $request->query('posicion'),
            (int) $request->query('perPage', 15)
        );
        return response()->json(['success' => true, 'data' => $data]);
    }

    /**
     * Ranking de atletas que pertenecen al club o escuela del entrenador
     */
    public function atletasClub(Request $request): JsonResponse
    {
        $entrenador = $this->getEntrenadorAutenticado($request);
        $data = $this->rankingService->getRankingAtletasClubEntrenador(
            $entrenador,
            $request->query('anio'),
            $request->query('nivel'),
            $request->query('posicion'),
            (int) $request->query('perPage', 15)
        );
        return response()->json(['success' => true, 'data' => $data]);
    }

    /**
     * Años disponibles con registros de medallas/logros
     */
    public function aniosDisponibles(): JsonResponse
    {
        $anios = $this->rankingService->getAniosDisponibles();
        return response()->json(['success' => true, 'data' => $anios]);
    }

    public function resumenEntrenador(Request $request): JsonResponse
    {
        $entrenador = $this->getEntrenadorAutenticado($request);
        $anio = $request->query('anio');

        $logrosPersonales = \App\Models\Logro::with(['posicion', 'nivel', 'actividad', 'disciplina'])
            ->where('entrenador_id', $entrenador->id)
            ->where(fn($q) => $q->where('tipo_logro', 'entrenador')->orWhereDoesntHave('atletas'))
            ->when($anio, fn($q) => $q->whereYear('fecha_obtencion', $anio))
            ->orderByDesc('fecha_obtencion')
            ->get();

        $atletasLogros = $this->rankingService->getDetallesAtletasEntrenador(
            $entrenador->id,
            $anio,
            $request->query('nivel'),
            $request->query('posicion')
        );

        $rankingEntrenadores = $this->rankingService->getRankingEntrenadores($anio, null, null, false);
        
        $posicionRanking = null;
        $misPuntos = 0;
        $misLogrosTotal = 0;

        if ($rankingEntrenadores && count($rankingEntrenadores) > 0) {
            foreach ($rankingEntrenadores as $idx => $item) {
                if ($item->id === $entrenador->id) {
                    $posicionRanking = $idx + 1;
                    $misPuntos = (int) ($item->puntos_totales ?? 0);
                    $misLogrosTotal = (int) ($item->total_logros ?? 0);
                    break;
                }
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'entrenador_id'    => $entrenador->id,
                'posicion_ranking' => $posicionRanking,
                'puntos_totales'   => $misPuntos,
                'total_logros'     => $misLogrosTotal,
                'logros_personales'=> $logrosPersonales,
                'atletas_logros'   => $atletasLogros,
                'ranking_global'   => $rankingEntrenadores ? $rankingEntrenadores->take(20) : [],
            ]
        ]);
    }

    //===========================================================
    //FUNCIONES PARA LA INTERFAZ DEL ATLETA
    //===========================================================

    protected function getAtletaAutenticado(Request $request): Atleta
    {
        $atleta = $request->user()->persona?->atleta;
        abort_if(!$atleta, 403, 'El usuario no posee un perfil de atleta asociado.');
        return $atleta;
    }

    public function companeros(Request $request): JsonResponse
    {
        $atleta = $this->getAtletaAutenticado($request);
        $data = $this->rankingService->getRankingCompanerosEntrenador(
            $atleta,
            $request->query('anio'),
            $request->query('nivel'),
            $request->query('posicion'),
            (int) $request->query('perPage', 15)
        );
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function clubAtleta(Request $request): JsonResponse
    {
        $atleta = $this->getAtletaAutenticado($request);
        $data = $this->rankingService->getRankingCompanerosClub(
            $atleta,
            $request->query('anio'),
            $request->query('nivel'),
            $request->query('posicion'),
            (int) $request->query('perPage', 15)
        );
        return response()->json(['success' => true, 'data' => $data]);
    }
}