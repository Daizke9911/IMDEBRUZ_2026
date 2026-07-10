<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Nutricional</title>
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
            padding: 3px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            color: #fff;
            background-color: #0d9488;
        }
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

    <div class="section-title">Datos del Atleta</div>
    <table>
        <tr>
            <th>Nombre Completo:</th>
            <td>{{ $atleta->persona->nombre ?? 'N/A' }} {{ $atleta->persona->apellido ?? '' }}</td>
            <th>Cédula:</th>
            <td>{{ $atleta->persona->cedula ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Disciplina:</th>
            <td>{{ $atleta->disciplina ?? 'Deporte General' }}</td>
            <th>Categoría:</th>
            <td>{{ $atleta->categoria ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="section-title">Perfil Antropométrico Actual</div>
    @if($evaluacion)
        <table>
            <tr>
                <th>Fecha de Evaluación:</th>
                <td>{{ \Carbon\Carbon::parse($evaluacion->fecha_evaluacion)->format('d/m/Y') }}</td>
                <th>Estatura:</th>
                <td>{{ $evaluacion->estatura_cm }} cm</td>
            </tr>
            <tr>
                <th>Peso Actual:</th>
                <td>{{ $evaluacion->peso_kg }} kg</td>
                <th>Porcentaje de Grasa:</th>
                <td>
                    @if($evaluacion->porcentaje_grasa)
                        {{ $evaluacion->porcentaje_grasa }}% (Método Yuhasz)
                    @else
                        No calculado
                    @endif
                </td>
            </tr>
        </table>
    @else
        <p style="color: #64748b; font-style: italic; font-size: 11px;">No hay registros de evaluaciones físicas para este atleta.</p>
    @endif

    <div class="section-title">Plan Nutricional Asignado</div>
    @if($plan)
        <table>
            <tr>
                <th>Objetivo / Tipo:</th>
                <td colspan="3"><span class="badge">{{ strtoupper($plan->tipo_dieta) }}</span> - {{ $plan->titulo_plan }}</td>
            </tr>
            <tr>
                <th>Vigencia:</th>
                <td colspan="3">Del {{ \Carbon\Carbon::parse($plan->fecha_inicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($plan->fecha_fin)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th colspan="4" style="background-color: #e2e8f0; text-align: center;">Requerimiento Energético y Macronutrientes Diarios</th>
            </tr>
            <tr>
                <td class="text-center" style="font-size: 14px; font-weight: bold;">{{ number_format($plan->calorias_objetivo, 0, ',', '.') }} Kcal</td>
                <td class="text-center"><span style="color: #ef4444; font-weight: bold;">Proteínas:</span><br>{{ $plan->proteinas_g }}g</td>
                <td class="text-center"><span style="color: #f59e0b; font-weight: bold;">Carbohidratos:</span><br>{{ $plan->carbohidratos_g }}g</td>
                <td class="text-center"><span style="color: #3b82f6; font-weight: bold;">Grasas:</span><br>{{ $plan->grasas_g }}g</td>
            </tr>
        </table>
    @else
        <p style="color: #64748b; font-style: italic; font-size: 11px;">El atleta no cuenta con un plan nutricional activo en este momento.</p>
    @endif

    <div class="section-title">Análisis de Adherencia (Últimos 7 días)</div>
    @if(count($adherencia) > 0)
        <table>
            <tr>
                @foreach($adherencia as $dia)
                    <th class="text-center">{{ $dia['dia'] }}<br><span style="font-size: 9px; color: #94a3b8;">{{ $dia['fecha'] }}</span></th>
                @endforeach
            </tr>
            <tr>
                @foreach($adherencia as $dia)
                    <td class="text-center" style="font-weight: bold;">
                        @if($dia['estado'] == 'sin_plan')
                            -
                        @elseif($dia['estado'] == 'en_progreso')
                            En curso
                        @else
                            {{ $dia['porcentaje'] }}%
                        @endif
                    </td>
                @endforeach
            </tr>
        </table>
    @else
        <p style="color: #64748b; font-style: italic; font-size: 11px;">No hay suficientes datos de consumo para generar el análisis.</p>
    @endif

    <div class="footer">
        Documento generado automáticamente por el Sistema SIRD - IMDEBRUZ. Este documento es de uso estrictamente deportivo e institucional.
    </div>

</body>
</html>