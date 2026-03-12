<div class="max-w-2xl">
    @if(session()->has('message'))
    <div class="mb-4 p-3 bg-green-500/10 border border-green-500/20 rounded-lg text-green-400 text-sm">{{ session('message') }}</div>
    @endif

    <a href="{{ route('admin.appointments.index') }}" class="inline-flex items-center gap-1 text-amber-400 hover:text-amber-300 text-sm mb-4" wire:navigate>&larr; Volver a citas</a>

    <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border p-6">
        <div class="flex justify-between items-start mb-6">
            <h3 class="text-xl font-bold dark:text-white text-gray-900">Cita #{{ $appointment->id }}</h3>
            @php $colors = ['pendiente'=>'yellow','confirmada'=>'blue','completada'=>'green','cancelada'=>'red']; $c = $colors[$appointment->status]; @endphp
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-500/10 text-{{ $c }}-400 ring-1 ring-{{ $c }}-500/20">{{ ucfirst($appointment->status) }}</span>
        </div>

        <div class="grid grid-cols-2 gap-5 text-sm">
            <div><p class="text-gray-500 text-xs uppercase mb-1">Cliente</p><p class="font-semibold dark:text-white text-gray-900">{{ $appointment->user->name }}</p></div>
            <div><p class="text-gray-500 text-xs uppercase mb-1">Email</p><p class="dark:text-gray-300 text-gray-600">{{ $appointment->user->email }}</p></div>
            <div><p class="text-gray-500 text-xs uppercase mb-1">Servicio</p><p class="font-semibold text-amber-400">{{ $appointment->service->name }}</p></div>
            <div><p class="text-gray-500 text-xs uppercase mb-1">Precio</p><p class="text-green-400 font-semibold">${{ $appointment->service->price }}</p></div>
            <div><p class="text-gray-500 text-xs uppercase mb-1">Fecha</p><p class="dark:text-white text-gray-900">{{ $appointment->appointment_date->format('d/m/Y') }}</p></div>
            <div><p class="text-gray-500 text-xs uppercase mb-1">Hora</p><p class="dark:text-white text-gray-900">{{ $appointment->appointment_time }}</p></div>
            <div class="col-span-2"><p class="text-gray-500 text-xs uppercase mb-1">Notas</p><p class="dark:text-gray-400 text-gray-600">{{ $appointment->notes ?? 'Sin notas' }}</p></div>
        </div>

        @if(in_array($appointment->status, ['pendiente', 'confirmada']))
        <div class="mt-6 pt-4 dark:border-gray-700/50 border-gray-200/50 border-t flex gap-2">
            @if($appointment->status === 'pendiente')
            <button wire:click="updateStatus('confirmada')" class="bg-blue-500/10 text-blue-400 hover:bg-blue-500/20 px-4 py-2 rounded-lg text-sm font-medium ring-1 ring-blue-500/20 transition-colors">Confirmar</button>
            @endif
            <button wire:click="updateStatus('completada')" class="bg-green-500/10 text-green-400 hover:bg-green-500/20 px-4 py-2 rounded-lg text-sm font-medium ring-1 ring-green-500/20 transition-colors">Completar</button>
            <button wire:click="updateStatus('cancelada')" wire:confirm="Cancelar esta cita?" class="bg-red-500/10 text-red-400 hover:bg-red-500/20 px-4 py-2 rounded-lg text-sm font-medium ring-1 ring-red-500/20 transition-colors">Cancelar</button>
        </div>
        @endif

        @if($appointment->review)
        <div class="mt-6 p-4 dark:bg-gray-700/30 bg-gray-100/50 rounded-lg dark:border-gray-700/50 border-gray-200/50 border">
            <p class="text-xs text-gray-500 uppercase mb-2">Reseña del cliente</p>
            <p class="text-amber-400 text-lg">{{ str_repeat('★', $appointment->review->rating) }}{{ str_repeat('☆', 5 - $appointment->review->rating) }}</p>
            <p class="dark:text-gray-300 text-gray-600 text-sm mt-1">{{ $appointment->review->comment ?? 'Sin comentario' }}</p>
        </div>
        @endif
    </div>
</div>
