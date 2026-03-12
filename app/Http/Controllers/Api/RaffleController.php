<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RaffleResource;
use App\Models\Raffle;

class RaffleController extends Controller
{
    public function index()
    {
        $raffles = Raffle::with('winner')
            ->withCount('participants')
            ->orderBy('year', 'desc')
            ->get();

        return RaffleResource::collection($raffles);
    }

    public function show(Raffle $raffle)
    {
        $raffle->load(['winner', 'participants.user']);
        $raffle->loadCount('participants');

        return new RaffleResource($raffle);
    }

    public function currentYear()
    {
        $raffle = Raffle::where('year', now()->year)
            ->with('winner')
            ->withCount('participants')
            ->first();

        if (!$raffle) {
            return response()->json(['message' => 'No hay rifa para este año.'], 404);
        }

        return new RaffleResource($raffle);
    }
}
