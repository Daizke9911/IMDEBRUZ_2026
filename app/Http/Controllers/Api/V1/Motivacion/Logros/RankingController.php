<?php

namespace App\Http\Controllers\Api\V1\Motivacion\Logros;

use App\Http\Controllers\Controller;
use App\Services\Motivacion\Logros\RankingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RankingController extends Controller
{
    public function __construct(
        protected RankingService $rankingService
    ) {}

    public function rankingAtletas(Request $request): JsonResponse
    {
        $data = $this->rankingService->getRankingAtletas(
            $request->query('anio'),
            $request->query('nivel'),
            $request->query('posicion')
        );
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function rankingEntrenadores(Request $request): JsonResponse
    {
        $data = $this->rankingService->getRankingEntrenadores(
            $request->query('anio'),
            $request->query('nivel'),
            $request->query('posicion')
        );
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function rankingClubes(Request $request): JsonResponse
    {
        $data = $this->rankingService->getRankingClubes(
            $request->query('anio'),
            $request->query('nivel'),
            $request->query('posicion')
        );
        return response()->json(['success' => true, 'data' => $data]);
    }
}