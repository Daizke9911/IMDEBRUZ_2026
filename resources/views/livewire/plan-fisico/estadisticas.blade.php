<div>
    {{-- FILA SUPERIOR: TÍTULO Y BOTONES DE ACCIÓN --}}
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Analíticas y Estadísticas</h2>
            <p class="text-sm text-gray-500 mt-1">Métricas de rendimiento físico de <strong>IMDEBRUZ</strong></p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="flex items-center gap-2">
                {{-- BOTÓN NUEVO PLAN --}}
                @can('crear-plan-fisico')
                <a href="{{ route('planes-fisicos.create') }}" wire:navigate 
                    class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium">
                    <i class='bx bx-plus text-xl md:mr-2'></i>
                    <span class="whitespace-nowrap max-md:hidden">Nuevo Plan</span>
                </a>
                @endcan
            </div>
        </div>
    </div>

    {{-- TABS --}}
    <div wire:ignore>
        <x-tabs.index>
            <x-tabs.link route="planes-fisicos.index" icon="bx bx-dumbbell">
                Planes Físicos
            </x-tabs.link>

            <x-tabs.link route="planes-fisicos.estadisticas" icon="bx bx-pie-chart">
                Estadísticas
            </x-tabs.link>
        </x-tabs.index>
    </div>

    <livewire:estadisticas.estadisticas-gestion-deportiva.plan-fisico-estadisticas />

</div>
