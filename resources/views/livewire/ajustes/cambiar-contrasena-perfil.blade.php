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
            
            <div class="max-w-xl space-y-6" 
                x-data="{ 
                    isVerified: @entangle('password_verificada'),
                    password: '',
                    password_confirmation: '',
                    showPassword: false,
                    showPassword1: false,
                    showPassword2: false,
                    get strength() {
                        let score = 0;
                        if (!this.password) return score;
                        if (this.password.length >= 8) score += 20;
                        if (/[a-z]/.test(this.password)) score += 20;
                        if (/[A-Z]/.test(this.password)) score += 20;
                        if (/[0-9]/.test(this.password)) score += 20;
                        if (/[^A-Za-z0-9]/.test(this.password)) score += 20;
                        return score;
                    },
                    get barColor() {
                        if (this.strength <= 40) return 'bg-red-500';
                        if (this.strength <= 80) return 'bg-yellow-500';
                        return 'bg-green-500';
                    }
                }">
                
                {{-- PASO 1: CONTRASEÑA ACTUAL --}}
                <div>
                    <x-input-label value="Contraseña Actual *" />
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class='bx bx-key text-gray-400 text-xl'></i>
                        </div>
                        <input 
                            wire:model.live.debounce.800ms="password_actual" 
                            :type="showPassword ? 'text' : 'password'"
                            class="block w-full pl-10 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm transition-colors {{ $errors->has('password_actual') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : '' }} {{ $password_verificada ? 'border-green-500 focus:border-green-500 focus:ring-green-500 bg-green-50/30' : '' }}" 
                            placeholder="Escribe tu clave actual..." 
                        />
                        <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 outline-none ">
                            <i class='bx text-xl' :class="showPassword ? 'bx-hide' : 'bx-show'"></i>
                        </button>

                        @if($password_verificada)
                            <div class="absolute inset-y-0 right-0 pr-10 flex items-center pointer-events-none">
                                <i class='bx bxs-check-circle text-green-500 text-xl'></i>
                            </div>
                        @endif
                        
                        <div wire:loading wire:target="password_actual" class="absolute inset-y-0 right-0 pt-1 pr-10 flex items-center">
                            <i class='bx bx-loader-alt animate-spin text-gray-400 text-xl'></i>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('password_actual')" class="mt-2" />
                </div>

                {{-- PASO 2: NUEVA CONTRASEÑA (Desplegable si está verificada) --}}
                <div x-show="isVerified" x-collapse x-cloak>
                    <div class="pt-6 border-t border-gray-100 mt-2 space-y-5">
                        
                        <div class="bg-sky-50 border border-sky-100 rounded-lg p-4 flex items-start">
                            <i class='bx bx-info-circle text-sky-600 mt-0.5 mr-2 text-lg'></i>
                            <p class="text-sm text-sky-800">Identidad verificada. Ahora puedes establecer tu nueva contraseña. Recuerda usar letras, números y al menos 8 caracteres.</p>
                        </div>

                        <div>
                            <x-input-label value="Nueva Contraseña *" />
                            <div class="relative mt-1">
                                <input id="password_ajustes" 
                                    wire:model="password_nueva"
                                    :type="showPassword1 ? 'text' : 'password'" 
                                    x-model="password"
                                    class="block w-full border-gray-300 focus:ring-0 rounded-md shadow-sm transition-colors border-2"
                                    :class="strength === 100 ? 'border-green-500 focus:border-green-500 bg-green-50' : 'border-red-400 focus:border-red-500'" 
                                    placeholder="••••••••"
                                />
                                <button type="button" @click="showPassword1 = !showPassword1" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 outline-none">
                                    <i class='bx text-xl' :class="showPassword1 ? 'bx-hide' : 'bx-show'"></i>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password_nueva')" class="mt-2" />
                        </div>

                        {{-- Barra de Carga --}}
                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-2 overflow-hidden">
                            <div class="h-1.5 rounded-full transition-all duration-300 ease-out" 
                                :class="barColor" 
                                :style="`width: ${strength}%`"></div>
                        </div>
                        
                        {{-- Requisitos --}}
                        <div class="mt-3 bg-gray-50 p-3 rounded-md border border-gray-100 text-xs sm:text-sm">
                            <p class="font-semibold text-gray-700 mb-2">Tu contraseña debe contener al menos:</p>
                            <ul class="space-y-1">
                                <li class="flex items-center" :class="password.length >= 8 ? 'text-green-600 font-bold' : 'text-gray-500'">
                                    <i class='bx' :class="password.length >= 8 ? 'bx-check-circle' : 'bx-circle'"></i> <span class="ml-1">8 caracteres</span>
                                </li>
                                <li class="flex items-center" :class="/[A-Z]/.test(password) ? 'text-green-600 font-bold' : 'text-gray-500'">
                                    <i class='bx' :class="/[A-Z]/.test(password) ? 'bx-check-circle' : 'bx-circle'"></i> <span class="ml-1">Una letra mayúscula</span>
                                </li>
                                <li class="flex items-center" :class="/[0-9]/.test(password) ? 'text-green-600 font-bold' : 'text-gray-500'">
                                    <i class='bx' :class="/[0-9]/.test(password) ? 'bx-check-circle' : 'bx-circle'"></i> <span class="ml-1">Un número</span>
                                </li>
                                <li class="flex items-center" :class="/[^A-Za-z0-9]/.test(password) ? 'text-green-600 font-bold' : 'text-gray-500'">
                                    <i class='bx' :class="/[^A-Za-z0-9]/.test(password) ? 'bx-check-circle' : 'bx-circle'"></i> <span class="ml-1">Un carácter especial (!@#$%...)</span>
                                </li>
                            </ul>
                        </div>

                        <div>
                            <x-input-label value="Repetir Nueva Contraseña *" />
                            <div class="relative mt-1">
                                <input id="password_confirmation_ajustes" 
                                    wire:model="password_nueva_confirmation" 
                                    :type="showPassword2 ? 'text' : 'password'" 
                                    x-model="password_confirmation"
                                    class="block w-full border-gray-300 focus:ring-0 rounded-md shadow-sm transition-colors border-2" 
                                    :class="(password_confirmation !== '' && password === password_confirmation) ? 'border-green-500 focus:border-green-500 bg-green-50' : 'border-red-400 focus:border-red-500'" 
                                    placeholder="••••••••" 
                                />
                                <button type="button" @click="showPassword2 = !showPassword2" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 outline-none">
                                    <i class='bx text-xl' :class="showPassword2 ? 'bx-hide' : 'bx-show'"></i>
                                </button>
                            </div>
                        </div>

                        <div class="pt-4 flex justify-end">
                            <button type="submit" 
                                x-bind:disabled="strength < 100 || password !== password_confirmation"
                                class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-2.5 rounded-lg font-bold transition flex items-center shadow-md disabled:opacity-50 disabled:cursor-not-allowed" 
                                wire:loading.attr="disabled" 
                                wire:target="guardarContrasena">
                                <span wire:loading.remove wire:target="guardarContrasena"><i class='bx bx-check-shield mr-2'></i> Actualizar Contraseña</span>
                                <span wire:loading wire:target="guardarContrasena"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                            </button>
                        </div>

                    </div>
                </div>

            </div>
        </form>
    </div>

</x-ajustes-layout>