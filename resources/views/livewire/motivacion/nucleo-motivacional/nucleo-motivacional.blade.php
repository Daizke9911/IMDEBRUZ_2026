<x-app-layout>
<div x-data="{ showHelp: false }" class="py-5" style="font-family: 'Nunito', sans-serif;">
    <div class="max-w-7xl mx-auto">

        <div wire:ignore>
            <x-tabs.index>
                <x-tabs.link route="motivacion.nucleo-motivacional.index" icon="bx bx-heart">
                    Núcleo Motivacional
                </x-tabs.link>

                <x-tabs.link route="motivacion.nucleo-motivacional.estadisticas" icon="bx bx-pie-chart">
                    Estadísticas
                </x-tabs.link>
            </x-tabs.index>
        </div>

        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 border border-gray-100">
            
            {{-- Encabezado: Título y Botones a la derecha --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                <div class="flex justify-between w-full items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800">Núcleo Motivacional</h2>
                        <p class="text-sm text-slate-500">Gestión de estados de ánimo y energía de los atletas</p>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <button @click="showHelp = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-rose-600 hover:border-rose-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                            <i class='bx bx-info-circle text-xl p-1'></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Buscador estilo IMDEBRUZ --}}
            <div class="mb-6">
                <div class="relative w-full md:w-80">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class='bx bx-search text-gray-400 text-lg'></i>
                    </div>
                    <input 
                        wire:model.live="search" 
                        type="text" 
                        placeholder="Buscar por nombre de atleta..." 
                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    >
                </div>
            </div>

            {{-- Tabla de Datos --}}
            <div class="overflow-x-auto bg-white rounded-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider border-b">Atleta</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wider border-b">Nivel de Energía</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider border-b">Estatus de Ánimo</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider border-b">Comentarios</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider border-b">Fecha y Hora</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wider border-b">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($reportes as $reporte)
                            <tr class="hover:bg-slate-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{-- CORREGIDO: Usando la relación persona para mostrar nombre y apellido --}}
                                    <div class="text-sm font-semibold text-slate-900">
                                        {{ $reporte->persona->nombre ?? 'Sin Asignar' }} {{ $reporte->persona->apellido ?? '' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center">
                                        <div class="w-24 bg-gray-200 rounded-full h-2 mr-2">
                                            <div class="h-2 rounded-full {{ $reporte->nivel_id >= 4 ? 'bg-green-500' : ($reporte->nivel_id == 3 ? 'bg-blue-500' : 'bg-red-500') }}" 
                                                 style="width: {{ ($reporte->nivel_id * 20) }}%"></div>
                                        </div>
                                        <span class="text-xs font-medium text-gray-600">{{ $reporte->nivel_id * 20 }}%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $reporte->nivel_id >= 4 ? 'bg-green-100 text-green-800' : ($reporte->nivel_id == 3 ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $reporte->nivel_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    <div class="max-w-xs truncate" title="{{ $reporte->comentario }}">
                                        {{ $reporte->comentario ?? 'Sin observaciones' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                    {{ $reporte->created_at->format('d/m/Y h:i A') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    {{-- CORREGIDO: Apuntando a la ruta de estadísticas con el ID de la persona --}}
                                    <a href="{{ route('motivacion.nucleo-motivacional.estadisticas', ['atletaSeleccionado' => $reporte->persona_id]) }}" 
                                       class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 px-3 py-1.5 rounded-lg transition-all duration-200"
                                       title="Ver rendimiento gráfico de {{ $reporte->persona->nombre ?? 'Atleta' }}">
                                        <i class='bx bx-bar-chart-alt-2 text-base'></i>
                                        <span class="font-bold">Ver Rendimiento</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                    No se encontraron reportes de motivación actualmente.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            <div class="mt-4">
                {{ $reportes->links() }}
            </div>
        </div>

        {{-- MODAL DE AYUDA GENÉRICO --}}
        <div x-show="showHelp" @keydown.escape.window="showHelp = false"
             class="relative z-[60]" 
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
                         class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                        
                        {{-- Header del Modal --}}
                        <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <div class="bg-rose-100 p-2 rounded-lg">
                                    <i class='bx bx-heart text-2xl text-rose-600'></i>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900">Guía: El Corazón de Nuestro Equipo</h3>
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
                                
                                {{-- Sección 1: Descripción General --}}
                                <section>
                                    <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                        <i class='bx bx-group text-rose-500'></i> El Pulso Emocional de los Atletas
                                    </h4>
                                    <p class="text-sm text-gray-600 leading-relaxed">
                                        Este espacio es un refugio para comprender lo que ocurre en el interior de cada talento. <strong>A través de su aplicación móvil, los atletas nos comparten diariamente cómo se sienten, sus frustraciones y su nivel de vitalidad</strong>. Desde este panel web, abrazamos esa información para cuidarlos mejor, mientras que los entrenadores pueden acompañarlos más de cerca leyendo estas emociones desde sus propios teléfonos.
                                    </p>
                                </section>

                                {{-- Sección 2: Indicadores de Energía --}}
                                <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                    <h4 class="font-bold text-slate-800 mb-3">Escuchando su Energía Interior</h4>
                                    <div class="grid gap-3">
                                        <div class="flex gap-3">
                                            <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-green-100 text-green-800 uppercase">Plenitud (80% - 100%)</span></div>
                                            <p class="text-xs text-gray-600">El atleta se siente pletórico y con el ánimo por todo lo alto. Es el momento perfecto para retarlo con cariño y aprovechar esa chispa para superar sus límites.</p>
                                        </div>
                                        <div class="flex gap-3">
                                            <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-blue-100 text-blue-800 uppercase">Equilibrio (60%)</span></div>
                                            <p class="text-xs text-gray-600">El atleta está en su centro, ni desbordado ni agotado. Es un estado de serenidad ideal para rutinas de mantenimiento, acompañándolo para que esa tranquilidad se mantenga constante.</p>
                                        </div>
                                        <div class="flex gap-3">
                                            <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-red-100 text-red-800 uppercase">Alerta de Cuidado (< 60%)</span></div>
                                            <p class="text-xs text-gray-600">Un pequeño aviso que pide pausa. El atleta manifiesta agotamiento físico o pesadumbre emocional. Aquí es vital leer sus <strong>comentarios</strong> con empatía y considerar un descanso para proteger su bienestar mental y corporal.</p>
                                        </div>
                                    </div>
                                </section>

                                {{-- Sección 3: Nota de Advertencia --}}
                                <div class="flex gap-3 p-3 bg-rose-50 border border-rose-100 rounded-lg">
                                    <i class='bx bx-line-chart text-xl text-rose-600'></i>
                                    <p class="text-xs text-rose-800 leading-tight">
                                        <strong>Acompañando su Evolución:</strong> Más que porcentajes, son historias. Al hacer clic en <strong>"Ver Rendimiento"</strong>, podrás visualizar el viaje emocional del atleta a través del tiempo, permitiéndonos estar ahí en sus momentos de fragilidad y celebrar juntos sus días de mayor luz.
                                    </p>
                                </div>

                            </div>
                        </div>
                        
                        {{-- Footer --}}
                        <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                            <button @click="showHelp = false" type="button" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                                Comprendido
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        
    </div>
</div>
</x-app-layout>