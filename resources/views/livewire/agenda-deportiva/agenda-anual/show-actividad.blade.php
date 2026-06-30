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
                <!-- CABECERA DEL MODAL MODIFICADA -->
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <i class='bx bx-info-circle text-blue-600 text-2xl'></i>
                        Detalles de la Actividad
                    </h3>
                    
                    <div class="flex items-center gap-3">
                        
                        <!-- BOTÓN DE IMPRESIÓN (NUEVO) -->
                        <button wire:click="exportarPDF" 
                                wire:loading.attr="disabled"
                                class="bg-indigo-600 text-white px-3 py-1.5 rounded text-xs font-bold flex items-center gap-1.5 hover:bg-indigo-700 transition shadow-sm disabled:bg-slate-400">
                            <span wire:loading.remove wire:target="exportarPDF" class="flex items-center gap-1">
                                <i class='bx bxs-file-pdf text-base'></i> Ficha Técnica
                            </span>
                            <span wire:loading wire:target="exportarPDF" class="flex items-center gap-1">
                                <i class='bx bx-loader-alt animate-spin text-base'></i> Generando...
                            </span>
                        </button>

                        <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                            ESC
                        </span>
                        <button @click="open = false" type="button" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>
                </div>

                <div class="px-6 py-6 max-h-[80vh] overflow-y-auto">
                    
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

                    @if($actividad->subActividades->isNotEmpty())
                        <div class="mt-6 border-t border-gray-100 pt-4">
                            <h5 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <i class='bx bx-git-branch text-blue-600'></i> Fases / Subactividades ({{ $actividad->subActividades->count() }})
                            </h5>
                            <div class="space-y-2">
                                @foreach($actividad->subActividades as $sub)
                                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 flex justify-between items-center">
                                        <div>
                                            <span class="block text-sm font-semibold text-gray-800">{{ $sub->titulo }}</span>
                                            <span class="text-xs text-gray-500">
                                                <i class='bx bx-calendar'></i> {{ $sub->fecha_inicio ? $sub->fecha_inicio->format('d/m/Y') : 'Por definir' }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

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

                    <div class="mb-6 flex flex-col p-5 rounded-xl border {{ $actividad->requiere_asistencia ? 'bg-white shadow-sm border-gray-200' : 'bg-gray-50 border-gray-200' }}">
                        
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 {{ $actividad->requiere_asistencia ? 'bg-blue-100 text-blue-600' : 'bg-gray-200 text-gray-500' }} rounded-full flex items-center justify-center shadow-sm flex-shrink-0">
                                    <i class='bx {{ $actividad->requiere_asistencia ? 'bx-check-shield' : 'bx-shield-x' }} text-2xl'></i>
                                </div>
                                <div>
                                    <h5 class="text-base font-bold text-gray-800 leading-tight">Control de Asistencia</h5>
                                    @if(!$actividad->requiere_asistencia)
                                        <p class="text-xs text-gray-500 mt-1">No se requiere pase de lista para este evento.</p>
                                    @endif
                                </div>
                            </div>

                            @if($actividad->requiere_asistencia && $actividad->agendaAnual && $actividad->agendaAnual->estatus === 'Publicada')
                                <div class="flex-shrink-0">
                                    @if($estadoAsistencia === 'Programado')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200">
                                            <i class='bx bx-time'></i> Programado
                                        </span>
                                    @elseif($estadoAsistencia === 'Abierto')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700 border border-emerald-200 shadow-sm animate-pulse">
                                            <i class='bx bx-lock-open-alt'></i> Registro Abierto
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-red-50 text-red-600 border border-red-100">
                                            <i class='bx bx-lock-alt'></i> Cerrado
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>

                        @if($actividad->requiere_asistencia)
                            @if($actividad->agendaAnual && $actividad->agendaAnual->estatus === 'Publicada')
                                <div class="bg-gray-50 rounded-lg p-4 border border-gray-100 mb-4">
                                    
                                    <div class="flex justify-between items-end mb-2">
                                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Asistencia Global de Atletas</span>
                                        <span class="text-lg font-black text-blue-600 leading-none">{{ $porcentajeGlobal }}%</span>
                                    </div>
                                    
                                    <div class="w-full bg-gray-200 rounded-full h-2 mb-4 shadow-inner overflow-hidden">
                                        <div class="bg-blue-600 h-2 rounded-full transition-all duration-1000" style="width: {{ $porcentajeGlobal }}%"></div>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-3 mt-4">
                                        <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm flex flex-col items-center justify-center text-center">
                                            <span class="text-2xl font-black text-slate-700 leading-none mb-1">{{ $totalAtletasPresentes }}</span>
                                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider flex items-center gap-1"><i class='bx bx-run'></i> Atletas Presentes</span>
                                        </div>
                                        <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm flex flex-col items-center justify-center text-center">
                                            <span class="text-2xl font-black text-emerald-600 leading-none mb-1">{{ $totalExternos }}</span>
                                            <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider flex items-center gap-1"><i class='bx bx-group'></i> P. Externas</span>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3 text-center bg-blue-50 border border-blue-100 rounded-lg py-2">
                                        <span class="text-xs font-bold text-blue-800">
                                            Alcance Total: <span class="text-base">{{ $totalAtletasPresentes + $totalExternos }}</span> Participantes
                                        </span>
                                    </div>
                                </div>

                                <button type="button" 
                                        wire:click="$dispatch('abrir-modal-reporte-asistencia', { actividadId: {{ $actividad->id }} })" 
                                        class="w-full bg-slate-800 hover:bg-slate-900 text-white font-semibold py-2.5 rounded-lg transition-colors flex items-center justify-center gap-2 shadow-sm text-sm">
                                    <i class='bx bx-bar-chart-alt-2 text-lg'></i> Ver Reporte Detallado
                                </button>
                                
                            @else
                                <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 mb-4 flex items-start gap-3">
                                    <i class='bx bx-info-circle text-blue-500 text-xl flex-shrink-0 mt-0.5'></i>
                                    <p class="text-xs font-medium text-blue-800 leading-relaxed">
                                        Esta agenda aún está en <strong>fase de formulación</strong>. Una vez que se publique oficialmente, en este espacio se habilitarán las métricas y los reportes de asistencia en tiempo real.
                                    </p>
                                </div>
                            @endif

                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">
                                    Disciplinas Autorizadas ({{ $actividad->disciplinas->count() }})
                                </span>
                                <div class="flex flex-wrap gap-2">
                                    @forelse($actividad->disciplinas as $disciplina)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-gray-50 text-gray-700 border border-gray-200 capitalize shadow-sm">
                                            {{ $disciplina->nombre_disciplina }}
                                        </span>
                                    @empty
                                        <span class="text-sm text-gray-400 italic">No se asignó ninguna disciplina.</span>
                                    @endforelse
                                </div>
                            </div>
                        @endif
                    </div>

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