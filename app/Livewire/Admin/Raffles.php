<?php

namespace App\Livewire\Admin;

use App\Models\Appointment;
use App\Models\Raffle;
use App\Models\RaffleParticipant;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Rifas')]
class Raffles extends Component
{
    public function createRaffle()
    {
        $previousYear = now()->year - 1;

        if (Raffle::where('year', $previousYear)->exists()) {
            session()->flash('message', "La rifa del año {$previousYear} ya existe.");
            return;
        }

        $clientIds = Appointment::where('status', 'completada')
            ->whereYear('appointment_date', $previousYear)
            ->distinct()
            ->pluck('user_id');

        if ($clientIds->isEmpty()) {
            session()->flash('message', "No hay clientes con citas completadas en {$previousYear}.");
            return;
        }

        $raffle = Raffle::create([
            'year' => $previousYear,
            'status' => 'pendiente',
        ]);

        foreach ($clientIds as $userId) {
            $count = Appointment::where('user_id', $userId)
                ->where('status', 'completada')
                ->whereYear('appointment_date', $previousYear)
                ->count();

            RaffleParticipant::create([
                'raffle_id' => $raffle->id,
                'user_id' => $userId,
                'appointments_count' => $count,
            ]);
        }

        session()->flash('message', "Rifa {$previousYear} creada con {$clientIds->count()} participantes.");
    }

    public function render()
    {
        return view('livewire.admin.raffles', [
            'raffles' => Raffle::with('winner')->orderBy('year', 'desc')->get(),
        ]);
    }
}
