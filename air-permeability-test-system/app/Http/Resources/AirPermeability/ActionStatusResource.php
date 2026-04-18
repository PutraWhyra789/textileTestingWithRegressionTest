<?php

namespace App\Http\Resources\AirPermeability;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActionStatusResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'message' => $this->resource['message'],
        ];
    }
}
