<?php

namespace App\Http\Requests\AirPermeability;

use App\Enums\AirflowUnit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTestParameterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'test_area' => $this->input('test_area', 20.00),
            'pressure' => $this->input('pressure', 100.00),
        ]);
    }

    public function rules(): array
    {
        return [
            'sample_name' => ['required', 'string', 'max:150'],
            'test_area' => ['required', 'numeric', 'gt:0'],
            'pressure' => ['required', 'numeric', 'gt:0'],
            'airflow_rate' => ['required', 'numeric', 'gt:0'],
            'airflow_unit' => ['required', Rule::enum(AirflowUnit::class)],
        ];
    }
}
