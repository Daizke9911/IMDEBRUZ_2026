<div class="max-w-5xl mx-auto py-8 px-4">

    {{-- HEADER --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Detalle del Plan Físico</h2>
            <p class="text-sm text-gray-500 mt-1">Información completa del programa de entrenamiento</p>
        </div>
        <a href="{{ route('actividades.planes-fisicos.index') }}" wire:navigate
            class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-arrow-back mr-2'></i> Volver a la lista
        </a>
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
                <a href="{{ route('actividades.planes-fisicos.edit', $plan->id) }}" wire:navigate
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
