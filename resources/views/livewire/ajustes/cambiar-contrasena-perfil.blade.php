<x-ajustes-layout active="password">
    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        
        <div class="bg-slate-50 px-8 py-5 border-b border-gray-200 flex items-center">
            <div class="h-10 w-10 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center mr-4 shrink-0">
                <i class='bx bxs-lock-alt text-2xl'></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">Seguridad y Contraseña</h3>
                <p class="text-xs text-gray-500">Asegúrate de usar una contraseña larga y difícil de adivinar.</p>
            </div>
        </div>

        <form wire:submit.prevent="guardarContrasena" class="p-8">
            
            <div class="max-w-xl space-y-6">
                
                {{-- PASO 1: CONTRASEÑA ACTUAL (Reactiva) --}}
                <div>
                    <x-input-label value="Contraseña Actual *" />
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class='bx bx-key text-gray-400 text-xl'></i>
                        </div>
                        {{-- 
                            La magia ocurre aquí: .live.debounce.800ms 
                            Espera 0.8 segundos después de que dejas de teclear para buscar en la base de datos
                        --}}
                        <x-text-input 
                            wire:model.live.debounce.800ms="password_actual" 
                            type="password" 
                            class="block w-full pl-10 {{ $errors->has('password_actual') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : '' }} {{ $password_verificada ? 'border-green-500 focus:border-green-500 focus:ring-green-500 bg-green-50/30' : '' }}" 
                            placeholder="Escribe tu clave actual..." 
                        />
                        
                        {{-- Icono de Verificado (Aparece si es correcta) --}}
                        @if($password_verificada)
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class='bx bxs-check-circle text-green-500 text-xl'></i>
                            </div>
                        @endif
                        
                        {{-- Cargador mientras verifica en el servidor --}}
                        <div wire:loading wire:target="password_actual" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <i class='bx bx-loader-alt animate-spin text-gray-400 text-xl'></i>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('password_actual')" class="mt-2" />
                </div>

                {{-- PASO 2: NUEVA CONTRASEÑA (Animado con Alpine.js) --}}
                <div x-data="{ isVerified: @entangle('password_verificada') }">
                    <div x-show="isVerified" x-collapse x-cloak>
                        
                        <div class="pt-6 border-t border-gray-100 mt-2 space-y-5">
                            
                            <div class="bg-sky-50 border border-sky-100 rounded-lg p-4 flex items-start">
                                <i class='bx bx-info-circle text-sky-600 mt-0.5 mr-2 text-lg'></i>
                                <p class="text-sm text-sky-800">Identidad verificada. Ahora puedes establecer tu nueva contraseña. Recuerda usar letras, números y al menos 8 caracteres.</p>
                            </div>

                            <div>
                                <x-input-label value="Nueva Contraseña *" />
                                <x-text-input wire:model="password_nueva" type="password" class="block mt-1 w-full" placeholder="••••••••" />
                                <x-input-error :messages="$errors->get('password_nueva')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label value="Repetir Nueva Contraseña *" />
                                <x-text-input wire:model="password_nueva_confirmation" type="password" class="block mt-1 w-full" placeholder="••••••••" />
                            </div>

                            <div class="pt-4 flex justify-end">
                                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-2.5 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="guardarContrasena">
                                    <span wire:loading.remove wire:target="guardarContrasena"><i class='bx bx-check-shield mr-2'></i> Actualizar Contraseña</span>
                                    <span wire:loading wire:target="guardarContrasena"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                                </button>
                            </div>

                        </div>

                    </div>
                </div>

            </div>
        </form>
    </div>

</x-ajustes-layout>