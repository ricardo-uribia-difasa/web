<?php

namespace App\Livewire\Admin;

use App\Models\Appointment;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Detalle de Cita')]
class AppointmentShow extends Component
{
    public Appointment $appointment;

    public function mount(Appointment $appointment)
    {
        $this->appointment = $appointment->load(['user', 'service', 'review']);
    }

    public function updateStatus(string $status)
    {
        $this->appointment->update(['status' => $status]);
        $this->appointment->refresh();
        session()->flash('message', 'Estado actualizado a ' . ucfirst($status));
    }

    public function render()
    {
        return view('livewire.admin.appointment-show');
    }
}
