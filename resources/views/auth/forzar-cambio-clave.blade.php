<x-guest-layout>
    {{-- Se añade p-4 general para que en móviles no pegue de los bordes --}}
    <div class="min-h-screen flex justify-center items-center bg-gradient-to-r from-blue-400 to-blue-300 p-4">
        
        {{-- w-full max-w-md asegura responsividad. sm:p-8 p-6 ajusta el relleno según la pantalla --}}
        <div class="w-full max-w-md p-6 sm:p-8 bg-white rounded-xl shadow-2xl">
            
            <div class="mb-6 text-center">
                <i class='bx bx-lock-open-alt text-5xl text-teal-600 mb-2'></i>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Actualiza tu contraseña</h2>
                <p class="text-xs sm:text-sm text-gray-600 mt-2">
                    ¡Hola! Por razones de seguridad institucional, es obligatorio cambiar la contraseña predeterminada (tu cédula) por una clave personal fuerte antes de ingresar al sistema.
                </p>
            </div>

            <form method="POST" action="{{ route('password.forzar.store') }}" class="animate-fade-in"
                  x-data="{ 
                      password: '',
                      password_confirmation: '',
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
                @csrf

                {{-- NUEVA CONTRASEÑA --}}
                <div class="mt-4">
                    <x-input-label for="password" value="Nueva Contraseña" />
                    
                    {{-- Input con Ojo y Bordes Dinámicos --}}
                    <div class="relative mt-1">
                        <input id="password" 
                               :type="showPassword1 ? 'text' : 'password'" 
                               name="password" 
                               required autofocus autocomplete="new-password" 
                               x-model="password"
                               class="block w-full rounded-md shadow-sm pr-10 transition-colors border-2 focus:ring-0"
                               :class="strength === 100 ? 'border-green-500 focus:border-green-500 bg-green-50' : 'border-red-400 focus:border-red-500'" 
                        />
                        <button type="button" @click="showPassword1 = !showPassword1" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 outline-none">
                            <i class='bx text-xl' :class="showPassword1 ? 'bx-hide' : 'bx-show'"></i>
                        </button>
                    </div>

                    {{-- Barra de Carga --}}
                    <div class="w-full bg-gray-200 rounded-full h-1.5 mt-2 overflow-hidden">
                        <div class="h-1.5 rounded-full transition-all duration-300 ease-out" 
                             :class="barColor" 
                             :style="`width: ${strength}%`"></div>
                    </div>

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />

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
                </div>

                {{-- REPETIR CONTRASEÑA --}}
                <div class="mt-5">
                    <x-input-label for="password_confirmation" value="Confirmar Contraseña" />
                    
                    {{-- Input con Ojo y Bordes Dinámicos --}}
                    <div class="relative mt-1">
                        <input id="password_confirmation" 
                               :type="showPassword2 ? 'text' : 'password'" 
                               name="password_confirmation" 
                               required autocomplete="new-password" 
                               x-model="password_confirmation"
                               class="block w-full rounded-md shadow-sm pr-10 transition-colors border-2 focus:ring-0"
                               :class="(password_confirmation !== '' && password === password_confirmation) ? 'border-green-500 focus:border-green-500 bg-green-50' : 'border-red-400 focus:border-red-500'" 
                        />
                        <button type="button" @click="showPassword2 = !showPassword2" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 outline-none">
                            <i class='bx text-xl' :class="showPassword2 ? 'bx-hide' : 'bx-show'"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-end mt-6 space-x-4">
                    {{-- El botón exige que la fuerza sea 100 y que ambas claves coincidan --}}
                    <button class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed w-full sm:w-auto" 
                            type="submit"
                            x-bind:disabled="strength < 100 || password !== password_confirmation">
                        Actualizar y Entrar
                    </button>
                </div>
            </form>

            <form method="POST" action="{{ route('password.forzar.logout') }}" class="mt-6 text-center sm:text-right">
                @csrf
                <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700 underline transition-colors">
                    Cancelar y Salir
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>