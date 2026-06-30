<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Expediente de Atleta - {{ $atleta->nombre }} {{ $atleta->apellido }}</title>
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
        .foto-img { width: 100px; height: 120px; object-fit: cover; border: 1px solid #000; }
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

    <div class="titulo-ficha">Expediente Deportivo Integral de Atleta</div>

    {{-- ZONA DE PERFIL (FOTO Y RESUMEN) --}}
    <table class="tabla-perfil">
        <tr>
            <td class="celda-foto">
                @if($atleta->foto_perfil)
                    <img src="{{ public_path('storage/' . $atleta->foto_perfil) }}" class="foto-img" alt="Foto">
                @else
                    <div class="foto-placeholder">FOTO TAMAÑO CARNET</div>
                @endif
            </td>
            <td class="celda-datos-rapidos">
                <table class="tabla-seccion" style="margin-bottom: 0;">
                    <tr>
                        <th>Nombres y Apellidos</th>
                        <td><strong>{{ mb_strtoupper($atleta->nombre) }} {{ mb_strtoupper($atleta->apellido) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Cédula / Documento</th>
                        <td>{{ $atleta->cedula ? strtoupper($atleta->nacionalidad->nombre_nacionalidad) . '-' . $atleta->cedula : 'NO POSEE' }}</td>
                    </tr>
                    <tr>
                        <th>Fecha Nacimiento / Edad</th>
                        <td>{{ $atleta->fecha_nacimiento ? \Carbon\Carbon::parse($atleta->fecha_nacimiento)->format('d/m/Y') . ' (' . $atleta->edad . ' AÑOS)' : 'NO REGISTRADA' }}</td>
                    </tr>
                    <tr>
                        <th>Disciplina(s)</th>
                        <td>
                            @if($atleta->atleta->disciplinas->count() > 0)
                                <strong>{{ $atleta->atleta->disciplinas->pluck('nombre_disciplina')->map(function($d){ return mb_strtoupper($d); })->implode(', ') }}</strong>
                            @else
                                NO ASIGNADA
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- 1. DATOS PERSONALES --}}
    <div class="seccion-titulo">1. Datos Personales y de Contacto</div>
    <table class="tabla-seccion">
        <tr>
            <th>Género</th>
            <td>{{ mb_strtoupper($atleta->genero->descripcion ?? 'NO REGISTRADO') }}</td>
        </tr>
        <tr>
            <th>Teléfono y Correo</th>
            <td>{{ $telefono }} | {{ mb_strtoupper($atleta->correo ?? 'SIN CORREO') }}</td>
        </tr>
        <tr>
            <th>Comunidad y Dirección</th>
            <td>{{ mb_strtoupper($atleta->comunidad->comunidad ?? 'N/A') }} (Pq. {{ mb_strtoupper($atleta->comunidad->parroquia->parroquia ?? 'N/A') }}) - {{ mb_strtoupper($atleta->direccion ?? 'NO REGISTRADA') }}</td>
        </tr>
    </table>

    {{-- 2. DATOS MORFOLÓGICOS Y DE SALUD --}}
    <div class="seccion-titulo">2. Perfil Morfológico y Médico</div>
    <table class="tabla-seccion">
        <tr>
            <th>Estatura y Peso</th>
            <td>{{ $atleta->atleta->morfologico->estatura ?? 'N/A' }} Mts | {{ $atleta->atleta->morfologico->peso ?? 'N/A' }} Kg</td>
        </tr>
        <tr>
            <th>Tallas (Z / F / S / M / C)</th>
            <td>Zap: {{ $atleta->atleta->morfologico->talla_zapato ?? '-' }} | Fran: {{ $atleta->atleta->morfologico->talla_franela ?? '-' }} | Short: {{ $atleta->atleta->morfologico->talla_short ?? '-' }} | Mono: {{ $atleta->atleta->morfologico->talla_mono ?? '-' }} | Chaq: {{ $atleta->atleta->morfologico->talla_chaqueta ?? '-' }}</td>
        </tr>
        <tr>
            <th>Alergias a Medicamentos</th>
            <td style="{{ $atleta->atleta->morfologico && $atleta->atleta->morfologico->alergico_medicamentos ? 'color: red; font-weight: bold;' : '' }}">
                @if($atleta->atleta->morfologico && $atleta->atleta->morfologico->alergico_medicamentos)
                    SÍ: {{ mb_strtoupper($atleta->atleta->morfologico->especificacion_alergia) }}
                @else
                    NO REPORTA
                @endif
            </td>
        </tr>
    </table>

    {{-- 3. DATOS ACADÉMICOS --}}
    <div class="seccion-titulo">3. Perfil Académico</div>
    <table class="tabla-seccion">
        <tr>
            <th>Institución</th>
            <td>{{ mb_strtoupper($atleta->atleta->academia->nombre_institucion ?? 'NO REGISTRADA') }}</td>
        </tr>
        <tr>
            <th>Nivel / Grado / Turno</th>
            <td>{{ mb_strtoupper($atleta->atleta->academia->nivel_academico ?? 'N/A') }} | {{ mb_strtoupper($atleta->atleta->academia->grado ?? 'N/A') }} | {{ mb_strtoupper($atleta->atleta->academia->turno ?? 'N/A') }}</td>
        </tr>
        <tr>
            <th>Maestro Guía</th>
            <td>{{ mb_strtoupper($atleta->atleta->academia->maestro_guia ?? 'NO REGISTRADO') }}</td>
        </tr>
    </table>

    {{-- 4. ENTORNO DEPORTIVO --}}
    <div class="seccion-titulo">4. Entorno Deportivo</div>
    <table class="tabla-seccion">
        <tr>
            <th>Club / Escuela</th>
            <td>
                @if($atleta->atleta->escuelasClubes && $atleta->atleta->escuelasClubes->count() > 0)
                    {{ mb_strtoupper($atleta->atleta->escuelasClubes->pluck('nombre_escuela')->implode(', ')) }}
                @else
                    ATLETA INDEPENDIENTE
                @endif
            </td>
        </tr>
        <tr>
            <th>Entrenador(es) Asignado(s)</th>
            <td>
                @if($atleta->atleta->entrenadores->count() > 0)
                    @foreach($atleta->atleta->entrenadores as $ent)
                        • {{ mb_strtoupper($ent->persona->nombre) }} {{ mb_strtoupper($ent->persona->apellido) }} ({{ mb_strtoupper($ent->pivot->rol ?? 'ENTRENADOR') }})<br>
                    @endforeach
                @else
                    SIN ENTRENADORES ASIGNADOS
                @endif
            </td>
        </tr>
        <tr>
            <th>Estatus Sistema / Observaciones</th>
            <td>{{ $estatusCuenta }} | Obs: {{ mb_strtoupper($atleta->atleta->observaciones ?? 'NINGUNA') }}</td>
        </tr>
    </table>

    {{-- 5. ENTORNO FAMILIAR Y SOCIOECONÓMICO --}}
    <div class="seccion-titulo">5. Entorno Familiar y Socioeconómico</div>
    <table class="tabla-seccion">
        
        {{-- Fila separadora para Representantes --}}
        <tr>
            <th colspan="2" class="sub-seccion">FAMILIARES Y REPRESENTANTES REGISTRADOS</th>
        </tr>
        
        @if($atleta->atleta->representantes && $atleta->atleta->representantes->count() > 0)
            @foreach($atleta->atleta->representantes as $rep)
                <tr>
                    <th>
                        {{ mb_strtoupper($rep->pivot->parentesco) }} 
                        @if($rep->pivot->es_representante_legal) <br><span style="color: #b91c1c; font-size: 8px;">(REP. LEGAL)</span> @endif
                    </th>
                    <td>
                        <strong>{{ mb_strtoupper($rep->persona->nombre) }} {{ mb_strtoupper($rep->persona->apellido) }}</strong> | C.I: {{ $rep->persona->cedula ?? 'N/A' }}<br>
                        @php
                            $telRep = $rep->persona->telefono instanceof \Illuminate\Support\Collection ? $rep->persona->telefono->first() : $rep->persona->telefono;
                        @endphp
                        Telf: {{ ($telRep && $telRep->prefijo) ? '0'.$telRep->prefijo->codigo_operadora.'-'.$telRep->numero : 'N/A' }} | Oficio: {{ mb_strtoupper($rep->profesion_oficio ?? 'N/A') }}
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="2" style="text-align: center; color: #64748b; font-style: italic;">NO HAY REPRESENTANTES REGISTRADOS</td>
            </tr>
        @endif

        {{-- Fila separadora para Socioeconómico --}}
        @if($atleta->atleta->socioeconomico)
            <tr>
                <th colspan="2" class="sub-seccion">ESTUDIO SOCIOECONÓMICO BÁSICO</th>
            </tr>
            <tr>
                <th>Hermanos / Ingreso Familiar</th>
                <td>N° de Hermanos: <strong>{{ $atleta->atleta->socioeconomico->numero_hermanos }}</strong> | Ingreso Mensual Estimado: <strong>{{ $atleta->atleta->socioeconomico->ingreso_familiar_mensual ?? 'N/A' }} Bs</strong></td>
            </tr>
            <tr>
                <th>Condición de Vivienda</th>
                <td>Tipo: <strong>{{ mb_strtoupper($atleta->atleta->socioeconomico->condicion_vivienda ?? 'N/A') }}</strong> | Material Principal: <strong>{{ mb_strtoupper($atleta->atleta->socioeconomico->material_vivienda ?? 'N/A') }}</strong></td>
            </tr>
        @endif
    </table>

    {{-- FIRMAS --}}
    <table class="firmas-table">
        <tr>
            <td>
                <div class="linea-firma"></div>
                <div class="firma-texto">HUELLA DACTILAR / FIRMA</div>
                <div class="firma-texto">ATLETA O REPRESENTANTE LEGAL</div>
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