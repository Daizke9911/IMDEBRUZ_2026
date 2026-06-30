<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Directorio de Instituciones</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: -20px 0;
        }

        /* TÍTULO DEL REPORTE */
        .report-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            background-color: #f1f5f9;
            padding: 8px;
            border: 1px solid #cbd5e1;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        /* TABLA DE DATOS */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th, .data-table td {
            border: 1px solid #94a3b8;
            padding: 8px 10px;
            text-align: left;
        }
        .data-table th {
            background-color: #0f766e;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }
        .data-table td { font-size: 11px; vertical-align: middle; }
        .data-table tr:nth-child(even) { background-color: #f8fafc; }

        .sub-text { font-size: 9px; color: #64748b; font-weight: normal; margin-top: 2px;}

        /* PIE DE PÁGINA */
        .footer {
            position: fixed;
            bottom: -10px;
            left: 0;
            right: 0;
            font-size: 10px;
            color: #64748b;
            text-align: right;
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    {{-- MEMBRETE INSTITUCIONAL REUTILIZABLE --}}
    <x-pdf.header />

    {{-- TÍTULO --}}
    <div class="report-title">
        Directorio General de Instituciones y Clubes Deportivos
    </div>

    {{-- DATOS ESTADÍSTICOS BÁSICOS --}}
    <div style="margin-bottom: 10px;">
        <strong>Total de Registros en el reporte:</strong> {{ $escuelas->count() }} instituciones.<br>
        <strong>Fecha de Emisión:</strong> {{ $fecha_reporte }}
    </div>

    {{-- TABLA --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">N°</th>
                <th style="width: 35%;">Organización / Institución</th>
                <th style="width: 25%;">Clasificación y Sector</th>
                <th style="width: 25%;">Director / Encargado</th>
                <th style="width: 10%; text-align: center;">Atletas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($escuelas as $index => $escuela)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    
                    <td>
                        <strong>{{ mb_strtoupper($escuela->nombre_escuela) }}</strong><br>
                        <div class="sub-text">
                            ID/RIF: {{ $escuela->identificador_legal ?? 'NO REGISTRADO' }}
                        </div>
                    </td>
                    
                    <td>
                        <strong>{{ mb_strtoupper($escuela->tipoOrganizacion->nombre ?? 'N/A') }}</strong><br>
                        <div class="sub-text">
                            SECTOR: {{ mb_strtoupper($escuela->naturalezaJuridica->nombre ?? 'N/A') }}
                        </div>
                    </td>
                    
                    <td>
                        @if($escuela->encargado && $escuela->encargado->persona)
                            {{ mb_strtoupper($escuela->encargado->persona->nombre) }} {{ mb_strtoupper($escuela->encargado->persona->apellido) }}
                        @else
                            <span style="color: #94a3b8; font-style: italic;">NO ASIGNADO</span>
                        @endif
                    </td>
                    
                    <td style="text-align: center; font-weight: bold;">
                        {{ $escuela->atletas_count }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px;">No se encontraron instituciones con los filtros actuales.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- PIE DE PÁGINA --}}
    <div class="footer">
        Generado automáticamente por el Sistema IMDEBRUZ
    </div>

</body>
</html>