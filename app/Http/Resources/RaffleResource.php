<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RaffleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'year' => $this->year,
            'winner' => new UserResource($this->whenLoaded('winner')),
            'prize_description' => $this->prize_description,
            'drawn_at' => $this->drawn_at,
            'status' => $this->status,
            'participants_count' => $this->whenCounted('participants'),
        ];
    }
}
