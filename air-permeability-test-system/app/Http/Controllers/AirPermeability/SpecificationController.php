<?php

namespace App\Http\Controllers\AirPermeability;

use App\Http\Controllers\Controller;
use App\Http\Requests\AirPermeability\StoreSpecificationRequest;
use App\Http\Resources\AirPermeability\TestResultResource;
use App\Models\TestSession;
use App\Services\AirPermeability\AirPermeabilityService;

class SpecificationController extends Controller
{
    public function store(
        StoreSpecificationRequest $request,
        TestSession $session,
        AirPermeabilityService $service
    ): TestResultResource {
        $result = $service->storeSpecification($session, $request->validated());

        return new TestResultResource($result);
    }
}
