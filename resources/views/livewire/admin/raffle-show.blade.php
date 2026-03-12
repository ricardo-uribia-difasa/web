<div>
    @if(session()->has('message'))
    <div class="mb-4 p-3 bg-green-500/10 border border-green-500/20 rounded-lg text-green-400 text-sm">{{ session('message') }}</div>
    @endif

    <a href="{{ route('admin.raffles.index') }}" class="inline-flex items-center gap-1 text-amber-400 hover:text-amber-300 text-sm mb-4" wire:navigate>&larr; Volver</a>

    <div class="max-w-3xl">
        <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold dark:text-white text-gray-900">Rifa {{ $raffle->year }}</h3>
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $raffle->status === 'completada' ? 'bg-green-500/10 text-green-400 ring-1 ring-green-500/20' : 'bg-yellow-500/10 text-yellow-400 ring-1 ring-yellow-500/20' }}">{{ ucfirst($raffle->status) }}</span>
            </div>
            <p class="dark:text-gray-400 text-gray-600 text-sm">{{ $raffle->participants->count() }} participantes</p>

            @if($raffle->status === 'pendiente')
            <div class="mt-6 text-center" x-data="raffleAnimation(@js($participantNames))" @winner-selected.window="startAnimation($event.detail)">
                <button wire:click="draw" x-show="!animating && !finalWinner" class="bg-amber-500 hover:bg-amber-600 text-gray-900 font-bold px-8 py-3 rounded-xl text-lg transition-colors">
                    Realizar Sorteo
                </button>

                <!-- Animation -->
                <div x-show="animating" x-cloak class="mt-4">
                    <div class="dark:bg-gray-900 bg-gray-50 rounded-xl p-8 border-2 border-amber-500/50">
                        <p class="text-gray-500 text-sm mb-2">Intento <span x-text="attempt"></span> de 3</p>
                        <p class="text-4xl font-bold text-amber-400 h-14 flex items-center justify-center" x-text="currentName"></p>
                        <div class="mt-4 h-1.5 dark:bg-gray-700 bg-gray-300 rounded-full overflow-hidden">
                            <div class="h-full bg-amber-400 rounded-full transition-all" :style="'width:'+progress+'%'"></div>
                        </div>
                    </div>
                </div>

                <!-- Winner -->
                <div x-show="finalWinner" x-cloak x-transition class="mt-4">
                    <div class="dark:bg-gradient-to-b dark:from-amber-900/20 dark:to-gray-900 bg-gradient-to-b from-amber-100/50 to-white rounded-xl p-8 border-2 border-amber-400">
                        <p class="text-amber-400 text-lg mb-2">&#127942; GANADOR &#127942;</p>
                        <p class="text-4xl font-bold dark:text-white text-gray-900" x-text="finalWinner?.name"></p>
                        <p class="dark:text-gray-400 text-gray-600 mt-2" x-text="finalWinner?.email"></p>
                        <p class="text-sm text-gray-500 mt-1">Citas: <span class="text-amber-400" x-text="finalWinner?.appointments_count"></span></p>
                    </div>
                </div>
            </div>
            @else
            @if($raffle->winner)
            <div class="mt-6 text-center">
                <div class="dark:bg-gradient-to-b dark:from-amber-900/20 dark:to-gray-900 bg-gradient-to-b from-amber-100/50 to-white rounded-xl p-8 border-2 border-amber-400">
                    <p class="text-amber-400 text-lg mb-2">&#127942; GANADOR &#127942;</p>
                    <p class="text-4xl font-bold dark:text-white text-gray-900">{{ $raffle->winner->name }}</p>
                    <p class="dark:text-gray-400 text-gray-600 mt-2">{{ $raffle->winner->email }}</p>
                    <p class="text-sm text-gray-500 mt-2">{{ $raffle->drawn_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            @endif
            @endif
        </div>

        <!-- Participants -->
        <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border overflow-hidden">
            <div class="px-5 py-3 border-b dark:border-gray-700/50 border-gray-200/50"><h4 class="font-semibold text-sm dark:text-white text-gray-900">Participantes ({{ $raffle->participants->count() }})</h4></div>
            <table class="w-full text-sm">
                <thead class="text-xs text-gray-500 uppercase"><tr><th class="px-5 py-2 text-left">Nombre</th><th class="px-5 py-2 text-left">Email</th><th class="px-5 py-2 text-center">Citas</th></tr></thead>
                <tbody class="divide-y dark:divide-gray-700/30 divide-gray-200/30">
                    @foreach($raffle->participants as $p)
                    <tr class="{{ $raffle->winner_user_id === $p->user_id ? 'bg-amber-500/5' : '' }}">
                        <td class="px-5 py-2.5 font-medium dark:text-white text-gray-900">{{ $p->user->name }} @if($raffle->winner_user_id === $p->user_id) <span class="text-amber-400">&#127942;</span> @endif</td>
                        <td class="px-5 py-2.5 dark:text-gray-400 text-gray-600">{{ $p->user->email }}</td>
                        <td class="px-5 py-2.5 text-center dark:text-white text-gray-900">{{ $p->appointments_count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function raffleAnimation(names) {
    return {
        names: names,
        animating: false,
        attempt: 0,
        currentName: '',
        progress: 0,
        finalWinner: null,

        async startAnimation(detail) {
            this.animating = true;
            this.finalWinner = null;
            const winner = detail.winner;

            for (let a = 1; a <= 3; a++) {
                this.attempt = a;
                this.progress = 0;
                const dur = a === 3 ? 4000 : 2000;
                const interval = a === 3 ? 150 : 80;
                const steps = dur / interval;

                for (let i = 0; i < steps; i++) {
                    this.currentName = this.names[Math.floor(Math.random() * this.names.length)];
                    this.progress = (i / steps) * 100;
                    await new Promise(r => setTimeout(r, interval));
                }
                this.progress = 100;
                if (a < 3) await new Promise(r => setTimeout(r, 800));
            }

            this.currentName = winner.name;
            this.animating = false;
            this.finalWinner = winner;
        }
    };
}
</script>
@endpush
