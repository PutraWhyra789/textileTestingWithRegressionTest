<?php

namespace App\Http\Controllers\AirPermeability;

use App\Http\Controllers\Controller;
use App\Http\Resources\AirPermeability\ActionStatusResource;
use App\Http\Resources\AirPermeability\TestHistoryResource;
use App\Models\TestSession;
use App\Services\AirPermeability\AirPermeabilityService;
use Illuminate\Http\JsonResponse;

class TestHistoryController extends Controller
{
    public function index(TestSession $session, AirPermeabilityService $service)
    {
        $history = $service->getHistory($session);

        return TestHistoryResource::collection($history);
    }

    public function destroy(TestSession $session, AirPermeabilityService $service): JsonResponse
    {
        $service->clearHistory($session);

        return (new ActionStatusResource(['message' => 'Session history cleared.']))
            ->response();
    }
}
