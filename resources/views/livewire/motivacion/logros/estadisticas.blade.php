<div x-data="{ open: false }">
    
    <!-- ENCABEZADO -->
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Métricas y Estadísticas</h2>
            <p class="text-sm text-gray-500 mt-1">Análisis visual del rendimiento deportivo del instituto.</p>
        </div>
        <button @click="open = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo interpretar los datos?">
            <i class='bx bx-info-circle text-xl p-1'></i>
        </button>
    </div>

    <!-- PESTAÑAS DE NAVEGACIÓN -->
    <div class="block lg:flex justify-between border-b border-gray-200 pb-4 mb-6">
        <div class="grid sm:flex max-sm:grid-cols-1 flex-wrap items-center gap-1 bg-gray-100/50 p-1 rounded-xl w-full sm:w-fit shadow-sm">
            <a href="{{ route('motivacion.logros.index') }}" wire:navigate class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200"><i class='bx bx-trophy mr-2 text-lg opacity-70'></i> Logros</a>
            <a href="{{ route('motivacion.logros.ranking') }}" wire:navigate class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200"><i class='bx bx-award mr-2 text-lg opacity-70'></i> Ranking</a>
            <a href="{{ route('motivacion.logros.clasificaciones') }}" wire:navigate class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200"><i class='bx bx-list-ul mr-2 text-lg opacity-70'></i> Niveles y Posiciones</a>
            <a href="{{ route('motivacion.logros.estadisticas') }}" wire:navigate class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold bg-white text-teal-600 shadow-sm transition-all duration-300"><i class='bx bx-pie-chart mr-2 text-lg'></i> Estadísticas</a>
        </div>
    </div>

    <livewire:estadisticas.estadisticas-gestion-deportiva.logros/>

    <!-- MODAL DE AYUDA DE ESTADÍSTICAS -->
    <div x-show="open" @keydown.escape.window="open = false"
         class="relative z-[70]" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true" 
         style="display: none;">
        
        <div x-show="open" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="open = false"
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-teal-100 p-2 rounded-lg">
                                <i class='bx bx-pie-chart-alt-2 text-2xl text-teal-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía de Análisis de Datos</h3>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="open = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                                <i class='bx bx-x text-3xl'></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
                        <div class="space-y-6">
                            
                            <div class="flex gap-3 p-3 bg-indigo-50 border border-indigo-100 rounded-lg">
                                <i class='bx bx-calendar text-xl text-indigo-600'></i>
                                <p class="text-xs text-indigo-800 leading-tight">
                                    <strong>Periodo de Estudio:</strong> Si dejas el filtro en "Todos los años", verás el comportamiento histórico total del instituto. Si seleccionas un año, el panel comparará automáticamente ese periodo con el año inmediatamente anterior (Ej: 2026 vs 2025).
                                </p>
                            </div>

                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-3">
                                    <i class='bx bx-bar-chart text-teal-500'></i> Comprendiendo las Gráficas
                                </h4>
                                <div class="grid gap-4">
                                    <div class="flex gap-3 items-start">
                                        <div class="shrink-0 mt-0.5"><i class='bx bxs-circle text-teal-500 text-[10px]'></i></div>
                                        <p class="text-xs text-gray-600"><strong>Equidad y Nivel:</strong> Los gráficos circulares muestran proporciones. Permiten detectar rápidamente si hay desequilibrio de género en los logros o si el municipio destaca más a nivel regional que nacional.</p>
                                    </div>
                                    <div class="flex gap-3 items-start">
                                        <div class="shrink-0 mt-0.5"><i class='bx bxs-circle text-emerald-500 text-[10px]'></i></div>
                                        <p class="text-xs text-gray-600"><strong>Generación de Relevo (Edades):</strong> Calcula automáticamente qué edad exacta tenía el atleta el día que ganó la medalla. Te ayuda a saber si la fortaleza del instituto está en los jóvenes (desarrollo) o en los adultos (consolidación).</p>
                                    </div>
                                    <div class="flex gap-3 items-start">
                                        <div class="shrink-0 mt-0.5"><i class='bx bxs-circle text-sky-500 text-[10px]'></i></div>
                                        <p class="text-xs text-gray-600"><strong>Evolución Mensual:</strong> Ideal para descubrir la "Temporada Alta" deportiva. Agrupa los logros por mes para que sepas en qué fechas se concentran la mayoría de las competencias y medallas.</p>
                                    </div>
                                </div>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-2">Top 5: Deportes y Protagonistas</h4>
                                <p class="text-xs text-gray-600 leading-relaxed">
                                    Los cuadros de honor filtran a los 5 mejores según los puntos o cantidad de medallas. La barra de progreso de cada persona se calcula tomando al número 1 como el "100%", permitiendo ver qué tan cerca (o lejos) está el resto de alcanzarlo.
                                </p>
                            </section>
                            
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="open = false" type="button" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                            Entendido
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>