<x-app-layout>
<div class="py-5" style="font-family: 'Nunito', sans-serif;">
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
                    
                    {{-- Grupo de Botones a la derecha --}}
                    {{--<div class="flex items-center gap-3">
                        {{-- Botón de Estadísticas Generales 
                        <a href="{{ route('motivacion.nucleo-motivacional.estadisticas') }}" 
                           class="border border-blue-600 text-blue-600 hover:bg-blue-50 px-4 py-2 rounded-lg flex items-center transition-all shadow-sm font-medium">
                            <i class='bx bx-bar-chart-alt-2 text-xl mr-2'></i>
                            Ver Estadísticas
                        </a>

 
                    </div>--}}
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
                                    <div class="text-sm font-semibold text-slate-900">{{ $reporte->nombre_atleta }}</div>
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
                                {{-- Nueva columna de Acciones --}}
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <a href="{{ route('admin.estadisticas', ['atletaSeleccionado' => $reporte->nombre_atleta]) }}" 
                                       class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 px-3 py-1.5 rounded-lg transition-all duration-200"
                                       title="Ver rendimiento gráfico de {{ $reporte->nombre_atleta }}">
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
    </div>
</div>
</x-app-layout>