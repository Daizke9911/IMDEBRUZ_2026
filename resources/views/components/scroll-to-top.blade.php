<div x-data="{ 
        show: false,
        contenedor: null,
        init() {
            this.contenedor = document.getElementById('contenedor-principal');
            
            if (this.contenedor) {
                this.contenedor.addEventListener('scroll', () => {
                    this.show = this.contenedor.scrollTop > 250;
                });
            }
        },
        subir() {
            if (this.contenedor) {
                this.contenedor.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
     }" 
     class="fixed bottom-8 right-8 z-[100]">
    
    <button x-cloak 
            x-show="show" 
            x-on:click="subir()"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4"
            :class="temas[tema].bg + ' ' + temas[tema].ringH"
            class="flex items-center justify-center w-12 h-12 text-white rounded-full shadow-lg hover:scale-110 active:scale-95 transition-all duration-200 focus:outline-none"
            aria-label="Volver arriba">
        <i class='bx bx-chevron-up text-3xl'></i>
    </button>
</div>