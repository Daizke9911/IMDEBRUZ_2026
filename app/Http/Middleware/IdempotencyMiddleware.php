<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class IdempotencyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Ignorar peticiones de solo lectura. 
        // GET y similares son idempotentes por naturaleza (no mutan datos).
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'])) {
            return $next($request);
        }

        // 2. Extraer la llave del encabezado HTTP
        $idempotencyKey = $request->header('Idempotency-Key');

        // Para aprender, vamos a forzar que la llave sea obligatoria
        if (!$idempotencyKey) {
            return response()->json([
                'error' => 'La cabecera Idempotency-Key es obligatoria para esta acción.'
            ], 400);
        }

        // 3. Crear una llave única para el caché
        $cacheKey = 'idempotency_api_' . $idempotencyKey;

        // 4. VERIFICACIÓN DE IDEMPOTENCIA
        // Si la llave ya existe en el caché, significa que ya procesamos esto.
        if (Cache::has($cacheKey)) {
            // Devolvemos la respuesta guardada exactamente como fue la primera vez
            return response()->json(Cache::get($cacheKey));
        }

        // 5. PROCESAMIENTO NORMAL
        // Si es la primera vez, dejamos que la petición llegue a tu Controlador
        $response = $next($request);

        // 6. GUARDAR EL RESULTADO
        // Solo guardamos en caché si la operación fue exitosa (códigos 200, 201, etc.)
        if ($response->isSuccessful()) {
            // Guardamos el cuerpo de la respuesta por 24 horas
            Cache::put(
                $cacheKey, 
                json_decode($response->getContent()), 
                now()->addHours(24)
            );
        }

        return $response;
    }
}