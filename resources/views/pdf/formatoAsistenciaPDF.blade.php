<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Planilla IMDEBRUZ - {{ $actividad->titulo }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
            padding: 0;
        }

        /* Información del Evento */
        .info-evento {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        /* Tabla Principal de Registros */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
        .data-table th {
            background-color: #e5e7eb;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }
        .text-left { text-align: left !important; }
        
        /* Fila sombreada sutil para legibilidad */
        .data-table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        /* Pie de página (Dirección de la imagen) */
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

    {{-- MEMBRETE INSTITUCIONAL REUTILIZABLE --}}
    <x-pdf.header />

    <div class="info-evento">
        <h3 style="margin-bottom: 5px; font-size: 18px;">PLANILLA DE CONTROL Y REGISTRO</h3>
        <h4 style="margin-top: 0; color: #333;">{{ $actividad->titulo }}</h4>
        <div style="font-size: 12px; margin-top: 10px; border: 1px solid #000; padding: 5px; display: inline-block;">
            @if($filtro_tipo === 'disciplina')
                DISCIPLINA: {{ mb_strtoupper($disciplina_nombre) }}
            @elseif($filtro_tipo === 'entrenador')
                ENTRENADOR: {{ mb_strtoupper($entrenador_nombre) }} | DISCIPLINA: {{ mb_strtoupper($disciplina_nombre) }}
            @else
                REPORTE GENERAL DE LA ACTIVIDAD
            @endif
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">N°</th>
                <th style="width: 25%;" class="text-left">Nombre y Apellido</th>
                <th style="width: 15%;">C.I.</th>
                <th style="width: 25%;">Gimnasio o Comunidad</th>
                <th style="width: 10%;">Edad</th>
                <th style="width: 20%;">{{ mb_strtoupper($nombre_columna) }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registros as $index => $registro)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">{{ mb_strtoupper($registro['nombre_completo']) }}</td>
                    <td>{{ $registro['cedula'] }}</td>
                    <td>{{ mb_strtoupper($registro['comunidad']) }}</td>
                    <td>{{ $registro['edad'] }}</td>
                    
                    <td>
                        @if(in_array(strtolower(trim($nombre_columna)), ['asistencia', 'estatus', 'estado']))
                            <strong>{{ mb_strtoupper($registro['estatus_asistencia']) }}</strong>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 20px;">No se encontraron registros para este filtro.</td>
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