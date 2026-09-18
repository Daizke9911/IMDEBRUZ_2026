@props(['routePrefix', 'icon', 'label'])

@php
    $isActive = request()->is($routePrefix . '*') || request()->routeIs($routePrefix . '.*');
@endphp

<div x-data="{ 
        open: false, 
        topOffset: 0,
        isMobile: window.innerWidth < 768,
        updatePosition() {
            this.isMobile = window.innerWidth < 768;
            if (!this.isMobile) {
                let btnRect = $refs.btn.getBoundingClientRect();
                this.topOffset = btnRect.top;
                
                // Usamos $nextTick para esperar a que Alpine quite 'display: none' 
                // y poder obtener la altura exacta del submenú ya renderizado.
                this.$nextTick(() => {
                    let menu = this.$refs.submenu;
                    if (menu) {
                        let menuHeight = menu.offsetHeight;
                        let viewportHeight = window.innerHeight;
                        
                        // Validar si el borde inferior del menú se sale de la pantalla (dejando 16px de margen)
                        if ((this.topOffset + menuHeight + 16) > viewportHeight) {
                            // Subimos el menú para que su base encaje en la parte inferior de la pantalla
                            let newTop = viewportHeight - menuHeight - 16;
                            // Aseguramos que tampoco se vaya por encima del tope superior de la pantalla
                            this.topOffset = Math.max(16, newTop);
                        }
                    }
                });
            }
        }
     }" 
     {{-- Reposiciona automáticamente si el usuario redimensiona la ventana con el menú abierto --}}
     @resize.window="isMobile = window.innerWidth < 768; if(!isMobile && open) updatePosition()"
     @wheel.window="!isMobile && (open = false)"
     @touchmove.window="!isMobile && (open = false)"
     @click.outside="open = false"
     class="space-y-1 relative">
    
    <button x-ref="btn" 
        @click="updatePosition(); open = ! open" 
        class="flex items-center justify-between px-3 py-2.5 w-full rounded-lg transition-all duration-200 group"
        :class="(open || {{ $isActive ? 'true' : 'false' }}) 
            ? temas[tema].bgThre + ' ' + temas[tema].text + ' shadow-inner font-semibold ring-1 ring-black/5' 
            : 'text-gray-600 hover:bg-white hover:text-gray-900 hover:shadow-sm'">
        
        <div class="flex items-center">
            <i class='bx {{ $icon }} text-xl mr-3 transition-opacity group-hover:opacity-90' 
               :class="(open || {{ $isActive ? 'true' : 'false' }}) 
                    ? temas[tema].text 
                    : 'text-gray-500 group-hover:text-gray-700'"></i>
            <span class="font-medium">{{ $label }}</span>
        </div>
        
        <i class='bx bx-chevron-down text-xl transition-transform duration-200' 
           :class="open ? ('rotate-180 md:-rotate-90 ' + temas[tema].text) : 'text-gray-400 group-hover:text-gray-600'"></i>
    </button>

    <div x-show="open" 
        x-ref="submenu"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2 md:translate-y-0 md:-translate-x-4"
        x-transition:enter-end="opacity-100 translate-y-0 md:translate-x-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 md:translate-x-0"
        x-transition:leave-end="opacity-0 -translate-y-2 md:translate-y-0 md:-translate-x-4"
        class="z-50 space-y-1 w-full bg-white rounded-lg shadow-sm mt-1 ml-2 border-l-2 border-gray-200 p-2
               md:fixed md:z-[100] md:w-48 md:shadow-lg md:border md:border-gray-200 md:ml-3 md:left-72 md:mt-0 
               md:max-h-[calc(100vh-2rem)] md:overflow-y-auto 
               [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-gray-300/50 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-gray-400/50" 
        :class="!sidebarOpen ? 'max-md:hidden' : ''"
        x-bind:style="!isMobile ? { top: topOffset + 'px' } : {}"
        style="display: none;">
        {{ $slot }}
    </div>
</div>