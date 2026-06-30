<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agenda Anual {{ $agenda->anio }} - IMDEBRUZ</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #000;
            margin: 0;
            padding: 0;
        }

        /* Encabezado Institucional */
        .header-table { width: 100%; margin-bottom: 20px; text-align: center; }
        .header-table td { vertical-align: middle; }
        .logo-cell { width: 20%; }
        .logo { max-width: 80px; max-height: 80px; }
        .title-cell { width: 60%; font-weight: bold; line-height: 1.2; }
        .title-cell h3, .title-cell h4, .title-cell h5 { margin: 3px 0; }
        
        .section-title {
            background-color: #e5e7eb;
            padding: 5px 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 15px;
            margin-bottom: 5px;
            border: 1px solid #000;
            font-size: 11px;
        }

        /* Tabla de Cronograma */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
            font-size: 10px;
        }
        .data-table th {
            background-color: #f9fafb;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }
        .text-center { text-align: center !important; }
        
        /* Colores para jerarquía de eventos */
        .padre-row { background-color: #f0f9ff; font-weight: bold; } /* Azul clarito para eventos principales */
        .fase-row { background-color: #ffffff; } /* Blanco para subfases */

        .footer {
            position: fixed;
            bottom: -20px;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            font-weight: bold;
            border-top: 1px solid #000;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <x-pdf.header />

    <div style="text-align: center; margin-bottom: 20px;">
        <h3 style="margin-bottom: 5px; font-size: 18px; text-transform: uppercase;">PLANIFICACIÓN DEPORTIVA GENERAL</h3>
        <h4 style="margin-top: 0; color: #333;">AÑO {{ $agenda->anio }} - ESTATUS: {{ mb_strtoupper($agenda->estatus) }}</h4>
    </div>

    <div class="section-title">Cronograma Anual de Actividades (Total: {{ $actividades->count() }})</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 15%;">Periodo</th>
                <th style="width: 35%;">Actividad / Fase</th>
                <th style="width: 20%;">Clasificación</th>
                <th style="width: 20%;">Disciplinas</th>
                <th style="width: 10%;">Asistencia</th>
            </tr>
        </thead>
        <tbody>
            @forelse($actividades as $act)
                <tr class="{{ $act->padre ? 'fase-row' : 'padre-row' }}">
                    <td class="text-center">
                        @if($act->fecha_inicio)
                            {{ $act->fecha_inicio->format('d/m/Y') }}
                            @if($act->fecha_fin && $act->fecha_fin->ne($act->fecha_inicio))
                                <br>al<br>{{ $act->fecha_fin->format('d/m/Y') }}
                            @endif
                        @else
                            POR DEFINIR
                        @endif
                    </td>
                    <td>
                        @if($act->padre)
                            <span style="color: #64748b; font-size: 9px; font-weight: normal;">&#10551; FASE DE: {{ mb_strtoupper($act->padre->titulo) }}</span><br>
                        @endif
                        {{ mb_strtoupper($act->titulo) }}
                    </td>
                    <td class="text-center">{{ $act->nomenclatura ? mb_strtoupper($act->nomenclatura->descripcion) : 'SIN CLASIFICAR' }}</td>
                    <td class="text-center">
                        @if($act->disciplinas->count() > 0)
                            {{ mb_strtoupper($act->disciplinas->pluck('nombre_disciplina')->join(', ')) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">{{ $act->requiere_asistencia ? 'SÍ' : 'NO' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 20px;">No hay actividades registradas en esta agenda.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Avenida 10 entre calle 19 y 20, Estadio de Béisbol Héctor Agustín Vargas, Chivacoa<br>
        Municipio Bruzual en el Estado Yaracuy. E-mail: imdebruzdeportes@gmail.com
    </div>

</body>
</html>