<?php

namespace App\Livewire\Admin;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        $today = Carbon::today();

        return view('livewire.admin.dashboard', [
            'todayAppointments' => Appointment::whereDate('appointment_date', $today)->count(),
            'estimatedRevenue' => Appointment::whereDate('appointment_date', $today)
                ->whereIn('status', ['confirmada', 'completada'])
                ->join('services', 'appointments.service_id', '=', 'services.id')
                ->sum('services.price'),
            'totalClients' => User::where('role', 'cliente')->count(),
            'pendingAppointments' => Appointment::where('status', 'pendiente')->count(),
            'recentAppointments' => Appointment::with(['user', 'service'])
                ->orderBy('appointment_date', 'desc')
                ->orderBy('appointment_time', 'desc')
                ->limit(10)
                ->get(),
            'topServices' => Service::withCount(['appointments' => fn($q) => $q->where('status', 'completada')])
                ->orderByDesc('appointments_count')
                ->limit(5)
                ->get(),
        ]);
    }
}
