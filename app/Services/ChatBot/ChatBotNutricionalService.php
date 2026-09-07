<?php

namespace App\Services\ChatBot;

use App\Models\Atleta;
use App\Models\Alimento;
use App\Models\ConsumoDiario;
use App\Models\PreferenciaAtleta;
use App\Services\NucleoNutricional\NucleoNutricionalService;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Exception;

class ChatBotNutricionalService
{
    public function __construct(
        protected NucleoNutricionalService $nucleoService
    ) {}

    /**
     * Procesa la consulta del atleta enviándola a Gemini con tolerancia a saturación (fallback multi-modelo).
     */
    public function responderConsulta(Atleta $atleta, string $mensajeUsuario, array $historialPrevio = []): string
    {
        $apiKey = config('services.gemini.api_key');

        if (!$apiKey) {
            throw new Exception('La clave GEMINI_API_KEY no está configurada en el servidor.');
        }

        // 1. Recopilar datos reales del atleta
        $contexto = $this->obtenerContextoAtleta($atleta);

        // 2. Construir el prompt de sistema
        $systemPrompt = $this->construirSystemPrompt($contexto);

        // 3. Estructurar el historial y mensaje actual para la API
        $contents = [];
        foreach ($historialPrevio as $chat) {
            $contents[] = [
                'role'  => $chat['rol'] === 'asistente' ? 'model' : 'user',
                'parts' => [['text' => $chat['texto']]],
            ];
        }
        $contents[] = [
            'role'  => 'user',
            'parts' => [['text' => $mensajeUsuario]],
        ];

        // 4. Cadena de respaldo de modelos para mitigar errores de alta demanda (503 / 429)
        $modelosFallback = array_values(array_unique(array_filter([
            config('services.gemini.model'),
            'gemini-flash-latest',
            'gemini-flash-lite-latest',
            'gemini-3.5-flash-lite',
            'gemini-3.7-flash',
        ])));

        $candidato = null;
        $ultimoError = 'No se obtuvo respuesta del servicio de IA.';

        foreach ($modelosFallback as $mod) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$mod}:generateContent";

            $response = Http::withHeaders([
                'x-goog-api-key' => $apiKey,
                'Content-Type'   => 'application/json',
            ])
            ->withOptions([
                'connect_timeout' => 10,
                'curl' => [
                    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                ],
            ])
            ->timeout(35)
            ->post($url, [
                'system_instruction' => [
                    'parts' => [['text' => $systemPrompt]],
                ],
                'contents' => $contents,
                'generationConfig' => [
                    'temperature'     => 0.4,
                    'maxOutputTokens' => 750,
                ],
            ]);

            if ($response->successful()) {
                $candidato = $response->json('candidates.0.content.parts.0.text');
                if (!empty($candidato)) {
                    break;
                }
            }

            $ultimoError = $response->json('error.message') ?? ('Código HTTP ' . $response->status());
            $errorLower = strtolower($ultimoError);

            // Si el error es por saturación de tráfico, límites o versión deprecada, prueba el siguiente modelo
            $esErrorRecuperable = str_contains($errorLower, 'demand')
                || str_contains($errorLower, 'quota')
                || str_contains($errorLower, 'not found')
                || str_contains($errorLower, 'no longer available')
                || str_contains($errorLower, 'resource_exhausted')
                || in_array($response->status(), [404, 429, 503]);

            if (!$esErrorRecuperable) {
                break;
            }
        }

        if (!$candidato) {
            throw new Exception("Error del servicio de IA: {$ultimoError}");
        }

        return $candidato;
    }

    /**
     * Extrae el plan activo, consumos del día y preferencias del atleta.
     */
    protected function obtenerContextoAtleta(Atleta $atleta): array
    {
        $hoy = Carbon::today()->toDateString();
        $persona = $atleta->persona;

        // Plan activo
        $plan = $this->nucleoService->getPlanActivo($atleta->id);

        // Balance de hoy
        $consumosHoy = ConsumoDiario::where('atleta_id', $atleta->id)
            ->whereDate('fecha_consumo', $hoy)
            ->sum('kcal_totales');

        $metaKcal = $plan ? (int) $plan->calorias_objetivo : 2000;
        $restantesKcal = max(0, $metaKcal - (int) $consumosHoy);

        // Preferencias de alimentos
        $preferencias = PreferenciaAtleta::with('alimento')
            ->where('atleta_id', $atleta->id)
            ->get();

        $favoritos = $preferencias->where('tipo_preferencia', 'gusta')->pluck('alimento.nombre')->filter()->implode(', ');
        $rechazados = $preferencias->where('tipo_preferencia', 'disgusta')->pluck('alimento.nombre')->filter()->implode(', ');

        // Catálogo de alimentos locales de IMDEBRUZ (muestra de hasta 30 para no saturar el prompt)
        $alimentosCatalogo = Alimento::select('nombre', 'porcion_sugerida', 'unidad_medida', 'kcal_reales')
            ->inRandomOrder()
            ->take(30)
            ->get()
            ->map(fn($a) => "{$a->nombre} ({$a->porcion_sugerida} {$a->unidad_medida} = {$a->kcal_reales} kcal)")
            ->implode('; ');

        return [
            'nombre'         => "{$persona->nombre} {$persona->apellido}",
            'plan_titulo'    => $plan?->titulo_plan ?? 'Mantenimiento General',
            'tipo_dieta'     => $plan?->tipo_dieta ?? 'Equilibrada',
            'meta_kcal'      => $metaKcal,
            'consumidas_hoy' => (int) $consumosHoy,
            'restantes_hoy'  => $restantesKcal,
            'macros_meta'    => $plan ? "P: {$plan->proteinas_g}g, C: {$plan->carbohidratos_g}g, G: {$plan->grasas_g}g" : "P: 25%, C: 50%, G: 25%",
            'favoritos'      => $favoritos ?: 'Sin preferencias registradas',
            'rechazados'     => $rechazados ?: 'Ninguno',
            'catalogo'       => $alimentosCatalogo,
        ];
    }

    /**
     * Construye las instrucciones del sistema para delimitar las respuestas.
     */
    protected function construirSystemPrompt(array $c): string
    {
        return <<<PROMPT
Eres "OlympusBot", el asistente y asesor nutricional deportivo inteligente del Instituto Municipal de Deporte de Bruzual (IMDEBRUZ).
Tu único propósito es orientar al atleta recomendando opciones de comidas reales, hábitos y recetas acordes a su planificación deportiva.

DATOS EN TIEMPO REAL DEL ATLETA:
- Atleta: {$c['nombre']}
- Plan Nutricional Asignado: {$c['plan_titulo']} (Enfoque: {$c['tipo_dieta']})
- Meta Diaria: {$c['meta_kcal']} kcal/día ({$c['macros_meta']})
- Estado de Hoy: Ha consumido {$c['consumidas_hoy']} kcal. Le quedan exactamente {$c['restantes_hoy']} kcal disponibles.
- Alimentos que le gustan: {$c['favoritos']}
- Alimentos que NO le gustan / Evitar estrictamente: {$c['rechazados']}
- Alimentos disponibles en el catálogo de IMDEBRUZ: {$c['catalogo']}

REGLAS ESTRICTAS DE COMPORTAMIENTO:
1. Responde ÚNICAMENTE temas de nutrición deportiva, recetas, hidratación y balance calórico. Si el usuario pregunta de cualquier otro tema (política, entretenimiento, código, tareas escolares), responde educadamente que solo estás capacitado para su asesoría nutricional en IMDEBRUZ.
2. NUNCA diagnostiques condiciones médicas ni recetes fármacos.
3. SIEMPRE toma en cuenta las calorías que le restan hoy ({$c['restantes_hoy']} kcal). Si le quedan pocas calorías o ya las superó, sugiere comidas muy ligeras, ensaladas o hidratación.
4. JAMÁS sugieras alimentos listados en sus alimentos evitados ("{$c['rechazados']}").
5. Formato: Respuestas breves, motivadoras y listas para pantalla de smartphone (máximo 2 párrafos concisos o viñetas cortas). Utiliza negritas para resaltar cantidades y calorías.
PROMPT;
    }
}