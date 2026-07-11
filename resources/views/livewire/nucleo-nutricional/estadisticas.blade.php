<div x-data="{ showHelp: false }">

    {{-- FILA SUPERIOR: TÍTULO Y BOTÓN DE AYUDA --}}
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
                Analíticas y Estadísticas
            </h2>
            <p class="text-sm text-gray-500 mt-1">Métricas de rendimiento del módulo nutricional de <strong>IMDEBRUZ</strong>.</p>
        </div>
        
        <div class="flex items-center gap-3">
            {{-- BOTÓN DE AYUDA --}}
            <button @click="showHelp = true" type="button" 
                class="flex items-center justify-center h-[42px] w-[42px] bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none shrink-0" 
                title="Guía del Panel de Estadísticas">
                <i class='bx bx-info-circle text-2xl'></i>
            </button>
        </div>
    </div>

    <div wire:ignore>
    <x-tabs.index>
        <x-tabs.link route="nucleo-nutricional.index" icon="bx bx-leaf">
            Núcleo Nutricional
        </x-tabs.link>

        <x-tabs.link route="nucleo-nutricional.diccionario" icon="bx bx-book-bookmark">
            Diccionario de Alimentos
        </x-tabs.link>

        <x-tabs.link route="nucleo-nutricional.estadisticas" icon="bx bx-pie-chart">
            Estadísticas
        </x-tabs.link>
    </x-tabs.index>
</div>

    <livewire:estadisticas.estadisticas-gestion-deportiva.nucleo-nutricional />

    {{-- ========================================== --}}
    {{-- MODAL: GUÍA DE ESTADÍSTICAS (Alpine.js)    --}}
    {{-- ========================================== --}}
    <div x-show="showHelp" @keydown.escape.window="showHelp = false"
         class="relative z-[100]" 
         aria-labelledby="modal-title-ayuda" role="dialog" aria-modal="true" 
         style="display: none;">
        
        {{-- Backdrop con desenfoque --}}
        <div x-show="showHelp" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="showHelp = false"
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                
                {{-- Contenedor del Modal --}}
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100 flex flex-col max-h-[85vh]">
                    
                    {{-- Cabecera Fija --}}
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center shrink-0">
                        <div class="flex items-center gap-3">
                            <div class="bg-teal-100 p-2.5 rounded-xl border border-teal-200">
                                <i class='bx bx-bar-chart-square text-2xl text-teal-600'></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-slate-900">Inteligencia Deportiva (BI)</h3>
                                <p class="text-xs text-gray-500 font-medium">Guía de interpretación de métricas institucionales.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="showHelp = false" type="button" class="text-gray-400 hover:text-red-500 bg-gray-50 hover:bg-red-50 p-2 rounded-lg transition-colors focus:outline-none">
                                <i class='bx bx-x text-2xl'></i>
                            </button>
                        </div>
                    </div>

                    {{-- Cuerpo del Modal (Scrolleable) --}}
                    <div class="p-6 overflow-y-auto bg-slate-50">
                        <div class="space-y-6">
                            
                            {{-- Intro --}}
                            <div class="bg-blue-50 border border-blue-200 p-4 rounded-xl flex gap-3 text-sm text-blue-800 shadow-sm">
                                <i class='bx bx-bulb text-xl shrink-0'></i>
                                <p class="leading-relaxed">
                                    Este panel no solo muestra números, es una herramienta de <strong>toma de decisiones</strong>. Ayuda a la directiva de IMDEBRUZ a evaluar el rendimiento del departamento de nutrición y a planificar presupuestos.
                                </p>
                            </div>

                            {{-- KPIs --}}
                            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-3">
                                    <i class='bx bx-tachometer text-teal-500 text-lg'></i> Tarjetas de Resumen (KPIs)
                                </h4>
                                <ul class="space-y-3 text-sm text-gray-600">
                                    <li><strong class="text-slate-800">Cobertura Actual:</strong> Muestra el porcentaje de atletas registrados que cuentan con un plan nutricional activo. Una métrica baja indica que hay atletas desatendidos.</li>
                                    <li><strong class="text-slate-800">Evaluaciones Totales:</strong> Refleja el volumen de trabajo del equipo antropométrico de la institución.</li>
                                </ul>
                            </div>

                            {{-- Gráficas --}}
                            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-4">
                                    <i class='bx bx-line-chart text-indigo-500 text-lg'></i> Interpretación de Gráficas
                                </h4>
                                
                                <div class="grid gap-4">
                                    <div class="flex gap-3 items-start border-b border-gray-100 pb-3">
                                        <div class="bg-teal-50 p-2 rounded text-teal-600 shrink-0"><i class='bx bx-trending-up'></i></div>
                                        <div>
                                            <h5 class="font-bold text-slate-800 text-sm">Adherencia Global</h5>
                                            <p class="text-xs text-gray-600 mt-1">Evalúa el compromiso diario. Si la línea cae drásticamente los fines de semana, indica que los atletas están rompiendo la dieta fuera de las instalaciones deportivas.</p>
                                        </div>
                                    </div>

                                    <div class="flex gap-3 items-start border-b border-gray-100 pb-3">
                                        <div class="bg-amber-50 p-2 rounded text-amber-600 shrink-0"><i class='bx bx-bar-chart'></i></div>
                                        <div>
                                            <h5 class="font-bold text-slate-800 text-sm">Top 5 Alimentos</h5>
                                            <p class="text-xs text-gray-600 mt-1">Fundamental para logística y compras. Revela cuáles son los insumos que más consumen los atletas, guiando las adquisiciones del comedor institucional o apoyos sociales.</p>
                                        </div>
                                    </div>

                                    <div class="flex gap-3 items-start border-b border-gray-100 pb-3">
                                        <div class="bg-indigo-50 p-2 rounded text-indigo-600 shrink-0"><i class='bx bx-target-lock'></i></div>
                                        <div>
                                            <h5 class="font-bold text-slate-800 text-sm">Cobertura por Objetivo</h5>
                                            <p class="text-xs text-gray-600 mt-1">Muestra la estrategia nutricional general del instituto (ej. ¿Estamos enfocados en que los atletas pierdan peso o ganen masa muscular en este momento de la temporada?).</p>
                                        </div>
                                    </div>

                                    <div class="flex gap-3 items-start">
                                        <div class="bg-blue-50 p-2 rounded text-blue-600 shrink-0"><i class='bx bx-area'></i></div>
                                        <div>
                                            <h5 class="font-bold text-slate-800 text-sm">Evolución de Grasa Corporal</h5>
                                            <p class="text-xs text-gray-600 mt-1"><strong>El indicador definitivo de éxito.</strong> Si esta línea tiene una tendencia a la baja mes a mes, confirma que las estrategias nutricionales y los entrenamientos están funcionando.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    
                    {{-- Pie Fijo --}}
                    <div class="bg-white px-6 py-4 flex justify-end border-t border-gray-100 shrink-0">
                        <button @click="showHelp = false" type="button" class="px-6 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold rounded-lg transition-colors shadow-sm focus:outline-none">
                            Cerrar Guía
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
