<?php

namespace App\Livewire\Admin;

use App\Models\Appointment;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Citas')]
class Appointments extends Component
{
    use WithPagination;

    public string $statusFilter = '';
    public string $dateFilter = '';
    public string $search = '';

    protected $queryString = ['statusFilter', 'dateFilter', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updateStatus(Appointment $appointment, string $status)
    {
        $appointment->update(['status' => $status]);
        session()->flash('message', 'Estado actualizado a ' . ucfirst($status));
    }

    public function clearFilters()
    {
        $this->reset(['statusFilter', 'dateFilter', 'search']);
    }

    public function render()
    {
        $query = Appointment::with(['user', 'service'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc');

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->dateFilter) {
            $query->whereDate('appointment_date', $this->dateFilter);
        }

        if ($this->search) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$this->search}%"));
        }

        return view('livewire.admin.appointments', [
            'appointments' => $query->paginate(15),
        ]);
    }
}
