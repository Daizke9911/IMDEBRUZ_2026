<div class="max-w-5xl mx-auto p-4 sm:p-6 lg:p-8">
    
    <!-- ENCABEZADO Y BOTONES DE ACCIÓN -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
                <i class='bx bx-id-card text-teal-600'></i> Expediente del Logro
            </h2>
            <p class="text-sm text-gray-500 mt-1">Detalles inmutables del éxito deportivo registrado.</p>
        </div>
        
        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <button 
                x-data 
                @click="window.history.length > 2 ? window.history.back() : Livewire.navigate('{{ route('dashboard') }}')" 
                class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
                <i class='bx bx-arrow-back mr-2 text-lg'></i>
                Volver
            </button>

            <button wire:click="generarFichaPdf" wire:loading.attr="disabled" class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg shadow-sm transition-colors flex items-center gap-2 w-full sm:w-auto justify-center">
                <span wire:loading.remove wire:target="generarFichaPdf" class="flex items-center"><i class='bx bxs-file-pdf mr-1'></i> Imprimir Ficha</span>
                <span wire:loading wire:target="generarFichaPdf" class="flex items-center"><i class='bx bx-loader-alt animate-spin mr-1'></i> Generando...</span>
            </button>
            
            <button wire:click="$dispatch('editar-logro', { id: {{ $logro->id }} })" class="bg-teal-600 hover:bg-teal-700 text-white font-medium py-2 px-4 rounded-lg shadow-sm transition-colors flex items-center gap-2 w-full sm:w-auto justify-center">
                <i class='bx bx-edit'></i> Editar Registro
            </button>
        </div>
    </div>

    <!-- TARJETA PRINCIPAL: EL LOGRO (HERO) -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        <div class="bg-gradient-to-r {{ $logro->tipo_logro === 'club' ? 'from-indigo-800 to-indigo-900' : 'from-slate-800 to-slate-900' }} p-8 text-center relative overflow-hidden transition-colors">
            <i class='bx bx-trophy absolute -right-10 -bottom-10 text-[15rem] text-white opacity-5'></i>
            
            <div class="relative z-10 flex flex-col items-center">
                <div class="w-20 h-20 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center mb-4 border border-white/20 shadow-inner">
                    <i class='bx bx-medal text-5xl text-yellow-400'></i>
                </div>
                
                <h1 class="text-3xl font-black text-white mb-2">{{ $logro->titulo }}</h1>
                
                <div class="flex flex-wrap justify-center gap-3 mt-3">
                    @if($logro->tipo_logro === 'club')
                        <span class="px-3 py-1 bg-indigo-400/20 text-indigo-100 border border-indigo-400/30 rounded-full text-xs font-bold tracking-wider uppercase flex items-center shadow-sm">
                            <i class='bx bx-shield-quarter mr-1'></i> Éxito Institucional
                        </span>
                    @endif
                    <span class="px-3 py-1 bg-yellow-400/20 text-yellow-300 border border-yellow-400/30 rounded-full text-xs font-bold tracking-wider uppercase flex items-center shadow-sm">
                        <i class='bx bx-star mr-1'></i> {{ $logro->posicion->nombre ?? 'N/A' }}
                    </span>
                    <span class="px-3 py-1 bg-white/10 text-white border border-white/20 rounded-full text-xs font-bold tracking-wider uppercase flex items-center shadow-sm" style="border-color: {{ $logro->nivel->color_hex ?? '#ffffff33' }}">
                        <i class='bx bx-layer mr-1'></i> {{ $logro->nivel->nombre ?? 'N/A' }}
                    </span>
                    <span class="px-3 py-1 bg-white/10 text-white border border-white/20 rounded-full text-xs font-bold tracking-wider uppercase flex items-center shadow-sm">
                        <i class='bx bx-calendar mr-1'></i> {{ $logro->fecha_obtencion->format('d/m/Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- CUADRÍCULA DE DETALLES -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- COLUMNA IZQUIERDA: PROTAGONISTAS -->
        <div class="space-y-6">
            
            <!-- SECCIÓN CONDICIONAL: CLUB O ATLETA -->
            @if($logro->tipo_logro === 'club')
                <!-- Club / Institucional -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 relative overflow-hidden group hover:border-indigo-300 transition-colors flex flex-col">
                    <div class="absolute top-0 left-0 w-1 h-full bg-indigo-500"></div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 flex items-center"><i class='bx bx-buildings text-lg mr-1 text-gray-400'></i> Organización Protagonista</h3>
                    
                    <div class="flex items-center gap-4 mb-5 flex-1">
                        <div class="h-14 w-14 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-2xl border border-indigo-100 shadow-sm">
                            <i class='bx bx-shield-quarter'></i>
                        </div>
                        <div>
                            <p class="text-lg font-bold text-slate-800">{{ $logro->escuelaClub->nombre_escuela ?? 'Organización no encontrada' }}</p>
                            @if($logro->disciplina)
                                <p class="text-sm text-indigo-600 font-bold mt-0.5"><i class='bx bx-purchase-tag'></i> {{ $logro->disciplina->nombre }}</p>
                            @else
                                <p class="text-sm text-gray-500 font-medium">Logro Global del Club</p>
                            @endif
                        </div>
                    </div>

                    @if($logro->atletas->count() > 0)
                        <div class="mb-4 pt-4 border-t border-gray-100">
                            <p class="text-[10px] font-bold text-indigo-800 uppercase tracking-wider mb-2">Plantilla Involucrada ({{ $logro->atletas->count() }}):</p>
                            <div class="flex flex-wrap gap-2 max-h-24 overflow-y-auto">
                                @foreach($logro->atletas as $atleta)
                                    <span class="bg-white border border-indigo-100 text-indigo-700 text-[10px] font-bold px-2 py-1 rounded shadow-sm">
                                        {{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Botón de Redirección Club -->
                    <div class="pt-4 border-t border-gray-100 flex justify-end">
                        @if($logro->escuelaClub && !$logro->escuelaClub->trashed())
                            <a href="{{ route('actividades.escuelas.show', $logro->escuela_club_id) }}" wire:navigate class="text-sm text-indigo-600 hover:text-indigo-800 font-bold flex items-center transition-colors group-hover:underline">
                                Visitar organización <i class='bx bx-right-arrow-alt ml-1 text-lg group-hover:translate-x-1 transition-transform'></i>
                            </a>
                        @else
                            <span class="text-xs text-red-500 font-bold flex items-center bg-red-50 px-2 py-1 rounded border border-red-100 shadow-sm">
                                <i class='bx bx-error-circle mr-1 text-sm'></i> Club dado de baja
                            </span>
                        @endif
                    </div>
                </div>
            @else
                <!-- Atleta Individual -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 relative overflow-hidden group hover:border-teal-300 transition-colors flex flex-col">
                    <div class="absolute top-0 left-0 w-1 h-full bg-teal-500"></div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 flex items-center"><i class='bx bx-run text-lg mr-1 text-gray-400'></i> Atleta Protagonista</h3>
                    
                    @if($logro->atletas->count() > 0)
                        @php $atletaP = $logro->atletas->first(); @endphp
                        <div class="flex items-center gap-4 mb-5 flex-1">
                            <div class="h-14 w-14 rounded-full bg-teal-50 flex items-center justify-center text-teal-600 font-bold text-xl border border-teal-100 shadow-sm">
                                {{ substr($atletaP->persona->nombre, 0, 1) }}{{ substr($atletaP->persona->apellido, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-lg font-bold text-slate-800">{{ $atletaP->persona->nombre }} {{ $atletaP->persona->apellido }}</p>
                                <p class="text-sm text-gray-500 font-medium">C.I: {{ strtoupper($atletaP->persona->nacionalidad->nombre_nacionalidad ?? 'V') }}-{{ $atletaP->persona->cedula }}</p>
                            </div>
                        </div>

                        <!-- Botón de Redirección Atleta -->
                        <div class="pt-4 border-t border-gray-100 flex justify-end">
                            @if(!$atletaP->trashed())
                                <a href="{{ route('personas.atletas.show', $atletaP->id) }}" wire:navigate class="text-sm text-teal-600 hover:text-teal-800 font-bold flex items-center transition-colors group-hover:underline">
                                    Ver expediente completo <i class='bx bx-right-arrow-alt ml-1 text-lg group-hover:translate-x-1 transition-transform'></i>
                                </a>
                            @else
                                <span class="text-xs text-red-500 font-bold flex items-center bg-red-50 px-2 py-1 rounded border border-red-100 shadow-sm">
                                    <i class='bx bx-error-circle mr-1 text-sm'></i> Atleta dado de baja
                                </span>
                            @endif
                        </div>
                    @else
                        <div class="flex-1 flex items-center justify-center py-4">
                            <span class="text-red-500 text-sm font-bold flex items-center"><i class='bx bx-error mr-2 text-xl'></i> Sin atleta vinculado</span>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Entrenador Histórico -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 relative overflow-hidden group hover:border-blue-300 transition-colors flex flex-col">
                <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center"><i class='bx bx-user-pin text-lg mr-1 text-gray-400'></i> Entrenador a Cargo</h3>
                    <span class="bg-blue-50 text-blue-700 text-[10px] font-bold px-2 py-0.5 rounded border border-blue-200 shadow-sm" title="Registro histórico de atribución">Histórico</span>
                </div>
                
                @if($logro->entrenador)
                    <div class="flex items-center gap-4 mb-5 flex-1">
                        <div class="h-14 w-14 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 font-bold text-xl border border-blue-100 shadow-sm">
                            {{ substr($logro->entrenador->persona->nombre, 0, 1) }}{{ substr($logro->entrenador->persona->apellido, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-lg font-bold text-slate-800">{{ $logro->entrenador->persona->nombre }} {{ $logro->entrenador->persona->apellido }}</p>
                            <p class="text-sm text-gray-500 font-medium">Estratega responsable del éxito</p>
                        </div>
                    </div>

                    <!-- Botón de Redirección Entrenador -->
                    <div class="pt-4 border-t border-gray-100 flex justify-end">
                        @if(!$logro->entrenador->trashed())
                            <a href="{{ route('personas.entrenadores.show', $logro->entrenador->persona->id) }}" wire:navigate class="text-sm text-blue-600 hover:text-blue-800 font-bold flex items-center transition-colors group-hover:underline">
                                Ver perfil del entrenador <i class='bx bx-right-arrow-alt ml-1 text-lg group-hover:translate-x-1 transition-transform'></i>
                            </a>
                        @else
                            <span class="text-xs text-red-500 font-bold flex items-center bg-red-50 px-2 py-1 rounded border border-red-100 shadow-sm">
                                <i class='bx bx-error-circle mr-1 text-sm'></i> Entrenador dado de baja
                            </span>
                        @endif
                    </div>
                @else
                    <div class="flex-1 flex items-center justify-center py-4">
                        <span class="text-gray-400 text-sm font-medium italic">Sin entrenador asignado en el historial.</span>
                    </div>
                @endif
            </div>

        </div>

        <!-- COLUMNA DERECHA: CONTEXTO Y DESCRIPCIÓN -->
        <div class="space-y-6">
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 h-full flex flex-col">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 flex items-center"><i class='bx bx-map-alt text-lg mr-1 text-gray-400'></i> Contexto Deportivo</h3>
                
                <div class="flex-1">
                    @if($logro->actividad)
                        <div class="bg-slate-50 rounded-lg p-4 border border-slate-100 mb-4">
                            <p class="text-xs text-gray-500 font-bold uppercase mb-1">Evento de la Agenda Anual</p>
                            <p class="text-slate-800 font-medium flex items-start gap-2">
                                <i class='bx bx-calendar-event text-teal-600 mt-0.5'></i> 
                                <span>{{ $logro->actividad->titulo }} <br> <span class="text-xs text-gray-500 font-normal">Agenda Año {{ $logro->actividad->agendaAnual->anio ?? 'N/A' }}</span></span>
                            </p>
                        </div>
                    @else
                        <div class="bg-slate-50 rounded-lg p-4 border border-slate-100 border-dashed mb-4 flex items-center gap-2">
                            <i class='bx bx-info-circle text-gray-400 text-xl'></i>
                            <p class="text-sm text-gray-600">Este logro es <strong>independiente</strong> y no está vinculado a ningún evento de la Agenda Anual institucional.</p>
                        </div>
                    @endif

                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase mb-2">Notas y Descripción Adicional</p>
                        @if($logro->descripcion)
                            <div class="text-sm text-slate-700 bg-white p-4 rounded-lg border border-gray-100 leading-relaxed whitespace-pre-line shadow-sm">
                                {{ $logro->descripcion }}
                            </div>
                        @else
                            <p class="text-sm text-gray-400 italic">No se agregaron notas adicionales ni marcas de tiempo para este logro.</p>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL DE EDICIÓN -->
    <livewire:motivacion.logros.edit />
    
</div>