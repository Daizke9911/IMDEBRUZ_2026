<?php

namespace App\Http\Controllers\Api\V1\Personas;

use App\Http\Controllers\Controller;
use App\Services\Personas\AtletaService as PersonasAtletaService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\Persona;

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

        $entrenador = $request->user()?->persona?->entrenador;

        if ($entrenador) {
            $filtros['entrenador_id'] = $entrenador->id;
        } elseif (!$request->user()?->hasRole('administrador|super_administrador')) {
            $filtros['entrenador_id'] = -1;
        }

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
            $data = $request->all();

            if ($request->hasFile('foto_perfil')) {
                $data['foto_perfil'] = $request->file('foto_perfil');
            }

            $entrenador = $request->user()?->persona?->entrenador;
            if ($entrenador && empty($data['entrenadores_atleta'])) {
                $data['entrenadores_atleta'] = [
                    ['entrenador_id' => $entrenador->id, 'rol' => 'Principal']
                ];
            }

            $atleta = $this->atletaService->registrarAtleta($data);
            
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

            $data = $request->all();
            if ($request->hasFile('foto_perfil')) {
                $data['foto_perfil_nueva'] = $request->file('foto_perfil');
                $data['foto_perfil'] = $request->file('foto_perfil');
            }
            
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
    public function destroy(Request $request, $id)
    {
        try {
            $removerClub = $request->boolean('remover_club', false);
            $entrenador = $request->user()?->persona?->entrenador;
            $entrenadorId = $entrenador?->id;

            $result = $this->atletaService->eliminarAtleta((int)$id, $removerClub, $entrenadorId);
            
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * GET /api/v1/personas/atletas/catalogos
     * Retorna los catálogos necesarios para los formularios de registro y edición.
     */
    public function catalogos(Request $request)
    {
        try {
            $entrenador = $request->user()?->persona?->entrenador;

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
                    'instituciones_educativas' => \App\Models\EscuelasClubes::whereHas('tipoOrganizacion', function ($q) {
                        $q->where('nombre', 'Escuela Educativa');
                    })->select('id', 'nombre_escuela')->orderBy('nombre_escuela', 'asc')->get(),
                    
                    // Disciplina del entrenador en sesión
                    'disciplina_entrenador_id' => $entrenador?->disciplina_id,
                ]
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar catálogos: ' . $e->getMessage()
            ], 500);
        }
    }

    public function verificarCedula(Request $request)
    {
        $request->validate([
            'cedula'      => 'required|numeric|digits_between:6,11',
            'es_familiar' => 'nullable|boolean',
        ]);

        $cedula     = $request->input('cedula');
        $esFamiliar = $request->boolean('es_familiar', false);

        $persona = \App\Models\Persona::withTrashed()
            ->with([
                'atleta',
                'telefono' => fn($q) => $q->withTrashed(),
                'user.roles'
            ])
            ->where('cedula', $cedula)
            ->first();

        if (!$persona) {
            return response()->json([
                'existe'  => false,
                'message' => 'Documento disponible para nuevo registro.',
            ], 200);
        }

        // Si se está verificando un atleta y ya tiene expediente activo o archivado
        if (!$esFamiliar && $persona->atleta) {
            return response()->json([
                'existe'    => true,
                'es_atleta' => true,
                'message'   => 'Esta persona ya se encuentra registrada como Atleta en el sistema.',
            ], 422);
        }

        $telefonoPrincipal = $persona->telefono instanceof \Illuminate\Support\Collection 
            ? $persona->telefono->first() 
            : $persona->telefono;

        // Buscar si ya posee oficio registrado en representantes
        $profesionOficio = null;
        $representante = \App\Models\Representante::where('persona_id', $persona->id)->first();
        if ($representante) {
            $profesionOficio = $representante->profesion_oficio;
        }

        return response()->json([
            'existe'    => true,
            'es_atleta' => (bool)$persona->atleta,
            'message'   => 'Persona encontrada en el sistema. Sus datos han sido autocompletados.',
            'persona'   => [
                'id'               => $persona->id,
                'nacionalidad_id'  => $persona->nacionalidad_id,
                'cedula'           => $persona->cedula,
                'nombre'           => $persona->nombre,
                'apellido'         => $persona->apellido,
                'correo'           => $persona->correo,
                'fecha_nacimiento' => $persona->fecha_nacimiento ? $persona->fecha_nacimiento->format('Y-m-d') : null,
                'genero_id'        => $persona->genero_id,
                'comunidad_id'     => $persona->comunidad_id,
                'direccion'        => $persona->direccion,
                'prefijo_id'       => $telefonoPrincipal?->prefijo_id,
                'telefono'         => $telefonoPrincipal?->numero,
                'profesion_oficio' => $profesionOficio,
            ]
        ], 200);
    }

    /**
     * GET /api/v1/personas/atletas/reportes/nomina-pdf
     * Descargar nómina completa de atletas del entrenador en PDF
     */
    public function descargarNominaPdf(Request $request)
    {
        try {
            $entrenador = $request->user()?->persona?->entrenador;
            $entrenadorId = $entrenador?->id;

            $query = Persona::with([
                    'telefono.prefijo',
                    'nacionalidad',
                    'comunidad',
                    'atleta.disciplinas'
                ])
                ->has('atleta');

            if ($entrenadorId) {
                $query->whereHas('atleta.entrenadores', function ($q) use ($entrenadorId) {
                    $q->where('entrenadores.id', $entrenadorId);
                });
            } elseif (!$request->user()?->hasRole('administrador|super_administrador')) {
                $query->whereRaw('1 = 0');
            }

            $atletas = $query->orderBy('nombre', 'asc')->get();

            $atletas->transform(function ($p) {
                $p->edad = $p->fecha_nacimiento ? Carbon::parse($p->fecha_nacimiento)->age : 0;
                return $p;
            });

            $pdf = Pdf::loadView('pdf.atletaPDFGeneral', [
                'atletas'       => $atletas,
                'fecha_reporte' => now()->translatedFormat('d \d\e F \d\e Y, h:i A'),
            ]);

            $pdf->setPaper('letter', 'portrait');

            return $pdf->download('nomina_atletas_' . now()->format('Ymd_His') . '.pdf');
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar el PDF de la nómina: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/v1/personas/atletas/{id}/reportes/expediente-pdf
     * Descargar expediente integral del atleta en PDF
     */
    public function descargarExpedientePdf($id)
    {
        try {
            $atleta = $this->atletaService->obtenerAtleta((int)$id);

            $telPrincipal = $atleta->telefono instanceof \Illuminate\Support\Collection 
                ? $atleta->telefono->first() 
                : $atleta->telefono;

            $telefono = ($telPrincipal && $telPrincipal->prefijo)
                ? '0' . $telPrincipal->prefijo->codigo_operadora . '-' . $telPrincipal->numero
                : 'NO REGISTRADO';

            $user = $atleta->user;
            if (!$user || $user->trashed() || !$user->hasRole('atleta')) {
                $estatusCuenta = 'SIN CUENTA DIGITAL';
            } elseif (!$user->cambiar_contrasena) {
                $estatusCuenta = 'CUENTA EN ESPERA (PRIMER INICIO)';
            } else {
                $estatusCuenta = 'ACTIVO EN PLATAFORMA';
            }

            $pdf = Pdf::loadView('pdf.atletaPDFIndividual', [
                'atleta'        => $atleta,
                'telefono'      => $telefono,
                'estatusCuenta' => $estatusCuenta,
                'fecha_reporte' => now()->translatedFormat('d/m/Y h:i A'),
            ]);

            $pdf->setPaper('letter', 'portrait');

            $cedulaOId = $atleta->cedula ?? $atleta->id;
            return $pdf->download("expediente_{$cedulaOId}.pdf");
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar el expediente: ' . $e->getMessage()
            ], 500);
        }
    }
}