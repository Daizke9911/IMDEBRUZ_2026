<?php

namespace App\Livewire\Actividades\VerificacionesClub;

use App\Livewire\Utils\ManejaUrlAnterior;
use Livewire\Component;
use App\Models\ClubVerificacion;
use App\Models\Trabajador; // ← Importamos el modelo Trabajador
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class Show extends Component
{ 
    use ManejaUrlAnterior;

    public $acta;

    public function mount($id)
    {
        $this->acta = ClubVerificacion::with([
            'escuelaClub.disciplinas',
            'registradoPor.persona',
            'comunidad',
            'disciplina'
        ])->findOrFail($id);
    }

    public function generarPDF()
    {
        // Obtener el presidente actual (cargo_id = 1)
        $presidente = Trabajador::with('persona')->where('cargo_id', 1)->first();
        $nombrePresidente = $presidente ? $presidente->persona->nombre . ' ' . $presidente->persona->apellido : 'Presidente IMDEBRUZ';

        Carbon::setLocale('es');
        $fecha = Carbon::parse($this->acta->fecha_visita);

        $pdf = Pdf::loadView('pdf.verificacionClubesPDFIndividual', [
            'acta' => $this->acta,
            'dia' => $fecha->format('d'),
            'mes' => strtolower($fecha->translatedFormat('F')),
            'anio' => $fecha->format('Y'),
            'nombrePresidente' => $nombrePresidente,
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Acta_Verificacion_' . str_pad($this->acta->id, 5, '0', STR_PAD_LEFT) . '.pdf');
    }

    public function render()
    {
        return view('livewire.actividades.verificaciones-club.show')->layout('layouts.app');
    }
}