<?php

namespace App\Livewire\Admin;

use App\Models\Appointment;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Calendario')]
class AppointmentCalendar extends Component
{
    public int $month;
    public int $year;

    public function mount()
    {
        $this->month = now()->month;
        $this->year = now()->year;
    }

    public function previousMonth()
    {
        $date = Carbon::create($this->year, $this->month, 1)->subMonth();
        $this->month = $date->month;
        $this->year = $date->year;
    }

    public function nextMonth()
    {
        $date = Carbon::create($this->year, $this->month, 1)->addMonth();
        $this->month = $date->month;
        $this->year = $date->year;
    }

    public function render()
    {
        $appointments = Appointment::with(['user', 'service'])
            ->whereMonth('appointment_date', $this->month)
            ->whereYear('appointment_date', $this->year)
            ->orderBy('appointment_time')
            ->get()
            ->groupBy(fn($a) => $a->appointment_date->format('Y-m-d'));

        $firstDay = Carbon::create($this->year, $this->month, 1);
        $monthName = $firstDay->translatedFormat('F Y');

        return view('livewire.admin.appointment-calendar', [
            'appointments' => $appointments,
            'firstDay' => $firstDay,
            'daysInMonth' => $firstDay->daysInMonth,
            'startPad' => $firstDay->dayOfWeek,
            'monthName' => $monthName,
        ]);
    }
}
