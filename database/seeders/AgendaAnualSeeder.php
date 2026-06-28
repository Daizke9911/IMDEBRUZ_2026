<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AgendaAnual;
use App\Models\Actividad;
use App\Models\ActividadNomenclatura;
use App\Models\Disciplina;
use Carbon\Carbon;

class AgendaAnualSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usar nomenclaturas existentes (Basado en el ActividadNomenclaturaSeeder oficial)
        // Usamos value('id') ?? 1 para evitar fallos si el seeder de nomenclaturas no se ha corrido
        $nomCompReg = ActividadNomenclatura::where('codigo', 'CMP-REG')->value('id') ?? 1;
        $nomCompNac = ActividadNomenclatura::where('codigo', 'CMP-NAC')->value('id') ?? 1;
        $nomLogReu = ActividadNomenclatura::where('codigo', 'LOG-REU')->value('id') ?? 1;
        $nomMedRut  = ActividadNomenclatura::where('codigo', 'MED-RUT')->value('id') ?? 1;

        // 2. Más Disciplinas para mayor variedad
        $nombresDisciplinas = ['Fútbol Campo', 'Baloncesto', 'Voleibol', 'Atletismo', 'Kárate Do', 'Béisbol', 'Gimnasia', 'Natación'];
        foreach ($nombresDisciplinas as $nombre) {
            Disciplina::firstOrCreate(['nombre_disciplina' => $nombre]);
        }
        $disciplinas = Disciplina::pluck('id')->toArray();

        $hoy = Carbon::today();

        // ==========================================
        // AGENDA AÑO PASADO (CERRADA / HISTÓRICA)
        // ==========================================
        $anioPasado = $hoy->year - 1;
        $agendaAnterior = AgendaAnual::firstOrCreate(['anio' => $anioPasado], ['estatus' => 'Publicada']);

        $juegosAnteriores = Actividad::create([
            'agenda_anual_id' => $agendaAnterior->id,
            'nomenclatura_id' => $nomCompReg, // Competición Regional
            'titulo' => "Juegos Municipales $anioPasado (Histórico)",
            'fecha_inicio' => Carbon::create($anioPasado, 6, 10),
            'fecha_fin' => Carbon::create($anioPasado, 6, 25),
            'requiere_asistencia' => true,
        ]);
        $juegosAnteriores->disciplinas()->sync(array_slice($disciplinas, 0, 4));

        // ==========================================
        // AGENDA AÑO ACTUAL (PUBLICADA - CASOS REALES)
        // ==========================================
        $anioActual = $hoy->year;
        $agendaActual = AgendaAnual::firstOrCreate(['anio' => $anioActual], ['estatus' => 'Publicada']);

        // CASO 1: Evento Masivo YA FINALIZADO (Cerrado)
        $eventoPasado = Actividad::create([
            'agenda_anual_id' => $agendaActual->id,
            'nomenclatura_id' => $nomCompNac, // Competición Nacional
            'titulo' => 'Torneo Apertura Todas las Estrellas',
            'descripcion' => 'Evento masivo que ya concluyó.',
            'fecha_inicio' => $hoy->copy()->subDays(45),
            'fecha_fin' => $hoy->copy()->subDays(30),
            'requiere_asistencia' => true,
        ]);
        $eventoPasado->disciplinas()->sync($disciplinas);

        // CASO 2: Evento EN CURSO (Abierto) - Tiene fases
        $eventoActual = Actividad::create([
            'agenda_anual_id' => $agendaActual->id,
            'nomenclatura_id' => $nomCompReg, // Competición Regional
            'titulo' => 'Festival Deportivo Aniversario IMDEBRUZ',
            'descripcion' => 'Evento que se está desarrollando esta misma semana.',
            'fecha_inicio' => $hoy->copy()->subDays(2),
            'fecha_fin' => $hoy->copy()->addDays(3),
            'requiere_asistencia' => true,
        ]);
        $eventoActual->disciplinas()->sync([$disciplinas[0], $disciplinas[1], $disciplinas[2]]); 

        // Fase del evento en curso (Abierta también)
        Actividad::create([
            'agenda_anual_id' => $agendaActual->id,
            'actividad_padre_id' => $eventoActual->id,
            'nomenclatura_id' => $nomCompReg,
            'titulo' => 'Clasificatorias Regionales',
            'fecha_inicio' => $hoy->copy()->subDays(2),
            'fecha_fin' => $hoy->copy()->addDays(1),
            'requiere_asistencia' => true,
        ])->disciplinas()->sync([$disciplinas[0], $disciplinas[1]]);

        // CASO 3: Evento FUTURO (Programado)
        $eventoFuturo = Actividad::create([
            'agenda_anual_id' => $agendaActual->id,
            'nomenclatura_id' => $nomCompReg,
            'titulo' => 'Copa Navidad ' . $anioActual,
            'descripcion' => 'Aún no llega la fecha, nadie debería poder pasar asistencia.',
            'fecha_inicio' => $hoy->copy()->addDays(60),
            'fecha_fin' => $hoy->copy()->addDays(75),
            'requiere_asistencia' => true,
        ]);
        $eventoFuturo->disciplinas()->sync(array_slice($disciplinas, 4, 3)); 

        // CASO 4: Evento Formativo / Médico (SIN ASISTENCIA)
        Actividad::create([
            'agenda_anual_id' => $agendaActual->id,
            'nomenclatura_id' => $nomMedRut, // Chequeo Médico
            'titulo' => 'Jornada de Fisioterapia y Despistaje Deportivo',
            'fecha_inicio' => $hoy->copy()->addDays(15),
            'fecha_fin' => $hoy->copy()->addDays(15),
            'requiere_asistencia' => false,
        ]);

        // ==========================================
        // AGENDA PRÓXIMO AÑO (BORRADOR)
        // ==========================================
        $anioProximo = $hoy->year + 1;
        $agendaBorrador = AgendaAnual::firstOrCreate(['anio' => $anioProximo], ['estatus' => 'Borrador']);

        Actividad::create([
            'agenda_anual_id' => $agendaBorrador->id,
            'nomenclatura_id' => $nomLogReu, // Reunión Logística
            'titulo' => 'Asamblea Anual de Planificación',
            'fecha_inicio' => Carbon::create($anioProximo, 1, 10),
            'fecha_fin' => Carbon::create($anioProximo, 1, 10),
            'requiere_asistencia' => false,
        ]);
    }
}