<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Plan Físico - {{ $plan->nombre_plan }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333333;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0d9488;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #0d9488;
            font-size: 20px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 10px;
        }
        .section-title {
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 5px 10px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            border-left: 4px solid #0d9488;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        .text-center { text-align: center; }
        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            color: #fff;
        }
        .badge-activo { background-color: #16a34a; }
        .badge-completado { background-color: #0284c7; }
        .badge-inactivo { background-color: #64748b; }
        .badge-pendiente { background-color: #d97706; color: #fff; }
        .badge-completada { background-color: #16a34a; color: #fff; }

        .progress-bar-container {
            background-color: #e2e8f0;
            border-radius: 4px;
            height: 16px;
            width: 100%;
            position: relative;
        }
        .progress-bar-fill {
            border-radius: 4px;
            height: 16px;
            text-align: center;
            font-size: 9px;
            font-weight: bold;
            color: #fff;
            line-height: 16px;
        }

        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .stats-table td {
            border: 1px solid #e2e8f0;
            padding: 12px;
            text-align: center;
            width: 25%;
        }
        .stat-number {
            font-size: 22px;
            font-weight: bold;
            color: #0f172a;
        }
        .stat-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .pruebas-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .pruebas-table th, .pruebas-table td {
            border: 1px solid #94a3b8;
            padding: 8px 10px;
            text-align: left;
        }
        .pruebas-table th {
            background-color: #0f766e;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }
        .pruebas-table td { font-size: 11px; vertical-align: middle; }
        .pruebas-table tr:nth-child(even) { background-color: #f8fafc; }

        .footer {
            position: fixed;
            bottom: 0px;
            left: 0px;
            right: 0px;
            height: 30px;
            font-size: 9px;
            color: #94a3b8;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <x-pdf.header />

    {{-- DATOS DEL PLAN --}}
    <div class="section-title">Información del Plan Físico</div>
    <table>
        <tr>
            <th>Nombre del Plan:</th>
            <td>{{ $plan->nombre_plan }}</td>
            <th>Estado:</th>
            <td>
                @php
                    $badgeClass = match($plan->estado) {
                        'activo'     => 'badge-activo',
                        'completado' => 'badge-completado',
                        default      => 'badge-inactivo',
                    };
                @endphp
                <span class="badge {{ $badgeClass }}">{{ mb_strtoupper($plan->estado) }}</span>
            </td>
        </tr>
        <tr>
            <th>Fecha de Inicio:</th>
            <td>{{ $plan->fecha_inicio->format('d/m/Y') }}</td>
            <th>Fecha de Finalización:</th>
            <td>{{ $plan->fecha_fin->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <th>Duración:</th>
            <td colspan="3">{{ $plan->fecha_inicio->diffInDays($plan->fecha_fin) }} días</td>
        </tr>
    </table>

    {{-- DATOS DEL ATLETA --}}
    <div class="section-title">Datos del Atleta Asignado</div>
    <table>
        <tr>
            <th>Nombre Completo:</th>
            <td>{{ $plan->atleta?->persona?->nombre ?? 'N/A' }} {{ $plan->atleta?->persona?->apellido ?? '' }}</td>
            <th>Cédula:</th>
            <td>{{ $plan->atleta?->persona?->cedula ?? 'N/A' }}</td>
        </tr>
    </table>

    {{-- DATOS DEL ENTRENADOR --}}
    <div class="section-title">Entrenador Responsable</div>
    <table>
        <tr>
            <th>Nombre Completo:</th>
            <td colspan="3">{{ $plan->entrenador?->persona?->nombre ?? 'N/A' }} {{ $plan->entrenador?->persona?->apellido ?? '' }}</td>
        </tr>
    </table>

    {{-- PROGRESO Y ESTADÍSTICAS --}}
    <div class="section-title">Progreso y Estadísticas</div>
    <table class="stats-table">
        <tr>
            <td>
                <div class="stat-number">{{ $totalPruebas }}</div>
                <div class="stat-label">Total de Pruebas</div>
            </td>
            <td>
                <div class="stat-number" style="color: #16a34a;">{{ $pruebasCompletadas }}</div>
                <div class="stat-label">Completadas</div>
            </td>
            <td>
                <div class="stat-number" style="color: #d97706;">{{ $pruebasPendientes }}</div>
                <div class="stat-label">Pendientes</div>
            </td>
            <td>
                <div class="stat-number" style="color: #0284c7;">{{ $progreso }}%</div>
                <div class="stat-label">Avance General</div>
            </td>
        </tr>
    </table>

    {{-- BARRA DE PROGRESO --}}
    <div class="progress-bar-container">
        <div class="progress-bar-fill" style="width: {{ max($progreso, 5) }}%; background-color: {{ $progreso == 100 ? '#16a34a' : '#0284c7' }};">
            {{ $progreso }}%
        </div>
    </div>
    <div style="margin-bottom: 20px;"></div>

    {{-- DETALLE DE PRUEBAS --}}
    <div class="section-title">Detalle de Pruebas Físicas</div>
    @if($plan->pruebas->count() > 0)
        <table class="pruebas-table">
            <thead>
                <tr>
                    <th style="width: 5%; text-align: center;">N°</th>
                    <th style="width: 30%;">Prueba</th>
                    <th style="width: 20%;">Unidad de Medida</th>
                    <th style="width: 20%;">Marca Registrada</th>
                    <th style="width: 15%;">Fecha de Registro</th>
                    <th style="width: 10%; text-align: center;">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plan->pruebas as $index => $prueba)
                    @php
                        $resultado = $prueba->resultados->first();
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $prueba->nombre_prueba }}</td>
                        <td>{{ $prueba->unidad_medida ?? 'N/A' }}</td>
                        <td>
                            @if($resultado)
                                <strong>{{ $resultado->resultado }} {{ $prueba->unidad_medida }}</strong>
                            @else
                                <span style="color: #94a3b8; font-style: italic;">Sin registrar</span>
                            @endif
                        </td>
                        <td>
                            @if($resultado && $resultado->fecha_registro)
                                {{ $resultado->fecha_registro->format('d/m/Y') }}
                            @else
                                <span style="color: #94a3b8;">—</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if($resultado)
                                <span class="badge badge-completada">✓</span>
                            @else
                                <span class="badge badge-pendiente">PEND.</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: #64748b; font-style: italic; font-size: 11px;">No hay pruebas físicas configuradas para este plan.</p>
    @endif

    {{-- DESCRIPCIÓN Y OBJETIVOS --}}
    @if($plan->descripcion || $plan->objetivos || $plan->observaciones)
        <div class="section-title">Descripción y Objetivos</div>
        <table>
            @if($plan->descripcion)
                <tr>
                    <th style="width: 20%;">Descripción:</th>
                    <td>{{ $plan->descripcion }}</td>
                </tr>
            @endif
            @if($plan->objetivos)
                <tr>
                    <th>Objetivos:</th>
                    <td>{{ $plan->objetivos }}</td>
                </tr>
            @endif
            @if($plan->observaciones)
                <tr>
                    <th>Observaciones:</th>
                    <td>{{ $plan->observaciones }}</td>
                </tr>
            @endif
        </table>
    @endif

    <div class="footer">
        Documento generado automáticamente por el Sistema SIRD - IMDEBRUZ. Este documento es de uso estrictamente deportivo e institucional.
        <br>Impreso el {{ $fecha_impresion }}
    </div>

</body>
</html>
