<div x-data="{ showHelp: false }">

    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Entrenadores del Sistema</h2>
            <p class="text-sm text-gray-500 mt-1">Gestión de los entrenadores de <strong>IMDEBRUZ</strong></p>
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
        <a href="{{ route('personas.entrenadores.index') }}" wire:navigate 
        class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
            <i class='bx bx-group mr-2 text-lg'></i> Entrenadores
        </a>
        
        <a href="{{ route('personas.entrenadores.estadisticas') }}" wire:navigate 
        class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300"
        :class="tema === 'default' || tema === '' ? 'bg-white text-blue-600 shadow-sm' : 'bg-white ' + temas[tema].text + ' shadow-sm'">
            <i class='bx bx-pie-chart mr-2 text-lg opacity-70'></i> Estadísticas
        </a>
    </div>

    <livewire:estadisticas.estadisticas-administracion.entrenadores />

    {{-- MODAL DE AYUDA (Estadísticas de Entrenadores) --}}
    <div x-show="showHelp" @keydown.escape.window="showHelp = false"
         class="relative z-[60]" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true" 
         style="display: none;">
        
        {{-- Backdrop --}}
        <div x-show="showHelp" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="showHelp = false"
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                    
                    {{-- Header del Modal --}}
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-sky-100 p-2 rounded-lg">
                                <i class='bx bx-pie-chart-alt text-2xl text-sky-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía de Estadísticas de Entrenadores</h3>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="showHelp = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                                <i class='bx bx-x text-3xl'></i>
                            </button>
                        </div>
                    </div>

                    {{-- Contenido --}}
                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
                        <div class="space-y-6">
                            {{-- Descripción General --}}
                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <i class='bx bx-line-chart text-sky-500'></i> Análisis del Personal Técnico
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Este panel agrupa los datos clave referentes a los instructores y entrenadores de <strong>IMDEBRUZ</strong>. Ayuda a la directiva a visualizar la carga operativa, el alcance en las comunidades y el perfil demográfico del cuerpo técnico.
                                </p>
                            </section>

                            {{-- Guía de Gráficos --}}
                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-3">¿Qué representa cada métrica?</h4>
                                <div class="grid gap-4">
                                    {{-- Distribución e Histórico --}}
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-indigo-100 text-indigo-800 uppercase">Crecimiento</span></div>
                                        <p class="text-xs text-gray-600"><strong>Distribución e Histórico:</strong> Muestra la cantidad de personal asignado a cada disciplina deportiva y el flujo de nuevos ingresos en la plataforma a través del tiempo.</p>
                                    </div>
                                    {{-- Perfil --}}
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-emerald-100 text-emerald-800 uppercase">Perfil</span></div>
                                        <p class="text-xs text-gray-600"><strong>Experiencia y Edad:</strong> Muestra la madurez del cuerpo técnico. Identifica si el personal es predominantemente novato o experimentado, lo cual es vital para planificar programas de formación y relevo generacional.</p>
                                    </div>
                                    {{-- Operatividad --}}
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-orange-100 text-orange-800 uppercase">Operatividad</span></div>
                                        <p class="text-xs text-gray-600"><strong>Carga y Cobertura:</strong> Lista a los instructores con mayor volumen de atletas bajo su tutela (detectando sobrecarga) y muestra qué Escuelas o Clubes reciben más apoyo logístico.</p>
                                    </div>
                                    {{-- Actividad --}}
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-amber-100 text-amber-800 uppercase">Sistema</span></div>
                                        <p class="text-xs text-gray-600"><strong>Top Actividad:</strong> Mide las interacciones directas (actualizaciones, creación de registros) de los entrenadores dentro del sistema informático.</p>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                    
                    {{-- Footer --}}
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="showHelp = false" type="button" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                            Entendido
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>