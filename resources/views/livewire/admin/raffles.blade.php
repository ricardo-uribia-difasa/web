<div>
    @if(session()->has('message'))
    <div class="mb-4 p-3 bg-green-500/10 border border-green-500/20 rounded-lg text-green-400 text-sm" x-data="{s:true}" x-show="s" x-init="setTimeout(()=>s=false,3000)" x-transition>{{ session('message') }}</div>
    @endif

    <div class="flex justify-end mb-6">
        <button wire:click="createRaffle" class="bg-amber-500 hover:bg-amber-600 text-gray-900 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Crear Rifa {{ now()->year - 1 }}</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($raffles as $raffle)
        <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border p-6" wire:key="rfl-{{ $raffle->id }}">
            <div class="flex justify-between items-start mb-3">
                <h3 class="text-3xl font-extrabold text-amber-400">{{ $raffle->year }}</h3>
                <span class="text-[10px] px-2 py-0.5 rounded-full {{ $raffle->status === 'completada' ? 'bg-green-500/10 text-green-400 ring-1 ring-green-500/20' : 'bg-yellow-500/10 text-yellow-400 ring-1 ring-yellow-500/20' }}">{{ ucfirst($raffle->status) }}</span>
            </div>
            @if($raffle->winner)
            <div class="mt-3 p-3 bg-green-500/5 border border-green-500/10 rounded-lg">
                <p class="text-[10px] text-gray-500 uppercase">Ganador</p>
                <p class="font-bold text-green-400">{{ $raffle->winner->name }}</p>
                <p class="text-[11px] text-gray-500">{{ $raffle->drawn_at->format('d/m/Y H:i') }}</p>
            </div>
            @endif
            <a href="{{ route('admin.raffles.show', $raffle) }}" class="mt-4 inline-block text-blue-400 hover:text-blue-300 text-xs" wire:navigate>Ver detalle &rarr;</a>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-gray-500">No hay rifas creadas.</div>
        @endforelse
    </div>
</div>
