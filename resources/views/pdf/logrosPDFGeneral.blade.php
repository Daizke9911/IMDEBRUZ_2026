<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Logros Deportivos</title>
    <style>
        @page { margin: 1cm 1cm 1.5cm 1cm; }
        body { font-family: 'Helvetica Neue', 'Helvetica', Arial, sans-serif; font-size: 11px; color: #334155; margin: 0; padding: 0; }
        .header { width: 100%; border-bottom: 2px solid #0d9488; padding-bottom: 10px; margin-bottom: 20px; }
        .header-table { width: 100%; border: none; }
        .header-table td { border: none; padding: 0; vertical-align: middle; }
        .title { font-size: 18px; font-weight: bold; color: #0f172a; margin: 0; text-transform: uppercase; }
        .subtitle { font-size: 11px; color: #64748b; margin-top: 3px; }
        .meta-info { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 10px; margin-bottom: 20px; font-size: 10px; }
        .meta-info strong { color: #0f172a; }
        table.data-table { width: 100%; border-collapse: collapse; }
        table.data-table th { background-color: #0f172a; color: #ffffff; font-weight: bold; text-align: left; padding: 8px 10px; font-size: 10px; text-transform: uppercase; }
        table.data-table td { padding: 8px 10px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        table.data-table tr:nth-child(even) { background-color: #f8fafc; }
        .font-bold { font-weight: bold; }
        .text-xs { font-size: 9px; color: #64748b; }
        .text-teal { color: #0d9488; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 3px; font-size: 8px; font-weight: bold; text-transform: uppercase; border: 1px solid #cbd5e1; background-color: #f1f5f9; color: #475569; }
        .footer { position: fixed; bottom: -1cm; left: 0; right: 0; height: 1cm; text-align: center; font-size: 9px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 5px; }
        .pagenum:before { content: counter(page); }
        .atleta-item { margin-bottom: 6px; padding-bottom: 4px; border-bottom: 1px dashed #e2e8f0; }
        .atleta-item:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: none; }
    </style>
</head>
<body>

    <div class="footer">
        Generado el {{ $fechaImpresion }} | Instituto Municipal de Deporte de Bruzual (IMDEBRUZ) | Página <span class="pagenum"></span>
    </div>

    <!-- ENCABEZADO Y COMPONENTE ORIGINAL -->
    <x-pdf.header />

    <!-- METADATOS DE FILTRADO -->
    @if($filtroBusqueda || $filtroNivel)
        <div class="meta-info">
            <strong>Filtros aplicados en este reporte:</strong><br>
            @if($filtroBusqueda) &bull; Búsqueda: <em>"{{ $filtroBusqueda }}"</em><br> @endif
            @if($filtroNivel) &bull; Nivel Competitivo: <em>{{ strtoupper($filtroNivel) }}</em> @endif
        </div>
    @endif

    <h2 style="font-size: 14px; text-transform: uppercase; color: #0f172a; margin-bottom: 10px;">
        {{ $tipoReporte === 'club' ? 'Historial de Logros Institucionales (Clubes / Equipos)' : 'Historial de Logros de Atletas' }}
    </h2>

    <!-- TABLA DE DATOS -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 25%;">{{ $tipoReporte === 'club' ? 'Organización Deportiva' : 'Atleta(s) Protagonista(s)' }}</th>
                <th style="width: 35%;">Reconocimiento / Evento</th>
                <th style="width: 20%;">Clasificación</th>
                <th style="width: 15%;">Fecha</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logros as $index => $logro)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    
                    <td>
                        @if($tipoReporte === 'club')
                            <div class="font-bold" style="color: #4338ca;">{{ $logro->escuelaClub->nombre_escuela ?? 'Organización eliminada' }}</div>
                            @if($logro->escuelaClub)
                                <div class="text-xs">ID: {{ strtoupper($logro->escuelaClub->identificador_legal ?? 'N/A') }}</div>
                            @endif
                            @if($logro->atletas->count() > 0)
                                <div class="text-xs mt-1" style="font-weight: bold; background: #e0e7ff; padding: 2px 4px; display: inline-block; border-radius: 3px; border: 1px solid #c7d2fe; color: #4338ca;">
                                    Equipo de {{ $logro->atletas->count() }} Atletas
                                </div>
                            @endif
                        @else
                            @forelse($logro->atletas as $atleta)
                                <div class="atleta-item">
                                    <div class="font-bold">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}</div>
                                    <div class="text-xs">C.I: {{ strtoupper($atleta->persona->nacionalidad->nombre_nacionalidad ?? 'V') }}-{{ $atleta->persona->cedula }}</div>
                                </div>
                            @empty
                                <div class="text-xs" style="color: #ef4444;">Sin atletas asignados</div>
                            @endforelse
                        @endif
                    </td>
                    
                    <td>
                        <div class="font-bold">{{ $logro->titulo ?? 'Sin título específico' }}</div>
                        @if($logro->actividad)
                            <div class="text-xs text-teal mt-1">Evento: {{ $logro->actividad->titulo }}</div>
                        @else
                            <div class="text-xs mt-1">Logro independiente</div>
                        @endif
                    </td>
                    
                    <td>
                        <span class="badge" style="margin-bottom: 4px;">{{ $logro->posicion->nombre ?? 'N/A' }}</span><br>
                        <span class="badge">{{ $logro->nivel->nombre ?? 'N/A' }}</span>
                    </td>
                    
                    <td>
                        <div class="font-bold">{{ $logro->fecha_obtencion->format('d/m/Y') }}</div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 30px; color: #94a3b8;">
                        No se encontraron registros de logros deportivos con los filtros actuales para esta categoría.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>