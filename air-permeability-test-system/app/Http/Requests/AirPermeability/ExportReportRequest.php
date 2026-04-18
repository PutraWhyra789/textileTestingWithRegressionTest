<?php

namespace App\Http\Requests\AirPermeability;

use Illuminate\Foundation\Http\FormRequest;

class ExportReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'export_method' => $this->input('export_method', 'download'),
        ]);
    }

    public function rules(): array
    {
        return [
            'export_format' => ['required', 'in:txt,csv'],
            'export_method' => ['required', 'in:download,clipboard'],
            'exported_by' => ['required', 'uuid', 'exists:users,user_id'],
        ];
    }
}
