<div x-data="{ 
    activeTab: 'trabajadores', 
    showHelp: false,
    init() {
        this.$watch('activeTab', value => {
            setTimeout(() => {
                window.dispatchEvent(new Event('resize'));
            }, 50);
        });
    }
}" class="mb-8">

    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Estadísticas Administrativas</h2>
            <p class="text-sm text-gray-500 mt-1">Estadísticas de todos los módulos administrativos del <strong>Instituto Municipal de Deporte de Bruzual</strong></p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="flex items-center gap-2">
                {{-- BOTÓN DE AYUDA --}}
                <button @click="showHelp = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-blue-600 hover:border-blue-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                    <i class='bx bx-info-circle text-xl'></i>
                </button>
            </div>
        </div>
    </div>

    <!-- BARRA DE NAVEGACIÓN DE PESTAÑAS -->
    <div class="flex flex-wrap items-center gap-1 bg-gray-100/50 p-1 rounded-xl w-fit mb-6 border border-gray-200 shadow-sm">
        
        <!-- Pestaña: Trabajadores -->
        <button @click="activeTab = 'trabajadores'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'trabajadores' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-user-circle mr-2 text-lg'></i> Trabajadores
        </button>

        <!-- Pestaña: Entrenadores -->
        <button @click="activeTab = 'entrenadores'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'entrenadores' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-stopwatch mr-2 text-lg'></i> Entrenadores
        </button>

        <!-- Pestaña: Atletas -->
        <button @click="activeTab = 'atletas'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'atletas' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-run mr-2 text-lg'></i> Atletas
        </button>

        <!-- Pestaña: Escuela/Clubes -->
        <button @click="activeTab = 'escuelas/clubes'"
            class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
            :class="activeTab === 'escuelas/clubes' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-500 font-medium hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-group mr-2 text-lg'></i> Escuelas/Clubes
        </button>

    </div>

    <!-- CONTENEDORES -->
    
    <!-- Bloque Trabajadores -->
    <div x-show="activeTab === 'trabajadores'"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
        
        <livewire:estadisticas.estadisticas-administracion.trabajadores />
    </div>

    <!-- Bloque Entrenadores -->
    <div x-show="activeTab === 'entrenadores'" style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
         
        <livewire:estadisticas.estadisticas-administracion.entrenadores />
    </div>

    <!-- Bloque Atletas -->
    <div x-show="activeTab === 'atletas'" style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
         
        <livewire:estadisticas.estadisticas-administracion.atletas />
    </div>

    <!-- Bloque Escuelas/Clubes -->
    <div x-show="activeTab === 'escuelas/clubes'" style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">
         
        <livewire:estadisticas.estadisticas-administracion.escuelas />
    </div>

</div>