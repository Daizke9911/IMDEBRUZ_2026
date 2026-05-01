<div class="max-w-4xl mx-auto py-8 px-4">

    {{-- HEADER --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Detalle del Plan Nutricional</h2>
            <p class="text-sm text-gray-500 mt-1">Información completa del perfil nutricional deportivo.</p>
        </div>
        <a href="{{ route('nucleo-nutricional.index') }}" wire:navigate
            class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-arrow-back mr-2'></i> Volver a la lista
        </a>
    </div>

    {{-- CARD PRINCIPAL --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- Banner superior con color según tipo de dieta --}}
        @php
            $colorBanner = match($registro->tipo_dieta) {
                'Déficit Calórico'   => 'from-red-500 to-rose-600',
                'Superávit Calórico' => 'from-green-500 to-emerald-600',
                default              => 'from-blue-500 to-indigo-600',
            };
        @endphp
        <div class="bg-gradient-to-r {{ $colorBanner }} px-6 py-4">
            <h3 class="text-white text-lg font-bold">{{ $registro->titulo_plan }}</h3>
            <p class="text-white/80 text-sm mt-0.5">{{ $registro->tipo_dieta }}</p>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Atleta --}}
                <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Atleta</p>
                    <p class="font-semibold text-slate-800">
                        {{ $registro->atleta?->persona?->nombre }} {{ $registro->atleta?->persona?->apellido }}
                    </p>
                    @if($registro->atleta?->persona?->cedula)
                    <p class="text-xs text-gray-400 mt-0.5">CI: {{ $registro->atleta->persona->cedula }}</p>
                    @endif
                </div>

                {{-- Entrenador --}}
                <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Entrenador Responsable</p>
                    <p class="font-semibold text-slate-800">
                        {{ $registro->entrenador?->persona?->nombre }} {{ $registro->entrenador?->persona?->apellido }}
                    </p>
                </div>

                {{-- Calorías --}}
                <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Calorías Diarias</p>
                    <p class="text-2xl font-bold text-emerald-600">
                        {{ number_format($registro->calorias_diarias) }}
                        <span class="text-sm font-normal text-gray-400">kcal/día</span>
                    </p>
                </div>

                {{-- Vigencia --}}
                <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Vigencia</p>
                    <p class="text-slate-700">
                        <i class='bx bx-calendar mr-1 text-emerald-500'></i>
                        {{ $registro->fecha_inicio->format('d/m/Y') }}
                        <span class="text-gray-400 mx-1">→</span>
                        {{ $registro->fecha_fin->format('d/m/Y') }}
                    </p>
                </div>

                {{-- Observaciones --}}
                @if($registro->observaciones)
                <div class="col-span-1 md:col-span-2 bg-slate-50 rounded-lg p-4 border border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Observaciones</p>
                    <p class="text-slate-700 text-sm">{{ $registro->observaciones }}</p>
                </div>
                @endif

            </div>
        </div>

        {{-- Footer con acciones --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('nucleo-nutricional.edit', $registro->id) }}" wire:navigate
                class="bg-emerald-50 text-emerald-600 border border-emerald-200 hover:bg-emerald-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
                <i class='bx bx-edit mr-2'></i> Editar Plan
            </a>
        </div>
    </div>

</div>
