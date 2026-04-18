<?php

namespace App\Http\Controllers\AirPermeability;

use App\Http\Controllers\Controller;
use App\Http\Requests\AirPermeability\ExportReportRequest;
use App\Http\Resources\AirPermeability\ExportReportResource;
use App\Models\TestSession;
use App\Services\AirPermeability\ReportExporterService;
use Illuminate\Http\JsonResponse;

class ExportReportController extends Controller
{
    public function store(
        ExportReportRequest $request,
        TestSession $session,
        ReportExporterService $service
    ): JsonResponse {
        $report = $service->export($session, $request->validated());

        return (new ExportReportResource($report))
            ->response()
            ->setStatusCode(201);
    }
}
