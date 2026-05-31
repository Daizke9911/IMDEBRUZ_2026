@php
    use Illuminate\Support\Facades\Storage;

    // 1. Obtenemos todos los archivos del directorio en el disco 'public' de storage
    $archivos = Storage::disk('public')->files('galeria_login');
    
    // 2. Generamos las URLs correctas para cada archivo
    $urlsDinamicas = array_map(function($archivo) {
        return Storage::url($archivo);
    }, $archivos);
@endphp

<div class="w-full h-full flex items-center">
    <div class="fixed shadow-xl shadow-black h-[80%] w-px bg-gradient-to-b from-transparent via-white to-transparent"></div>
    
    <div class="flex flex-col w-full h-full">
        {{-- <div class="w-full h-2 flex justify-end">
            <div class="fixed z-50 w-96 right-4 text-center text-white bg-blue-700 shadow-inner rounded-b-3xl rounded-x-3xl border-b-2 border-x-2 border-white">
                <span class="text-sm font-bold px-2">Instituto Municipal de Deportes y Recreación de Bruzual</span>
            </div>
            <div class="fixed top-0 bg-blue-700 p-2 w-64 mr-4 rounded-b-xl border-b-4 border-x-4 border-white shadow-lg">
                <div class="w-full h-full flex items-center justify-center rounded-b-xl shadow-lg mt-1">
                    <img src="{{ asset('img/logo_recordato_imdebruz.png') }}" alt="IMDEBRUZ Logo" class="w-48 h-auto">
                </div> 
            </div>
        </div> --}}
        
        <div class="flex justify-center items-center w-full h-full">
            <div x-data="{
                    images: @js($urlsDinamicas),
                    active: 0,
                    timer: null,
                    init() {
                        if(this.images.length > 1) {
                            this.timer = setInterval(() => { this.next() }, 5000);
                        }
                    },
                    next() {
                        this.active = (this.active < this.images.length - 1) ? this.active + 1 : 0;
                    },
                    prev() {
                        this.active = (this.active > 0) ? this.active - 1 : this.images.length - 1;
                    },
                    goTo(index) {
                        this.active = index;
                    }
                }"
                @mouseenter="clearInterval(timer)"
                @mouseleave="if(images.length > 1) timer = setInterval(() => { next() }, 5000)"
                class="relative w-[calc(100%-50px)] h-[calc(80%)] group"
            >
                <div class="relative w-full h-full overflow-hidden rounded-3xl shadow-2xl shadow-black/50">
                    <template x-for="(image, index) in images" :key="index">
                        <img x-show="active === index"
                             x-transition:enter="transition ease-out duration-500"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-300 absolute inset-0"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             :src="image"
                             class="absolute inset-0 object-cover w-full h-full">
                    </template>
                </div>

                <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/40 hover:bg-black/70 text-white p-2 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 backdrop-blur-sm flex items-center justify-center">
                    <i class='bx bx-chevron-left text-2xl'></i>
                </button>

                <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/40 hover:bg-black/70 text-white p-2 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 backdrop-blur-sm flex items-center justify-center">
                    <i class='bx bx-chevron-right text-2xl'></i>
                </button>

                <div class="absolute bottom-6 left-0 right-0 flex justify-center space-x-2 z-10">
                    <template x-for="(image, index) in images" :key="index">
                        <button @click="goTo(index)"
                                :class="active === index ? 'bg-blue-600 w-8' : 'bg-white/60 hover:bg-white w-2'"
                                class="h-2 rounded-full transition-all duration-300 shadow-md">
                        </button>
                    </template>
                </div>
            </div>
        </div>
        
        <div class="w-90 h-2 flex justify-end">
            <div class="fixed bottom-0 bg-blue-600 w-48 h-10 rounded-tl-3xl shadow-inner shadow-blue-700 border-t-2 border-l-2 border-white"></div>
        </div>
    </div>
</div>