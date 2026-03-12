<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Detalle de Cliente')]
class ClientShow extends Component
{
    public User $user;

    public function mount(User $user)
    {
        $this->user = $user->load(['appointments.service', 'reviews']);
    }

    public function render()
    {
        return view('livewire.admin.client-show');
    }
}
