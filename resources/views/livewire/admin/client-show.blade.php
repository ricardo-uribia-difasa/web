<div>
    <a href="{{ route('admin.clients.index') }}" class="inline-flex items-center gap-1 text-amber-400 hover:text-amber-300 text-sm mb-4" wire:navigate>&larr; Volver</a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border p-6 text-center">
            <div class="w-16 h-16 bg-amber-500 rounded-full flex items-center justify-center text-gray-900 text-xl font-bold mx-auto mb-3">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
            <h3 class="text-lg font-bold dark:text-white text-gray-900">{{ $user->name }}</h3>
            <p class="dark:text-gray-400 text-gray-600 text-sm">{{ $user->email }}</p>
            <p class="text-gray-500 text-sm">{{ $user->phone ?? 'Sin teléfono' }}</p>
            <p class="dark:text-gray-600 text-gray-400 text-xs mt-2">Desde {{ $user->created_at->format('d/m/Y') }}</p>
            <div class="mt-4 grid grid-cols-2 gap-3">
                <div class="dark:bg-gray-900/50 bg-gray-100/50 rounded-lg p-3"><p class="text-xl font-bold text-amber-400">{{ $user->appointments->count() }}</p><p class="text-[10px] text-gray-500">Total</p></div>
                <div class="dark:bg-gray-900/50 bg-gray-100/50 rounded-lg p-3"><p class="text-xl font-bold text-green-400">{{ $user->appointments->where('status', 'completada')->count() }}</p><p class="text-[10px] text-gray-500">Completadas</p></div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border overflow-hidden">
                <div class="px-5 py-3 border-b dark:border-gray-700/50 border-gray-200/50"><h4 class="font-semibold text-sm dark:text-white text-gray-900">Historial de Citas</h4></div>
                <table class="w-full text-sm">
                    <thead class="text-xs text-gray-500 uppercase"><tr><th class="px-5 py-2 text-left">Servicio</th><th class="px-5 py-2 text-left">Fecha</th><th class="px-5 py-2 text-left">Estado</th></tr></thead>
                    <tbody class="divide-y dark:divide-gray-700/30 divide-gray-200/30">
                        @forelse($user->appointments->sortByDesc('appointment_date') as $apt)
                        <tr>
                            <td class="px-5 py-2.5 dark:text-white text-gray-900">{{ $apt->service->name }}</td>
                            <td class="px-5 py-2.5 dark:text-gray-400 text-gray-600">{{ $apt->appointment_date->format('d/m/Y') }} {{ substr($apt->appointment_time, 0, 5) }}</td>
                            <td class="px-5 py-2.5">
                                @php $c = ['pendiente'=>'yellow','confirmada'=>'blue','completada'=>'green','cancelada'=>'red'][$apt->status]; @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-{{ $c }}-500/10 text-{{ $c }}-400">{{ ucfirst($apt->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-5 py-6 text-center text-gray-500">Sin citas</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($user->reviews->isNotEmpty())
            <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border p-5">
                <h4 class="font-semibold text-sm dark:text-white text-gray-900 mb-3">Reseñas</h4>
                <div class="space-y-3">
                    @foreach($user->reviews as $review)
                    <div class="p-3 dark:bg-gray-900/50 bg-gray-100/50 rounded-lg">
                        <p class="text-amber-400">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</p>
                        <p class="dark:text-gray-400 text-gray-600 text-xs mt-1">{{ $review->comment ?? 'Sin comentario' }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
