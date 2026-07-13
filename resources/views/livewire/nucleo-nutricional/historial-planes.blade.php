<div>
    {{-- MODAL: HISTORIAL DE PLANES PASADOS (Alpine.js) --}}
    <div x-data="{ show: @entangle('modalHistorial') }" @keydown.escape.window="show = false" x-show="show" x-cloak
        class="fixed inset-0 z-[100] flex items-center justify-center p-4" style="display:none;"
        aria-labelledby="modal-title-historial" role="dialog" aria-modal="true">

        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity" 
             @click="show = false" x-show="show"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        </div>

        {{-- Contenedor del Modal --}}
        <div x-show="show" 
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
            class="relative bg-slate-50 rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[85vh]">
            
            {{-- Cabecera --}}
            <div class="bg-white px-6 py-4 border-b border-slate-200 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="bg-slate-100 p-2 rounded-lg border border-slate-200">
                        <i class='bx bx-history text-2xl text-slate-700'></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-900" id="modal-title-historial">
                            Historial de Planes Nutricionales
                        </h3>
                        <p class="text-xs text-slate-500 font-medium">Registro de dietas pasadas del atleta.</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                        ESC
                    </span>
                    <button type="button" @click="show = false" class="text-slate-400 hover:text-red-500 hover:bg-red-50 p-1.5 rounded-lg transition-colors focus:outline-none">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>
            </div>

            {{-- Cuerpo con Scroll --}}
            <div class="p-6 overflow-y-auto">
                @if($this->planesPasados->count() > 0)
                    <div class="space-y-4">
                        @foreach($this->planesPasados as $planPasado)
                            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm hover:border-teal-300 transition-colors relative overflow-hidden group">
                                
                                {{-- Barra lateral decorativa --}}
                                <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-slate-300 group-hover:bg-teal-500 transition-colors"></div>
                                
                                <div class="pl-3">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h4 class="text-sm font-bold text-slate-800">{{ $planPasado->titulo_plan }}</h4>
                                            <p class="text-xs text-teal-600 font-bold mt-0.5">{{ $planPasado->tipo_dieta }}</p>
                                        </div>
                                        <div class="flex flex-col items-end gap-2">
                                            <div class="text-right">
                                                <span class="text-lg font-black text-slate-700">{{ number_format($planPasado->calorias_objetivo, 0, ',', '.') }}</span>
                                                <span class="text-[10px] text-slate-500 font-bold">Kcal</span>
                                            </div>
                                            
                                            {{-- BOTÓN CLONAR --}}
                                            <a href="{{ route('nucleo-nutricional.create', ['atleta' => $atleta_id, 'clone' => $planPasado->id]) }}" wire:navigate
                                                class="inline-flex items-center gap-1 px-2 py-1 bg-slate-100 hover:bg-teal-50 text-slate-600 hover:text-teal-700 border border-slate-200 hover:border-teal-200 rounded text-[10px] font-bold uppercase tracking-wider transition-colors">
                                                <i class='bx bx-copy'></i> Clonar
                                            </a>

                                            <button type="button" wire:click="verDetallesHistorialPlan({{ $planPasado->id }})" 
                                                class="text-teal-600 hover:text-teal-900 bg-teal-50 hover:bg-teal-100 p-2 rounded-lg transition-colors border border-teal-100 font-bold text-xs flex items-center gap-1">
                                                <i class='bx bx-analyse text-sm'></i> Analizar Progreso
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Fechas --}}
                                    <div class="flex items-center gap-2 text-xs text-slate-500 mb-3 bg-slate-50 w-fit px-2 py-1 rounded-md border border-slate-100">
                                        <i class='bx bx-calendar'></i>
                                        <span>Del {{ \Carbon\Carbon::parse($planPasado->fecha_inicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($planPasado->fecha_fin)->format('d/m/Y') }}</span>
                                    </div>

                                    {{-- Distribución de Macros --}}
                                    <div class="flex gap-4 border-t border-slate-100 pt-3">
                                        <div class="flex items-center gap-1">
                                            <i class='bx bxs-circle text-[8px] text-red-400'></i>
                                            <span class="text-xs font-medium text-slate-600">Pro: <strong class="text-slate-800">{{ $planPasado->proteinas_g }}g</strong></span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <i class='bx bxs-circle text-[8px] text-amber-400'></i>
                                            <span class="text-xs font-medium text-slate-600">Carbs: <strong class="text-slate-800">{{ $planPasado->carbohidratos_g }}g</strong></span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <i class='bx bxs-circle text-[8px] text-blue-400'></i>
                                            <span class="text-xs font-medium text-slate-600">Gra: <strong class="text-slate-800">{{ $planPasado->grasas_g }}g</strong></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10 bg-white border border-dashed border-slate-300 rounded-xl">
                        <i class='bx bx-folder-open text-5xl text-slate-300 mb-3'></i>
                        <h4 class="text-sm font-bold text-slate-700">Sin historial</h4>
                        <p class="text-xs text-slate-500 mt-1">Este atleta aún no tiene planes nutricionales finalizados.</p>
                    </div>
                @endif
            </div>
            
            {{-- Pie --}}
            <div class="bg-white px-6 py-4 border-t border-slate-200 flex justify-end shrink-0">
                <button type="button" @click="show = false"
                    class="px-5 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-900 text-sm font-bold text-white shadow-sm transition-colors focus:outline-none">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- MODAL INTERACTIVO: DETALLE DE PROGRESO POR PLAN --}}
    {{-- ========================================== --}}
    <div x-data="{ show: @entangle('modalHistorialPlanDetalle'), subTab: 'consumos' }" x-show="show" x-cloak
        class="fixed inset-0 z-[105] flex items-center justify-center p-4 shadow-2xl" style="display:none;">
        
        {{-- Backdrop con desenfoque --}}
        <div class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity" @click="show = false" x-show="show"></div>

        @if($plan_seleccionado_detalle)
        <div x-show="show" x-transition
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-4xl border border-gray-100 flex flex-col max-h-[90vh] overflow-hidden">
            
            {{-- Cabecera Fija --}}
            <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center shrink-0">
                <div class="flex items-center gap-3">
                    <div class="bg-teal-100 text-teal-700 p-2.5 rounded-xl border border-teal-200">
                        <i class='bx bx-line-chart-down text-2xl'></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-900">Auditoría de Progreso</h3>
                        <p class="text-xs text-gray-500 font-medium">
                            Plan: <span class="text-slate-700 font-bold">{{ $plan_seleccionado_detalle->titulo_plan }}</span> 
                            ({{ \Carbon\Carbon::parse($plan_seleccionado_detalle->fecha_inicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($plan_seleccionado_detalle->fecha_fin)->format('d/m/Y') }})
                        </p>
                    </div>
                </div>
                <button type="button" @click="show = false" class="text-gray-400 hover:text-red-500 bg-white shadow-sm border p-1.5 rounded-lg transition-colors focus:outline-none">
                    <i class='bx bx-x text-2xl'></i>
                </button>
            </div>

            {{-- Resumen Rápido de Objetivos Energéticos --}}
            <div class="px-6 py-3 bg-teal-50/50 border-b border-gray-100 grid grid-cols-2 sm:grid-cols-4 gap-4 text-center shrink-0">
                <div>
                    <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Meta Diaria</span>
                    <span class="text-sm font-black text-slate-800">{{ $plan_seleccionado_detalle->calorias_objetivo }} kcal</span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-red-400 uppercase tracking-wider">Proteínas</span>
                    <span class="text-sm font-bold text-red-600">{{ $plan_seleccionado_detalle->proteinas_g }}g</span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-amber-400 uppercase tracking-wider">Carbohidratos</span>
                    <span class="text-sm font-bold text-amber-600">{{ $plan_seleccionado_detalle->carbohidratos_g }}g</span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-blue-400 uppercase tracking-wider">Grasas</span>
                    <span class="text-sm font-bold text-blue-600">{{ $plan_seleccionado_detalle->grasas_g }}g</span>
                </div>
            </div>

            {{-- Sub-Navegación del Progreso --}}
            <div class="px-6 pt-3 bg-white border-b border-gray-200 flex gap-2 shrink-0">
                <button @click="subTab = 'consumos'" type="button"
                    class="pb-3 px-4 border-b-2 text-sm font-bold transition-all"
                    :class="subTab === 'consumos' ? 'border-teal-500 text-teal-600' : 'border-transparent text-gray-400 hover:text-gray-600'">
                    <i class='bx bx-restaurant mr-1'></i> Alimentos y Consumos
                </button>
                <button @click="subTab = 'fisico'" type="button"
                    class="pb-3 px-4 border-b-2 text-sm font-bold transition-all"
                    :class="subTab === 'fisico' ? 'border-teal-500 text-teal-600' : 'border-transparent text-gray-400 hover:text-gray-600'">
                    <i class='bx bx-body mr-1'></i> Cambios Físicos Ocurridos
                </button>
            </div>

            {{-- Cuerpo del Modal Scrolleable --}}
            <div class="p-6 overflow-y-auto bg-slate-50/50 flex-1">
                
                {{-- SECCIÓN A: HISTORIAL DE CONSUMOS DIARIOS --}}
                <div x-show="subTab === 'consumos'" class="space-y-4">
                    @if(count($consumos_durante_plan) > 0)
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
                            <x-tabla>
                                <x-slot name="head">
                                    <x-tabla.heading class="text-left">Fecha</x-tabla.heading>
                                    <x-tabla.heading class="text-center">Kcal Alcanzadas</x-tabla.heading>
                                    <x-tabla.heading class="text-center text-red-500">Prot</x-tabla.heading>
                                    <x-tabla.heading class="text-center text-amber-500">Carbs</x-tabla.heading>
                                    <x-tabla.heading class="text-center text-blue-500">Grasas</x-tabla.heading>
                                </x-slot>

                                @foreach($consumos_durante_plan as $consumo)
                                    <x-tabla.row>
                                        <x-tabla.cell mobileLabel="Fecha" class="font-bold text-slate-800">
                                            {{ \Carbon\Carbon::parse($consumo->fecha_consumo)->format('d/m/Y') }}
                                        </x-tabla.cell>
                                        <x-tabla.cell mobileLabel="Calorías" class="lg:text-center font-black">
                                            {{ $consumo->kcal_totales }} / <span class="text-xs text-gray-400 font-normal">{{ $plan_seleccionado_detalle->calorias_objetivo }}</span>
                                        </x-tabla.cell>
                                        <x-tabla.cell mobileLabel="Proteínas" class="lg:text-center text-red-600 font-medium">
                                            {{ $consumo->proteinas_totales }}g
                                        </x-tabla.cell>
                                        <x-tabla.cell mobileLabel="Carbs" class="lg:text-center text-amber-600 font-medium">
                                            {{ $consumo->carbohidratos_totales }}g
                                        </x-tabla.cell>
                                        <x-tabla.cell mobileLabel="Grasas" class="lg:text-center text-blue-600 font-medium">
                                            {{ $consumo->grasas_totales }}g
                                        </x-tabla.cell>
                                    </x-tabla.row>
                                @endforeach
                            </x-tabla>
                        </div>
                    @else
                        <div class="text-center py-12 bg-white rounded-xl border border-dashed border-gray-300">
                            <i class='bx bx-receipt text-5xl text-gray-300 mb-2'></i>
                            <h4 class="font-bold text-slate-700">Sin bitácoras de comida</h4>
                            <p class="text-xs text-gray-400 mt-0.5">El atleta no cargó sus alimentos en su app móvil durante el período de vigencia de este plan.</p>
                        </div>
                    @endif
                </div>

                {{-- SECCIÓN B: EVALUACIONES ANTROPOMÉTRICAS OCURRIDAS --}}
                <div x-show="subTab === 'fisico'" class="space-y-4">
                    @if(count($evaluaciones_durante_plan) > 0)
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
                            <x-tabla>
                                <x-slot name="head">
                                    <x-tabla.heading class="text-left">Fecha Medición</x-tabla.heading>
                                    <x-tabla.heading class="text-center">Peso Corporal</x-tabla.heading>
                                    <x-tabla.heading class="text-center text-teal-600">% Grasa</x-tabla.heading>
                                    <x-tabla.heading class="text-center">Masa Muscular</x-tabla.heading>
                                </x-slot>

                                @foreach($evaluaciones_durante_plan as $medida)
                                    <x-tabla.row>
                                        <x-tabla.cell mobileLabel="Fecha" class="font-medium text-slate-900">
                                            {{ \Carbon\Carbon::parse($medida->fecha_evaluacion)->format('d/m/Y') }}
                                        </x-tabla.cell>
                                        <x-tabla.cell mobileLabel="Peso" class="lg:text-center font-bold text-slate-700">
                                            {{ $medida->peso_kg }} kg
                                        </x-tabla.cell>
                                        <x-tabla.cell mobileLabel="% Grasa" class="lg:text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-50 text-teal-700 border border-teal-100">
                                                {{ $medida->porcentaje_grasa ?? 'N/A' }}%
                                            </span>
                                        </x-tabla.cell>
                                        <x-tabla.cell mobileLabel="Masa Muscular" class="lg:text-center text-slate-600">
                                            {{ $medida->masa_muscular_kg ?? 'N/A' }} kg
                                        </x-tabla.cell>
                                    </x-tabla.row>
                                @endforeach
                            </x-tabla>
                        </div>
                    @else
                        <div class="text-center py-12 bg-white rounded-xl border border-dashed border-gray-300">
                            <i class='bx bx-ruler text-5xl text-gray-300 mb-2'></i>
                            <h4 class="font-bold text-slate-700">Sin mediciones físicas registradas</h4>
                            <p class="text-xs text-gray-400 mt-0.5">No se realizaron evaluaciones antropométricas en la institución durante el rango de este plan.</p>
                        </div>
                    @endif
                </div>

            </div>

            {{-- Pie Fijo --}}
            <div class="bg-white px-6 py-4 flex justify-end border-t border-gray-100 shrink-0">
                <button type="button" @click="show = false" 
                    class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold rounded-lg transition-colors shadow-sm focus:outline-none">
                    Entendido
                </button>
            </div>
        </div>
        @endif
    </div>
</div>