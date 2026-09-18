<div x-data="{ open: @entangle('open'), showHelp: false }" @keydown.escape.window="showHelp ? showHelp = false : open = false">
    
    <div x-show="open" style="display: none" class="fixed inset-0 z-[110] bg-slate-900/10 backdrop-blur-sm transition-opacity"
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
    </div>

    <div x-show="open" style="display: none" class="fixed inset-0 z-[110] flex items-center justify-center p-4 sm:p-6"
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
         
        <div class="bg-white rounded-2xl shadow-2xl transform transition-all w-full max-w-5xl flex flex-col max-h-full overflow-hidden border border-slate-200">
            
            @if($actividad)
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-slate-50 flex-shrink-0">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                            <i class='bx bx-bar-chart-alt-2 text-blue-600'></i> Auditoría de Asistencia
                        </h3>
                        <p class="text-xs font-semibold text-slate-500 mt-0.5 truncate max-w-md sm:max-w-xl">{{ $actividad->titulo }}</p>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        
                        <button @click="showHelp = true" class="flex items-center justify-center h-10 w-10 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-blue-600 hover:border-blue-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este reporte?">
                            <i class='bx bx-help-circle text-2xl'></i>
                        </button>

                        <div x-data="{ openPrint: false, tipoFiltro: 'general', nombreColumna: 'Asistencia', isGenerating: false }" 
                            @click.outside="openPrint = false" 
                            class="relative">
                            
                            <button @click="openPrint = !openPrint" 
                                    class="bg-indigo-600 text-white px-4 py-2 h-10 rounded-lg text-sm font-bold flex items-center gap-2 hover:bg-indigo-700 transition shadow-sm border border-indigo-700">
                                <i class='bx bx-printer text-lg'></i> <span class="hidden sm:inline">Imprimir PDF</span>
                            </button>
                            
                            <div x-show="openPrint" 
                                x-transition:enter="ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="ease-in duration-100"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                style="display: none;" 
                                class="absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-xl border border-slate-200 z-[150] p-4">
                                
                                <h4 class="font-bold text-slate-800 mb-3 text-sm border-b border-slate-100 pb-2 flex items-center gap-2">
                                    <i class='bx bx-cog text-slate-400'></i> Opciones de Impresión
                                </h4>
                                
                                <div class="mb-3">
                                    <label class="block text-xs font-bold text-slate-500 mb-1">¿Qué deseas imprimir?</label>
                                    <select x-model="tipoFiltro" class="w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-slate-50 font-medium">
                                        <option value="general">Todo el Evento (General)</option>
                                        
                                        @if($disciplinaActiva && isset($reporteData[$disciplinaActiva]))
                                            <option value="disciplina">Toda la Disciplina ({{ $reporteData[$disciplinaActiva]['nombre'] }})</option>
                                            
                                            @if(count($reporteData[$disciplinaActiva]['entrenadores']) > 0)
                                                <optgroup label="Imprimir por Entrenador">
                                                    @foreach($reporteData[$disciplinaActiva]['entrenadores'] as $id => $nombre)
                                                        <option value="entrenador_{{ $id }}">Entrenador: {{ $nombre }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endif
                                        @endif
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-xs font-bold text-slate-500 mb-1">Columna Personalizada</label>
                                    <input type="text" x-model="nombreColumna" class="w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-slate-50 font-bold uppercase placeholder-slate-300" placeholder="Ej. Tiempo, Observación...">
                                </div>

                                <button @click="isGenerating = true; $wire.exportarPDF(tipoFiltro, nombreColumna).then(() => { isGenerating = false; openPrint = false; })" 
                                        :disabled="isGenerating"
                                        class="w-full bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold py-2.5 rounded-lg transition-colors flex items-center justify-center shadow-sm disabled:bg-slate-500">
                                    <span x-show="!isGenerating" class="flex items-center gap-2"><i class='bx bxs-file-pdf text-lg text-red-400'></i> Descargar Planilla</span>
                                    <span x-show="isGenerating" class="flex items-center gap-2" style="display: none;"><i class='bx bx-loader-alt animate-spin text-lg'></i> Procesando...</span>
                                </button>
                            </div>
                        </div>

                        <button @click="open = false" type="button" class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-1.5 rounded-lg transition-colors border border-transparent hover:border-red-100">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>
                </div>

                <div class="bg-white border-b border-gray-200 flex overflow-x-auto scrollbar-hide px-2 flex-shrink-0">
                    @foreach($reporteData as $id => $data)
                        <button wire:click="setDisciplina({{ $id }})" 
                                class="px-5 py-3 text-sm font-bold whitespace-nowrap border-b-2 transition-colors flex items-center gap-2 outline-none
                                {{ $disciplinaActiva == $id ? 'border-blue-600 text-blue-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                            <i class='bx bx-medal'></i> {{ $data['nombre'] }}
                            @if(count($data['entregas']) > 0)
                                <span class="bg-blue-100 text-blue-700 py-0.5 px-2 rounded-full text-[10px]">{{ count($data['entregas']) }} Listas</span>
                            @endif
                        </button>
                    @endforeach
                </div>

                <div class="p-4 sm:p-6 overflow-y-auto bg-gray-50 flex-1">
                    
                    @if($disciplinaActiva && isset($reporteData[$disciplinaActiva]))
                        @php 
                            $dataDisc = $reporteData[$disciplinaActiva];
                            $entregas = $dataDisc['entregas']; 
                            $entrenadores = $dataDisc['entrenadores'];
                        @endphp
                        
                        @if(count($entregas) === 0)
                            <div class="text-center py-16 bg-white rounded-xl border border-dashed border-gray-200 shadow-sm">
                                <i class='bx bx-clipboard text-5xl text-gray-300 mb-3'></i>
                                <h4 class="text-lg font-bold text-gray-700">Sin registros todavía</h4>
                                <p class="text-sm text-gray-500 mt-1">Ningún entrenador de <strong>{{ $dataDisc['nombre'] }}</strong> ha pasado asistencia.</p>
                            </div>
                        @else
                            
                            @if(count($entrenadores) > 1)
                                <div class="mb-5 flex flex-col sm:flex-row sm:items-center gap-3 bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
                                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider pl-2 flex items-center gap-1">
                                        <i class='bx bx-filter-alt'></i> Entrenador:
                                    </span>
                                    <div class="flex flex-wrap gap-2">
                                        <button wire:click="setEntrenador('todos')" 
                                                class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors {{ $entrenadorActivo === 'todos' ? 'bg-slate-800 text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 border border-gray-200' }}">
                                            Todos
                                        </button>
                                        @foreach($entrenadores as $idEntrenador => $nombreEntrenador)
                                            <button wire:click="setEntrenador({{ $idEntrenador }})" 
                                                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors {{ $entrenadorActivo == $idEntrenador ? 'bg-slate-800 text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 border border-gray-200' }}">
                                                {{ $nombreEntrenador }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="space-y-6">
                                @foreach($entregas as $entrega)
                                    @if($entrenadorActivo === 'todos' || $entrenadorActivo == $entrega['entrenador_id'])
                                        
                                        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden animate-fade-in">
                                            
                                            <div class="bg-slate-800 px-5 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-3">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white border border-white/20">
                                                        <i class='bx bx-user-pin text-xl'></i>
                                                    </div>
                                                    <div>
                                                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Entrenador Responsable</span>
                                                        <span class="block text-sm font-bold text-white">{{ $entrega['entrenador_nombre'] }}</span>
                                                    </div>
                                                </div>
                                                
                                                <div class="flex items-center gap-4 text-left sm:text-right bg-slate-900/50 p-2 sm:p-0 sm:bg-transparent rounded-lg">
                                                    <div>
                                                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Personas Externas</span>
                                                        <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-400 bg-emerald-400/10 px-2 py-0.5 rounded border border-emerald-400/20">
                                                            <i class='bx bx-group'></i> {{ $entrega['cantidad_externos'] }} Asistentes
                                                        </span>
                                                    </div>
                                                    <div class="border-l border-slate-600 pl-4">
                                                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Marca de Auditoría</span>
                                                        <span class="block text-xs font-semibold text-slate-300"><i class='bx bx-time-five'></i> {{ $entrega['fecha_registro'] }}</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="overflow-x-auto">
                                                <table class="w-full text-left text-sm text-gray-600">
                                                    <thead class="bg-gray-50/80 text-[11px] uppercase font-bold text-gray-500 border-b border-gray-200">
                                                        <tr>
                                                            <th class="px-5 py-3">Atleta Evaluado</th>
                                                            <th class="px-5 py-3 text-center">Estatus</th>
                                                            <th class="px-5 py-3">Nota / Justificación</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-gray-100">
                                                        @foreach($entrega['detalles'] as $detalle)
                                                            <tr class="hover:bg-gray-50/50 transition-colors">
                                                                <td class="px-5 py-3">
                                                                    <div class="flex items-center gap-3">
                                                                        @if($detalle->atleta->persona->foto_perfil)
                                                                            <img src="{{ asset('storage/' . $detalle->atleta->persona->foto_perfil) }}" class="w-8 h-8 rounded-full object-cover border border-gray-200">
                                                                        @else
                                                                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center border border-gray-200 text-gray-400">
                                                                                <i class='bx bx-user'></i>
                                                                            </div>
                                                                        @endif
                                                                        <div>
                                                                            <p class="font-bold text-gray-800 leading-tight">{{ $detalle->atleta->persona->nombre }} {{ $detalle->atleta->persona->apellido }}</p>
                                                                            <p class="text-[10px] text-gray-500 font-medium">CI: {{ $detalle->atleta->persona->cedula ?? 'N/A' }}</p>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="px-5 py-3 text-center">
                                                                    @if($detalle->estatus === 'Presente')
                                                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                                            <i class='bx bx-check'></i> Presente
                                                                        </span>
                                                                    @elseif($detalle->estatus === 'Ausente')
                                                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                                                                            <i class='bx bx-x'></i> Ausente
                                                                        </span>
                                                                    @else
                                                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                                        <i class='bx bx-error'></i> Justificado
                                                                        </span>
                                                                    @endif
                                                                </td>
                                                                <td class="px-5 py-3">
                                                                    @if($detalle->nota_justificacion)
                                                                        <span class="text-[11px] text-gray-600 italic bg-gray-50 px-2 py-1 rounded border border-gray-100 block max-w-xs truncate" title="{{ $detalle->nota_justificacion }}">
                                                                        <i class='bx bx-message-square-dots text-gray-400'></i> {{ $detalle->nota_justificacion }}
                                                                        </span>
                                                                    @else
                                                                        <span class="text-gray-300">-</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            
                                        </div>

                                    @endif
                                @endforeach
                            </div>
                        @endif
                    @endif

                </div>
            @endif
        </div>
    </div>

    <div x-show="showHelp" @keydown.escape.window="showHelp = false"
         class="relative z-[160]" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true" 
         style="display: none;">
        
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
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-100 p-2 rounded-lg flex items-center justify-center">
                                <i class='bx bx-help-circle text-2xl text-blue-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía de Auditoría de Asistencia</h3>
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

                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
                        <div class="space-y-6">
                            
                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <i class='bx bx-search-alt-2 text-blue-500'></i> Estructura del Reporte
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Este módulo te permite auditar de manera exacta los pases de lista. La información está organizada en la parte superior por <strong>Pestañas Deportivas</strong>. Al entrar a una disciplina, si hay varios entrenadores que pasaron lista, aparecerá automáticamente un filtro para que puedas ver el registro de uno específico.
                                </p>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-4">Estados de Evaluación y Auditoría</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="bg-white p-4 border border-gray-100 rounded-lg shadow-sm">
                                        <p class="text-xs text-gray-600 leading-relaxed mb-3">En la tabla de cada entrenador verás la condición real de cada atleta durante el evento:</p>
                                        <ul class="space-y-2 text-xs">
                                            <li class="flex items-center gap-2"><span class="bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded font-bold"><i class='bx bx-check'></i> Presente</span> Asistió y participó.</li>
                                            <li class="flex items-center gap-2"><span class="bg-red-100 text-red-700 px-2 py-0.5 rounded font-bold"><i class='bx bx-x'></i> Ausente</span> No se presentó.</li>
                                            <li class="flex items-center gap-2"><span class="bg-amber-100 text-amber-700 px-2 py-0.5 rounded font-bold"><i class='bx bx-error'></i> Justificado</span> Faltó con motivo válido (incluye nota médica o justificación visible en la última columna).</li>
                                        </ul>
                                    </div>

                                    <div class="bg-white p-4 border border-gray-100 rounded-lg shadow-sm flex flex-col justify-center">
                                        <div class="mb-3">
                                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Marca de Auditoría</span>
                                            <p class="text-xs text-gray-600 leading-relaxed">
                                                En la barra oscura de cada lista verás la <strong>fecha y hora exacta</strong> en la que el sistema selló el registro, brindando total transparencia.
                                            </p>
                                        </div>
                                        <div>
                                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Personas Externas</span>
                                            <p class="text-xs text-gray-600 leading-relaxed">
                                                Es la estimación de público, padres o atletas de otras comunidades que el entrenador logró reunir durante el evento.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <i class='bx bxs-file-pdf text-red-500'></i> Reportes en PDF
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed mb-3">
                                    Al hacer clic en el botón <strong>"Imprimir PDF"</strong>, el sistema te pedirá que escribas un nombre para la <em>Columna Personalizada</em>. Esta función es clave para generar formatos de trabajo multiuso:
                                </p>
                                <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl text-sm text-blue-900">
                                    <ul class="space-y-3">
                                        <li><i class='bx bx-check-circle text-blue-500 mr-1'></i> <strong>Para Archivar Asistencias:</strong> Escribe la palabra <span class="bg-white font-bold px-2 py-0.5 rounded border border-blue-200">Asistencia</span> o <span class="bg-white font-bold px-2 py-0.5 rounded border border-blue-200">Estatus</span>. El PDF se descargará lleno con las palabras PRESENTE, AUSENTE o JUSTIFICADO.</li>
                                        <li><i class='bx bx-edit text-blue-500 mr-1'></i> <strong>Para Trabajar en Cancha:</strong> Escribe palabras como <span class="bg-white font-bold px-2 py-0.5 rounded border border-blue-200">Tiempo</span>, <span class="bg-white font-bold px-2 py-0.5 rounded border border-blue-200">Firma</span> o <span class="bg-white font-bold px-2 py-0.5 rounded border border-blue-200">Peso</span>. El PDF se descargará con las columnas del final totalmente en blanco para que el entrenador pueda anotar los resultados a mano durante la actividad.</li>
                                    </ul>
                                </div>
                            </section>

                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="showHelp = false" type="button" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                            Entendido
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>