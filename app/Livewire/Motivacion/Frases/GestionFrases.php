<?php

namespace App\Livewire\Motivacion\Frases;

use Livewire\Component;
use App\Models\FraseMotivacional;
use Livewire\WithPagination;

class GestionFrases extends Component
{
    use WithPagination;

    // Propiedades del formulario
    public $frase, $autor, $categoria, $fraseId;
    public $search = '';

    // Propiedades para "Agregar sin recargar" (Requisito Profe)
    public $nuevaCategoria = false;
    public $categoria_nueva_texto;

    // Reglas de Negocio para la evaluación
    protected $rules = [
        'frase' => 'required|min:10|max:200',
        'autor' => 'required|string|max:50',
        'categoria' => 'required_without:categoria_nueva_texto',
    ];

    // Función para alternar entre Select e Input
    public function toggleNuevaCategoria()
    {
        $this->nuevaCategoria = !$this->nuevaCategoria;
        if ($this->nuevaCategoria) {
            $this->categoria = ''; // Limpia el select si va a escribir una nueva
        } else {
            $this->categoria_nueva_texto = ''; // Limpia el input si vuelve al select
        }
    }

    public function save()
    {
        // 1. LIMPIEZA INICIAL: Limpiamos espacios rebeldes de una vez en las propiedades
        $this->frase = trim($this->frase);
        $this->autor = trim($this->autor);
        if ($this->categoria_nueva_texto) {
            $this->categoria_nueva_texto = trim($this->categoria_nueva_texto);
        }

        // 2. Definimos las reglas de validación de formato dinámicamente
        $rules = [
            'frase' => 'required|min:10|max:200',
            'autor' => 'required|string|max:50',
        ];

        // 3. Si el modo "Nueva Categoría" está activo, validamos el texto
        if ($this->nuevaCategoria) {
            $rules['categoria_nueva_texto'] = 'required|min:3';
        } else {
            $rules['categoria'] = 'required';
        }
      
        // 4. Ejecutamos la validación de formato
        $this->validate($rules);

        // 5. VALIDACIÓN DE NEGOCIO: Evitar duplicados ignorando mayúsculas/minúsculas y espacios
        if (empty($this->fraseId)) { 
            // Usamos ILIKE para que "FRANCIS", "francis" y "Francis" sean tratados igual por Postgres
            $existeDuplicado = \App\Models\FraseMotivacional::where('frase', 'ILIKE', $this->frase)
                ->where('autor', 'ILIKE', $this->autor)
                ->exists();

            if ($existeDuplicado) {
                $this->addError('frase', 'Esta frase motivacional ya se encuentra registrada para este autor.');
                return; // Frena la ejecución de inmediato
            }
        }

        // 6. Determinamos la categoría final
        $categoriaFinal = $this->nuevaCategoria ? $this->categoria_nueva_texto : $this->categoria;

        // 7. Guardamos de forma consistente (Ya va limpio sin espacios fantasmas)
        FraseMotivacional::updateOrCreate(
            ['id' => $this->fraseId],
            [
                'frase'     => $this->frase,
                'autor'     => $this->autor,
                'categoria' => $categoriaFinal,
                'activa'    => true,
            ]
        );

        $this->reset(['frase', 'autor', 'categoria', 'fraseId', 'nuevaCategoria', 'categoria_nueva_texto']);
        session()->flash('message', '¡Operación realizada con éxito!');
    }

    public function edit($id)
    {
        $f = FraseMotivacional::findOrFail($id);
        $this->fraseId = $f->id;
        $this->frase = $f->frase;
        $this->autor = $f->autor;
        $this->categoria = $f->categoria;
        $this->nuevaCategoria = false; // Aseguramos que se vea el select al editar
    }

    public function delete($id)
    {
        FraseMotivacional::destroy($id);
        session()->flash('message', 'Frase eliminada.');
    }

    public function render()
    {
        // Búsqueda múltiple con ILIKE (Independiente de mayúsculas/minúsculas en Postgres)
        $searchTerm = '%' . $this->search . '%';

        $frases = FraseMotivacional::where(function($query) use ($searchTerm) {
            $query->where('frase', 'ILIKE', $searchTerm)
                  ->orWhere('autor', 'ILIKE', $searchTerm)
                  ->orWhere('categoria', 'ILIKE', $searchTerm);
        })
        ->orderBy('id', 'desc')
        ->paginate(5);

        return view('livewire.motivacion.frases.gestion-frases', [
            'frases' => $frases
        ])->layout('layouts.app');
    }
}