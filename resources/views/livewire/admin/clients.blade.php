<div>
    <div class="mb-6">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar por nombre, email o teléfono..." class="w-full sm:w-96 dark:bg-gray-800 bg-white border dark:border-gray-700 border-gray-300 rounded-lg px-4 py-2.5 text-sm dark:text-white text-gray-900 dark:placeholder-gray-500 placeholder-gray-400 focus:ring-2 focus:ring-amber-500 focus:border-transparent">
    </div>

    <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-xs text-gray-500 uppercase dark:bg-gray-800/50 bg-gray-50/50 border-b dark:border-gray-700/50 border-gray-200/50">
                    <tr>
                        <th class="px-5 py-3 text-left">Cliente</th>
                        <th class="px-5 py-3 text-left">Email</th>
                        <th class="px-5 py-3 text-left">Teléfono</th>
                        <th class="px-5 py-3 text-center">Citas</th>
                        <th class="px-5 py-3 text-left">Registro</th>
                        <th class="px-5 py-3 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y dark:divide-gray-700/30 divide-gray-200/30">
                    @forelse($clients as $client)
                    <tr class="dark:hover:bg-gray-700/20 hover:bg-gray-100/50 transition-colors" wire:key="cli-{{ $client->id }}">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-amber-500/10 rounded-full flex items-center justify-center text-amber-400 text-xs font-bold">{{ strtoupper(substr($client->name, 0, 2)) }}</div>
                                <span class="font-medium dark:text-white text-gray-900">{{ $client->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 dark:text-gray-400 text-gray-600">{{ $client->email }}</td>
                        <td class="px-5 py-3 dark:text-gray-400 text-gray-600">{{ $client->phone ?? '-' }}</td>
                        <td class="px-5 py-3 text-center"><span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-500/10 text-amber-400">{{ $client->appointments_count }}</span></td>
                        <td class="px-5 py-3 text-gray-500 text-xs">{{ $client->created_at->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('admin.clients.show', $client) }}" class="text-blue-400 hover:text-blue-300 text-xs" wire:navigate>Ver detalle</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-gray-500">No hay clientes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $clients->links() }}</div>
</div>
