<div x-data="{ 
    activeTab: 'agenda-anual', 
    showHelp: false,
    init() {
        this.$watch('activeTab', value => {
            setTimeout(() => {
                window.dispatchEvent(new Event('resize'));
            }, 50);
        });
    }
}" class="mb-8">

    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Estadísticas Deportivas</h2>
            <p class="text-sm text-gray-500 mt-1">Estadísticas de todos los módulos deportivos del <strong>Instituto Municipal de Deporte de Bruzual</strong></p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="flex items-center gap-2">
                {{-- BOTÓN DE AYUDA --}}
                <button @click="showHelp = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-blue-600 hover:border-blue-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                    <i class='bx bx-info-circle text-xl'></i>
                </button>
            </div>
        </div>
    </div>

    <!-- BARRA DE NAVEGACIÓN DE PESTAÑAS -->
    <div class="flex flex-wrap items-center gap-1 bg-gray-100/50 p-1 rounded-xl w-fit mb-6 border border-gray-200 shadow-sm">
        
        <!-- Pestaña: Agenda Anual -->
        <button @click="activeTab = 'agenda-anual'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'agenda-anual' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-calendar-check mr-2 text-lg'></i> Agenda Anual
        </button>

        <!-- Pestaña: Logros -->
        <button @click="activeTab = 'logros'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'logros' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-trophy mr-2 text-lg'></i> Logros
        </button>

        <!-- Pestaña: Nucleo Nutricional -->
        <button @click="activeTab = 'nucleo-nutricional'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'nucleo-nutricional' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-leaf mr-2 text-lg'></i> Núcleo Nutricional
        </button>

        <!-- Pestaña: Nucleo Motivacional -->
        <button @click="activeTab = 'nucleo-motivacional'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'nucleo-motivacional' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-heart mr-2 text-lg'></i> Núcleo Motivacional
        </button>

        <!-- Pestaña: Plan Fisico -->
        <button @click="activeTab = 'plan-fisico'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'plan-fisico' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-dumbbell mr-2 text-lg'></i> Plan Físico
        </button>

    </div>

    <!-- CONTENEDORES -->
    
    <!-- Bloque Agenda Anual -->
    <div x-show="activeTab === 'agenda-anual'"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
        
        <livewire:estadisticas.estadisticas-gestion-deportiva.agenda-anual />
    </div>

    <!-- Bloque Logros -->
    <div x-show="activeTab === 'logros'"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
        
        <livewire:estadisticas.estadisticas-gestion-deportiva.logros />
    </div>

    <!-- Bloque Nucleo Nutricional -->
    <div x-show="activeTab === 'nucleo-nutricional'"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
        
        <livewire:estadisticas.estadisticas-gestion-deportiva.nucleo-nutricional />
    </div>

    <!-- Bloque Nucleo Motivacional -->
    <div x-show="activeTab === 'nucleo-motivacional'"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
        
        <livewire:estadisticas.estadisticas-gestion-deportiva.motivacion-estadisticas />
    </div>

    <!-- Bloque Nucleo Motivacional -->
    <div x-show="activeTab === 'plan-fisico'"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
        
        <livewire:estadisticas.estadisticas-gestion-deportiva.plan-fisico-estadisticas />
    </div>

    {{-- ========================================== --}}
    {{-- MODAL: GUÍA GENERAL DE ESTADÍSTICAS        --}}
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
                            <div class="bg-blue-100 p-2.5 rounded-xl border border-blue-200">
                                <i class='bx bx-line-chart text-2xl text-blue-600'></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-slate-900">Guía de Estadísticas Deportivas</h3>
                                <p class="text-xs text-gray-500 font-medium">Panel general de inteligencia deportiva de IMDEBRUZ.</p>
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
                                    Este módulo centraliza todas las métricas de la institución. Utiliza las pestañas superiores para navegar entre los diferentes departamentos y evaluar el rendimiento global.
                                </p>
                            </div>

                            {{-- Pestañas --}}
                            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-4">
                                    <i class='bx bx-category text-blue-500 text-lg'></i> Módulos Disponibles
                                </h4>
                                
                                <div class="grid gap-4">
                                    <div class="flex gap-3 items-start border-b border-gray-100 pb-3">
                                        <div class="bg-indigo-50 p-2 rounded text-indigo-600 shrink-0"><i class='bx bx-calendar-check'></i></div>
                                        <div>
                                            <h5 class="font-bold text-slate-800 text-sm">Agenda Anual</h5>
                                            <p class="text-xs text-gray-600 mt-1">Métricas relacionadas con la planificación de eventos, competencias, entrenamientos programados y asistencia de los deportistas a lo largo del año.</p>
                                        </div>
                                    </div>

                                    <div class="flex gap-3 items-start border-b border-gray-100 pb-3">
                                        <div class="bg-amber-50 p-2 rounded text-amber-600 shrink-0"><i class='bx bx-trophy'></i></div>
                                        <div>
                                            <h5 class="font-bold text-slate-800 text-sm">Logros</h5>
                                            <p class="text-xs text-gray-600 mt-1">Análisis de medallas, posiciones en podios, récords alcanzados y rendimiento competitivo general de los atletas y disciplinas de IMDEBRUZ.</p>
                                        </div>
                                    </div>

                                    <div class="flex gap-3 items-start">
                                        <div class="bg-teal-50 p-2 rounded text-teal-600 shrink-0"><i class='bx bx-leaf'></i></div>
                                        <div>
                                            <h5 class="font-bold text-slate-800 text-sm">Núcleo Nutricional</h5>
                                            <p class="text-xs text-gray-600 mt-1">Evaluación de la salud física: adherencia a los planes alimenticios, evolución de grasa corporal y alimentos más consumidos.</p>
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