<div>
    @if(session()->has('message'))
    <div class="mb-4 p-3 bg-green-500/10 border border-green-500/20 rounded-lg text-green-400 text-sm" x-data="{s:true}" x-show="s" x-init="setTimeout(()=>s=false,3000)" x-transition>{{ session('message') }}</div>
    @endif

    <div class="flex flex-wrap gap-3 items-center mb-6">
        <select wire:model.live="typeFilter" class="dark:bg-gray-800 bg-white border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            <option value="">Todos los tipos</option>
            <option value="foto">Fotos</option>
            <option value="video">Videos</option>
            <option value="reel">Reels</option>
        </select>
        <span class="dark:text-gray-400 text-gray-600 text-sm">{{ $items->count() }} elementos</span>
        <button wire:click="create" class="ml-auto bg-amber-500 hover:bg-amber-600 text-gray-900 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Nuevo</button>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
        @forelse($items as $item)
        <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border overflow-hidden group" wire:key="gal-{{ $item->id }}">
            @if($item->type === 'foto')
            <img src="{{ asset('storage/' . $item->file_path) }}" class="w-full h-44 object-cover">
            @else
            <div class="w-full h-44 dark:bg-gradient-to-br dark:from-gray-700 dark:to-gray-800 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                <span class="text-3xl">{{ $item->type === 'video' ? '&#9654;' : '&#9655;' }}</span>
            </div>
            @endif
            <div class="p-3">
                <div class="flex justify-between items-start mb-1">
                    <h4 class="text-sm font-semibold truncate dark:text-white text-gray-900">{{ $item->title }}</h4>
                    @php $typeColors = ['foto'=>'blue','video'=>'purple','reel'=>'pink']; $tc = $typeColors[$item->type]; @endphp
                    <span class="shrink-0 text-[10px] px-1.5 py-0.5 rounded-full bg-{{ $tc }}-500/10 text-{{ $tc }}-400 ring-1 ring-{{ $tc }}-500/20">{{ $item->type }}</span>
                </div>
                <p class="text-[11px] text-gray-500 mb-2">{{ $item->category ?? 'Sin categoría' }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500 flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                        {{ $item->likes_count }}
                    </span>
                    <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button wire:click="edit({{ $item->id }})" class="p-1 rounded text-blue-400 hover:bg-blue-500/10"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></button>
                        <button wire:click="delete({{ $item->id }})" wire:confirm="Eliminar?" class="p-1 rounded text-red-400 hover:bg-red-500/10"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-gray-500">No hay elementos.</div>
        @endforelse
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/60" wire:click="$set('showModal', false)"></div>
        <div class="relative dark:bg-gray-800 bg-white rounded-2xl dark:border-gray-700 border-gray-200 border w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
            <h3 class="text-lg font-bold dark:text-white text-gray-900 mb-5">{{ $editing ? 'Editar' : 'Nuevo' }} Elemento</h3>
            <form wire:submit="save" class="space-y-4">
                <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Título</label><input type="text" wire:model="title" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent">@error('title')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Descripción</label><textarea wire:model="description" rows="2" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"></textarea></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Tipo</label><select wire:model="type" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"><option value="foto">Foto</option><option value="video">Video</option><option value="reel">Reel</option></select></div>
                    <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Categoría</label><input type="text" wire:model="category" placeholder="Ej: Fade" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"></div>
                </div>
                <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Archivo</label><input type="file" wire:model="file" class="w-full text-sm dark:text-gray-400 text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm dark:file:bg-gray-700 file:bg-gray-200 dark:file:text-gray-300 file:text-gray-700"><div wire:loading wire:target="file" class="text-xs text-amber-400 mt-1">Subiendo...</div>@error('file')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" wire:model="is_active" class="rounded dark:bg-gray-900 bg-gray-50 dark:border-gray-700 border-gray-300 text-amber-500 focus:ring-amber-500"><span class="text-sm dark:text-gray-300 text-gray-700">Activo</span></label>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold py-2.5 rounded-lg text-sm transition-colors">{{ $editing ? 'Actualizar' : 'Crear' }}</button>
                    <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2.5 rounded-lg text-sm dark:text-gray-400 text-gray-600 dark:bg-gray-700 bg-gray-200 dark:hover:bg-gray-600 hover:bg-gray-300 transition-colors">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
