<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha Técnica Deportiva - {{ $entrenador->nombre }} {{ $entrenador->apellido }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            margin: -10px 20px;
        }

        /* TÍTULO PRINCIPAL */
        .titulo-ficha {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            background-color: #e2e8f0;
            padding: 8px;
            border: 2px solid #000;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        /* TABLAS DE CONTENIDO */
        .tabla-seccion {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .tabla-seccion th, .tabla-seccion td {
            border: 1px solid #000;
            padding: 6px 10px;
        }
        .tabla-seccion th {
            background-color: #f1f5f9;
            font-size: 11px;
            text-transform: uppercase;
            text-align: left;
            width: 30%;
        }
        .tabla-seccion td {
            font-size: 12px;
            width: 70%;
        }

        /* CABECERA CON FOTO */
        .tabla-perfil {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .tabla-perfil td {
            vertical-align: top;
        }
        .celda-foto {
            width: 25%;
            text-align: center;
            border: 1px solid #000;
            padding: 10px;
        }
        .foto-placeholder {
            width: 120px;
            height: 140px;
            border: 1px dashed #64748b;
            display: inline-block;
            line-height: 140px;
            color: #64748b;
            font-size: 10px;
        }
        .foto-img {
            width: 120px;
            height: 140px;
            object-fit: cover;
            border: 1px solid #000;
        }
        .celda-datos-rapidos {
            width: 75%;
            padding-left: 15px;
        }

        /* TÍTULOS DE SECCIÓN */
        .seccion-titulo {
            background-color: #0f766e;
            color: #fff;
            font-weight: bold;
            padding: 5px 10px;
            font-size: 12px;
            margin-bottom: 10px;
            text-transform: uppercase;
            border: 1px solid #000;
        }

        /* FIRMAS */
        .firmas-table {
            width: 100%;
            margin-top: 40px;
        }
        .firmas-table td {
            text-align: center;
            vertical-align: bottom;
            width: 50%;
        }
        .linea-firma {
            border-bottom: 1px solid #000;
            width: 80%;
            margin: 0 auto 5px auto;
        }
        .firma-texto {
            font-weight: bold;
            font-size: 11px;
        }
    </style>
</head>
<body>

    {{-- MEMBRETE INSTITUCIONAL REUTILIZABLE --}}
    <x-pdf.header />

    <div class="titulo-ficha">
        Ficha Técnica Deportiva - Entrenador
    </div>

    {{-- ZONA DE PERFIL (FOTO Y RESUMEN) --}}
    <table class="tabla-perfil">
        <tr>
            <td class="celda-foto">
                @if($entrenador->foto_perfil)
                    <img src="{{ public_path('storage/' . $entrenador->foto_perfil) }}" class="foto-img" alt="Foto">
                @else
                    <div class="foto-placeholder">FOTO TAMAÑO CARNET</div>
                @endif
            </td>
            <td class="celda-datos-rapidos">
                <table class="tabla-seccion" style="margin-bottom: 0;">
                    <tr>
                        <th>Nombres y Apellidos</th>
                        <td><strong>{{ mb_strtoupper($entrenador->nombre) }} {{ mb_strtoupper($entrenador->apellido) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Cédula de Identidad</th>
                        <td>{{ strtoupper($entrenador->nacionalidad->nombre_nacionalidad) }}-{{ $entrenador->cedula }}</td>
                    </tr>
                    <tr>
                        <th>Disciplina Asignada</th>
                        <td><strong>{{ mb_strtoupper($entrenador->entrenador->disciplina->nombre_disciplina ?? 'NO ASIGNADA') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Fecha de Nacimiento</th>
                        <td>{{ $entrenador->fecha_nacimiento ? \Carbon\Carbon::parse($entrenador->fecha_nacimiento)->format('d/m/Y') . ' (' . \Carbon\Carbon::parse($entrenador->fecha_nacimiento)->age . ' AÑOS)' : 'NO REGISTRADA' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- DATOS PERSONALES DE CONTACTO --}}
    <div class="seccion-titulo">1. Datos Personales y de Contacto</div>
    <table class="tabla-seccion">
        <tr>
            <th>Género</th>
            <td>{{ mb_strtoupper($entrenador->genero->descripcion ?? 'NO REGISTRADO') }}</td>
        </tr>
        <tr>
            <th>Teléfono Móvil</th>
            <td>{{ $telefono }}</td>
        </tr>
        <tr>
            <th>Correo Electrónico</th>
            <td>{{ mb_strtoupper($entrenador->correo ?? 'NO REGISTRADO') }}</td>
        </tr>
        <tr>
            <th>Comunidad / Sector</th>
            <td>{{ mb_strtoupper($entrenador->comunidad->comunidad ?? 'NO REGISTRADO') }} (Parroquia: {{ mb_strtoupper($entrenador->comunidad->parroquia->parroquia ?? 'N/A') }})</td>
        </tr>
        <tr>
            <th>Dirección de Domicilio</th>
            <td>{{ mb_strtoupper($entrenador->direccion ?? 'NO REGISTRADA') }}</td>
        </tr>
    </table>

    {{-- DATOS TÉCNICOS / DEPORTIVOS --}}
    <div class="seccion-titulo">2. Información Técnico-Deportiva e Institucional</div>
    <table class="tabla-seccion">
        <tr>
            <th>Años de Experiencia</th>
            <td>{{ $entrenador->entrenador->experiencia_anios !== null ? $entrenador->entrenador->experiencia_anios . ' AÑOS' : 'NO REGISTRADO' }}</td>
        </tr>
        <tr>
            <th>Fecha de Ingreso</th>
            <td>{{ $entrenador->entrenador->fecha_ingreso ? \Carbon\Carbon::parse($entrenador->entrenador->fecha_ingreso)->format('d/m/Y') : 'NO REGISTRADA' }}</td>
        </tr>
        <tr>
            <th>Certificaciones / Estudios</th>
            <td style="white-space: pre-wrap; padding: 10px;">{{ mb_strtoupper($entrenador->entrenador->certificaciones ?: 'NO HAY CERTIFICACIONES O ESTUDIOS REGISTRADOS EN ESTE PERFIL.') }}</td>
        </tr>
    </table>

    {{-- FIRMAS --}}
    <table class="firmas-table">
        <tr>
            <td>
                <div class="linea-firma"></div>
                <div class="firma-texto">{{ mb_strtoupper($entrenador->nombre) }} {{ mb_strtoupper($entrenador->apellido) }}</div>
                <div class="firma-texto">FIRMA DEL ENTRENADOR</div>
                <div style="font-size: 10px; margin-top: 3px;">C.I: {{ $entrenador->cedula }}</div>
            </td>
            <td>
                <div class="linea-firma"></div>
                <div class="firma-texto">SELLO Y FIRMA</div>
                <div class="firma-texto">DIRECCIÓN DE DEPORTE - IMDEBRUZ</div>
            </td>
        </tr>
    </table>

    <div style="position: fixed; bottom: -10px; right: 0; font-size: 9px; color: #666;">
        Ficha generada el {{ $fecha_reporte }} por el Sistema IMDEBRUZ
    </div>

</body>
</html>