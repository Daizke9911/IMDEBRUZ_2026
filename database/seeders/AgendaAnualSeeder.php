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
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Asegurarnos de tener Nomenclaturas (Si no hay, creamos unas básicas)
        if (ActividadNomenclatura::count() === 0) {
            ActividadNomenclatura::insert([
                ['codigo' => 'DEP', 'descripcion' => 'Deportivo', 'color_hex' => '#3b82f6'],
                ['codigo' => 'ADM', 'descripcion' => 'Administrativo', 'color_hex' => '#8b5cf6'],
                ['codigo' => 'REC', 'descripcion' => 'Recreativo', 'color_hex' => '#10b981'],
                ['codigo' => 'FOR', 'descripcion' => 'Formativo', 'color_hex' => '#f59e0b'],
            ]);
        }
        $nomDep = ActividadNomenclatura::where('codigo', 'DEP')->first()->id ?? ActividadNomenclatura::first()->id;
        $nomAdm = ActividadNomenclatura::where('codigo', 'ADM')->first()->id ?? ActividadNomenclatura::first()->id;
        $nomFor = ActividadNomenclatura::where('codigo', 'FOR')->first()->id ?? ActividadNomenclatura::first()->id;

        // 2. Asegurarnos de tener Disciplinas
        if (Disciplina::count() === 0) {
            Disciplina::insert([
                ['nombre_disciplina' => 'Fútbol Campo'],
                ['nombre_disciplina' => 'Baloncesto'],
                ['nombre_disciplina' => 'Voleibol'],
                ['nombre_disciplina' => 'Atletismo'],
                ['nombre_disciplina' => 'Kárate'],
            ]);
        }
        $disciplinas = Disciplina::pluck('id')->toArray();

        // ==========================================
        // AGENDA 2025 (PUBLICADA)
        // ==========================================
        $agenda2025 = AgendaAnual::create(['anio' => 2025, 'estatus' => 'Publicada']);

        // Actividad Padre: Juegos Municipales 2025
        $juegos25 = Actividad::create([
            'agenda_anual_id' => $agenda2025->id,
            'nomenclatura_id' => $nomDep,
            'titulo' => 'Juegos Deportivos Municipales 2025',
            'descripcion' => '<p>Evento principal del municipio con la participación de todos los clubes.</p>',
            'fecha_inicio' => Carbon::create(2025, 5, 10),
            'fecha_fin' => Carbon::create(2025, 5, 25),
            'requiere_asistencia' => true,
        ]);
        $juegos25->disciplinas()->sync([$disciplinas[0], $disciplinas[1], $disciplinas[2]]); // Fútbol, Baloncesto, Voleibol

        // Subactividades de Juegos Municipales 2025
        Actividad::create([
            'agenda_anual_id' => $agenda2025->id,
            'actividad_padre_id' => $juegos25->id,
            'nomenclatura_id' => $nomDep,
            'titulo' => 'Fase Eliminatoria de Grupos',
            'fecha_inicio' => Carbon::create(2025, 5, 10),
            'fecha_fin' => Carbon::create(2025, 5, 18),
            'requiere_asistencia' => true,
        ])->disciplinas()->sync([$disciplinas[0], $disciplinas[1], $disciplinas[2]]);

        Actividad::create([
            'agenda_anual_id' => $agenda2025->id,
            'actividad_padre_id' => $juegos25->id,
            'nomenclatura_id' => $nomDep,
            'titulo' => 'Gran Final y Clausura',
            'fecha_inicio' => Carbon::create(2025, 5, 24),
            'fecha_fin' => Carbon::create(2025, 5, 25),
            'requiere_asistencia' => true,
        ])->disciplinas()->sync([$disciplinas[0], $disciplinas[1], $disciplinas[2]]);

        // Actividad Administrativa
        Actividad::create([
            'agenda_anual_id' => $agenda2025->id,
            'nomenclatura_id' => $nomAdm,
            'titulo' => 'Mantenimiento Mayor de Instalaciones',
            'descripcion' => 'Cierre preventivo de la cancha techada para pintura y alumbrado.',
            'fecha_inicio' => Carbon::create(2025, 1, 15),
            'fecha_fin' => Carbon::create(2025, 1, 20),
            'requiere_asistencia' => false,
        ]);


        // ==========================================
        // AGENDA 2026 (PUBLICADA - AÑO ACTUAL)
        // ==========================================
        $agenda2026 = AgendaAnual::create(['anio' => 2026, 'estatus' => 'Publicada']);

        // Evento 1
        $taller26 = Actividad::create([
            'agenda_anual_id' => $agenda2026->id,
            'nomenclatura_id' => $nomFor,
            'titulo' => 'Taller de Psicología Deportiva',
            'descripcion' => 'Taller obligatorio para entrenadores del instituto.',
            'fecha_inicio' => Carbon::create(2026, 7, 12),
            'fecha_fin' => Carbon::create(2026, 7, 12),
            'requiere_asistencia' => false,
        ]);

        // Evento 2: Torneo de Artes Marciales
        $torneo26 = Actividad::create([
            'agenda_anual_id' => $agenda2026->id,
            'nomenclatura_id' => $nomDep,
            'titulo' => 'Campeonato Regional de Kárate Do',
            'fecha_inicio' => Carbon::create(2026, 8, 15),
            'fecha_fin' => Carbon::create(2026, 8, 16),
            'requiere_asistencia' => true,
        ]);
        if(isset($disciplinas[4])) {
            $torneo26->disciplinas()->sync([$disciplinas[4]]); // Kárate
        }

        // Evento 3: Copa Navidad
        $copaNavidad = Actividad::create([
            'agenda_anual_id' => $agenda2026->id,
            'nomenclatura_id' => $nomDep,
            'titulo' => 'Copa Navidad IMDEBRUZ 2026',
            'fecha_inicio' => Carbon::create(2026, 12, 1),
            'fecha_fin' => Carbon::create(2026, 12, 20),
            'requiere_asistencia' => true,
        ]);
        $copaNavidad->disciplinas()->sync([$disciplinas[0]]); // Solo Fútbol

        Actividad::create([
            'agenda_anual_id' => $agenda2026->id,
            'actividad_padre_id' => $copaNavidad->id,
            'nomenclatura_id' => $nomDep,
            'titulo' => 'Inauguración y Sorteo',
            'fecha_inicio' => Carbon::create(2026, 12, 1),
            'fecha_fin' => Carbon::create(2026, 12, 1),
            'requiere_asistencia' => false,
        ]);


        // ==========================================
        // AGENDA 2027 (BORRADOR)
        // ==========================================
        $agenda2027 = AgendaAnual::create(['anio' => 2027, 'estatus' => 'Borrador']);

        Actividad::create([
            'agenda_anual_id' => $agenda2027->id,
            'nomenclatura_id' => $nomAdm,
            'titulo' => 'Asamblea Anual de Planificación',
            'fecha_inicio' => Carbon::create(2027, 1, 10),
            'fecha_fin' => Carbon::create(2027, 1, 10),
            'requiere_asistencia' => false,
        ]);

        Actividad::create([
            'agenda_anual_id' => $agenda2027->id,
            'nomenclatura_id' => $nomDep,
            'titulo' => 'Liga Estadal de Atletismo',
            'fecha_inicio' => Carbon::create(2027, 4, 5),
            'fecha_fin' => Carbon::create(2027, 4, 30),
            'requiere_asistencia' => true,
        ])->disciplinas()->sync([$disciplinas[3] ?? $disciplinas[0]]);
    }
}