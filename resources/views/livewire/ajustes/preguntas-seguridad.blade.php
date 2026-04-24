<x-ajustes-layout active="preguntas">
    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden relative">
        
        <div class="bg-slate-50 px-8 py-5 border-b border-gray-200 flex items-center">
            <div class="h-10 w-10 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center mr-4 shrink-0">
                <i class='bx bxs-shield-plus text-2xl'></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">Preguntas de Seguridad</h3>
                <p class="text-xs text-gray-500">Escribe tus propias preguntas secretas para recuperar el acceso a tu cuenta.</p>
            </div>
        </div>

        <div class="p-8">
            
            {{-- BANNER DINÁMICO DE ESTADO --}}
            @if($tienePreguntas)
                <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4 flex items-start">
                    <i class='bx bx-check-shield text-green-600 text-xl mr-3 mt-0.5'></i>
                    <div>
                        <h4 class="text-sm font-bold text-green-800">Preguntas Establecidas</h4>
                        <p class="text-sm text-green-700 mt-1">
                            Tu cuenta ya cuenta con las 3 preguntas de seguridad configuradas. Si deseas modificarlas, debes redactar las 3 preguntas con sus respuestas nuevamente.
                        </p>
                    </div>
                </div>
            @else
                <div class="mb-6 bg-amber-50 border border-amber-200 rounded-xl p-4 flex items-start">
                    <i class='bx bx-error-circle text-amber-600 text-xl mr-3 mt-0.5'></i>
                    <div>
                        <h4 class="text-sm font-bold text-amber-800">Seguridad Incompleta</h4>
                        <p class="text-sm text-amber-700 mt-1">
                            Aún no has configurado tus preguntas de seguridad. Por favor, redacta 3 preguntas personalizadas y memoriza sus respuestas.
                        </p>
                    </div>
                </div>
            @endif

            {{-- FORMULARIO --}}
            <form wire:submit.prevent="solicitarConfirmacion" class="space-y-6">
                
                {{-- PREGUNTA 1 --}}
                <div class="bg-gray-50 p-5 rounded-xl border border-gray-100">
                    <div class="mb-4">
                        <x-input-label value="Pregunta Personalizada 1 *" />
                        <x-text-input wire:model="pregunta_1" type="text" class="block mt-1 w-full bg-white" placeholder="Ej: ¿Cuál es el nombre de mi primera mascota?" />
                        <x-input-error :messages="$errors->get('pregunta_1')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Respuesta Secreta 1 *" />
                        <x-text-input wire:model="respuesta_1" type="password" class="block mt-1 w-full bg-white" placeholder="Escribe tu respuesta secreta..." />
                        <x-input-error :messages="$errors->get('respuesta_1')" class="mt-2" />
                    </div>
                </div>

                {{-- PREGUNTA 2 --}}
                <div class="bg-gray-50 p-5 rounded-xl border border-gray-100">
                    <div class="mb-4">
                        <x-input-label value="Pregunta Personalizada 2 *" />
                        <x-text-input wire:model="pregunta_2" type="text" class="block mt-1 w-full bg-white" placeholder="Ej: ¿En qué ciudad conocí a mi mejor amigo?" />
                        <x-input-error :messages="$errors->get('pregunta_2')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Respuesta Secreta 2 *" />
                        <x-text-input wire:model="respuesta_2" type="password" class="block mt-1 w-full bg-white" placeholder="Escribe tu respuesta secreta..." />
                        <x-input-error :messages="$errors->get('respuesta_2')" class="mt-2" />
                    </div>
                </div>

                {{-- PREGUNTA 3 --}}
                <div class="bg-gray-50 p-5 rounded-xl border border-gray-100">
                    <div class="mb-4">
                        <x-input-label value="Pregunta Personalizada 3 *" />
                        <x-text-input wire:model="pregunta_3" type="text" class="block mt-1 w-full bg-white" placeholder="Ej: ¿Cuál fue el modelo de mi primer auto?" />
                        <x-input-error :messages="$errors->get('pregunta_3')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Respuesta Secreta 3 *" />
                        <x-text-input wire:model="respuesta_3" type="password" class="block mt-1 w-full bg-white" placeholder="Escribe tu respuesta secreta..." />
                        <x-input-error :messages="$errors->get('respuesta_3')" class="mt-2" />
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-2.5 rounded-lg font-bold transition flex items-center shadow-md">
                        <i class='bx bx-save mr-2'></i> {{ $tienePreguntas ? 'Actualizar Preguntas' : 'Establecer Preguntas' }}
                    </button>
                </div>
            </form>
        </div>

        {{-- MODAL DE CONFIRMACIÓN DE CONTRASEÑA --}}
        <div x-data="{ open: @entangle('modalPassword') }" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
            
            <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    
                    <div x-show="open" 
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                         class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
                        
                        <div class="bg-white px-6 pb-6 pt-6 text-center">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-amber-100 mb-4">
                                <i class='bx bx-lock-alt text-3xl text-amber-600'></i>
                            </div>
                            <h3 class="text-xl font-bold leading-6 text-gray-900 mb-2" id="modal-title">Confirmar Identidad</h3>
                            <p class="text-sm text-gray-500 mb-6">
                                Por tu seguridad, ingresa tu contraseña actual para confirmar que deseas cambiar tus preguntas de recuperación.
                            </p>

                            <div class="text-left">
                                <x-input-label value="Contraseña Actual" />
                                <x-text-input wire:model="password_actual" type="password" class="block mt-1 w-full" placeholder="••••••••" @keydown.enter="$wire.guardarPreguntas()" />
                                <x-input-error :messages="$errors->get('password_actual')" class="mt-2" />
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 px-6 py-4 flex justify-between space-x-3 border-t border-gray-200">
                            <button wire:click="$set('modalPassword', false)" type="button" class="w-full inline-flex justify-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 transition-colors">
                                Cancelar
                            </button>
                            <button wire:click="guardarPreguntas" type="button" class="w-full inline-flex justify-center rounded-lg bg-teal-600 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-teal-700 transition-colors" wire:loading.attr="disabled" wire:target="guardarPreguntas">
                                <span wire:loading.remove wire:target="guardarPreguntas">Confirmar y Guardar</span>
                                <span wire:loading wire:target="guardarPreguntas"><i class='bx bx-loader-alt animate-spin mr-2'></i> Verificando...</span>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

</x-ajustes-layout>