<?php

namespace App\Livewire\Actividades\EscuelasClubes;

use App\Models\EscuelasClubes;
use App\Models\Instalaciones;
use App\Models\Comunidad;
use App\Models\Disciplina;
use App\Models\Entrenador;
use App\Models\TipoOrganizacion;
use App\Models\NaturalezaJuridica;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;

    public $abierto = false;
    public $currentStep = 1;
    public $totalSteps = 3;
    public $escuelaId;

    // --- PASO 1: CLASIFICACIÓN E IDENTIFICACIÓN ---
    public $tipo_organizacion_id;
    public $naturaleza_juridica_id;
    public $club_legal = false;
    public $nombre_escuela;
    public $identificador_legal;
    public $descripcion;
    public $fecha_fundacion;
    public $logo_url;
    public $logo_url_nuevo;

    // --- PASO 2: UBICACIÓN Y CONTACTO ---
    public $instalacion_id;
    public $direccion;
    public $telefono_contacto;
    public $correo_contacto;

    // --- PASO 3: PERFIL DEPORTIVO ---
    public $encargado_id;
    public $disciplinas_club = [];
    public $entrenadores_club = [];

    // --- COLECCIONES ---
    public $disciplinas_collection = [];
    public $entrenadores_collection = [];
    public $tipos_organizacion_collection = [];
    public $naturalezas_juridicas_collection = [];

    // --- VARIABLES MODAL INSTALACIÓN RÁPIDA ---
    public $searchInstalacion = '';

    // --- VARIABLES PARA DISCIPLINAS (estilo chips) ---
    public $searchDisciplina = '';
    public $disciplina_seleccionada = '';

    public function mount()
    {
        $this->collections();
    }

    protected function collections()
    {
        $this->disciplinas_collection = Disciplina::orderBy('nombre_disciplina', 'asc')->get();
        $this->entrenadores_collection = Entrenador::with(['persona', 'disciplina'])->get();
        $this->tipos_organizacion_collection = TipoOrganizacion::orderBy('nombre', 'asc')->get();
        $this->naturalezas_juridicas_collection = NaturalezaJuridica::orderBy('nombre', 'asc')->get();
    }

    #[Computed]
    public function instalaciones()
    {
        return Instalaciones::with('comunidad.parroquia')
            ->when($this->searchInstalacion, function ($query) {
                $query->whereRaw('LOWER(nombre_instalacion) LIKE ?', ['%' . strtolower($this->searchInstalacion) . '%']);
            })
            ->orderBy('nombre_instalacion', 'asc')
            ->get();
    }

    #[On('editar-escuela')]
    public function cargarDatos($id)
    {
        $this->resetValidation();
        $this->currentStep = 1;
        $this->logo_url_nuevo = null;
        $this->searchInstalacion = '';
        $this->searchDisciplina = '';
        $this->disciplina_seleccionada = '';

        $escuela = EscuelasClubes::with(['disciplinas', 'entrenadores', 'tipoOrganizacion', 'naturalezaJuridica'])->findOrFail($id);

        $this->escuelaId = $escuela->id;

        $this->fill([
            'tipo_organizacion_id' => $escuela->tipo_organizacion_id,
            'naturaleza_juridica_id' => $escuela->naturaleza_juridica_id,
            'club_legal' => $escuela->club_legal == '1',
            'nombre_escuela' => $escuela->nombre_escuela,
            'identificador_legal' => $escuela->identificador_legal,
            'descripcion' => $escuela->descripcion,
            'fecha_fundacion' => $escuela->fecha_fundacion,
            'logo_url' => $escuela->logo_url,
            'instalacion_id' => $escuela->instalacion_id,
            'direccion' => $escuela->direccion,
            'telefono_contacto' => $escuela->telefono_contacto,
            'correo_contacto' => $escuela->correo_contacto,
            'encargado_id' => $escuela->encargado_id,
        ]);

        // Disciplinas (many-to-many)
        $this->disciplinas_club = $escuela->disciplinas->pluck('id')->toArray();

        // Entrenadores con sus roles
        $this->entrenadores_club = [];
        foreach ($escuela->entrenadores as $ent) {
            $this->entrenadores_club[] = [
                'entrenador_id' => $ent->id,
                'rol' => $ent->pivot->rol,
            ];
        }
        if (empty($this->entrenadores_club)) {
            $this->addEntrenador();
        }

        $this->collections();
        $this->abierto = true;
    }

    // --- GESTIÓN DINÁMICA DE ENTRENADORES ---
    public function addEntrenador()
    {
        $this->entrenadores_club[] = ['entrenador_id' => '', 'rol' => ''];
    }

    public function removeEntrenador($index)
    {
        unset($this->entrenadores_club[$index]);
        $this->entrenadores_club = array_values($this->entrenadores_club);
    }

    // --- GESTIÓN DE DISCIPLINAS (estilo chips) ---
    #[On('disciplina-creada')]
    public function actualizarDisciplina($id)
    {
        $this->searchDisciplina = '';
        if (!in_array($id, $this->disciplinas_club)) {
            $this->disciplinas_club[] = $id;
        }
        $this->disciplina_seleccionada = '';
        // Refrescar colección para que aparezca en el buscador
        $this->disciplinas_collection = Disciplina::orderBy('nombre_disciplina', 'asc')->get();
    }

    #[Computed]
    public function disciplinasFiltradas()
    {
        return Disciplina::when($this->searchDisciplina, function($query) {
            $query->whereRaw('LOWER(nombre_disciplina) LIKE ?', ['%' . strtolower($this->searchDisciplina) . '%']);
        })->orderBy('nombre_disciplina', 'asc')->get();
    }

    public function updatedDisciplinaSeleccionada($value)
    {
        if (!empty($value) && !in_array($value, $this->disciplinas_club)) {
            $this->disciplinas_club[] = (int) $value;
        }
        $this->disciplina_seleccionada = '';
    }

    public function removerDisciplina($id)
    {
        $this->disciplinas_club = array_filter($this->disciplinas_club, function($val) use ($id) {
            return $val != $id;
        });
        $this->disciplinas_club = array_values($this->disciplinas_club);
    }

    // --- GESTIÓN DE ENTRENADOR CREADO (para el encargado) ---
    #[On('entrenador-creado')]
    public function entrenadorCreado($id)
    {
        $this->entrenadores_collection = Entrenador::with(['persona', 'disciplina'])->get();
        $this->encargado_id = $id;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Entrenador registrado y seleccionado como encargado.');
    }

    // --- GESTIÓN DE INSTALACIÓN CREADA ---
    #[On('instalacion-creada')]
    public function instalacionCreada($id)
    {
        $this->instalacion_id = $id;
        $this->searchInstalacion = '';
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Instalación seleccionada automáticamente.');
    }

    // --- NAVEGACIÓN Y VALIDACIÓN ---
    public function nextStep()
    {
        $this->validateStep();
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep()
    {
        $this->resetErrorBag();
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function validateStep()
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'tipo_organizacion_id' => 'required|exists:tipo_organizacions,id',
                'naturaleza_juridica_id' => 'required|exists:naturaleza_juridicas,id',
                'club_legal' => 'nullable|boolean',
                'nombre_escuela' => 'required|string|max:255',
                'identificador_legal' => 'nullable|string|max:255',
                'descripcion' => 'nullable|string|max:500',
                'fecha_fundacion' => 'nullable|date|before_or_equal:today',
                'logo_url_nuevo' => 'nullable|image|max:2048',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'instalacion_id' => 'required|exists:instalaciones,id',
                'direccion' => 'nullable|string|max:255',
                'telefono_contacto' => 'nullable|string|max:20',
                'correo_contacto' => 'nullable|email|max:100',
            ]);
        } elseif ($this->currentStep === 3) {
            $this->validate([
                'encargado_id' => 'required|exists:entrenadors,id',
                'disciplinas_club' => 'required|array|min:1',
                'disciplinas_club.*' => 'exists:disciplinas,id',
                'entrenadores_club.*.entrenador_id' => 'nullable|exists:entrenadors,id',
                'entrenadores_club.*.rol' => 'nullable|string|max:100',
            ]);
        }
    }

    public function actualizar()
    {
        $this->validate([
            'tipo_organizacion_id' => 'required|exists:tipo_organizacions,id',
            'naturaleza_juridica_id' => 'required|exists:naturaleza_juridicas,id',
            'club_legal' => 'nullable|boolean',
            'nombre_escuela' => 'required|string|max:255',
            'identificador_legal' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string|max:500',
            'fecha_fundacion' => 'nullable|date|before_or_equal:today',
            'logo_url_nuevo' => 'nullable|image|max:2048',
            'instalacion_id' => 'required|exists:instalaciones,id',
            'direccion' => 'nullable|string|max:255',
            'telefono_contacto' => 'nullable|string|max:20',
            'correo_contacto' => 'nullable|email|max:100',
            'encargado_id' => 'required|exists:entrenadors,id',
            'disciplinas_club' => 'required|array|min:1',
            'disciplinas_club.*' => 'exists:disciplinas,id',
            'entrenadores_club.*.entrenador_id' => 'nullable|exists:entrenadors,id',
            'entrenadores_club.*.rol' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () {
            $escuela = EscuelasClubes::findOrFail($this->escuelaId);

            if ($this->logo_url_nuevo) {
                if ($escuela->logo_url) {
                    Storage::disk('public')->delete($escuela->logo_url);
                }
                $rutaLogo = $this->logo_url_nuevo->store('logos_clubes', 'public');
                $escuela->logo_url = $rutaLogo;
            }

            $escuela->update([
                'tipo_organizacion_id' => $this->tipo_organizacion_id,
                'naturaleza_juridica_id' => $this->naturaleza_juridica_id,
                'club_legal' => $this->club_legal ? '1' : '0',
                'nombre_escuela' => $this->nombre_escuela,
                'identificador_legal' => $this->identificador_legal,
                'descripcion' => $this->descripcion,
                'instalacion_id' => $this->instalacion_id,
                'direccion' => $this->direccion,
                'telefono_contacto' => $this->telefono_contacto,
                'correo_contacto' => $this->correo_contacto,
                'fecha_fundacion' => $this->fecha_fundacion,
                'encargado_id' => $this->encargado_id,
            ]);

            $escuela->disciplinas()->sync($this->disciplinas_club);

            $entrenadoresSync = [];
            foreach ($this->entrenadores_club as $ent) {
                if (!empty($ent['entrenador_id'])) {
                    $entrenadoresSync[$ent['entrenador_id']] = ['rol' => $ent['rol'] ?? 'Entrenador'];
                }
            }
            $escuela->entrenadores()->sync($entrenadoresSync);
        });

        $this->abierto = false;
        $this->dispatch('escuela-actualizada');
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Institución actualizada correctamente.');
    }

    public function render()
    {
        return view('livewire.actividades.escuelas-clubes.edit')->layout('layouts.app');
    }
}