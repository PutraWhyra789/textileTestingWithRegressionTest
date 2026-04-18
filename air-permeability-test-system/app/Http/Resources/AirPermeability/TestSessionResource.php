<?php

namespace App\Http\Resources\AirPermeability;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'session_id' => $this->session_id,
            'user_id' => $this->user_id,
            'is_active' => $this->is_active,
            'started_at' => $this->started_at,
            'ended_at' => $this->ended_at,
        ];
    }
}
