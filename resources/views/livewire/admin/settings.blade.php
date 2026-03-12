<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold dark:text-white text-gray-900">Configuración de la Barbería</h1>
    </div>

    <form wire:submit="save" class="space-y-6">
        {{-- Apariencia --}}
        <div class="dark:bg-gray-800 bg-white rounded-xl border dark:border-gray-700 border-gray-200 p-6">
            <h2 class="text-lg font-semibold dark:text-white text-gray-900 mb-4">Apariencia</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Tema --}}
                <div>
                    <label class="block text-sm font-medium dark:text-gray-300 text-gray-700 mb-2">Tema</label>
                    <div class="flex gap-3">
                        <button type="button" wire:click="$set('theme', 'dark')"
                            class="flex-1 p-4 rounded-lg border-2 transition-all {{ $theme === 'dark' ? 'border-amber-500 bg-amber-500/10' : 'dark:border-gray-600 border-gray-300 dark:hover:border-gray-500 hover:border-gray-400' }}">
                            <div class="w-full h-16 bg-gray-900 rounded-md mb-2 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                </svg>
                            </div>
                            <span class="text-sm font-medium dark:text-white text-gray-900">Oscuro</span>
                        </button>
                        <button type="button" wire:click="$set('theme', 'light')"
                            class="flex-1 p-4 rounded-lg border-2 transition-all {{ $theme === 'light' ? 'border-amber-500 bg-amber-500/10' : 'dark:border-gray-600 border-gray-300 dark:hover:border-gray-500 hover:border-gray-400' }}">
                            <div class="w-full h-16 bg-gray-100 rounded-md mb-2 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <span class="text-sm font-medium dark:text-white text-gray-900">Claro</span>
                        </button>
                    </div>
                </div>

                {{-- Fuente --}}
                <div>
                    <label class="block text-sm font-medium dark:text-gray-300 text-gray-700 mb-2">Fuente</label>
                    <select wire:model="font_family" class="w-full dark:bg-gray-700 bg-gray-50 border dark:border-gray-600 border-gray-300 dark:text-white text-gray-900 rounded-lg px-4 py-2.5 focus:ring-amber-500 focus:border-amber-500">
                        @foreach($availableFonts as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-sm dark:text-gray-400 text-gray-500" style="font-family: {{ $font_family }}, sans-serif">
                        Vista previa: Barbería Premium
                    </p>
                </div>

                {{-- Color primario --}}
                <div>
                    <label class="block text-sm font-medium dark:text-gray-300 text-gray-700 mb-2">Color Primario</label>
                    <div class="flex items-center gap-3">
                        <input type="color" wire:model="primary_color" class="w-12 h-10 rounded cursor-pointer border-0 p-0">
                        <input type="text" wire:model="primary_color" class="dark:bg-gray-700 bg-gray-50 border dark:border-gray-600 border-gray-300 dark:text-white text-gray-900 rounded-lg px-4 py-2.5 w-32 focus:ring-amber-500 focus:border-amber-500" maxlength="7">
                    </div>
                </div>
            </div>
        </div>

        {{-- Identidad --}}
        <div class="dark:bg-gray-800 bg-white rounded-xl border dark:border-gray-700 border-gray-200 p-6">
            <h2 class="text-lg font-semibold dark:text-white text-gray-900 mb-4">Identidad</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nombre --}}
                <div>
                    <label class="block text-sm font-medium dark:text-gray-300 text-gray-700 mb-2">Nombre de la Barbería</label>
                    <input type="text" wire:model="shop_name" class="w-full dark:bg-gray-700 bg-gray-50 border dark:border-gray-600 border-gray-300 dark:text-white text-gray-900 rounded-lg px-4 py-2.5 focus:ring-amber-500 focus:border-amber-500" placeholder="Mi Barbería">
                    @error('shop_name') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Logo --}}
                <div>
                    <label class="block text-sm font-medium dark:text-gray-300 text-gray-700 mb-2">Logo</label>
                    <div class="flex items-center gap-4">
                        @if($current_logo)
                        <div class="relative">
                            <img src="{{ $current_logo }}" alt="Logo" class="w-16 h-16 rounded-lg object-cover">
                            <button type="button" wire:click="removeLogo" class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600">
                                &times;
                            </button>
                        </div>
                        @endif
                        <div class="flex-1">
                            <input type="file" wire:model="logo" accept="image/*" class="w-full text-sm dark:text-gray-400 text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-500/10 file:text-amber-500 hover:file:bg-amber-500/20">
                            @error('logo') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Guardar --}}
        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold rounded-lg transition-colors">
                <span wire:loading.remove wire:target="save">Guardar Configuración</span>
                <span wire:loading wire:target="save">Guardando...</span>
            </button>
        </div>
    </form>
</div>