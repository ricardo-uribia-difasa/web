<div>
    @if(session()->has('message'))
    <div class="mb-4 p-3 bg-green-500/10 border border-green-500/20 rounded-lg text-green-400 text-sm" x-data="{s:true}" x-show="s" x-init="setTimeout(()=>s=false,3000)" x-transition>{{ session('message') }}</div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <p class="dark:text-gray-400 text-gray-600 text-sm">{{ $services->count() }} servicios</p>
        <button wire:click="create" class="bg-amber-500 hover:bg-amber-600 text-gray-900 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Nuevo Servicio</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($services as $service)
        <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border overflow-hidden group" wire:key="svc-{{ $service->id }}">
            @if($service->image)
            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="w-full h-40 object-cover">
            @else
            <div class="w-full h-40 dark:bg-gradient-to-br dark:from-gray-700 dark:to-gray-800 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 dark:text-gray-600 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M14.121 14.121L19 19m-7-7l7-7m-2.5 2.5L12 3 3 12l4.5 4.5"/></svg>
            </div>
            @endif
            <div class="p-4">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold dark:text-white text-gray-900">{{ $service->name }}</h3>
                    <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium {{ $service->is_active ? 'bg-green-500/10 text-green-400 ring-1 ring-green-500/20' : 'bg-red-500/10 text-red-400 ring-1 ring-red-500/20' }}">{{ $service->is_active ? 'Activo' : 'Inactivo' }}</span>
                </div>
                <p class="text-gray-500 text-xs mb-3 line-clamp-2">{{ $service->description }}</p>
                <div class="flex justify-between items-center">
                    <div class="flex items-baseline gap-2">
                        <span class="text-amber-400 font-bold text-lg">${{ $service->price }}</span>
                        <span class="dark:text-gray-600 text-gray-400 text-xs">{{ $service->duration_minutes }} min</span>
                    </div>
                    <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button wire:click="edit({{ $service->id }})" class="p-1.5 rounded-lg hover:bg-blue-500/10 text-blue-400 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                        <button wire:click="delete({{ $service->id }})" wire:confirm="Eliminar este servicio?" class="p-1.5 rounded-lg hover:bg-red-500/10 text-red-400 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-gray-500">No hay servicios registrados.</div>
        @endforelse
    </div>

    <!-- Modal -->
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4" x-data x-init="document.body.classList.add('overflow-hidden')" x-on:remove="document.body.classList.remove('overflow-hidden')">
        <div class="fixed inset-0 bg-black/60" wire:click="$set('showModal', false)"></div>
        <div class="relative dark:bg-gray-800 bg-white rounded-2xl dark:border-gray-700 border-gray-200 border w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
            <h3 class="text-lg font-bold dark:text-white text-gray-900 mb-5">{{ $editing ? 'Editar' : 'Nuevo' }} Servicio</h3>
            <form wire:submit="save" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Nombre</label>
                    <input type="text" wire:model="name" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                    @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Descripción</label>
                    <textarea wire:model="description" rows="3" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"></textarea>
                    @error('description') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Precio ($)</label>
                        <input type="number" step="0.01" wire:model="price" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        @error('price') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Duración (min)</label>
                        <input type="number" wire:model="duration_minutes" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Imagen</label>
                    <input type="file" wire:model="image" accept="image/*" class="w-full text-sm dark:text-gray-400 text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm dark:file:bg-gray-700 file:bg-gray-200 dark:file:text-gray-300 file:text-gray-700 dark:hover:file:bg-gray-600 hover:file:bg-gray-300">
                    <div wire:loading wire:target="image" class="text-xs text-amber-400 mt-1">Subiendo...</div>
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" wire:model="is_active" class="rounded dark:bg-gray-900 bg-gray-50 dark:border-gray-700 border-gray-300 text-amber-500 focus:ring-amber-500">
                    <span class="text-sm dark:text-gray-300 text-gray-700">Activo</span>
                </label>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold py-2.5 rounded-lg text-sm transition-colors">
                        <span wire:loading.remove wire:target="save">{{ $editing ? 'Actualizar' : 'Crear' }}</span>
                        <span wire:loading wire:target="save">Guardando...</span>
                    </button>
                    <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2.5 rounded-lg text-sm dark:text-gray-400 text-gray-600 dark:hover:text-white hover:text-gray-900 dark:bg-gray-700 bg-gray-200 dark:hover:bg-gray-600 hover:bg-gray-300 transition-colors">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
