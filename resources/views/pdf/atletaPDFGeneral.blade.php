<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Directorio de Atletas</title>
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
        Padrón General de Atletas
    </div>

    {{-- DATOS ESTADÍSTICOS BÁSICOS --}}
    <div style="margin-bottom: 10px;">
        <strong>Total de Registros en el reporte:</strong> {{ $atletas->count() }} atletas.<br>
        <strong>Fecha de Emisión:</strong> {{ $fecha_reporte }}
    </div>

    {{-- TABLA --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">N°</th>
                <th style="width: 12%;">Cédula</th>
                <th style="width: 25%;">Nombre y Apellido</th>
                <th style="width: 8%; text-align: center;">Edad</th>
                <th style="width: 25%;">Disciplina(s)</th>
                <th style="width: 25%;">Comunidad</th>
            </tr>
        </thead>
        <tbody>
            @forelse($atletas as $index => $atleta)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>
                        @if($atleta->cedula)
                            {{ strtoupper($atleta->nacionalidad->nombre_nacionalidad ?? '') }}-{{ $atleta->cedula }}
                        @else
                            <span style="color: #94a3b8; font-style: italic;">Sin cédula</span>
                        @endif
                    </td>
                    <td>{{ mb_strtoupper($atleta->nombre) }} {{ mb_strtoupper($atleta->apellido) }}</td>
                    <td style="text-align: center;">{{ $atleta->edad }} años</td>
                    <td>
                        @if($atleta->atleta->disciplinas->count() > 0)
                            {{ $atleta->atleta->disciplinas->pluck('nombre_disciplina')->map(function($d) { return mb_strtoupper($d); })->implode(', ') }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ mb_strtoupper($atleta->comunidad->comunidad ?? 'NO REGISTRADO') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">No se encontraron atletas con los filtros actuales.</td>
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