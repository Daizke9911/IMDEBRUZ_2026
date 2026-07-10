{{-- MODAL: FUNDAMENTOS CIENTÍFICOS Y METODOLÓGICOS (Alpine.js) --}}
<div x-data="{ show: false }" @keydown.escape.window="show = false"
        @abrir-fundamentos.window="show = true" 
        x-show="show" x-cloak
        class="fixed inset-0 z-[100] flex items-center justify-center p-4" style="display:none;"
        aria-labelledby="modal-title-fundamentos" role="dialog" aria-modal="true">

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
        class="relative bg-slate-50 rounded-2xl shadow-2xl w-full max-w-3xl border border-slate-200 overflow-hidden flex flex-col max-h-[90vh]">
        
        {{-- Cabecera --}}
        <div class="bg-white px-6 py-5 border-b border-slate-200 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-4">
                <div class="bg-blue-100 p-2.5 rounded-xl border border-blue-200">
                    <i class='bx bxs-institution text-3xl text-blue-700'></i>
                </div>
                <div>
                    <h3 class="text-xl font-black text-slate-900" id="modal-title-fundamentos">
                        Aval Científico y Metodológico
                    </h3>
                    <p class="text-sm text-slate-500 font-medium mt-0.5">Bases teóricas aplicadas en el algoritmo del SIRD.</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                    ESC
                </span>
                <button type="button" @click="show = false" class="text-slate-400 hover:text-slate-700 p-2 rounded-lg transition-colors focus:outline-none">
                    <i class='bx bx-x text-3xl'></i>
                </button>
            </div>
        </div>

        {{-- Cuerpo con Scroll --}}
        <div class="p-6 overflow-y-auto space-y-6">
            
            {{-- Nota Institucional --}}
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex gap-3 text-sm text-blue-800">
                <i class='bx bx-info-circle text-xl shrink-0'></i>
                <p class="leading-relaxed">
                    Este módulo fue desarrollado garantizando que los datos generados para los atletas de <strong>IMDEBRUZ</strong> cumplan con los estándares internacionales de la nutrición deportiva y la cineantropometría.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Base 1: Yuhasz --}}
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm relative overflow-hidden">
                    <div class="absolute -right-3 -top-3 opacity-5">
                        <i class='bx bx-body text-8xl'></i>
                    </div>
                    <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-1">
                        <i class='bx bx-target-lock text-teal-600'></i> Composición Corporal
                    </h4>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Método de Yuhasz (1974)</p>
                    <p class="text-sm text-slate-600 leading-relaxed mb-3">
                        El sistema calcula automáticamente el porcentaje de grasa corporal utilizando la fórmula modificada de Yuhasz, validada específicamente para deportistas y atletas de alto rendimiento.
                    </p>
                    <div class="bg-slate-50 p-3 rounded-lg border border-slate-100 text-xs text-slate-600 font-mono">
                        % Grasa = (∑ 4 pliegues × 0.153) + Constante (Sexo)
                    </div>
                    <p class="text-[11px] text-slate-500 mt-2">
                        * Requiere la sumatoria de los pliegues Tricipital, Subescapular, Supraespinal y Abdominal bajo el protocolo <strong>ISAK</strong>.
                    </p>
                </div>

                {{-- Base 2: Atwater --}}
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm relative overflow-hidden">
                    <div class="absolute -right-3 -top-3 opacity-5">
                        <i class='bx bx-math text-8xl'></i>
                    </div>
                    <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-1">
                        <i class='bx bx-calculator text-blue-600'></i> Algoritmo Calórico
                    </h4>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Sistema de Atwater</p>
                    <p class="text-sm text-slate-600 leading-relaxed mb-3">
                        La conversión de la meta energética diaria a gramos físicos de comida se rige por los Factores Generales de Atwater, establecidos como el estándar mundial para el valor energético de los alimentos.
                    </p>
                    <ul class="text-sm text-slate-600 space-y-2">
                        <li class="flex items-center gap-2"><i class='bx bxs-circle text-[8px] text-red-400'></i> <strong>1g Proteína</strong> = 4 Kcal</li>
                        <li class="flex items-center gap-2"><i class='bx bxs-circle text-[8px] text-amber-400'></i> <strong>1g Carbohidrato</strong> = 4 Kcal</li>
                        <li class="flex items-center gap-2"><i class='bx bxs-circle text-[8px] text-blue-400'></i> <strong>1g Grasa</strong> = 9 Kcal</li>
                    </ul>
                </div>
            </div>

            {{-- Base 3: ACSM --}}
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-1">
                    <i class='bx bx-pie-chart-alt-2 text-amber-500'></i> Distribución de Macronutrientes
                </h4>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Colegio Americano de Medicina del Deporte (ACSM)</p>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    El motor automático de planes nutricionales está preconfigurado con una distribución de macros diseñada para favorecer la resíntesis de glucógeno y la reparación de fibras en el deporte:
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1 bg-amber-50 rounded-lg p-3 border border-amber-100">
                        <p class="text-xl font-black text-amber-600">50%</p>
                        <p class="text-xs font-bold text-amber-900 mt-1">Carbohidratos</p>
                        <p class="text-[10px] text-amber-700 mt-1">Sustrato principal para la producción de ATP (energía).</p>
                    </div>
                    <div class="flex-1 bg-red-50 rounded-lg p-3 border border-red-100">
                        <p class="text-xl font-black text-red-600">25%</p>
                        <p class="text-xs font-bold text-red-900 mt-1">Proteínas</p>
                        <p class="text-[10px] text-red-700 mt-1">Óptimo para hipertrofia y recuperación muscular.</p>
                    </div>
                    <div class="flex-1 bg-blue-50 rounded-lg p-3 border border-blue-100">
                        <p class="text-xl font-black text-blue-600">25%</p>
                        <p class="text-xs font-bold text-blue-900 mt-1">Grasas</p>
                        <p class="text-[10px] text-blue-700 mt-1">Lípidos esenciales para la regulación hormonal.</p>
                    </div>
                </div>
            </div>

        </div>
        
        {{-- Pie --}}
        <div class="bg-white px-6 py-4 border-t border-slate-200 flex justify-end shrink-0">
            <button type="button" @click="show = false"
                class="px-6 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-900 text-sm font-bold text-white shadow-md transition-colors focus:outline-none">
                Entendido
            </button>
        </div>
    </div>
</div>