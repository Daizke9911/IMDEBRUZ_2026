<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ranking</title>
    <style>
        @page { margin: 1cm 1cm 1.5cm 1cm; }
        body { font-family: 'Helvetica Neue', 'Helvetica', Arial, sans-serif; font-size: 11px; color: #334155; margin: 0; padding: 0; }
        .meta-info { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 10px; margin-bottom: 20px; font-size: 10px; }
        .meta-info strong { color: #0f172a; }
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data-table th { background-color: #0f172a; color: #ffffff; font-weight: bold; text-align: left; padding: 8px 10px; font-size: 10px; text-transform: uppercase; }
        table.data-table td { padding: 8px 10px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        table.data-table tr:nth-child(even) { background-color: #f8fafc; }
        .font-bold { font-weight: bold; }
        .text-xs { font-size: 9px; color: #64748b; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 9px; font-weight: bold; text-transform: uppercase; border: 1px solid #cbd5e1; background-color: #f1f5f9; color: #475569; }
        .footer { position: fixed; bottom: -1cm; left: 0; right: 0; height: 1cm; text-align: center; font-size: 9px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 5px; }
        .pagenum:before { content: counter(page); }
        .rank-medal { font-size: 14px; font-weight: bold; text-align: center; }
        .rank-1 { color: #ca8a04; } /* Oro */
        .rank-2 { color: #64748b; } /* Plata */
        .rank-3 { color: #b45309; } /* Bronce */
        .rank-other { color: #0f172a; }
    </style>
</head>
<body>

    <div class="footer">
        Generado el {{ $fechaImpresion }} | Sistema Integral de Rendimiento Deportivo (SIRD) | Página <span class="pagenum"></span>
    </div>

    <!-- Reutilizamos el Header institucional si lo tienes -->
    <x-pdf.header />

    <h2 style="font-size: 16px; text-transform: uppercase; color: #0f172a; margin-bottom: 10px;">
        {{ $tituloReporte }}
    </h2>

    <!-- METADATOS DE FILTRADO -->
    <div class="meta-info">
        <strong>Contexto y filtros de evaluación aplicados:</strong><br>
        &bull; Período de Estudio: <em>{{ $filtroAnio ?: 'Todos los años (Histórico)' }}</em><br>
        &bull; Nivel Competitivo Requerido: <em>{{ strtoupper($filtroNivel) }}</em><br>
        &bull; Posición / Clasificación Requerida: <em>{{ strtoupper($filtroPosicion) }}</em>
    </div>

    <!-- TABLA DE POSICIONES -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 10%; text-align: center;">Posición</th>
                <th style="width: 50%;">{{ $tipo === 'clubes' ? 'Organización Deportiva' : 'Protagonista (Nombre y C.I)' }}</th>
                <th style="width: 20%; text-align: center;">Logros Computados</th>
                <th style="width: 20%; text-align: center;">Puntos de Efectividad</th>
            </tr>
        </thead>
        <tbody>
            @forelse($datos as $index => $item)
                @php 
                    $claseRank = $index == 0 ? 'rank-1' : ($index == 1 ? 'rank-2' : ($index == 2 ? 'rank-3' : 'rank-other')); 
                @endphp
                <tr>
                    <td class="rank-medal {{ $claseRank }}">
                        #{{ $index + 1 }}
                    </td>
                    
                    <td>
                        @if($tipo === 'clubes')
                            <div class="font-bold">{{ $item->nombre_escuela }}</div>
                            <div class="text-xs">ID Legal: {{ strtoupper($item->identificador_legal ?? 'N/A') }}</div>
                        @else
                            <div class="font-bold">{{ $item->persona->nombre }} {{ $item->persona->apellido }}</div>
                            <div class="text-xs">C.I: {{ strtoupper($item->persona->nacionalidad->nombre_nacionalidad ?? 'V') }}-{{ $item->persona->cedula }}</div>
                        @endif
                    </td>
                    
                    <td style="text-align: center;">
                        <span class="badge">{{ $item->total_logros }} éxitos</span>
                    </td>
                    
                    <td style="text-align: center; font-weight: bold; font-size: 13px;">
                        {{ $item->puntos_totales ?? 0 }} pts
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 30px; color: #94a3b8;">
                        No existen registros suficientes para generar una tabla de posiciones con los filtros seleccionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>