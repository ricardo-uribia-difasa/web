<div>
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <button wire:click="previousMonth" class="p-2 rounded-lg dark:bg-gray-800 bg-white border dark:border-gray-700 border-gray-300 dark:hover:bg-gray-700 hover:bg-gray-100 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <h3 class="text-lg font-bold capitalize dark:text-white text-gray-900">{{ $monthName }}</h3>
            <button wire:click="nextMonth" class="p-2 rounded-lg dark:bg-gray-800 bg-white border dark:border-gray-700 border-gray-300 dark:hover:bg-gray-700 hover:bg-gray-100 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
        <a href="{{ route('admin.appointments.index') }}" class="text-amber-400 hover:text-amber-300 text-sm" wire:navigate>Ver lista &rarr;</a>
    </div>

    <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border p-4">
        <div class="grid grid-cols-7 gap-1 mb-2">
            @foreach(['Dom','Lun','Mar','Mié','Jue','Vie','Sáb'] as $day)
            <div class="text-center text-xs font-semibold text-gray-500 py-2">{{ $day }}</div>
            @endforeach
        </div>

        <div class="grid grid-cols-7 gap-1">
            @for($i = 0; $i < $startPad; $i++)
            <div class="min-h-[90px] rounded-lg dark:bg-gray-900/20 bg-gray-100/20"></div>
            @endfor

            @for($day = 1; $day <= $daysInMonth; $day++)
            @php
                $dateStr = \Carbon\Carbon::create($year, $month, $day)->format('Y-m-d');
                $dayAppts = $appointments[$dateStr] ?? collect();
                $isToday = $dateStr === now()->format('Y-m-d');
            @endphp
            <div class="min-h-[90px] rounded-lg p-1.5 {{ $isToday ? 'bg-amber-500/5 ring-1 ring-amber-500/30' : 'dark:bg-gray-700/20 bg-gray-100/40 dark:hover:bg-gray-700/40 hover:bg-gray-200/40' }} transition-colors">
                <p class="text-xs font-bold mb-1 {{ $isToday ? 'text-amber-400' : 'dark:text-gray-400 text-gray-600' }}">{{ $day }}</p>
                @foreach($dayAppts->take(3) as $apt)
                @php $sc = ['pendiente'=>'yellow','confirmada'=>'blue','completada'=>'green','cancelada'=>'red'][$apt->status]; @endphp
                <div class="mb-0.5 px-1.5 py-0.5 rounded text-[10px] leading-tight truncate bg-{{ $sc }}-500/10 text-{{ $sc }}-400">
                    {{ substr($apt->appointment_time, 0, 5) }} {{ Str::limit($apt->user->name, 8, '') }}
                </div>
                @endforeach
                @if($dayAppts->count() > 3)
                <p class="text-[10px] text-gray-500 px-1">+{{ $dayAppts->count() - 3 }}</p>
                @endif
            </div>
            @endfor
        </div>
    </div>
</div>
