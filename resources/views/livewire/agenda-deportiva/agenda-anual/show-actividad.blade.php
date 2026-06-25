<div x-data="{ open: @entangle('open') }" @keydown.escape.window="open = false">
    
    <div x-show="open" 
         style="display: none"
         class="fixed inset-0 z-[100] bg-gray-900/10 transition-opacity backdrop-blur-sm"
         x-transition:enter="ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0">
    </div>

    <div x-show="open" 
         style="display: none"
         @click.self="open = false" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-0"
         x-transition:enter="ease-out duration-300" 
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
         x-transition:leave="ease-in duration-200" 
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
         
        <div class="bg-white rounded-xl shadow-xl transform transition-all sm:max-w-2xl w-full overflow-hidden">
            
            @if($actividad)
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <i class='bx bx-info-circle text-blue-600 text-2xl'></i>
                        Detalles de la Actividad
                    </h3>
                    <div class="flex items-center gap-3">
                        <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                            ESC
                        </span>
                        <button @click="open = false" type="button" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>
                </div>

                <div class="px-6 py-6 max-h-[80vh] overflow-y-auto">
                    
                    @if($actividad->padre)
                        <div class="mb-5 bg-sky-50 p-4 rounded-xl border border-sky-100 flex items-start gap-3">
                            <div class="w-10 h-10 bg-sky-100 rounded-full flex items-center justify-center text-sky-600 shadow-sm flex-shrink-0 mt-0.5">
                                <i class='bx bx-subdirectory-right text-2xl'></i>
                            </div>
                            <div>
                                <span class="block text-xs font-bold text-sky-600 uppercase tracking-wider mb-0.5">Subactividad / Fase</span>
                                <span class="block text-sm text-gray-700">Esta actividad pertenece al evento principal: <strong class="text-gray-900">{{ $actividad->padre->titulo }}</strong></span>
                            </div>
                        </div>
                    @else
                        <div class="mb-4 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100 uppercase tracking-wider">
                            <i class='bx bx-star text-sm'></i> Evento Principal
                        </div>
                    @endif

                    <div class="mb-6">
                        <h4 class="text-2xl font-extrabold text-gray-900 mb-3">{{ $actividad->titulo }}</h4>
                        @if($actividad->nomenclatura)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-semibold border"
                                  style="background-color: {{ $actividad->nomenclatura->color_hex }}15; border-color: {{ $actividad->nomenclatura->color_hex }}40; color: {{ $actividad->nomenclatura->color_hex }};">
                                <i class='bx bx-purchase-tag'></i> {{ $actividad->nomenclatura->descripcion }} ({{ $actividad->nomenclatura->codigo }})
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-semibold border bg-gray-100 border-gray-300 text-gray-600">
                                <i class='bx bx-purchase-tag'></i> Sin clasificación
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 flex items-start gap-3">
                            <div class="bg-white p-2 rounded-lg shadow-sm border border-gray-100">
                                <i class='bx bx-calendar text-blue-500 text-xl'></i>
                            </div>
                            <div>
                                <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-0.5">Fecha de Inicio</span>
                                <span class="text-gray-800 font-semibold">
                                    {{ $actividad->fecha_inicio ? $actividad->fecha_inicio->format('d/m/Y') : 'Por definir' }}
                                </span>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 flex items-start gap-3">
                            <div class="bg-white p-2 rounded-lg shadow-sm border border-gray-100">
                                <i class='bx bx-calendar-check text-blue-500 text-xl'></i>
                            </div>
                            <div>
                                <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-0.5">Fecha de Culminación</span>
                                <span class="text-gray-800 font-semibold">
                                    {{ $actividad->fecha_fin ? $actividad->fecha_fin->format('d/m/Y') : 'Por definir' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6 flex flex-col p-4 rounded-xl border {{ $actividad->requiere_asistencia ? 'bg-blue-50/50 border-blue-200' : 'bg-gray-50 border-gray-200' }}">
                        <div class="flex items-start sm:items-center">
                            <div class="flex-shrink-0 mr-4">
                                @if($actividad->requiere_asistencia)
                                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center shadow-sm">
                                        <i class='bx bx-check-shield text-2xl text-blue-600'></i>
                                    </div>
                                @else
                                    <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center shadow-sm">
                                        <i class='bx bx-shield-x text-2xl text-gray-500'></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h5 class="text-base font-bold {{ $actividad->requiere_asistencia ? 'text-blue-900' : 'text-gray-700' }}">
                                    Control de Asistencia
                                </h5>
                                <p class="text-sm mt-0.5 {{ $actividad->requiere_asistencia ? 'text-blue-700' : 'text-gray-500' }}">
                                    {{ $actividad->requiere_asistencia 
                                        ? 'Los entrenadores de las disciplinas autorizadas deben registrar la asistencia de sus atletas en este evento.' 
                                        : 'No se requiere pase de lista para esta actividad.' }}
                                </p>
                            </div>
                        </div>

                        @if($actividad->requiere_asistencia)
                            <div class="mt-4 pt-4 border-t border-blue-100">
                                <span class="block text-xs font-bold text-blue-800 uppercase tracking-wider mb-2">
                                    Disciplinas Participantes ({{ $actividad->disciplinas->count() }})
                                </span>
                                <div class="flex flex-wrap gap-2">
                                    @forelse($actividad->disciplinas as $disciplina)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-semibold bg-white text-blue-800 border border-blue-200 shadow-sm capitalize">
                                            {{ $disciplina->nombre_disciplina }}
                                        </span>
                                    @empty
                                        <span class="text-sm text-blue-600 italic">No se asignó ninguna disciplina.</span>
                                    @endforelse
                                </div>
                            </div>
                        @endif
                    </div>

                    @if($actividad->subActividades->isNotEmpty())
                        <div class="mb-6 bg-slate-50 border border-slate-200 rounded-xl overflow-hidden">
                            <div class="bg-slate-100/70 px-4 py-3 border-b border-slate-200 flex items-center justify-between">
                                <h5 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                                    <i class='bx bx-sitemap text-slate-500 text-lg'></i> Fases registradas para este evento
                                </h5>
                                <span class="bg-white border border-slate-200 text-slate-700 text-xs font-bold px-2.5 py-0.5 rounded-full shadow-sm">
                                    {{ $actividad->subActividades->count() }}
                                </span>
                            </div>
                            <div class="p-4 space-y-3">
                                @foreach($actividad->subActividades as $sub)
                                    <div class="flex items-center justify-between bg-white p-3 rounded-lg border border-slate-100 shadow-sm relative group hover:border-blue-200 transition-colors">
                                        <div class="w-1.5 h-full bg-indigo-400 absolute left-0 top-0 rounded-l-lg"></div>
                                        
                                        <div class="pl-3">
                                            <span class="block text-sm font-bold text-gray-800">{{ $sub->titulo }}</span>
                                            <span class="text-xs text-gray-500 flex items-center gap-1 mt-1">
                                                <i class='bx bx-calendar'></i> {{ $sub->fecha_inicio ? $sub->fecha_inicio->format('d/m/Y') : 'Por definir' }}
                                            </span>
                                        </div>
                                        
                                        <button type="button" wire:click="$dispatch('abrir-modal-ver-actividad', { actividadId: {{ $sub->id }} })" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors tooltip" title="Ver detalles de esta fase">
                                            <i class='bx bx-right-arrow-circle text-2xl'></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div>
                        <span class="block text-sm font-bold text-gray-700 mb-2">Descripción y Detalles Adicionales</span>
                        @if($actividad->descripcion)
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-sm text-gray-700 leading-relaxed">
                                <div class="ql-editor" style="padding: 0;">
                                    {!! $actividad->descripcion !!}
                                </div>
                            </div>
                        @else
                            <div class="bg-gray-50 p-4 rounded-xl border border-dashed border-gray-200 text-sm text-gray-400 italic text-center">
                                No se agregaron notas o descripciones adicionales para esta actividad.
                            </div>
                        @endif
                    </div>

                </div>

                <div class="px-6 py-4 border-t border-gray-100 flex justify-end bg-gray-50/50 rounded-b-xl">
                    <button type="button" @click="open = false" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors shadow-sm">
                        Cerrar
                    </button>
                </div>
            @endif
        </div>
    </div>
    
</div>