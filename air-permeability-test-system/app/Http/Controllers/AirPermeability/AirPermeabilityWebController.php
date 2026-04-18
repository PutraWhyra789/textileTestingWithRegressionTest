<?php

namespace App\Http\Controllers\AirPermeability;

use App\Enums\AirflowUnit;
use App\Http\Controllers\Controller;
use App\Http\Requests\AirPermeability\ExportReportRequest;
use App\Http\Requests\AirPermeability\StoreSpecificationRequest;
use App\Http\Requests\AirPermeability\StoreTestParameterRequest;
use App\Http\Requests\AirPermeability\StoreTestSessionRequest;
use App\Models\TestSession;
use App\Models\User;
use App\Services\AirPermeability\AirPermeabilityService;
use App\Services\AirPermeability\ReportExporterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AirPermeabilityWebController extends Controller
{
    private const CURRENT_SESSION_KEY = 'air_permeability_session_id';

    public function index(Request $request, AirPermeabilityService $service): View
    {
        $users = collect();
        $sessions = collect();
        $session = null;
        $latestParameter = null;
        $latestResult = null;
        $history = collect();

        if (Schema::hasTable('users')) {
            $users = User::query()->orderBy('full_name')->get();
        }

        if (Schema::hasTable('test_sessions')) {
            $sessions = TestSession::query()
                ->orderByDesc('started_at')
                ->limit(20)
                ->get();

            $sessionId = $request->session()->get(self::CURRENT_SESSION_KEY);

            if (is_string($sessionId)) {
                $session = $service->getSessionById($sessionId);
            }

            if ($session instanceof TestSession) {
                $latestParameter = $service->getLatestParameter($session);
                $latestResult = $service->getLatestResult($session);
                $history = $service->getHistory($session);
            }
        }

        return view('air-permeability.dashboard', [
            'users' => $users,
            'sessions' => $sessions,
            'currentSession' => $session,
            'latestParameter' => $latestParameter,
            'latestResult' => $latestResult,
            'history' => $history,
            'airflowUnits' => AirflowUnit::cases(),
        ]);
    }

    public function createSession(
        StoreTestSessionRequest $request,
        AirPermeabilityService $service
    ): RedirectResponse {
        $session = $service->createSession($request->validated('user_id'));

        $request->session()->put(self::CURRENT_SESSION_KEY, $session->session_id);

        return back()->with('status', 'New test session created and activated.');
    }

    public function switchSession(Request $request, AirPermeabilityService $service): RedirectResponse
    {
        $validated = $request->validate([
            'session_id' => ['required', 'uuid'],
        ]);

        $session = $service->getSessionById($validated['session_id']);

        if (! $session instanceof TestSession) {
            throw ValidationException::withMessages([
                'session_id' => 'The selected session does not exist.',
            ]);
        }

        $request->session()->put(self::CURRENT_SESSION_KEY, $session->session_id);

        return back()->with('status', 'Session switched successfully.');
    }

    public function storeParameters(
        StoreTestParameterRequest $request,
        AirPermeabilityService $service
    ): RedirectResponse {
        $session = $this->resolveCurrentSession($request, $service);

        $validated = $request->validated();
        $validated['created_by'] = $session->user_id;
        $validated['airflow_unit'] = $service->normalizeAirflowUnit($validated['airflow_unit']);

        $service->storeParameters($session, $validated);

        return back()->with('status', 'Test parameters saved.');
    }

    public function calculate(Request $request, AirPermeabilityService $service): RedirectResponse
    {
        $session = $this->resolveCurrentSession($request, $service);

        $service->calculate($session);

        return back()->with('status', 'AP result calculated and added to session history.');
    }

    public function storeSpecification(
        StoreSpecificationRequest $request,
        AirPermeabilityService $service
    ): RedirectResponse {
        $session = $this->resolveCurrentSession($request, $service);

        $service->storeSpecification($session, $request->validated());

        return back()->with('status', 'Specification evaluated and pass/fail locked.');
    }

    public function clearHistory(Request $request, AirPermeabilityService $service): RedirectResponse
    {
        $session = $this->resolveCurrentSession($request, $service);

        $service->clearHistory($session);

        return back()->with('status', 'History cleared for current session.');
    }

    public function export(
        ExportReportRequest $request,
        AirPermeabilityService $airPermeabilityService,
        ReportExporterService $reportExporterService
    ) {
        $session = $this->resolveCurrentSession($request, $airPermeabilityService);
        $validated = $request->validated();

        $report = $reportExporterService->export($session, $validated);

        if ($validated['export_method'] === 'clipboard') {
            return back()
                ->with('status', 'Report generated for clipboard copy.')
                ->with('clipboard_content', $report->file_content);
        }

        $extension = $report->export_format;
        $filename = sprintf('air-permeability-%s.%s', $session->session_id, $extension);
        $contentType = $extension === 'csv' ? 'text/csv; charset=UTF-8' : 'text/plain; charset=UTF-8';

        return response($report->file_content, 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function resolveCurrentSession(Request $request, AirPermeabilityService $service): TestSession
    {
        $sessionId = $request->session()->get(self::CURRENT_SESSION_KEY);
        $session = is_string($sessionId) ? $service->getSessionById($sessionId) : null;

        if (! $session instanceof TestSession) {
            throw ValidationException::withMessages([
                'session' => 'Create or switch to a session before performing this action.',
            ]);
        }

        return $session;
    }
}
