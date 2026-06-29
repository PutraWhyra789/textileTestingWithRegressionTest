<?php

namespace App\Http\Requests\AirPermeability;

use Illuminate\Foundation\Http\FormRequest;

class StoreSpecificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'spec_min' => ['nullable', 'numeric', 'gt:0'],
            'spec_max' => ['nullable', 'numeric', 'gt:spec_min'],
            'set_by' => [
                'required',
                'uuid',
                \Illuminate\Validation\Rule::exists('users', 'user_id')->where('role', 'lab_manager'),
            ],
        ];
    }
}
