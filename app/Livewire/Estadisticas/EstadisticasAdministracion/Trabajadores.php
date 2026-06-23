<?php

namespace App\Livewire\Estadisticas\EstadisticasAdministracion;

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Trabajador;
use App\Models\Cargo;
use App\Models\Genero;

class Trabajadores extends Component
{// Esta propiedad define dónde se está renderizando el componente.
    // Por defecto será 'modulo', pero la cambiaremos a 'global' cuando se necesite.
    public string $context = 'modulo'; 

    #[Computed]
    public function totalTrabajadores()
    {
        return Trabajador::count();
    }

    #[Computed]
    public function porCargo()
    {
        return Cargo::withCount('trabajadores')
            ->has('trabajadores') // Filtra correctamente donde la relación exista (es decir, count > 0)
            ->orderByDesc('trabajadores_count')
            ->get();
    }

    #[Computed]
    public function porGenero()
    {
        return Genero::withCount(['personas' => function ($query) {
            $query->has('trabajador');
        }])
        ->whereHas('personas', function ($query) {
            $query->has('trabajador'); // Filtra géneros que tengan personas que a su vez sean trabajadores
        })
        ->get();
    }

    #[Computed]
    public function chartDataCargos()
    {
        // Reutilizamos la consulta optimizada que ya hicimos
        $cargos = $this->porCargo(); 

        return [
            // Extraemos solo los nombres de los cargos
            'labels' => $cargos->pluck('nombre_cargo')->toArray(), 
            // Extraemos solo la cantidad de trabajadores
            'data'   => $cargos->pluck('trabajadores_count')->toArray(),
        ];
    }

    public function render()
    {
        return view('livewire.estadisticas.estadisticas-administracion.trabajadores');
    }
}
