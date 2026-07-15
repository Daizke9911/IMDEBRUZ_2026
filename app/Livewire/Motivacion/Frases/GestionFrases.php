<?php

namespace App\Livewire\Motivacion\Frases;

use Livewire\Component;
use App\Models\FraseMotivacional;
use App\Models\Categoria; // Importamos el modelo nuevo
use Livewire\WithPagination;

class GestionFrases extends Component
{
    use WithPagination;

    // Propiedades del formulario (Cambiamos $categoria por $categoria_id)
    public $frase, $autor, $categoria_id, $fraseId;
    public $search = '';

    // Propiedades para "Agregar sin recargar" (Requisito Profe)
    public $nuevaCategoria = false;
    public $categoria_nueva_texto;

    // Reglas de Negocio base para la evaluación
    protected $rules = [
        'frase' => 'required|min:10|max:200',
        'autor' => 'required|string|max:50',
    ];

    // Función para alternar entre Select e Input
    public function toggleNuevaCategoria()
    {
        $this->nuevaCategoria = !$this->nuevaCategoria;
        if ($this->nuevaCategoria) {
            $this->categoria_id = ''; // Limpia el select si va a escribir una nueva
        } else {
            $this->categoria_nueva_texto = ''; // Limpia el input si vuelve al select
        }
    }

    public function save()
    {
        // 1. LIMPIEZA INICIAL: Limpiamos espacios rebeldes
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

        // 3. Si el modo "Nueva Categoría" está activo, validamos el texto; si no, el ID seleccionado
        if ($this->nuevaCategoria) {
            $rules['categoria_nueva_texto'] = 'required|min:3|unique:categorias,nombre';
        } else {
            $rules['categoria_id'] = 'required|exists:categorias,id';
        }
      
        // 4. Ejecutamos la validación de formato
        $this->validate($rules);

        // 5. VALIDACIÓN DE NEGOCIO: Evitar duplicados
        if (empty($this->fraseId)) { 
            $existeDuplicado = \App\Models\FraseMotivacional::where('frase', 'ILIKE', $this->frase)
                ->where('autor', 'ILIKE', $this->autor)
                ->exists();

            if ($existeDuplicado) {
                $this->addError('frase', 'Esta frase motivacional ya se encuentra registrada para este autor.');
                return;
            }
        }

        // 6. Determinamos la categoría final (Requisito Profe: Agregar sin recargar)
        if ($this->nuevaCategoria) {
            // Buscamos si existe o la creamos de una vez en su tabla independiente
            $categoriaObj = Categoria::firstOrCreate([
                'nombre' => $this->categoria_nueva_texto
            ]);
            $this->categoria_id = $categoriaObj->id; // Obtenemos el ID asignado
        }

        // 7. Guardamos de forma consistente usando la clave foránea
        FraseMotivacional::updateOrCreate(
            ['id' => $this->fraseId],
            [
                'frase'        => $this->frase,
                'autor'        => $this->autor,
                'categoria_id' => $this->categoria_id, // Guardamos el ID correcto
                'activa'       => true,
            ]
        );

        $this->reset(['frase', 'autor', 'categoria_id', 'fraseId', 'nuevaCategoria', 'categoria_nueva_texto']);
        session()->flash('message', '¡Operación realizada con éxito!');
    }

    public function edit($id)
    {
        $f = FraseMotivacional::findOrFail($id);
        $this->fraseId = $f->id;
        $this->frase = $f->frase;
        $this->autor = $f->autor;
        $this->categoria_id = $f->categoria_id; // Ahora cargamos el ID guardado
        $this->nuevaCategoria = false; // Aseguramos que se vea el select al editar
    }

    public function delete($id)
    {
        FraseMotivacional::destroy($id);
        session()->flash('message', 'Frase eliminada.');
    }

    public function render()
    {
        $searchTerm = '%' . $this->search . '%';

        $frases = FraseMotivacional::where(function($query) use ($searchTerm) {
            $query->where('frase', 'ILIKE', $searchTerm)
                  ->orWhere('autor', 'ILIKE', $searchTerm)
                  ->orWhereHas('categoria', function($q) use ($searchTerm) {
                      $q->where('nombre', 'ILIKE', $searchTerm);
                  });
        })
        ->orderBy('id', 'desc')
        ->paginate(5);

        // Obtenemos todas las categorías ordenadas para pasarlas al Select del Blade
        $categorias = Categoria::orderBy('nombre', 'asc')->get();

        return view('livewire.motivacion.frases.gestion-frases', [
            'frases' => $frases,
            'categorias' => $categorias // Las inyectamos a la vista
        ])->layout('layouts.app');
    }
}