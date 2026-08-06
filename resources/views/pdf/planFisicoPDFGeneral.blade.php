<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Directorio de Planes Físicos</title>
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

        /* BADGES */
        .badge-activo {
            background-color: #dcfce7;
            color: #166534;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-completado {
            background-color: #e0f2fe;
            color: #075985;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-inactivo {
            background-color: #f1f5f9;
            color: #475569;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }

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
        Padrón General de Planes Físicos
    </div>

    {{-- DATOS ESTADÍSTICOS BÁSICOS --}}
    <div style="margin-bottom: 10px;">
        <strong>Total de Registros en el reporte:</strong> {{ $planes->count() }} planes físicos.<br>
        <strong>Fecha de Emisión:</strong> {{ $fecha_reporte }}
    </div>

    {{-- RESUMEN POR ESTADO --}}
    <div style="margin-bottom: 15px; font-size: 11px;">
        <strong>Resumen:</strong>
        Activos: <span class="badge-activo">{{ $planes->where('estado', 'activo')->count() }}</span> |
        Completados: <span class="badge-completado">{{ $planes->where('estado', 'completado')->count() }}</span> |
        Inactivos: <span class="badge-inactivo">{{ $planes->whereNotIn('estado', ['activo', 'completado'])->count() }}</span>
    </div>

    {{-- TABLA --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">N°</th>
                <th style="width: 22%;">Nombre del Plan</th>
                <th style="width: 20%;">Atleta</th>
                <th style="width: 18%;">Entrenador</th>
                <th style="width: 20%;">Vigencia</th>
                <th style="width: 8%; text-align: center;">Pruebas</th>
                <th style="width: 7%; text-align: center;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($planes as $index => $plan)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ mb_strtoupper($plan->nombre_plan) }}</td>
                    <td>
                        @if($plan->atleta && $plan->atleta->persona)
                            {{ mb_strtoupper($plan->atleta->persona->nombre) }} {{ mb_strtoupper($plan->atleta->persona->apellido) }}
                            @if($plan->atleta->persona->cedula)
                                <br><span style="font-size: 9px; color: #64748b;">CI: {{ $plan->atleta->persona->cedula }}</span>
                            @endif
                        @else
                            <span style="color: #94a3b8; font-style: italic;">No asignado</span>
                        @endif
                    </td>
                    <td>
                        @if($plan->entrenador && $plan->entrenador->persona)
                            {{ mb_strtoupper($plan->entrenador->persona->nombre) }} {{ mb_strtoupper($plan->entrenador->persona->apellido) }}
                        @else
                            <span style="color: #94a3b8; font-style: italic;">No asignado</span>
                        @endif
                    </td>
                    <td>
                        {{ $plan->fecha_inicio->format('d/m/Y') }} → {{ $plan->fecha_fin->format('d/m/Y') }}
                        <br><span style="font-size: 9px; color: #64748b;">{{ $plan->fecha_inicio->diffInDays($plan->fecha_fin) }} días</span>
                    </td>
                    <td style="text-align: center;">{{ $plan->pruebas_count ?? $plan->pruebas->count() }}</td>
                    <td style="text-align: center;">
                        @php
                            $badgeClass = match($plan->estado) {
                                'activo'     => 'badge-activo',
                                'completado' => 'badge-completado',
                                default      => 'badge-inactivo',
                            };
                        @endphp
                        <span class="{{ $badgeClass }}">{{ mb_strtoupper($plan->estado) }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">No se encontraron planes físicos con los filtros actuales.</td>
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
