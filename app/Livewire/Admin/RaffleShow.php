<?php

namespace App\Livewire\Admin;

use App\Models\Raffle;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Detalle de Rifa')]
class RaffleShow extends Component
{
    public Raffle $raffle;
    public bool $drawing = false;
    public ?array $winner = null;
    public array $participantNames = [];

    public function mount(Raffle $raffle)
    {
        $this->raffle = $raffle->load(['winner', 'participants.user']);
        $this->participantNames = $raffle->participants->map(fn($p) => $p->user->name)->toArray();
    }

    public function draw()
    {
        if ($this->raffle->status === 'completada') {
            session()->flash('message', 'Esta rifa ya fue realizada.');
            return;
        }

        $participants = $this->raffle->participants()->with('user')->get();

        if ($participants->isEmpty()) {
            session()->flash('message', 'No hay participantes.');
            return;
        }

        $winnerParticipant = $participants->random();

        $this->raffle->update([
            'winner_user_id' => $winnerParticipant->user_id,
            'drawn_at' => now(),
            'status' => 'completada',
        ]);

        $this->raffle->refresh();
        $this->raffle->load(['winner', 'participants.user']);

        $this->winner = [
            'name' => $winnerParticipant->user->name,
            'email' => $winnerParticipant->user->email,
            'appointments_count' => $winnerParticipant->appointments_count,
        ];

        $this->dispatch('winner-selected', winner: $this->winner, participants: $this->participantNames);
    }

    public function render()
    {
        return view('livewire.admin.raffle-show');
    }
}
