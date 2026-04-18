<?php

namespace App\Http\Requests\AirPermeability;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'uuid', 'exists:users,user_id'],
        ];
    }
}
