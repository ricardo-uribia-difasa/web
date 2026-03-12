<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Raffle extends Model
{
    protected $fillable = [
        'year', 'winner_user_id', 'prize_description', 'drawn_at', 'status',
    ];

    protected function casts(): array
    {
        return [
            'drawn_at' => 'datetime',
        ];
    }

    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_user_id');
    }

    public function participants()
    {
        return $this->hasMany(RaffleParticipant::class);
    }
}
