<?php

namespace App\Livewire\Admin;

use App\Models\BlockedSlot;
use App\Models\ScheduleSetting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Horarios')]
class Schedule extends Component
{
    public array $schedules = [];

    // Blocked slot form
    public string $blockDate = '';
    public string $blockStartTime = '';
    public string $blockEndTime = '';
    public bool $blockAllDay = false;
    public string $blockReason = '';

    public function mount()
    {
        $dayNames = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

        for ($i = 0; $i < 7; $i++) {
            $setting = ScheduleSetting::where('day_of_week', $i)->first();
            $this->schedules[$i] = [
                'day_of_week' => $i,
                'day_name' => $dayNames[$i],
                'start_time' => $setting->start_time ?? '09:00',
                'end_time' => $setting->end_time ?? '19:00',
                'slot_duration' => $setting->slot_duration ?? 30,
                'is_active' => $setting->is_active ?? false,
            ];
        }
    }

    public function saveSchedules()
    {
        foreach ($this->schedules as $data) {
            ScheduleSetting::updateOrCreate(
                ['day_of_week' => $data['day_of_week']],
                [
                    'start_time' => $data['start_time'],
                    'end_time' => $data['end_time'],
                    'slot_duration' => $data['slot_duration'],
                    'is_active' => $data['is_active'],
                ]
            );
        }

        session()->flash('message', 'Horarios actualizados.');
    }

    public function addBlockedSlot()
    {
        $this->validate([
            'blockDate' => 'required|date',
            'blockStartTime' => 'nullable|required_without:blockAllDay',
            'blockEndTime' => 'nullable|required_without:blockAllDay',
            'blockReason' => 'nullable|string|max:255',
        ]);

        BlockedSlot::create([
            'date' => $this->blockDate,
            'start_time' => $this->blockAllDay ? null : $this->blockStartTime,
            'end_time' => $this->blockAllDay ? null : $this->blockEndTime,
            'all_day' => $this->blockAllDay,
            'reason' => $this->blockReason,
        ]);

        $this->reset(['blockDate', 'blockStartTime', 'blockEndTime', 'blockAllDay', 'blockReason']);
        session()->flash('message', 'Bloqueo creado.');
    }

    public function deleteBlockedSlot(BlockedSlot $blockedSlot)
    {
        $blockedSlot->delete();
        session()->flash('message', 'Bloqueo eliminado.');
    }

    public function render()
    {
        return view('livewire.admin.schedule', [
            'blockedSlots' => BlockedSlot::orderBy('date', 'desc')->get(),
        ]);
    }
}
