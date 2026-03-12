<div>
    @if(session()->has('message'))
    <div class="mb-4 p-3 bg-green-500/10 border border-green-500/20 rounded-lg text-green-400 text-sm" x-data="{s:true}" x-show="s" x-init="setTimeout(()=>s=false,3000)" x-transition>{{ session('message') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Schedule Settings -->
        <div class="lg:col-span-2 dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border p-6">
            <h3 class="font-semibold dark:text-white text-gray-900 mb-4">Horarios por Día</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-xs text-gray-500 uppercase border-b dark:border-gray-700/50 border-gray-200/50">
                        <tr><th class="pb-3 text-left">Día</th><th class="pb-3 text-left">Inicio</th><th class="pb-3 text-left">Fin</th><th class="pb-3 text-left">Slot</th><th class="pb-3 text-center">Activo</th></tr>
                    </thead>
                    <tbody class="divide-y dark:divide-gray-700/30 divide-gray-200/30">
                        @foreach($schedules as $i => $schedule)
                        <tr>
                            <td class="py-3 font-medium dark:text-white text-gray-900">{{ $schedule['day_name'] }}</td>
                            <td class="py-3"><input type="time" wire:model="schedules.{{ $i }}.start_time" class="dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-2 py-1.5 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"></td>
                            <td class="py-3"><input type="time" wire:model="schedules.{{ $i }}.end_time" class="dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-2 py-1.5 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent"></td>
                            <td class="py-3"><input type="number" wire:model="schedules.{{ $i }}.slot_duration" min="10" class="dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-2 py-1.5 text-sm dark:text-white text-gray-900 w-20 focus:ring-2 focus:ring-amber-500 focus:border-transparent"></td>
                            <td class="py-3 text-center"><input type="checkbox" wire:model="schedules.{{ $i }}.is_active" class="rounded dark:bg-gray-900 bg-gray-50 dark:border-gray-700 border-gray-300 text-amber-500 focus:ring-amber-500"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button wire:click="saveSchedules" class="mt-4 bg-amber-500 hover:bg-amber-600 text-gray-900 px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors">Guardar Horarios</button>
        </div>

        <!-- Blocked Slots -->
        <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border p-6">
            <h3 class="font-semibold dark:text-white text-gray-900 mb-4">Bloqueos</h3>
            <form wire:submit="addBlockedSlot" class="space-y-3 mb-6">
                <input type="date" wire:model="blockDate" required class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" wire:model.live="blockAllDay" class="rounded dark:bg-gray-900 bg-gray-50 dark:border-gray-700 border-gray-300 text-amber-500 focus:ring-amber-500">
                    <span class="text-sm dark:text-gray-300 text-gray-700">Todo el día</span>
                </label>
                @if(!$blockAllDay)
                <div class="grid grid-cols-2 gap-2">
                    <input type="time" wire:model="blockStartTime" class="dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                    <input type="time" wire:model="blockEndTime" class="dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                </div>
                @endif
                <input type="text" wire:model="blockReason" placeholder="Razón (opcional)" class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-3 py-2 text-sm dark:text-white text-gray-900 focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg text-sm font-semibold transition-colors">Bloquear</button>
            </form>

            <div class="space-y-2 max-h-64 overflow-y-auto">
                @forelse($blockedSlots as $slot)
                <div class="flex justify-between items-center p-2.5 dark:bg-gray-900/50 bg-gray-100/50 rounded-lg text-sm" wire:key="bs-{{ $slot->id }}">
                    <div>
                        <p class="font-medium text-xs dark:text-white text-gray-900">{{ $slot->date->format('d/m/Y') }}</p>
                        <p class="text-[11px] text-gray-500">{{ $slot->all_day ? 'Todo el día' : $slot->start_time . ' - ' . $slot->end_time }} {{ $slot->reason ? '- ' . $slot->reason : '' }}</p>
                    </div>
                    <button wire:click="deleteBlockedSlot({{ $slot->id }})" wire:confirm="Eliminar?" class="text-red-400 hover:text-red-300 p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                @empty
                <p class="text-center text-gray-500 text-xs py-4">Sin bloqueos</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
