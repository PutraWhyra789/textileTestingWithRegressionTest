<?php

namespace App\Http\Resources\AirPermeability;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'history_id' => $this->history_id,
            'session_id' => $this->session_id,
            'sequence_no' => $this->sequence_no,
            'recorded_at' => $this->recorded_at,
            'sample_name' => $this->result?->parameter?->sample_name,
            'ap_value_mms' => $this->result?->ap_value_mms,
            'classification' => $this->result?->classification?->label?->value,
            'pressure_pa' => $this->result?->parameter?->pressure_pa,
            'pass_fail_status' => $this->evaluation?->status?->value,
        ];
    }
}
