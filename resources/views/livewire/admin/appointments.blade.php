<div>
    @if(session()->has('message'))
    <div class="mb-4 p-3 bg-green-500/10 border border-green-500/20 rounded-lg text-green-400 text-sm" x-data="{ s: true }" x-show="s" x-init="setTimeout(()=>s=false,3000)" x-transition>{{ session('message') }}</div>
    @endif

    <!-- Filters -->
    <div class="flex flex-wrap gap-3 mb-6">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar cliente..." class="dark:bg-gray-800 bg-white border dark:border-gray-700 border-gray-300 rounded-lg px-4 py-2 text-sm dark:text-white text-gray-900 dark:placeholder-gray-500 placeholder-gray-400 focus:ring-2 focus:ring-amber-500 focus:border-transparent w-full sm:w-64">
        <select wire:model.live="statusFilter" class="dark:bg-gray-800 bg-white border dark:border-gray-700 border-gray-300 rounded-lg px-4 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            <option value="">Todos los estados</option>
            <option value="pendiente">Pendiente</option>
            <option value="confirmada">Confirmada</option>
            <option value="completada">Completada</option>
            <option value="cancelada">Cancelada</option>
        </select>
        <input type="date" wire:model.live="dateFilter" class="dark:bg-gray-800 bg-white border dark:border-gray-700 border-gray-300 rounded-lg px-4 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent">
        @if($statusFilter || $dateFilter || $search)
        <button wire:click="clearFilters" class="dark:text-gray-400 text-gray-600 dark:hover:text-white hover:text-gray-900 text-sm px-3 py-2">Limpiar</button>
        @endif
        <a href="{{ route('admin.appointments.calendar') }}" class="ml-auto bg-amber-500 hover:bg-amber-600 text-gray-900 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Calendario</a>
    </div>

    <!-- Table -->
    <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-xs text-gray-500 uppercase dark:bg-gray-800/50 bg-gray-50/50 border-b dark:border-gray-700/50 border-gray-200/50">
                    <tr>
                        <th class="px-5 py-3 text-left">Cliente</th>
                        <th class="px-5 py-3 text-left">Servicio</th>
                        <th class="px-5 py-3 text-left">Fecha</th>
                        <th class="px-5 py-3 text-left">Hora</th>
                        <th class="px-5 py-3 text-left">Estado</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y dark:divide-gray-700/30 divide-gray-200/30">
                    @forelse($appointments as $apt)
                    <tr class="dark:hover:bg-gray-700/20 hover:bg-gray-100/50 transition-colors" wire:key="apt-{{ $apt->id }}">
                        <td class="px-5 py-3 font-medium dark:text-white text-gray-900">{{ $apt->user->name }}</td>
                        <td class="px-5 py-3 dark:text-gray-400 text-gray-600">{{ $apt->service->name }}</td>
                        <td class="px-5 py-3 dark:text-gray-400 text-gray-600">{{ $apt->appointment_date->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 dark:text-gray-400 text-gray-600">{{ substr($apt->appointment_time, 0, 5) }}</td>
                        <td class="px-5 py-3">
                            @php $colors = ['pendiente'=>'yellow','confirmada'=>'blue','completada'=>'green','cancelada'=>'red']; $c = $colors[$apt->status]; @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-500/10 text-{{ $c }}-400 ring-1 ring-{{ $c }}-500/20">{{ ucfirst($apt->status) }}</span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('admin.appointments.show', $apt) }}" class="text-blue-400 hover:text-blue-300 p-1.5 rounded-lg hover:bg-blue-500/10 transition-colors" title="Ver">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                @if($apt->status === 'pendiente')
                                <button wire:click="updateStatus({{ $apt->id }}, 'confirmada')" class="text-green-400 hover:text-green-300 p-1.5 rounded-lg hover:bg-green-500/10 transition-colors" title="Confirmar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </button>
                                @endif
                                @if(in_array($apt->status, ['pendiente', 'confirmada']))
                                <button wire:click="updateStatus({{ $apt->id }}, 'completada')" class="text-amber-400 hover:text-amber-300 p-1.5 rounded-lg hover:bg-amber-500/10 transition-colors" title="Completar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </button>
                                <button wire:click="updateStatus({{ $apt->id }}, 'cancelada')" wire:confirm="Cancelar esta cita?" class="text-red-400 hover:text-red-300 p-1.5 rounded-lg hover:bg-red-500/10 transition-colors" title="Cancelar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-gray-500">No hay citas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $appointments->links() }}</div>
</div>
