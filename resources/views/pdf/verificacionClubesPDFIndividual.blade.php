<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Verificación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #000;
            margin: 20px;
        }
        
        /* CABECERA CON LOGOS */
        .header-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .header-table td {
            vertical-align: middle;
            text-align: center;
        }
        .header-text h3, .header-text h4, .header-text p {
            margin: 5px 0;
            font-weight: bold;
        }
        .header-text h3 { font-size: 16px; text-transform: uppercase; }
        .header-text h4 { font-size: 14px; }
        .header-text p { font-size: 14px; }

        /* TABLA DE TÍTULO */
        .title-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .title-table td {
            border: 2px solid #000;
            padding: 10px;
            font-weight: bold;
            font-size: 16px;
        }
        .col-acta { width: 20%; text-align: center; }
        .col-titulo { width: 80%; text-align: center; letter-spacing: 1px; }

        /* CUERPO DEL ACTA */
        .content {
            line-height: 2;
            text-align: justify;
        }
        .linea {
            display: inline-block;
            border-bottom: 1px solid #000;
            font-weight: bold;
            text-align: center;
            padding: 0 5px;
        }

        /* OBSERVACIONES */
        .observaciones-container {
            margin-top: 30px;
            margin-bottom: 40px;
        }
        .observaciones-box {
            width: 100%;
            min-height: 100px;
            border-bottom: 1px solid #000;
            line-height: 1.8;
            margin-top: 10px;
            font-style: italic;
        }
        .linea-vacia {
            border-bottom: 1px solid #000;
            height: 25px;
            width: 100%;
        }

        /* FIRMAS */
        .firmas-table {
            width: 100%;
            margin-top: 60px;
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
            font-size: 12px;
        }
    </style>
</head>
<body>

    {{-- CABECERA INSTITUCIONAL --}}
    <table class="header-table">
        <tr>
            <td width="20%">
                {{-- Puedes sustituir este texto por un <img src="{{ public_path('ruta/logo1.png') }}"> --}}
                <div style="font-weight: bold; font-size: 12px;">BRUZUAL<br>ALCALDIA BOLIVARIANA</div>
            </td>
            <td width="60%" class="header-text">
                <h3>ALCALDIA BOLIVARIANA DEL MUNICIPIO BRUZUAL</h3>
                <h4>INSTITUTO MUNICIPAL DE DEPORTE</h4>
                <p>CHIVACOA EDO- YARACUY</p>
            </td>
            <td width="20%">
                {{-- Puedes sustituir este texto por un <img src="{{ public_path('ruta/logo2.png') }}"> --}}
                <div style="font-weight: bold; font-size: 16px;">IMDEBRUZ</div>
            </td>
        </tr>
    </table>

    {{-- TÍTULO --}}
    <table class="title-table">
        <tr>
            <td class="col-acta">ACTA</td>
            <td class="col-titulo">VERIFICACION DE CLUBES</td>
        </tr>
    </table>

    {{-- CUERPO DEL ACTA --}}
    <div class="content">
        <p style="margin-bottom: 20px;">
            <strong>Nombre del Club:</strong> <span class="linea" style="width: 75%;">{{ strtoupper($acta->escuelaClub->nombre_escuela ?? '_________________________________________') }}</span>
        </p>

        <p>
            A los <span class="linea" style="width: 50px;">{{ $dia }}</span> días del mes de <span class="linea" style="width: 120px;">{{ strtoupper($mes) }}</span> del año <span class="linea" style="width: 60px;">{{ $anio }}</span> se realizó la visita al club <span class="linea" style="width: 250px;">{{ strtoupper($acta->escuelaClub->nombre_escuela ?? '_________________________') }}</span> que hace vida en la comunidad de: <span class="linea" style="width: 200px;">{{ strtoupper($acta->comunidad) }}</span> con dirección: <span class="linea" style="width: 100%;">{{ strtoupper($acta->escuelaClub->direccion ?? '____________________________________________________________________') }}</span> esto con motivo de verificar, corroborar su existencia y desarrollo de la practica deportiva en la disciplina deportiva de: <span class="linea" style="width: 300px;">{{ strtoupper($acta->escuelaClub->disciplina->nombre_disciplina ?? '_________________________') }}</span>.
        </p>
    </div>

    {{-- OBSERVACIONES --}}
    <div class="observaciones-container">
        <strong>OBSERVACIONES:</strong>
        <div class="observaciones-box">
            {{ $acta->observaciones ?? '' }}
        </div>
        @if(empty($acta->observaciones) || strlen($acta->observaciones) < 100)
            <div class="linea-vacia"></div>
            <div class="linea-vacia"></div>
            <div class="linea-vacia"></div>
        @endif
    </div>

    <div style="margin-top: 30px;">
        <strong>VISITA REALIZADA POR:</strong> <span class="linea" style="width: 300px;">{{ strtoupper($acta->visitador_nombre) }}</span>
    </div>

    {{-- FIRMAS INFERIORES --}}
    <table class="firmas-table">
        <tr>
            <td>
                <div class="linea-firma"></div>
                <div class="firma-texto">Lcdo. Carlos Aguilar</div>
                <div class="firma-texto">PRESIDENTE IMDEBRUZ</div>
            </td>
            <td>
                <div class="linea-firma"></div>
                <div class="firma-texto">REPRESENTANTE DEL CLUB</div>
                @if($acta->representante_club_nombre)
                    <div class="firma-texto" style="margin-top: 5px;">{{ strtoupper($acta->representante_club_nombre) }}</div>
                @endif
            </td>
        </tr>
    </table>

</body>
</html>