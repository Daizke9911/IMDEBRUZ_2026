<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AgendaAnual;
use App\Models\Actividad;
use App\Models\ActividadNomenclatura;
use App\Models\Disciplina;
use App\Models\Atleta;
use Carbon\Carbon;

class AgendaDeportivaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear la Agenda del Año
        $agenda = AgendaAnual::updateOrCreate(
            ['anio' => 2026],
            ['estatus' => 'Activa']
        );

        // Obtener Nomenclaturas para usarlas en los eventos
        $nomEntrenamiento = ActividadNomenclatura::where('codigo', 'ENT-FIS')->first();
        $nomCompeticion = ActividadNomenclatura::where('codigo', 'CMP-NAC')->first();

        // Obtener dos disciplinas aleatorias que ya existan en tu BD
        $disciplinas = Disciplina::inRandomOrder()->take(2)->get();

        if ($disciplinas->count() < 2) {
            $this->command->warn('No hay suficientes disciplinas en la BD para ejecutar este seeder completo.');
            return;
        }

        $disciplina1 = $disciplinas[0];
        $disciplina2 = $disciplinas[1];

        // --- EVENTO 1: Entrenamiento Simple (Independiente) ---
        $entrenamiento = Actividad::create([
            'agenda_anual_id' => $agenda->id,
            'nomenclatura_id' => $nomEntrenamiento->id,
            'actividad_padre_id' => null,
            'titulo' => 'Evaluación Física de Pretemporada',
            'descripcion' => 'Pruebas de resistencia y velocidad para los atletas.',
            'fecha_inicio' => Carbon::now()->addDays(2)->setTime(8, 0),
            'fecha_fin' => Carbon::now()->addDays(2)->setTime(12, 0),
            'requiere_asistencia' => true,
            'estatus_verificacion' => 'Programada',
        ]);

        // Asignar disciplina al entrenamiento
        $entrenamiento->disciplinas()->attach($disciplina1->id);

        // Novedad: Obtener a los atletas cruzando la tabla pivote "disciplina_atletas"
        $atletasDisciplina1 = Atleta::whereHas('disciplinas', function ($query) use ($disciplina1) {
            $query->where('disciplinas.id', $disciplina1->id);
        })->get();

        foreach ($atletasDisciplina1 as $atleta) {
            $entrenamiento->atletas()->attach($atleta->id, ['estatus' => 'Pendiente']);
        }


        // --- EVENTO 2: MEGA-EVENTO JERÁRQUICO (Juegos Nacionales) ---
        
        // A. El Evento Padre (Contenedor general, dura varios días, no lleva asistencia)
        $juegosNacionales = Actividad::create([
            'agenda_anual_id' => $agenda->id,
            'nomenclatura_id' => $nomCompeticion->id,
            'actividad_padre_id' => null,
            'titulo' => 'Juegos Deportivos Nacionales 2026',
            'descripcion' => 'Máxima cita deportiva del país.',
            'fecha_inicio' => Carbon::now()->addDays(15)->setTime(7, 0),
            'fecha_fin' => Carbon::now()->addDays(20)->setTime(20, 0),
            'requiere_asistencia' => false,
            'estatus_verificacion' => 'Programada',
        ]);

        // B. Sub-Evento 1 (Disciplina 1 dentro de los Juegos)
        $juegoDisciplina1 = Actividad::create([
            'agenda_anual_id' => $agenda->id,
            'nomenclatura_id' => $nomCompeticion->id,
            'actividad_padre_id' => $juegosNacionales->id,
            'titulo' => 'Competición Oficial - ' . $disciplina1->nombre,
            'fecha_inicio' => Carbon::now()->addDays(16)->setTime(9, 0),
            'fecha_fin' => Carbon::now()->addDays(16)->setTime(14, 0),
            'requiere_asistencia' => true,
            'estatus_verificacion' => 'Programada',
        ]);
        $juegoDisciplina1->disciplinas()->attach($disciplina1->id);
        
        foreach ($atletasDisciplina1 as $atleta) {
            $juegoDisciplina1->atletas()->attach($atleta->id, ['estatus' => 'Pendiente']);
        }

        // C. Sub-Evento 2 (Disciplina 2 dentro de los Juegos)
        $juegoDisciplina2 = Actividad::create([
            'agenda_anual_id' => $agenda->id,
            'nomenclatura_id' => $nomCompeticion->id,
            'actividad_padre_id' => $juegosNacionales->id,
            'titulo' => 'Competición Oficial - ' . $disciplina2->nombre,
            'fecha_inicio' => Carbon::now()->addDays(18)->setTime(15, 0),
            'fecha_fin' => Carbon::now()->addDays(18)->setTime(19, 0),
            'requiere_asistencia' => true,
            'estatus_verificacion' => 'Programada',
        ]);
        $juegoDisciplina2->disciplinas()->attach($disciplina2->id);

        // Novedad: Filtrado por tabla pivote para la Disciplina 2
        $atletasDisciplina2 = Atleta::whereHas('disciplinas', function ($query) use ($disciplina2) {
            $query->where('disciplinas.id', $disciplina2->id);
        })->get();

        foreach ($atletasDisciplina2 as $atleta) {
            $juegoDisciplina2->atletas()->attach($atleta->id, ['estatus' => 'Pendiente']);
        }
    }
}