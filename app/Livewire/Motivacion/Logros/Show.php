<?php

namespace App\Livewire\Motivacion\Logros;

use Livewire\Component;
use App\Models\Logro;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class Show extends Component
{
    public $logro;

    public function mount($id)
    {
        $this->logro = Logro::with([
            'atletas' => function($q) { $q->withTrashed()->with('persona.nacionalidad'); },
            'escuelaClub' => function($q) { $q->withTrashed(); },
            'disciplina',
            'entrenador' => function($q) { $q->withTrashed()->with('persona'); },
            'actividad.agendaAnual',
            'nivel',
            'posicion'
        ])->findOrFail($id);
    }

    public function generarFichaPdf()
    {
        $pdf = Pdf::loadView('pdf.logrosPDFIndividual', [
            'logro' => $this->logro,
            'fechaImpresion' => Carbon::now()->format('d/m/Y h:i A')
        ]);

        $pdf->setPaper('letter', 'portrait');

        if ($this->logro->tipo_logro === 'club' && $this->logro->escuelaClub) {
            $identificador = $this->logro->escuelaClub->nombre_escuela;
        } else {
            $atletaPrincipal = $this->logro->atletas->first();
            $identificador = $atletaPrincipal ? $atletaPrincipal->persona->nombre : 'Institucional';
        }

        $nombreArchivo = 'Ficha_Logro_' . str_replace(' ', '_', $identificador) . '_' . date('Ymd_Hi') . '.pdf';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $nombreArchivo);
    }

    public function render()
    {
        return view('livewire.motivacion.logros.show')->layout('layouts.app');
    }
}