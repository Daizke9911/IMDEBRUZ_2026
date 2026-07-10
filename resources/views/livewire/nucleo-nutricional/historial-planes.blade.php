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
</div>