<?php

namespace App\Livewire\Auditoria;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use OwenIt\Auditing\Models\Audit;

class RegistrosAcciones extends Component
{
    use WithPagination;

    public $search = '';
    public $filtroEvento = '';
    public $filtroModulo = '';

    public function updated($property)
    {
        if (in_array($property, ['search', 'filtroEvento', 'filtroModulo'])) {
            $this->resetPage();
        }
    }

    #[Computed]
    public function modulos()
    {
        return collect(glob(app_path('Models/*.php')))
            ->map(function ($path) {
                return basename($path, '.php');
            })
            ->sort()
            ->values()
            ->toArray();
    }
    
    #[Computed]
    public function modulosFormatted()
    {
        $overrides = [
            'User' => 'Usuario',
            'EscuelasClubes' => 'Escuelas / Clubes',
            'NucleoNutricional' => 'Núcleo Nutricional',
        ];

        return collect($this->modulos)->mapWithKeys(function ($modulo) use ($overrides) {
            $label = $overrides[$modulo] ?? preg_replace('/(?<!^)([A-Z])/', ' $1', $modulo);
            return [$modulo => trim($label)];
        })->toArray();
    }

    public function render()
    {
        $query = Audit::with('user')->latest();

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('event', 'ilike', '%' . $this->search . '%')
                  ->orWhere('auditable_type', 'ilike', '%' . $this->search . '%')
                  ->orWhereRaw('id::text ilike ?', ['%' . $this->search . '%'])
                  ->orWhere('ip_address', 'ilike', '%' . $this->search . '%');
            });
        }

        if (!empty($this->filtroEvento)) {
            $query->where('event', $this->filtroEvento);
        }

        if (!empty($this->filtroModulo)) {
            $query->where('auditable_type', 'like', '%' . $this->filtroModulo);
        }

        return view('livewire.auditoria.registros-acciones', [
            'auditorias' => $query->paginate(15)->onEachSide(-2)
        ])->layout('layouts.app');
    }
}