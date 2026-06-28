<div x-data="{ showHelp: false }">

    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Actas de Supervición del Sistema</h2>
            <p class="text-sm text-gray-500 mt-1">Historial de inspecciones y visitas a clubes deportivos</p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="flex items-center gap-2">
                {{-- BOTÓN DE AYUDA --}}
                <button @click="showHelp = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                    <i class='bx bx-info-circle text-xl'></i>
                </button>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-1 bg-gray-100/50 p-1 rounded-xl w-fit mb-6 border border-gray-200 shadow-sm">
        <a href="{{ route('actividades.verificaciones.index') }}" wire:navigate 
        class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
            <i class='bx bx-list-check mr-2 text-lg'></i> Superviciones
        </a>
        
        <a href="{{ route('actividades.verificaciones.estadisticas') }}" wire:navigate 
        class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300"
        :class="tema === 'default' || tema === '' ? 'bg-white text-blue-600 shadow-sm' : 'bg-white ' + temas[tema].text + ' shadow-sm'">
            <i class='bx bx-pie-chart mr-2 text-lg opacity-70'></i> Estadísticas
        </a>
    </div>

    <livewire:estadisticas.estadisticas-administracion.escuelas />

    {{-- MODAL DE AYUDA --}}
    <div x-show="showHelp" @keydown.escape.window="showHelp = false" class="relative z-[60]" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="showHelp" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm" @click="showHelp = false"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="showHelp" x-transition.scale class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-cyan-100 p-2 rounded-lg"><i class='bx bx-buildings text-2xl text-cyan-600'></i></div>
                            <h3 class="text-xl font-bold text-gray-900">Guía de Estadísticas de Escuelas y Clubes</h3>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="showHelp = false" class="text-gray-400 hover:text-gray-600"><i class='bx bx-x text-3xl'></i></button>
                        </div>
                    </div>

                    <div class="bg-white px-6 py-6 max-h-[75vh] overflow-y-auto space-y-6">
                        <section>
                            <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2"><i class='bx bx-line-chart text-cyan-500'></i> Inteligencia Administrativa y Territorial</h4>
                            <p class="text-sm text-gray-600">Este panel es el motor de toma de decisiones de <strong>IMDEBRUZ</strong>. Evalúa en tiempo real el cumplimiento legal, el aprovechamiento de los espacios físicos y la calidad de la oferta deportiva comunitaria.</p>
                        </section>

                        <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <h4 class="font-bold text-slate-800 mb-3">Áreas de Análisis</h4>
                            <div class="grid gap-4">
                                {{-- Clasificación --}}
                                <div class="flex gap-3">
                                    <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-fuchsia-100 text-fuchsia-800 uppercase w-20 text-center inline-block">Estructura</span></div>
                                    <p class="text-xs text-gray-600"><strong>Tipo y Madurez:</strong> Visualiza la proporción de Clubes, Escuelas o Ligas, su estatus operativo y la antigüedad (madurez institucional) en el municipio.</p>
                                </div>
                                {{-- Territorio --}}
                                <div class="flex gap-3">
                                    <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-orange-100 text-orange-800 uppercase w-20 text-center inline-block">Espacios</span></div>
                                    <p class="text-xs text-gray-600"><strong>Territorio y Saturación:</strong> Identifica qué comunidades concentran más organizaciones y cuáles instalaciones deportivas están soportando mayor sobrecarga de uso.</p>
                                </div>
                                {{-- Legalidad --}}
                                <div class="flex gap-3">
                                    <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-emerald-100 text-emerald-800 uppercase w-20 text-center inline-block">Riesgo</span></div>
                                    <p class="text-xs text-gray-600"><strong>Constitución y Matriz:</strong> Mide el cumplimiento legal general y clasifica a los clubes en una matriz de riesgo (Activos/Legales vs Inactivos/Ilegales) para priorizar regularizaciones.</p>
                                </div>
                                {{-- Control --}}
                                <div class="flex gap-3">
                                    <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-cyan-100 text-cyan-800 uppercase w-20 text-center inline-block">Control</span></div>
                                    <p class="text-xs text-gray-600"><strong>Auditorías y Rendimiento:</strong> Monitorea el histórico de supervisiones, destaca a los visitadores más activos de IMDEBRUZ y alerta sobre cuántos clubes faltan por inspeccionar.</p>
                                </div>
                                {{-- Capacidad --}}
                                <div class="flex gap-3">
                                    <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-teal-100 text-teal-800 uppercase w-20 text-center inline-block">Capacidad</span></div>
                                    <p class="text-xs text-gray-600"><strong>Densidad y Ratios:</strong> Destaca a los "Clubes Gigantes" (con más atletas) y evalúa la calidad de la atención alertando cuando existen muy pocos entrenadores para muchos atletas.</p>
                                </div>
                                {{-- Diversidad --}}
                                <div class="flex gap-3">
                                    <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-indigo-100 text-indigo-800 uppercase w-20 text-center inline-block">Sociedad</span></div>
                                    <p class="text-xs text-gray-600"><strong>Equidad y Dirigencia:</strong> Analiza la inclusión de género en los clubes más grandes, la variedad de deportes impartidos y el perfil generacional de los presidentes de los clubes.</p>
                                </div>
                            </div>
                        </section>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="showHelp = false" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-bold rounded-lg shadow-sm transition-colors">Entendido</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>