<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha de Planificación - {{ $actividad->titulo }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
            padding: 0;
        }

        /* Encabezado Institucional */
        .header-table {
            width: 100%;
            margin-bottom: 20px;
            text-align: center;
        }
        .header-table td { vertical-align: middle; }
        .logo-cell { width: 20%; }
        .logo { max-width: 80px; max-height: 80px; }
        .title-cell { width: 60%; font-weight: bold; line-height: 1.2; }
        .title-cell h3, .title-cell h4, .title-cell h5 { margin: 3px 0; }
        .text-xl { font-size: 16px; }
        .text-lg { font-size: 14px; }
        .text-md { font-size: 12px; }

        /* Títulos de Sección */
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

        /* Tablas de Información */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .info-table th, .info-table td {
            border: 1px solid #000;
            padding: 6px 10px;
            text-align: left;
            font-size: 11px;
        }
        .info-table th {
            background-color: #f9fafb;
            width: 35%;
            text-transform: uppercase;
        }

        /* Pie de página */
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
        <h3 style="margin-bottom: 5px; font-size: 18px; text-transform: uppercase;">FICHA TÉCNICA DE PLANIFICACIÓN</h3>
        <h4 style="margin-top: 0; color: #333;">AGENDA ANUAL {{ $actividad->agendaAnual->anio ?? '' }}</h4>
    </div>

    <!-- DATOS PRINCIPALES -->
    <div class="section-title">1. Datos Generales de la Actividad</div>
    <table class="info-table">
        <tr>
            <th>Nombre del Evento / Actividad</th>
            <td><strong>{{ mb_strtoupper($actividad->titulo) }}</strong></td>
        </tr>
        <tr>
            <th>Clasificación Deportiva</th>
            <td>{{ $actividad->nomenclatura ? mb_strtoupper($actividad->nomenclatura->descripcion) : 'SIN CLASIFICACIÓN' }}</td>
        </tr>
        <tr>
            <th>Fecha de Inicio Programada</th>
            <td>{{ $actividad->fecha_inicio ? $actividad->fecha_inicio->format('d/m/Y') : 'POR DEFINIR' }}</td>
        </tr>
        <tr>
            <th>Fecha de Culminación</th>
            <td>{{ $actividad->fecha_fin ? $actividad->fecha_fin->format('d/m/Y') : 'POR DEFINIR' }}</td>
        </tr>
        <tr>
            <th>Disciplinas Involucradas</th>
            <td>
                @if($actividad->disciplinas->count() > 0)
                    {{ mb_strtoupper($actividad->disciplinas->pluck('nombre_disciplina')->join(' - ')) }}
                @else
                    NINGUNA
                @endif
            </td>
        </tr>
    </table>

    <!-- FASES / SUBACTIVIDADES -->
    @if($actividad->subActividades->isNotEmpty())
        <div class="section-title">2. Desglose de Fases / Subactividades</div>
        <table class="info-table" style="text-align: center;">
            <thead>
                <tr>
                    <th style="background-color: #f9fafb; text-align: center;">Título de la Fase</th>
                    <th style="background-color: #f9fafb; text-align: center; width: 40%;">Periodo de Ejecución</th>
                </tr>
            </thead>
            <tbody>
                @foreach($actividad->subActividades as $sub)
                <tr>
                    <td>{{ mb_strtoupper($sub->titulo) }}</td>
                    <td style="text-align: center;">
                        Del {{ $sub->fecha_inicio ? $sub->fecha_inicio->format('d/m/Y') : '--' }}
                        al {{ $sub->fecha_fin ? $sub->fecha_fin->format('d/m/Y') : '--' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- AUDITORÍA DE ASISTENCIA -->
    <div class="section-title">3. Control de Asistencia y Alcance Social</div>
    <table class="info-table">
        <tr>
            <th>¿Requiere pase de lista?</th>
            <td>{{ $actividad->requiere_asistencia ? 'SÍ (OBLIGATORIO)' : 'NO' }}</td>
        </tr>
        @if($actividad->requiere_asistencia && $actividad->agendaAnual && $actividad->agendaAnual->estatus === 'Publicada')
            <tr>
                <th>Asistencia Global (Atletas)</th>
                <td><strong>{{ $porcentajeGlobal }}%</strong></td>
            </tr>
            <tr>
                <th>Atletas Oficiales Presentes</th>
                <td>{{ $totalAtletasPresentes }}</td>
            </tr>
            <tr>
                <th>Comunidad / Externos Atendidos</th>
                <td>{{ $totalExternos }}</td>
            </tr>
            <tr>
                <th>Alcance Total del Evento</th>
                <td><strong>{{ $totalAtletasPresentes + $totalExternos }} PARTICIPANTES IMPACTADOS</strong></td>
            </tr>
        @endif
    </table>

    <!-- DESCRIPCIÓN Y OBSERVACIONES -->
    <div class="section-title">4. Notas, Descripción y Observaciones Técnicas</div>
    <div style="border: 1px solid #000; padding: 10px; font-size: 11px; text-align: justify; min-height: 80px;">
        @if($actividad->descripcion)
            <!-- Mantenemos etiquetas HTML seguras que DomPDF sí soporta -->
            {!! strip_tags($actividad->descripcion, '<p><b><i><strong><em><ul><li><ol><br>') !!}
        @else
            NO SE REGISTRARON OBSERVACIONES ADICIONALES PARA ESTA PLANIFICACIÓN.
        @endif
    </div>

    <!-- PIE DE PÁGINA -->
    <div class="footer">
        Avenida 10 entre calle 19 y 20, Estadio de Béisbol Héctor Agustín Vargas, Chivacoa<br>
        Municipio Bruzual en el Estado Yaracuy. E-mail: imdebruzdeportes@gmail.com
    </div>

</body>
</html>