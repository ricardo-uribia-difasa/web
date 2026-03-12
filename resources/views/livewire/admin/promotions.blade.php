<div>
    @if(session()->has('message'))
    <div class="mb-4 p-3 bg-green-500/10 border border-green-500/20 rounded-lg text-green-400 text-sm" x-data="{s:true}" x-show="s" x-init="setTimeout(()=>s=false,3000)" x-transition>{{ session('message') }}</div>
    @endif

    <div class="flex justify-end mb-6">
        <button wire:click="create" class="bg-amber-500 hover:bg-amber-600 text-gray-900 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Nueva Promoción</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($promotions as $promo)
        @php $active = $promo->is_active && $promo->start_date <= now() && $promo->end_date >= now(); @endphp
        <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border p-5 group" wire:key="prm-{{ $promo->id }}">
            <div class="flex justify-between items-start mb-3">
                <h3 class="font-bold dark:text-white text-gray-900">{{ $promo->title }}</h3>
                <span class="shrink-0 text-[10px] px-2 py-0.5 rounded-full {{ $active ? 'bg-green-500/10 text-green-400 ring-1 ring-green-500/20' : 'dark:bg-gray-700 bg-gray-200 text-gray-500' }}">{{ $active ? 'Activa' : 'Inactiva' }}</span>
            </div>
            <p class="text-gray-500 text-xs mb-3 line-clamp-2">{{ $promo->description }}</p>
            <div class="text-sm mb-2">
                @if($promo->type === 'porcentaje') <span class="text-green-400 font-bold">{{ $promo->discount_percentage }}% desc.</span>
                @elseif($promo->type === 'monto_fijo') <span class="text-green-400 font-bold">${{ $promo->discount_amount }} desc.</span>
                @else <span class="text-amber-400 font-semibold">Combo</span>
                @endif
            </div>
            <p class="text-[11px] text-gray-500">{{ $promo->start_date->format('d/m/Y') }} - {{ $promo->end_date->format('d/m/Y') }}</p>
            <div class="flex gap-1 mt-3 opacity-0 group-hover:opacity-100 transition-opacity">
                <button wire:click="edit({{ $promo->id }})" class="text-xs text-blue-400 hover:underline">Editar</button>
                <button wire:click="delete({{ $promo->id }})" wire:confirm="Eliminar?" class="text-xs text-red-400 hover:underline ml-2">Eliminar</button>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-gray-500">No hay promociones.</div>
        @endforelse
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/60" wire:click="$set('showModal', false)"></div>
        <div class="relative dark:bg-gray-800 bg-white rounded-2xl dark:border-gray-700 border-gray-200 border w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
            <h3 class="text-lg font-bold dark:text-white text-gray-900 mb-5">{{ $editing ? 'Editar' : 'Nueva' }} Promoción</h3>
            <form wire:submit="save" class="space-y-4">
                <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Título</label><input type="text" wire:model="title" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"></div>
                <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Descripción</label><textarea wire:model="description" rows="3" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"></textarea></div>
                <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Tipo</label><select wire:model.live="type" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"><option value="porcentaje">Porcentaje</option><option value="monto_fijo">Monto Fijo</option><option value="combo">Combo</option></select></div>
                @if($type === 'porcentaje')
                <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Porcentaje (%)</label><input type="number" step="0.01" wire:model="discount_percentage" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"></div>
                @elseif($type === 'monto_fijo')
                <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Monto ($)</label><input type="number" step="0.01" wire:model="discount_amount" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"></div>
                @endif
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Inicio</label><input type="date" wire:model="start_date" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"></div>
                    <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Fin</label><input type="date" wire:model="end_date" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"></div>
                </div>
                <div><label class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1">Imagen</label><input type="file" wire:model="image" accept="image/*" class="w-full text-sm dark:text-gray-400 text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm dark:file:bg-gray-700 file:bg-gray-200 dark:file:text-gray-300 file:text-gray-700"></div>
                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" wire:model="is_active" class="rounded dark:bg-gray-900 bg-gray-50 dark:border-gray-700 border-gray-300 text-amber-500 focus:ring-amber-500"><span class="text-sm dark:text-gray-300 text-gray-700">Activa</span></label>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold py-2.5 rounded-lg text-sm transition-colors">{{ $editing ? 'Actualizar' : 'Crear' }}</button>
                    <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2.5 rounded-lg text-sm dark:text-gray-400 text-gray-600 dark:bg-gray-700 bg-gray-200 dark:hover:bg-gray-600 hover:bg-gray-300 transition-colors">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
