<div x-data="{ showHelp: false }">

    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Atletas del Sistema</h2>
            <p class="text-sm text-gray-500 mt-1">Gestión de los atletas de <strong>IMDEBRUZ</strong></p>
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
        <a href="{{ route('personas.atletas.index') }}" wire:navigate 
        class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
            <i class='bx bx-group mr-2 text-lg'></i> Atletas
        </a>
        
        <a href="{{ route('personas.atletas.estadisticas') }}" wire:navigate 
        class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300"
        :class="tema === 'default' || tema === '' ? 'bg-white text-blue-600 shadow-sm' : 'bg-white ' + temas[tema].text + ' shadow-sm'">
            <i class='bx bx-pie-chart mr-2 text-lg opacity-70'></i> Estadísticas
        </a>
    </div>

    <livewire:estadisticas.estadisticas-administracion.atletas />

    {{-- MODAL DE AYUDA --}}
    <div x-show="showHelp" @keydown.escape.window="showHelp = false" class="relative z-[60]" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="showHelp" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm" @click="showHelp = false"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="showHelp" x-transition.scale class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-sky-100 p-2 rounded-lg"><i class='bx bx-pie-chart-alt text-2xl text-sky-600'></i></div>
                            <h3 class="text-xl font-bold text-gray-900">Guía de Estadísticas de Atletas</h3>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="showHelp = false" class="text-gray-400 hover:text-gray-600"><i class='bx bx-x text-3xl'></i></button>
                        </div>
                    </div>

                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto space-y-6">
                        <section>
                            <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2"><i class='bx bx-line-chart text-sky-500'></i> Análisis del Talento Deportivo</h4>
                            <p class="text-sm text-gray-600">Este panel centraliza el perfil integral de los atletas de <strong>IMDEBRUZ</strong>. Evalúa no solo la distribución deportiva, sino su entorno académico, salud y estado legal.</p>
                        </section>

                        <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <h4 class="font-bold text-slate-800 mb-3">¿Qué representa cada métrica?</h4>
                            <div class="grid gap-4">
                                <div class="flex gap-3">
                                    <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-indigo-100 text-indigo-800 uppercase">Crecimiento</span></div>
                                    <p class="text-xs text-gray-600"><strong>Disciplina e Histórico:</strong> Evalúa el volumen de captación de atletas y cuáles deportes tienen mayor demanda en el municipio.</p>
                                </div>
                                <div class="flex gap-3">
                                    <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-rose-100 text-rose-800 uppercase">Perfil</span></div>
                                    <p class="text-xs text-gray-600"><strong>Edades y Academia:</strong> Desglosa a los atletas por categorías (Sub-10, etc.) y nivel académico, vital para la planificación de horarios y programas formativos.</p>
                                </div>
                                <div class="flex gap-3">
                                    <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-teal-100 text-teal-800 uppercase">Logística</span></div>
                                    <p class="text-xs text-gray-600"><strong>Concentración:</strong> Identifica la carga operativa en cada club o escuela y el origen académico de los deportistas.</p>
                                </div>
                                <div class="flex gap-3">
                                    <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-blue-100 text-blue-800 uppercase">Estratégico</span></div>
                                    <p class="text-xs text-gray-600"><strong>Legal y Asistencia:</strong> Monitorea el porcentaje de representación legal formalizada, la tendencia de asistencia para prevenir deserción y la retención histórica de talentos en la institución.</p>
                                </div>
                                <div class="flex gap-3">
                                    <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-red-100 text-red-800 uppercase">Salud</span></div>
                                    <p class="text-xs text-gray-600"><strong>Alerta Médica:</strong> Muestra la prevalencia de alergias reportadas, una métrica crucial para la prevención de riesgos médicos durante actividades.</p>
                                </div>
                            </div>
                        </section>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="showHelp = false" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-bold rounded-lg shadow-sm">Entendido</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>