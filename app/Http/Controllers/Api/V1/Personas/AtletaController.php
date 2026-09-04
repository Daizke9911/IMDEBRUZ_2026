<?php

namespace App\Http\Controllers\Api\V1\Personas;

use App\Http\Controllers\Controller;
use App\Services\Personas\AtletaService as PersonasAtletaService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AtletaController extends Controller
{
    protected $atletaService;

    public function __construct(PersonasAtletaService $atletaService)
    {
        $this->atletaService = $atletaService;
    }

    /**
     * Reglas de validación para la API.
     * Deben coincidir con las que usas en Livewire (paso a paso) pero unificadas.
     */
    protected function reglasValidacion(Request $request, $personaId)
    {
        return [
            'nacionalidad_id' => 'required|exists:nacionalidades,id',
            'cedula' => ['nullable', 'numeric', 'digits_between:6,11', \Illuminate\Validation\Rule::unique('personas', 'cedula')->ignore($personaId)->whereNull('deleted_at')],
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'nullable|exists:generos,id',
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|numeric|digits_between:6,8',
            'comunidad_id' => 'nullable|exists:comunidades,id',
            'direccion' => 'nullable|string|max:150',
            'foto_perfil' => 'nullable|image|max:2048', // la API recibirá un archivo multipart

            'disciplinas_atleta' => 'required|array|min:1',
            'disciplinas_atleta.*' => 'exists:disciplinas,id',
            'escuela_club_id' => 'nullable|exists:escuelas_clubes,id',
            'entrenadores_atleta.*.entrenador_id' => 'nullable|exists:entrenadores,id',
            'entrenadores_atleta.*.rol' => 'nullable|string|max:100',

            'nivel_academico' => 'nullable|string|max:30',
            'institucion_id' => 'nullable|exists:escuelas_clubes,id',
            'grado' => 'nullable|string|max:50',
            'turno' => 'nullable|string|max:20',

            'representantes_atleta' => 'nullable|array',
            'representantes_atleta.*.cedula' => 'nullable|numeric|digits_between:6,11',
            'representantes_atleta.*.nombre' => 'required_with:representantes_atleta.*.parentesco|string|max:100',
            'representantes_atleta.*.apellido' => 'required_with:representantes_atleta.*.parentesco|string|max:100',
            'representantes_atleta.*.parentesco' => 'required_with:representantes_atleta.*.nombre|string|max:50',
            'representantes_atleta.*.nacionalidad_id' => 'nullable|exists:nacionalidades,id',
            'representantes_atleta.*.prefijo_id' => 'nullable|exists:prefijos,id',
            'representantes_atleta.*.telefono' => 'nullable|numeric|digits_between:6,8',
            'representantes_atleta.*.profesion_oficio' => 'nullable|string|max:100',
            'representantes_atleta.*.es_representante_legal' => 'nullable|boolean',

            'estatura' => 'nullable|numeric|min:0.5|max:3.0',
            'peso' => 'nullable|numeric|min:0|max:300',
            'talla_zapato' => 'nullable|string|max:10',
            'talla_mono' => 'nullable|string|max:10',
            'talla_franela' => 'nullable|string|max:10',
            'talla_short' => 'nullable|string|max:10',
            'talla_chaqueta' => 'nullable|string|max:10',
            'alergico_medicamentos' => 'nullable|boolean',
            'especificacion_alergia' => 'nullable|string|max:255',
        ];
    }

    /**
     * GET /api/atletas
     * Parámetros opcionales: search, sortField, sortDirection, estatus, perPage
     */
    public function index(Request $request)
    {
        $filtros = $request->only(['search', 'sortField', 'sortDirection', 'estatus', 'perPage']);
        $atletas = $this->atletaService->listarAtletas($filtros);

        return response()->json($atletas);
    }

    /**
     * GET /api/atletas/{id}
     */
    public function show($id)
    {
        try {
            $atleta = $this->atletaService->obtenerAtleta($id);
            return response()->json($atleta);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $atleta = $this->atletaService->registrarAtleta($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Atleta registrado exitosamente',
                'data' => $atleta->load(['persona', 'disciplinas'])
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error interno: ' . $e->getMessage()
            ], 500);
        }
    }


    /**
     * Actualizar un atleta existente.
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate($this->reglasValidacion($request, $id));
            
            $persona = $this->atletaService->actualizarAtleta($id, $request->all());
            
            return response()->json([
                'success' => true,
                'message' => 'Atleta actualizado correctamente',
                'data'    => $persona->load(['atleta.disciplinas', 'atleta.entrenadores', 'atleta.representantes.persona', 'atleta.morfologico'])
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors'  => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error interno: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * DELETE /api/atletas/{id}
     */
    public function destroy($id)
    {
        try {
            $result = $this->atletaService->eliminarAtleta($id);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * POST /api/atletas/{id}/revocar-acceso
     */
    public function revocarAcceso($id)
    {
        try {
            $result = $this->atletaService->revocarAccesoAtleta($id);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * POST /api/atletas/{id}/regenerar-acceso
     */
    public function regenerarAcceso($id)
    {
        try {
            $result = $this->atletaService->regenerarAccesoAtleta($id);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * GET /api/v1/personas/atletas/catalogos
     * Retorna los catálogos necesarios para los formularios de registro y edición.
     */
    public function catalogos()
    {
        try {
            return response()->json([
                'success' => true,
                'data' => [
                    'nacionalidades' => \App\Models\Nacionalidad::select('id', 'nombre_nacionalidad', 'descripcion')->get(),
                    'prefijos'       => \App\Models\Prefijo::select('id', 'nombre_operadora', 'codigo_operadora')->get(),
                    'generos'        => \App\Models\Genero::select('id', 'nombre_genero', 'descripcion')->get(),
                    'comunidades'    => \App\Models\Comunidad::with('parroquia:id,parroquia')
                        ->select('id', 'comunidad', 'parroquia_id')
                        ->orderBy('comunidad', 'asc')
                        ->get(),
                    'disciplinas'    => \App\Models\Disciplina::select('id', 'nombre_disciplina')
                        ->orderBy('nombre_disciplina', 'asc')
                        ->get(),
                ]
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar catálogos: ' . $e->getMessage()
            ], 500);
        }
    }
}