<?php

namespace App\Http\Resources\AirPermeability;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestResultResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'result_id' => $this->result_id,
            'session_id' => $this->session_id,
            'sample_name' => $this->parameter?->sample_name,
            'test_area_cm2' => $this->parameter?->test_area_cm2,
            'pressure_pa' => $this->parameter?->pressure_pa,
            'airflow_rate' => $this->parameter?->airflow_rate,
            'airflow_unit' => $this->parameter?->airflow_unit?->value,
            'airflow_converted_mls' => $this->parameter?->airflow_converted_mls,
            'ap_value_mms' => $this->ap_value_mms,
            'formula_substitution' => $this->formula_substitution,
            'classification' => $this->classification?->label?->value,
            'pass_fail_status' => $this->evaluation?->status?->value,
            'is_locked' => $this->evaluation?->is_locked,
            'calculated_at' => $this->calculated_at,
        ];
    }
}
