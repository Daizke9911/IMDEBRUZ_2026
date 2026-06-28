<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Actividad;
use App\Models\Entrenador;
use App\Models\Atleta;
use App\Models\Asistencia;
use App\Models\AsistenciaDetalle;
use Carbon\Carbon;

class AsistenciaSeeder extends Seeder
{
    public function run(): void
    {
        $entrenadores = Entrenador::with('disciplina', 'persona')->get();
        $atletas = Atleta::with('disciplinas')->get();

        if ($entrenadores->isEmpty() || $atletas->isEmpty()) {
            $this->command->warn('Se requieren Entrenadores y Atletas registrados para simular asistencias.');
            return;
        }

        $hoy = Carbon::today();
        
        // Solo buscamos actividades que requieran asistencia Y cuya fecha de inicio ya haya pasado o sea hoy
        $actividades = Actividad::with('disciplinas')
            ->where('requiere_asistencia', true)
            ->whereDate('fecha_inicio', '<=', $hoy) 
            ->get();

        $contadorAsistencias = 0;

        foreach ($actividades as $actividad) {
            
            foreach ($actividad->disciplinas as $disciplina) {
                
                // Buscamos a TODOS los entrenadores de esta disciplina
                $entrenadoresDisciplina = Entrenador::where('disciplina_id', $disciplina->id)->get();

                // Si no hay entrenadores de esta disciplina, asignamos unos random solo para que el seeder no quede vacío
                if ($entrenadoresDisciplina->isEmpty()) {
                    $entrenadoresDisciplina = $entrenadores->random(min(2, $entrenadores->count()));
                }

                $atletasDisciplina = Atleta::whereHas('disciplinas', function($q) use ($disciplina) {
                    $q->where('disciplinas.id', $disciplina->id);
                })->get();

                if ($atletasDisciplina->isEmpty()) {
                    $atletasDisciplina = $atletas->random(min(8, $atletas->count()));
                }

                foreach ($entrenadoresDisciplina as $entrenador) {
                    
                    // CASO REALISTA: 20% de probabilidad de que el entrenador "olvidó" pasar la lista
                    if (rand(1, 100) <= 20) {
                        continue; 
                    }

                    // Calculamos una fecha de registro coherente (Entre el inicio y el fin del evento)
                    $inicio = Carbon::parse($actividad->fecha_inicio);
                    $fin = $actividad->fecha_fin ? Carbon::parse($actividad->fecha_fin) : $inicio;
                    
                    // Si el evento sigue abierto hoy, la fecha de registro no puede ser en el futuro
                    if ($fin->gt($hoy)) {
                        $fin = $hoy;
                    }

                    $diasDiferencia = $inicio->diffInDays($fin);
                    $fechaRegistro = $inicio->copy()
                        ->addDays(rand(0, $diasDiferencia))
                        ->addHours(rand(14, 20)) // Entre las 2 PM y las 8 PM
                        ->addMinutes(rand(0, 59));

                    // Creamos la cabecera de Asistencia
                    $asistencia = Asistencia::firstOrCreate([
                        'actividad_id' => $actividad->id,
                        'entrenador_id' => $entrenador->id,
                    ], [
                        'cantidad_externos' => rand(0, 15), // Cantidad realista de padres/público por entrenador
                        'created_at' => $fechaRegistro,
                        'updated_at' => $fechaRegistro,
                    ]);

                    if ($asistencia->wasRecentlyCreated) {
                        $contadorAsistencias++;

                        foreach ($atletasDisciplina as $atleta) {
                            
                            // Probabilidades dinámicas y realistas de estatus
                            $probabilidad = rand(1, 100);
                            
                            if ($probabilidad <= 70) {
                                $estatusFinal = 'Presente';
                                $nota = null;
                            } elseif ($probabilidad <= 85) {
                                $estatusFinal = 'Ausente';
                                $nota = null;
                            } else {
                                $estatusFinal = 'Justificado';
                                $notasPosibles = ['Reposo médico 48h', 'Problemas de transporte', 'Permiso familiar', 'Evaluación académica'];
                                $nota = $notasPosibles[array_rand($notasPosibles)];
                            }

                            try {
                                AsistenciaDetalle::create([
                                    'asistencia_id' => $asistencia->id,
                                    'atleta_id' => $atleta->id,
                                    'estatus' => $estatusFinal,
                                    'nota_justificacion' => $nota,
                                    'created_at' => $fechaRegistro,
                                    'updated_at' => $fechaRegistro,
                                ]);
                            } catch (\Exception $e) {
                                // Evitar fallos si se intenta duplicar al mismo atleta
                            }
                        }
                    }
                }
            }
        }
    }
}