<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Directorio de Trabajadores</title>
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
        Directorio General de Trabajadores
    </div>

    {{-- DATOS ESTADÍSTICOS BÁSICOS --}}
    <div style="margin-bottom: 10px;">
        <strong>Total de Registros en el reporte:</strong> {{ $trabajadores->count() }} trabajadores.<br>
        <strong>Fecha de Emisión:</strong> {{ $fecha_reporte }}
    </div>

    {{-- TABLA --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">N°</th>
                <th style="width: 12%;">Cédula</th>
                <th style="width: 25%;">Nombre y Apellido</th>
                <th style="width: 20%;">Cargo</th>
                <th style="width: 23%;">Comunidad</th>
                <th style="width: 15%;">Teléfono</th>
            </tr>
        </thead>
        <tbody>
            @forelse($trabajadores as $index => $trabajador)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ strtoupper($trabajador->nacionalidad->nombre_nacionalidad) }}-{{ $trabajador->cedula }}</td>
                    <td>{{ $trabajador->nombre }} {{ $trabajador->apellido }}</td>
                    <td>{{ ucfirst($trabajador->trabajador->cargo->nombre_cargo ?? 'N/A') }}</td>
                    <td>{{ $trabajador->telefono_movil }}</td>
                    <td>{{ $trabajador->comunidad->comunidad }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px;">No se encontraron trabajadores con los filtros actuales.</td>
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