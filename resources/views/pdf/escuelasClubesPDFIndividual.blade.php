<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Expediente Institucional - {{ $escuela->nombre_escuela }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #000; margin: -20px 20px; }
        
        .titulo-ficha { text-align: center; font-size: 14px; font-weight: bold; background-color: #e2e8f0; padding: 6px; border: 2px solid #000; margin-bottom: 15px; text-transform: uppercase; }
        
        .tabla-seccion { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .tabla-seccion th, .tabla-seccion td { border: 1px solid #000; padding: 4px 8px; }
        .tabla-seccion th { background-color: #f1f5f9; font-size: 10px; text-transform: uppercase; text-align: left; width: 30%; }
        .tabla-seccion td { font-size: 11px; width: 70%; }
        
        .tabla-perfil { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .tabla-perfil td { vertical-align: top; }
        .celda-foto { width: 22%; text-align: center; border: 1px solid #000; padding: 5px; }
        .foto-placeholder { width: 100px; height: 120px; border: 1px dashed #64748b; display: inline-block; line-height: 120px; color: #64748b; font-size: 9px; }
        .foto-img { width: 100px; height: 120px; object-fit: contain; border: 1px solid #000; }
        .celda-datos-rapidos { width: 78%; padding-left: 10px; }
        
        .seccion-titulo { background-color: #0f766e; color: #fff; font-weight: bold; padding: 4px 8px; font-size: 11px; margin-bottom: 5px; text-transform: uppercase; border: 1px solid #000; }
        .sub-seccion { background-color: #e2e8f0; text-align: center !important; font-weight: bold; letter-spacing: 1px;}

        .firmas-table { width: 100%; margin-top: 30px; }
        .firmas-table td { text-align: center; vertical-align: bottom; width: 50%; }
        .linea-firma { border-bottom: 1px solid #000; width: 80%; margin: 0 auto 5px auto; }
        .firma-texto { font-weight: bold; font-size: 10px; }
    </style>
</head>
<body>

    <x-pdf.header />

    <div class="titulo-ficha">Expediente Institucional / Registro de Escuelas y Clubes</div>

    {{-- ZONA DE PERFIL (FOTO Y RESUMEN) --}}
    <table class="tabla-perfil">
        <tr>
            <td class="celda-foto">
                @if($escuela->logo_url)
                    <img src="{{ public_path('storage/' . $escuela->logo_url) }}" class="foto-img" alt="Logo Institución">
                @else
                    <div class="foto-placeholder">LOGOTIPO INSTITUCIONAL</div>
                @endif
            </td>
            <td class="celda-datos-rapidos">
                <table class="tabla-seccion" style="margin-bottom: 0;">
                    <tr>
                        <th>Nombre / Razón Social</th>
                        <td><strong>{{ mb_strtoupper($escuela->nombre_escuela) }}</strong></td>
                    </tr>
                    <tr>
                        <th>ID Legal / RIF / Cód DEA</th>
                        <td>{{ $escuela->identificador_legal ?: 'NO REGISTRADO' }}</td>
                    </tr>
                    <tr>
                        <th>Clasificación General</th>
                        <td>{{ mb_strtoupper($escuela->tipoOrganizacion->nombre ?? 'N/A') }}</td>
                    </tr>
                    <tr>
                        <th>Estatus Legal</th>
                        <td style="{{ $escuela->club_legal == '1' ? 'color: #166534; font-weight: bold;' : 'color: #991b1b; font-weight: bold;' }}">
                            {{ $escuela->club_legal == '1' ? 'CONSTITUIDO Y CON PERSONALIDAD JURÍDICA' : 'SIN PERSONALIDAD JURÍDICA / INFORMAL' }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    @if($escuela->descripcion)
        <div style="font-size: 10px; color: #475569; font-style: italic; margin-bottom: 15px; border: 1px solid #e2e8f0; padding: 5px;">
            "{{ mb_strtoupper($escuela->descripcion) }}"
        </div>
    @endif

    {{-- 1. INFORMACIÓN ADMINISTRATIVA Y CONTACTO --}}
    <div class="seccion-titulo">1. Información Administrativa y de Contacto</div>
    <table class="tabla-seccion">
        <tr>
            <th>Sector / Naturaleza</th>
            <td>{{ mb_strtoupper($escuela->naturalezaJuridica->nombre ?? 'N/A') }}</td>
        </tr>
        <tr>
            <th>Fecha de Fundación</th>
            <td>{{ $escuela->fecha_fundacion ? \Carbon\Carbon::parse($escuela->fecha_fundacion)->format('d/m/Y') : 'NO REGISTRADA' }}</td>
        </tr>
        <tr>
            <th>Teléfono y Correo</th>
            <td>{{ $escuela->telefono_contacto ?: 'NO REGISTRADO' }} | {{ mb_strtoupper($escuela->correo_contacto ?: 'NO REGISTRADO') }}</td>
        </tr>
        <tr>
            <th>Instalación Deportiva</th>
            <td><strong>{{ mb_strtoupper($escuela->instalacion->nombre_instalacion ?? 'INSTALACIÓN NO ASIGNADA') }}</strong></td>
        </tr>
        <tr>
            <th>Comunidad y Dirección</th>
            <td>{{ mb_strtoupper($escuela->instalacion->comunidad->comunidad ?? 'N/A') }} (Pq. {{ mb_strtoupper($escuela->instalacion->comunidad->parroquia->parroquia ?? 'N/A') }}) - {{ mb_strtoupper($escuela->direccion ?? 'NO REGISTRADA') }}</td>
        </tr>
    </table>

    {{-- 2. INFORMACIÓN DEPORTIVA Y CAPACIDAD TÉCNICA --}}
    <div class="seccion-titulo">2. Capacidad Técnica y Deportiva</div>
    <table class="tabla-seccion">
        <tr>
            <th>Director / Encargado General</th>
            <td>
                @if($escuela->encargado)
                    <strong>{{ mb_strtoupper($escuela->encargado->persona->nombre) }} {{ mb_strtoupper($escuela->encargado->persona->apellido) }}</strong> (C.I: {{ $escuela->encargado->persona->cedula ?? 'N/A' }})
                @else
                    <span style="color: #991b1b; font-weight: bold;">NO SE HA ASIGNADO UN DIRECTOR O ENCARGADO EN EL SISTEMA</span>
                @endif
            </td>
        </tr>
        <tr>
            <th>Disciplinas Impartidas</th>
            <td>
                @if($escuela->disciplinas->count() > 0)
                    {{ mb_strtoupper($escuela->disciplinas->pluck('nombre_disciplina')->implode(', ')) }}
                @else
                    NINGUNA DISCIPLINA REGISTRADA
                @endif
            </td>
        </tr>
        <tr>
            <th>Total Atletas Inscritos</th>
            <td><strong>{{ $escuela->atletas_count }} ATLETA(S) REGISTRADO(S)</strong></td>
        </tr>

        {{-- Fila separadora para el Cuerpo Técnico --}}
        <tr>
            <th colspan="2" class="sub-seccion">CUERPO TÉCNICO Y ENTRENADORES VINCULADOS ({{ $escuela->entrenadores->count() }})</th>
        </tr>
        
        @if($escuela->entrenadores->count() > 0)
            @foreach($escuela->entrenadores as $ent)
                <tr>
                    <th>
                        {{ mb_strtoupper($ent->pivot->rol ?? 'ENTRENADOR') }}
                    </th>
                    <td>
                        {{ mb_strtoupper($ent->persona->nombre) }} {{ mb_strtoupper($ent->persona->apellido) }} | C.I: {{ $ent->persona->cedula ?? 'N/A' }} | Disciplina: {{ mb_strtoupper($ent->disciplina->nombre_disciplina ?? 'MULTIDISCIPLINA') }}
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="2" style="text-align: center; color: #64748b; font-style: italic;">NO HAY ENTRENADORES VINCULADOS A ESTA INSTITUCIÓN</td>
            </tr>
        @endif
    </table>

    {{-- FIRMAS --}}
    <table class="firmas-table">
        <tr>
            <td>
                <div class="linea-firma"></div>
                @if($escuela->encargado)
                    <div class="firma-texto">{{ mb_strtoupper($escuela->encargado->persona->nombre) }} {{ mb_strtoupper($escuela->encargado->persona->apellido) }}</div>
                @else
                    <div class="firma-texto">REPRESENTANTE DE LA INSTITUCIÓN</div>
                @endif
                <div class="firma-texto">DIRECTOR / ENCARGADO LEGAL</div>
            </td>
            <td>
                <div class="linea-firma"></div>
                <div class="firma-texto">SELLO Y FIRMA</div>
                <div class="firma-texto">REGISTRO DEPORTIVO - IMDEBRUZ</div>
            </td>
        </tr>
    </table>

    <div style="position: fixed; bottom: -10px; right: 0; font-size: 8px; color: #666;">
        Expediente generado el {{ $fecha_reporte }} por el Sistema IMDEBRUZ
    </div>

</body>
</html>