<div>
    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="dark:bg-gray-800 bg-white rounded-xl p-5 dark:border-gray-700/50 border-gray-200/50 border">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Citas Hoy</p>
                    <p class="text-3xl font-extrabold text-amber-400 mt-1">{{ $todayAppointments }}</p>
                </div>
                <div class="w-10 h-10 bg-amber-500/10 rounded-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
        </div>
        <div class="dark:bg-gray-800 bg-white rounded-xl p-5 dark:border-gray-700/50 border-gray-200/50 border">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Ingresos Hoy</p>
                    <p class="text-3xl font-extrabold text-green-400 mt-1">${{ number_format($estimatedRevenue, 2) }}</p>
                </div>
                <div class="w-10 h-10 bg-green-500/10 rounded-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="dark:bg-gray-800 bg-white rounded-xl p-5 dark:border-gray-700/50 border-gray-200/50 border">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Clientes</p>
                    <p class="text-3xl font-extrabold text-blue-400 mt-1">{{ $totalClients }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="dark:bg-gray-800 bg-white rounded-xl p-5 dark:border-gray-700/50 border-gray-200/50 border">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Pendientes</p>
                    <p class="text-3xl font-extrabold text-yellow-400 mt-1">{{ $pendingAppointments }}</p>
                </div>
                <div class="w-10 h-10 bg-yellow-500/10 rounded-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Appointments -->
        <div class="lg:col-span-2 dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border overflow-hidden">
            <div class="px-5 py-4 dark:border-gray-700/50 border-gray-200/50 border-b flex justify-between items-center">
                <h3 class="font-semibold dark:text-white text-gray-900">Citas Recientes</h3>
                <a href="{{ route('admin.appointments.index') }}" class="text-amber-400 hover:text-amber-300 text-sm">Ver todas &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-xs text-gray-500 uppercase dark:bg-gray-800/50 bg-gray-50/50">
                        <tr>
                            <th class="px-5 py-3 text-left">Cliente</th>
                            <th class="px-5 py-3 text-left">Servicio</th>
                            <th class="px-5 py-3 text-left">Fecha</th>
                            <th class="px-5 py-3 text-left">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y dark:divide-gray-700/30 divide-gray-200/30">
                        @forelse($recentAppointments as $apt)
                        <tr class="dark:hover:bg-gray-700/20 hover:bg-gray-100/50 transition-colors">
                            <td class="px-5 py-3 font-medium dark:text-white text-gray-900">{{ $apt->user->name }}</td>
                            <td class="px-5 py-3 dark:text-gray-400 text-gray-600">{{ $apt->service->name }}</td>
                            <td class="px-5 py-3 dark:text-gray-400 text-gray-600">{{ $apt->appointment_date->format('d/m') }} {{ substr($apt->appointment_time, 0, 5) }}</td>
                            <td class="px-5 py-3">
                                @php $colors = ['pendiente'=>'yellow','confirmada'=>'blue','completada'=>'green','cancelada'=>'red']; $c = $colors[$apt->status]; @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-500/10 text-{{ $c }}-400 ring-1 ring-{{ $c }}-500/20">{{ ucfirst($apt->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-gray-500">Sin citas recientes</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Services -->
        <div class="dark:bg-gray-800 bg-white rounded-xl dark:border-gray-700/50 border-gray-200/50 border p-5">
            <h3 class="font-semibold dark:text-white text-gray-900 mb-4">Servicios Populares</h3>
            <div class="space-y-3">
                @foreach($topServices as $service)
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium dark:text-white text-gray-900">{{ $service->name }}</p>
                        <p class="text-xs text-gray-500">${{ $service->price }}</p>
                    </div>
                    <span class="text-xs bg-amber-500/10 text-amber-400 px-2 py-1 rounded-full font-medium">{{ $service->appointments_count }} citas</span>
                </div>
                @endforeach
            </div>

            <div class="mt-6 pt-4 dark:border-gray-700/50 border-gray-200/50 border-t space-y-2">
                <a href="{{ route('admin.appointments.calendar') }}" class="flex items-center gap-2 text-sm dark:text-gray-400 text-gray-600 hover:text-amber-400 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Ver Calendario
                </a>
                <a href="{{ route('admin.services.index') }}" class="flex items-center gap-2 text-sm dark:text-gray-400 text-gray-600 hover:text-amber-400 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Gestionar Servicios
                </a>
            </div>
        </div>
    </div>
</div>
