<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha de Logro Deportivo</title>
    <style>
        @page { margin: 2cm; }
        body { font-family: 'Helvetica Neue', 'Helvetica', Arial, sans-serif; color: #1e293b; margin: 0; padding: 0; line-height: 1.5; }
        .ficha-box { border: 2px solid #e2e8f0; border-radius: 8px; padding: 30px; position: relative; }
        .ficha-header { text-align: center; border-bottom: 2px solid #0d9488; padding-bottom: 20px; margin-bottom: 30px; }
        .inst-title { font-size: 14px; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin: 0; }
        .main-title { font-size: 24px; font-weight: bold; color: #0f172a; margin: 5px 0; text-transform: uppercase; }
        .data-section { width: 100%; margin-bottom: 25px; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table td { padding: 10px; vertical-align: top; }
        .label { font-size: 11px; font-weight: bold; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 3px; }
        .value { font-size: 14px; font-weight: bold; color: #0f172a; }
        .value-light { font-size: 13px; color: #334155; }
        .highlight-box { background-color: #f8fafc; border: 1px solid #cbd5e1; padding: 20px; border-radius: 6px; text-align: center; margin: 30px 0; }
        .highlight-title { font-size: 20px; font-weight: bold; color: #0d9488; margin: 0 0 10px 0; }
        .badges-wrapper { margin-top: 10px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: bold; text-transform: uppercase; border: 1px solid #94a3b8; background-color: #ffffff; color: #334155; margin: 0 5px; }
        .badge-gold { border-color: #eab308; color: #a16207; background-color: #fefce8; }
        .signatures { width: 100%; margin-top: 80px; text-align: center; }
        .signatures td { width: 50%; padding: 0 20px; }
        .sign-line { border-top: 1px solid #cbd5e1; padding-top: 5px; margin-top: 50px; font-size: 11px; font-weight: bold; color: #64748b; text-transform: uppercase; }
        .footer { position: fixed; bottom: -1cm; left: 0; right: 0; text-align: center; font-size: 10px; color: #94a3b8; }
        
        .team-list { margin-top: 5px; font-size: 11px; padding: 10px; background: #f1f5f9; border-radius: 4px; border: 1px solid #e2e8f0; }
        .team-list ul { margin: 0; padding-left: 20px; }
    </style>
</head>
<body>

    <div class="footer">
        Ficha Oficial Extraída el {{ $fechaImpresion }} | Sistema Integral de Rendimiento Deportivo (SIRD)
    </div>

    <div class="ficha-box">
        
        <!-- Encabezado -->
        <x-pdf.header />

        <!-- Sección: El Logro Principal -->
        <div class="highlight-box">
            @if($logro->tipo_logro === 'club')
                <div style="font-size: 12px; font-weight: bold; color: #4338ca; text-transform: uppercase; margin-bottom: 5px;">Reconocimiento Institucional (Club/Equipo)</div>
            @endif
            <h2 class="highlight-title">"{{ $logro->titulo }}"</h2>
            <div class="badges-wrapper">
                <span class="badge badge-gold">{{ $logro->posicion->nombre ?? 'Sin Clasificación' }}</span>
                <span class="badge">{{ $logro->nivel->nombre ?? 'Nivel No Definido' }}</span>
                <span class="badge">Fecha: {{ $logro->fecha_obtencion->format('d/m/Y') }}</span>
            </div>
        </div>

        <!-- Sección: Datos Contextuales -->
        <div class="data-section">
            <table class="data-table">
                <tr>
                    <td style="width: 50%; border-right: 1px solid #e2e8f0;">
                        @if($logro->tipo_logro === 'club')
                            <span class="label" style="color: #4338ca;">Organización Deportiva</span>
                            <span class="value">{{ $logro->escuelaClub->nombre_escuela ?? 'Organización no encontrada' }}</span>
                            @if($logro->disciplina)
                                <div class="value-light" style="margin-top: 5px;"><strong>Disciplina:</strong> {{ $logro->disciplina->nombre }}</div>
                            @endif

                            @if($logro->atletas->count() > 0)
                                <div class="team-list">
                                    <strong>Plantilla Vinculada ({{ $logro->atletas->count() }}):</strong>
                                    <ul>
                                        @foreach($logro->atletas as $atleta)
                                            <li>{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }} (V-{{ $atleta->persona->cedula }})</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @else
                            <span class="label">Atleta(s) Protagonista(s)</span>
                            @forelse($logro->atletas as $atleta)
                                <div style="margin-bottom: 10px;">
                                    <span class="value">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}</span>
                                    <div class="value-light">C.I: {{ strtoupper($atleta->persona->nacionalidad->nombre_nacionalidad ?? 'V') }}-{{ $atleta->persona->cedula }}</div>
                                </div>
                            @empty
                                <span class="value-light" style="color: red;">Sin atletas asignados</span>
                            @endforelse
                        @endif
                    </td>
                    <td style="width: 50%; padding-left: 20px;">
                        <span class="label">Entrenador Responsable</span>
                        @if($logro->entrenador)
                            <span class="value">{{ $logro->entrenador->persona->nombre }} {{ $logro->entrenador->persona->apellido }}</span>
                            <div class="value-light">C.I: {{ strtoupper($logro->entrenador->persona->nacionalidad->nombre_nacionalidad ?? 'V') }}-{{ $logro->entrenador->persona->cedula }}</div>
                            @if($logro->entrenador->trashed()) <div style="color: red; font-size: 10px; font-weight: bold;">(ENTRENADOR DADO DE BAJA)</div> @endif
                        @else
                            <span class="value-light">Sin entrenador registrado.</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div class="data-section" style="border-top: 1px solid #e2e8f0; padding-top: 15px;">
            <table class="data-table">
                <tr>
                    <td style="width: 100%;">
                        <span class="label">Contexto del Evento / Competición</span>
                        @if($logro->actividad)
                            <span class="value-light">
                                Vinculado a: <strong>{{ $logro->actividad->titulo }}</strong><br>
                                Pertenece a la Agenda Anual del año {{ $logro->actividad->agendaAnual->anio ?? 'N/A' }}.
                            </span>
                        @else
                            <span class="value-light" style="font-style: italic;">Logro independiente. No vinculado a la Agenda Anual institucional.</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        @if($logro->descripcion)
        <div class="data-section" style="border-top: 1px solid #e2e8f0; padding-top: 15px;">
            <table class="data-table">
                <tr>
                    <td style="width: 100%;">
                        <span class="label">Descripción Adicional / Notas</span>
                        <span class="value-light" style="white-space: pre-wrap;">{{ $logro->descripcion }}</span>
                    </td>
                </tr>
            </table>
        </div>
        @endif

        <!-- Bloque de Firmas -->
        <table class="signatures">
            <tr>
                <td>
                    <div class="sign-line">{{ $logro->tipo_logro === 'club' ? 'Firma Representante Club' : 'Firma del Atleta' }}</div>
                </td>
                <td>
                    <div class="sign-line">Sello y Firma IMDEBRUZ</div>
                </td>
            </tr>
        </table>

    </div>

</body>
</html>