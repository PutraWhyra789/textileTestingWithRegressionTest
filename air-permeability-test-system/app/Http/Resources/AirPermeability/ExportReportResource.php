<?php

namespace App\Http\Resources\AirPermeability;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExportReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'export_id' => $this->export_id,
            'session_id' => $this->session_id,
            'export_format' => $this->export_format,
            'export_method' => $this->export_method,
            'record_count' => $this->record_count,
            'generated_at' => $this->generated_at,
            'file_content' => $this->file_content,
        ];
    }
}
