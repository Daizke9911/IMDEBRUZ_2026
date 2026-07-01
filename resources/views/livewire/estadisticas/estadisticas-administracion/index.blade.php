<div x-data="{ 
    activeTab: 'trabajadores', 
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
            <h2 class="text-2xl font-bold text-slate-800">Estadísticas Administrativas</h2>
            <p class="text-sm text-gray-500 mt-1">Estadísticas de todos los módulos administrativos del <strong>Instituto Municipal de Deporte de Bruzual</strong></p>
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
        
        <!-- Pestaña: Trabajadores -->
        <button @click="activeTab = 'trabajadores'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'trabajadores' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-user-circle mr-2 text-lg'></i> Trabajadores
        </button>

        <!-- Pestaña: Entrenadores -->
        <button @click="activeTab = 'entrenadores'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'entrenadores' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-stopwatch mr-2 text-lg'></i> Entrenadores
        </button>

        <!-- Pestaña: Atletas -->
        <button @click="activeTab = 'atletas'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'atletas' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-run mr-2 text-lg'></i> Atletas
        </button>

        <!-- Pestaña: Escuela/Clubes -->
        <button @click="activeTab = 'escuelas/clubes'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'escuelas/clubes' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-group mr-2 text-lg'></i> Escuelas/Clubes
        </button>

    </div>

    <!-- CONTENEDORES -->
    
    <!-- Bloque Trabajadores -->
    <div x-show="activeTab === 'trabajadores'"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
        
        <livewire:estadisticas.estadisticas-administracion.trabajadores />
    </div>

    <!-- Bloque Entrenadores -->
    <div x-show="activeTab === 'entrenadores'" style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
         
        <livewire:estadisticas.estadisticas-administracion.entrenadores />
    </div>

    <!-- Bloque Atletas -->
    <div x-show="activeTab === 'atletas'" style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
         
        <livewire:estadisticas.estadisticas-administracion.atletas />
    </div>

    <!-- Bloque Escuelas/Clubes -->
    <div x-show="activeTab === 'escuelas/clubes'" style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
         
        <livewire:estadisticas.estadisticas-administracion.escuelas />
    </div>

    <div x-show="showHelp" @keydown.escape.window="showHelp = false" class="relative z-50 text-left" aria-labelledby="modal-title-help" role="dialog" aria-modal="true" style="display: none;">
        
        <!-- Fondo oscuro con desenfoque -->
        <div x-show="showHelp" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>
        
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <!-- Panel del Modal -->
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     @click.outside="showHelp = false"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl border border-gray-100">
                    
                    <!-- Cabecera del Modal -->
                    <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-100 text-blue-600 shadow-sm border border-blue-200">
                                <i class='bx bx-pie-chart-alt-2 text-xl'></i>
                            </div>
                            <h3 class="text-base font-bold text-gray-900" id="modal-title-help">Guía de Estadísticas Administrativas</h3>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="showHelp = false" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                                <i class='bx bx-x text-2xl'></i>
                            </button>
                        </div>
                    </div>

                    <!-- Cuerpo del Modal -->
                    <div class="bg-white px-6 py-5 space-y-5 text-sm text-gray-600">
                        <p class="leading-relaxed">
                            El panel de métricas consolida la información de todos los actores deportivos y administrativos de <strong>IMDEBRUZ</strong>. Navega entre las distintas pestañas para visualizar reportes específicos.
                        </p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                            <!-- Trabajadores -->
                            <div class="bg-gray-50 border border-gray-100 rounded-xl p-3 hover:border-blue-200 transition-colors">
                                <h4 class="font-bold text-slate-800 flex items-center mb-1">
                                    <i class='bx bx-user-circle text-blue-500 mr-1.5 text-lg'></i> Trabajadores
                                </h4>
                                <p class="text-xs leading-relaxed text-gray-500">
                                    Métricas del personal administrativo y obrero. Incluye distribución por departamentos, estatus laboral y demografía del talento humano.
                                </p>
                            </div>

                            <!-- Entrenadores -->
                            <div class="bg-gray-50 border border-gray-100 rounded-xl p-3 hover:border-blue-200 transition-colors">
                                <h4 class="font-bold text-slate-800 flex items-center mb-1">
                                    <i class='bx bx-stopwatch text-blue-500 mr-1.5 text-lg'></i> Entrenadores
                                </h4>
                                <p class="text-xs leading-relaxed text-gray-500">
                                    Evaluación del cuerpo técnico del municipio, clasificados por disciplinas impartidas, certificaciones y personal a cargo.
                                </p>
                            </div>

                            <!-- Atletas -->
                            <div class="bg-gray-50 border border-gray-100 rounded-xl p-3 hover:border-blue-200 transition-colors">
                                <h4 class="font-bold text-slate-800 flex items-center mb-1">
                                    <i class='bx bx-run text-blue-500 mr-1.5 text-lg'></i> Atletas
                                </h4>
                                <p class="text-xs leading-relaxed text-gray-500">
                                    Análisis del rendimiento y volumen del padrón de atletas. Gráficos de categorización por edades, disciplinas y núcleos de entrenamiento.
                                </p>
                            </div>

                            <!-- Escuelas/Clubes -->
                            <div class="bg-gray-50 border border-gray-100 rounded-xl p-3 hover:border-blue-200 transition-colors">
                                <h4 class="font-bold text-slate-800 flex items-center mb-1">
                                    <i class='bx bx-group text-blue-500 mr-1.5 text-lg'></i> Escuelas / Clubes
                                </h4>
                                <p class="text-xs leading-relaxed text-gray-500">
                                    Control de organizaciones deportivas registradas. Incluye estadísticas de formalización legal, parroquias atendidas e impacto comunitario.
                                </p>
                            </div>
                        </div>

                        <!-- Nota aclaratoria -->
                        <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-3 text-xs text-blue-800 flex items-start">
                            <i class='bx bx-refresh text-lg mr-2 mt-0.5 shrink-0 text-blue-500'></i>
                            <p class="leading-relaxed">
                                <strong>Actualización de Datos:</strong> Todos los gráficos e indicadores reflejados en este módulo se consultan en tiempo real directamente desde la base de datos principal, garantizando reportes precisos para la toma de decisiones.
                            </p>
                        </div>
                    </div>

                    <!-- Pie del Modal -->
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button @click="showHelp = false" type="button" class="w-full sm:w-auto justify-center rounded-lg bg-slate-800 hover:bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition-colors text-center focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">
                            Entendido
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>