<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Verificaciones</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: -20px 0;
        }
        
        /* MEMBRETE (Basado en la imagen física) */
        .header {
            width: 100%;
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #0f766e;
            padding-bottom: 10px;
        }
        .header h3, .header h4, .header p {
            margin: 3px 0;
            color: #1e293b;
        }
        .header h3 { font-size: 16px; text-transform: uppercase; }
        .header h4 { font-size: 14px; }
        .header p { font-size: 12px; }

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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #94a3b8;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #0f766e;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }
        td { font-size: 11px; }
        tr:nth-child(even) { background-color: #f8fafc; }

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

    {{-- MEMBRETE INSTITUCIONAL --}}
    <div class="header">
        <h3>Alcaldía Bolivariana del Municipio Bruzual</h3>
        <h4>Instituto Municipal de Deporte (IMDEBRUZ)</h4>
        <p>Chivacoa, Edo - Yaracuy</p>
    </div>

    {{-- TÍTULO --}}
    <div class="report-title">
        Historial de Actas de Verificación de Clubes
    </div>

    {{-- DATOS ESTADÍSTICOS BÁSICOS --}}
    <div style="margin-bottom: 10px;">
        <strong>Total de Registros:</strong> {{ $verificaciones->count() }} actas.<br>
        <strong>Fecha de Emisión:</strong> {{ $fecha_reporte }}
    </div>

    {{-- TABLA --}}
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Fecha Visita</th>
                <th style="width: 30%;">Club / Escuela</th>
                <th style="width: 25%;">Comunidad</th>
                <th style="width: 30%;">Visitador (Auditor)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($verificaciones as $acta)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($acta->fecha_visita)->format('d/m/Y') }}</td>
                    <td><strong>{{ $acta->escuelaClub->nombre_escuela ?? 'Club Eliminado' }}</strong></td>
                    <td>{{ $acta->comunidad->comunidad ?? 'N/A' }}</td>
                    <td>{{ $acta->visitador_nombre }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 20px;">No se encontraron registros de verificación en el sistema.</td>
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