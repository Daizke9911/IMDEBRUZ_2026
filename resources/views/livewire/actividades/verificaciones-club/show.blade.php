<div class="max-w-6xl mx-auto">
    
    {{-- CABECERA Y NAVEGACIÓN --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Detalles de Verificación</h2>
            <p class="text-sm text-gray-500 mt-1">Expediente de inspección técnica N° {{ str_pad($acta->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>
        <div class="flex space-x-3">
            <button wire:click="generarPDF" class="bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm" wire:loading.attr="disabled">
                <i class='bx bxs-file-pdf mr-2 text-lg'></i>
                <span wire:loading.remove wire:target="generarPDF">Exportar Acta</span>
                <span wire:loading wire:target="generarPDF"><i class='bx bx-loader-alt animate-spin mr-2'></i> Generando...</span>
            </button>
            <a href="{{ route('actividades.verificaciones.edit', $acta->id) }}" class="bg-blue-50 text-blue-600 border border-blue-200 hover:bg-blue-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm" wire:navigate>
                <i class='bx bx-edit mr-2'></i> Editar Acta
            </a>
            <button 
                x-data 
                @click="window.history.length > 2 ? window.history.back() : Livewire.navigate('{{ route('dashboard') }}')" 
                class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
                <i class='bx bx-arrow-back mr-2 text-lg'></i>
                Volver
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- COLUMNA IZQUIERDA: DATOS DEL ACTA (Ocupa 2/3) --}}
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex items-center">
                    <i class='bx bx-file text-2xl text-teal-600 mr-3'></i>
                    <h3 class="text-lg font-bold text-gray-800">Información de la Visita</h3>
                </div>
                
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Fecha de Inspección</span>
                        <div class="flex items-center text-gray-900 font-medium">
                            <i class='bx bx-calendar text-teal-500 mr-2 text-lg'></i>
                            {{ \Carbon\Carbon::parse($acta->fecha_visita)->format('d \d\e F \d\e Y') }}
                        </div>
                    </div>
                    
                    <div>
                        <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Comunidad Visitada</span>
                        <div class="flex items-center text-gray-900 font-medium">
                            <i class='bx bx-map text-teal-500 mr-2 text-lg'></i>
                            {{ $acta->comunidad->comunidad ?? 'Comunidad no registrada' }}
                        </div>
                    </div>

                    <div>
                        <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Disciplina Verificada</span>
                        <div class="flex items-center text-gray-900 font-medium">
                            <i class='bx bx-run text-teal-500 mr-2 text-lg'></i>
                            {{ $acta->disciplina->nombre_disciplina ?? 'No especificada' }}
                        </div>
                    </div>

                    <div class="col-span-1 md:col-span-2 mt-2">
                        <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Observaciones y Novedades</span>
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 text-gray-700 text-sm whitespace-pre-line">
                            {{ $acta->observaciones ?: 'No se registraron observaciones durante la visita.' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex items-center">
                    <i class='bx bx-pen text-2xl text-teal-600 mr-3'></i>
                    <h3 class="text-lg font-bold text-gray-800">Firmas y Responsables</h3>
                </div>
                
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-blue-50 border border-blue-100 p-4 rounded-lg">
                        <span class="block text-[10px] font-bold text-blue-800 uppercase tracking-wider mb-1">Auditor / Visitador</span>
                        <p class="font-bold text-gray-900">{{ $acta->visitador_nombre }}</p>
                        <p class="text-xs text-blue-600 mt-1">Representante de IMDEBRUZ</p>
                    </div>

                    <div class="bg-gray-50 border border-gray-200 p-4 rounded-lg">
                        <span class="block text-[10px] font-bold text-gray-600 uppercase tracking-wider mb-1">Representante del Club</span>
                        <p class="font-bold text-gray-900">{{ $acta->representante_club_nombre ?: 'No especificado' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Firmante por la comunidad</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- COLUMNA DERECHA: CLUB Y AUDITORÍA DE SISTEMA (Ocupa 1/3) --}}
        <div class="lg:col-span-1 space-y-6">
            
            {{-- TARJETA DEL CLUB --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-emerald-50 px-6 py-4 border-b border-emerald-100 flex items-center justify-between">
                    <div class="flex items-center">
                        <i class='bx bx-building-house text-2xl text-emerald-600 mr-3'></i>
                        <h3 class="text-base font-bold text-emerald-900">Club Inspeccionado</h3>
                    </div>
                </div>
                
                <div class="p-6 text-center">
                    <div class="h-20 w-20 mx-auto bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mb-4 border-4 border-white shadow-sm">
                        <i class='bx bxs-shield text-4xl'></i>
                    </div>
                    
                    <h4 class="text-xl font-bold text-gray-900 mb-1">{{ $acta->escuelaClub->nombre_escuela ?? 'Club Eliminado' }}</h4>
                    
                    @if($acta->escuelaClub)
                        <div class="mt-6">
                            {{-- Ajusta la ruta a 'clubes.show' o 'escuelas.show' según tu archivo web.php --}}
                            <a href="{{ route('actividades.escuelas.show', $acta->escuela_club_id) }}" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center justify-center shadow-sm" wire:navigate>
                                <i class='bx bx-id-card mr-2'></i> Ver Perfil Completo del Club
                            </a>
                        </div>
                    @else
                        <div class="mt-4 p-3 bg-red-50 text-red-600 text-xs rounded-lg border border-red-100">
                            Este club fue eliminado de la base de datos.
                        </div>
                    @endif
                </div>
            </div>

            {{-- TARJETA DE AUDITORÍA DEL SISTEMA --}}
            <div class="bg-slate-800 rounded-xl shadow-sm overflow-hidden text-white">
                <div class="px-6 py-4 border-b border-slate-700 flex items-center">
                    <i class='bx bx-history text-xl text-slate-400 mr-3'></i>
                    <h3 class="text-sm font-bold">Registro de Sistema</h3>
                </div>
                
                <div class="p-6 text-sm">
                    <p class="text-slate-400 mb-1">Transcrito en el sistema por:</p>
                    <div class="flex items-center mb-4">
                        @if($acta->registradoPor)
                            <div class="h-8 w-8 rounded-full bg-slate-600 flex items-center justify-center mr-3">
                                <span class="font-bold text-xs">{{ substr($acta->registradoPor->persona->nombre, 0, 1) }}{{ substr($acta->registradoPor->persona->apellido, 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="font-bold">{{ $acta->registradoPor->persona->nombre }} {{ $acta->registradoPor->persona->apellido }}</p>
                                <p class="text-xs text-slate-400">CI: {{ $acta->registradoPor->persona->cedula }}</p>
                            </div>
                        @else
                            <div class="text-slate-400 italic">Usuario Desconocido</div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-slate-700">
                        <p class="text-slate-400 mb-1">Fecha de Registro:</p>
                        <p class="font-medium">{{ $acta->created_at->format('d/m/Y h:i A') }}</p>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>