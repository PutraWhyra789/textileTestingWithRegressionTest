<?php

namespace App\Http\Resources\AirPermeability;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestParameterResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'param_id' => $this->param_id,
            'session_id' => $this->session_id,
            'sample_name' => $this->sample_name,
            'test_area_cm2' => $this->test_area_cm2,
            'pressure_pa' => $this->pressure_pa,
            'airflow_rate' => $this->airflow_rate,
            'airflow_unit' => $this->airflow_unit?->value,
            'airflow_converted_mls' => $this->airflow_converted_mls,
            'default_area_applied' => $this->default_area_applied,
            'default_pressure_applied' => $this->default_pressure_applied,
            'created_at' => $this->created_at,
        ];
    }
}
