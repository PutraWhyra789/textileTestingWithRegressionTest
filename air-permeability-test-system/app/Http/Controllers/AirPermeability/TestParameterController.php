<?php

namespace App\Http\Controllers\AirPermeability;

use App\Http\Controllers\Controller;
use App\Http\Requests\AirPermeability\StoreTestParameterRequest;
use App\Http\Requests\AirPermeability\StoreTestSessionRequest;
use App\Http\Resources\AirPermeability\TestParameterResource;
use App\Http\Resources\AirPermeability\TestResultResource;
use App\Http\Resources\AirPermeability\TestSessionResource;
use App\Models\TestSession;
use App\Services\AirPermeability\AirPermeabilityService;
use Illuminate\Http\JsonResponse;

class TestParameterController extends Controller
{
    public function createSession(StoreTestSessionRequest $request, AirPermeabilityService $service): JsonResponse
    {
        $session = $service->createSession($request->validated('user_id'));

        return (new TestSessionResource($session))
            ->response()
            ->setStatusCode(201);
    }

    public function store(StoreTestParameterRequest $request, TestSession $session, AirPermeabilityService $service): JsonResponse
    {
        $validated = $request->validated();
        $validated['created_by'] = $session->user_id;
        $validated['airflow_unit'] = $service->normalizeAirflowUnit($validated['airflow_unit']);

        $parameter = $service->storeParameters($session, $validated);

        return (new TestParameterResource($parameter))
            ->response()
            ->setStatusCode(201);
    }

    public function calculate(TestSession $session, AirPermeabilityService $service): TestResultResource
    {
        $result = $service->calculate($session);

        return new TestResultResource($result);
    }
}
