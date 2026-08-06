<div class="max-w-5xl mx-auto">

    {{-- HEADER --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Detalle del Plan Físico</h2>
            <p class="text-sm text-gray-500 mt-1">Información completa del programa de entrenamiento</p>
        </div>
        <div class="flex items-center gap-2">
            {{-- BOTÓN PDF INDIVIDUAL --}}
            <button wire:click="generarReportePDF" wire:loading.attr="disabled"
                class="bg-red-600 hover:bg-red-700 disabled:bg-red-400 text-white px-4 py-2 rounded-lg flex items-center transition-colors shadow-sm font-medium">
                <span wire:loading.remove wire:target="generarReportePDF" class="flex items-center">
                    <i class='bx bxs-file-pdf text-xl mr-2'></i>
                    <span class="whitespace-nowrap max-md:hidden">Exportar PDF</span>
                </span>
                <span wire:loading wire:target="generarReportePDF" class="flex items-center">
                    <i class='bx bx-loader-alt animate-spin text-xl mr-2'></i>
                    <span class="whitespace-nowrap max-md:hidden">Generando...</span>
                </span>
            </button>
            {{-- VOLVER --}}
            <a href="{{ route('planes-fisicos.index') }}" wire:navigate
                class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
                <i class='bx bx-arrow-back mr-2'></i> Volver a la lista
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- HERO / BANNER SUPERIOR --}}
        <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-8 py-8 border-b border-gray-200 flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-6">

            {{-- Ícono del Plan --}}
            <div class="shrink-0 h-32 w-32 rounded-full border-4 border-white shadow-md overflow-hidden bg-white flex items-center justify-center">
                <i class='bx bx-dumbbell text-6xl text-blue-400'></i>
            </div>

            {{-- Nombre + badges --}}
            <div class="text-center md:text-left flex-1 mt-2">
                <h1 class="text-3xl font-bold text-gray-900">{{ $plan->nombre_plan }}</h1>
                <div class="mt-2 flex flex-wrap items-center justify-center md:justify-start gap-2">
                    {{-- Badge Estado --}}
                    @php
                        $badgeClass = match($plan->estado) {
                            'activo'     => 'bg-green-100 text-green-800 border-green-200',
                            'completado' => 'bg-sky-100 text-sky-800 border-sky-200',
                            default      => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                        $badgeIcon = match($plan->estado) {
                            'activo'     => 'bx-check-circle',
                            'completado' => 'bx-trophy',
                            default      => 'bx-pause-circle',
                        };
                    @endphp
                    <span class="px-3 py-1 text-xs font-semibold rounded-full uppercase tracking-wider border {{ $badgeClass }}">
                        <i class='bx {{ $badgeIcon }} mr-1'></i>{{ ucfirst($plan->estado) }}
                    </span>

                    {{-- Vigencia --}}
                    <span class="text-sm text-gray-600 flex items-center font-medium bg-white px-2 py-1 rounded-md border border-gray-200">
                        <i class='bx bx-calendar mr-1'></i>
                        {{ $plan->fecha_inicio->format('d/m/Y') }} → {{ $plan->fecha_fin->format('d/m/Y') }}
                    </span>
                </div>
            </div>

            {{-- Botón Editar --}}
            <div>
                <a href="{{ route('planes-fisicos.edit', $plan->id) }}" wire:navigate
                    class="bg-blue-50 text-blue-600 border border-blue-200 hover:bg-blue-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
                    <i class='bx bx-edit mr-2'></i> Editar Plan
                </a>
            </div>
        </div>

        {{-- SECCIÓN: Personas vinculadas --}}
        <div class="p-8 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-100 pb-3 mb-5">Personas Vinculadas</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Atleta Asignado</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-run text-gray-400 mr-2 text-lg'></i>
                        {{ $plan->atleta?->persona?->nombre }} {{ $plan->atleta?->persona?->apellido ?? 'No asignado' }}
                        @if($plan->atleta?->persona?->cedula) <span class="text-gray-400 text-sm ml-1">({{ $plan->atleta->persona->cedula }})</span> @endif
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Entrenador Responsable</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-user-check text-gray-400 mr-2 text-lg'></i>
                        {{ $plan->entrenador?->persona?->nombre }} {{ $plan->entrenador?->persona?->apellido ?? 'No asignado' }}
                    </div>
                </div>

            </div>
        </div>

        {{-- SECCIÓN: Estadísticas de Progreso --}}
        <div class="p-8 border-b border-gray-100 bg-white">
            <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-100 pb-3 mb-5">Monitoreo y Progreso</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Anillo de Progreso --}}
                <div class="bg-slate-50 rounded-xl p-6 border border-gray-100 flex flex-col items-center justify-center text-center">
                    <div class="relative w-32 h-32 flex items-center justify-center">
                        {{-- Círculo de fondo --}}
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <path class="text-gray-200" stroke-width="3" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            {{-- Círculo de progreso --}}
                            <path class="{{ $progreso == 100 ? 'text-green-500' : 'text-blue-500' }}" stroke-dasharray="{{ $progreso }}, 100" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <div class="absolute flex flex-col items-center justify-center">
                            <span class="text-3xl font-bold text-gray-800">{{ $progreso }}%</span>
                        </div>
                    </div>
                    <p class="text-sm font-semibold text-gray-600 mt-4 uppercase tracking-wider">Avance del Plan</p>
                </div>

                {{-- Tarjetas de Stats --}}
                <div class="md:col-span-2 grid grid-cols-2 gap-4">
                    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm flex items-center">
                        <div class="h-12 w-12 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center text-2xl mr-4">
                            <i class='bx bx-list-ol'></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total de Pruebas</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $totalPruebas }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm flex items-center">
                        <div class="h-12 w-12 rounded-lg bg-green-50 text-green-500 flex items-center justify-center text-2xl mr-4">
                            <i class='bx bx-check-double'></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Completadas</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $pruebasCompletadas }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm flex items-center">
                        <div class="h-12 w-12 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center text-2xl mr-4">
                            <i class='bx bx-time-five'></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pendientes</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $pruebasPendientes }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm flex items-center">
                        <div class="h-12 w-12 rounded-lg bg-purple-50 text-purple-500 flex items-center justify-center text-2xl mr-4">
                            <i class='bx bx-line-chart'></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Estado de Evaluación</p>
                            <p class="text-sm font-bold {{ $progreso == 100 ? 'text-green-600' : 'text-purple-600' }}">
                                {{ $progreso == 100 ? 'Finalizado' : 'En Progreso' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECCIÓN: Pruebas Físicas --}}
        <div class="p-8 border-b border-gray-100 bg-slate-50/50">
            <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-100 pb-3 mb-5">Pruebas Físicas Evaluadas</h3>
            
            @if($plan->pruebas->count() > 0)
                <div class="overflow-x-auto bg-white rounded-lg border border-gray-200">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                                <th class="p-3 font-semibold">Prueba</th>
                                <th class="p-3 font-semibold">Unidad de Medida</th>
                                <th class="p-3 font-semibold">Marca Registrada</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($plan->pruebas as $prueba)
                                @php
                                    $resultado = $prueba->resultados->first();
                                @endphp
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="p-3 text-gray-800 font-medium flex items-center gap-2">
                                        @if($resultado)
                                            <i class='bx bx-check-circle text-green-500'></i>
                                        @else
                                            <i class='bx bx-time text-amber-500'></i>
                                        @endif
                                        {{ $prueba->nombre_prueba }}
                                    </td>
                                    <td class="p-3 text-gray-600">{{ $prueba->unidad_medida ?? 'N/A' }}</td>
                                    <td class="p-3">
                                        @if($resultado)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-sm font-bold bg-green-100 text-green-800 border border-green-200">
                                                {{ $resultado->resultado }} {{ $prueba->unidad_medida }}
                                            </span>
                                            <div class="text-[10px] text-gray-400 mt-1">Registrado el {{ $resultado->fecha_registro?->format('d/m/Y') }}</div>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-sm font-medium bg-amber-50 text-amber-600 border border-amber-200">
                                                Pendiente de evaluación
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center p-6 bg-white rounded-lg border border-dashed border-gray-300">
                    <p class="text-gray-500">No hay pruebas físicas configuradas para este plan.</p>
                </div>
            @endif
        </div>

        {{-- SECCIÓN: Detalles del Plan --}}
        <div class="p-8 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-100 pb-3 mb-5">Detalles del Plan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Descripción</span>
                    <div class="text-gray-900 font-medium flex items-start">
                        <i class='bx bx-detail text-gray-400 mr-2 text-lg mt-0.5'></i>
                        <span>{{ $plan->descripcion ?? 'Sin descripción.' }}</span>
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Objetivos</span>
                    <div class="text-gray-900 font-medium flex items-start">
                        <i class='bx bx-target-lock text-gray-400 mr-2 text-lg mt-0.5'></i>
                        <span class="whitespace-pre-line">{{ $plan->objetivos ?? 'Sin objetivos definidos.' }}</span>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Observaciones</span>
                    <div class="text-gray-900 font-medium flex items-start">
                        <i class='bx bx-note text-gray-400 mr-2 text-lg mt-0.5'></i>
                        <span>{{ $plan->observaciones ?? 'Sin observaciones.' }}</span>
                    </div>
                </div>

            </div>
        </div>

        {{-- SECCIÓN: Temporalidad --}}
        <div class="p-8">
            <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-100 pb-3 mb-5">Temporalidad</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Fecha de Inicio</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-calendar-plus text-gray-400 mr-2 text-lg'></i>
                        {{ $plan->fecha_inicio->format('d/m/Y') }}
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Fecha de Finalización</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-calendar-check text-gray-400 mr-2 text-lg'></i>
                        {{ $plan->fecha_fin->format('d/m/Y') }}
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Duración</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-time text-gray-400 mr-2 text-lg'></i>
                        {{ $plan->fecha_inicio->diffInDays($plan->fecha_fin) }} días
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Registrado</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-calendar-event text-gray-400 mr-2 text-lg'></i>
                        {{ $plan->created_at->format('d/m/Y') }}
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Última Modificación</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-revision text-gray-400 mr-2 text-lg'></i>
                        {{ $plan->updated_at->format('d/m/Y') }}
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
