<?php

namespace App\Services\AirPermeability;

use App\Enums\AirflowUnit;
use App\Models\SpecificationTarget;
use App\Models\TestHistory;
use App\Models\TestParameter;
use App\Models\TestResult;
use App\Models\TestSession;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AirPermeabilityService
{
    public function __construct(
        private readonly UnitConversionService $unitConversionService,
        private readonly FabricClassificationService $fabricClassificationService,
        private readonly SpecificationEvaluatorService $specificationEvaluatorService,
    ) {
    }

    public function createSession(string $userId): TestSession
    {
        return TestSession::query()->create([
            'user_id' => $userId,
            'is_active' => true,
            'started_at' => now(),
        ]);
    }

    public function storeParameters(TestSession $session, array $payload): TestParameter
    {
        $airflowUnit = $payload['airflow_unit'];
        $airflowRate = (float) $payload['airflow_rate'];
        $convertedAirflow = $this->unitConversionService->toMillilitersPerSecond($airflowRate, $airflowUnit);

        return TestParameter::query()->create([
            'session_id' => $session->session_id,
            'created_by' => $payload['created_by'],
            'sample_name' => $payload['sample_name'],
            'test_area_cm2' => $payload['test_area'],
            'pressure_pa' => $payload['pressure'],
            'airflow_rate' => $airflowRate,
            'airflow_unit' => $airflowUnit,
            'airflow_converted_mls' => $convertedAirflow,
            'default_area_applied' => (float) $payload['test_area'] === 20.0,
            'default_pressure_applied' => (float) $payload['pressure'] === 100.0,
        ]);
    }

    public function calculate(TestSession $session): TestResult
    {
        return DB::transaction(function () use ($session): TestResult {
            $parameter = TestParameter::query()
                ->where('session_id', $session->session_id)
                ->latest('created_at')
                ->first();

            if (! $parameter instanceof TestParameter) {
                throw ValidationException::withMessages([
                    'parameter' => 'No test parameters found for this session.',
                ]);
            }

            $q = (float) $parameter->airflow_converted_mls;
            $a = (float) $parameter->test_area_cm2;
            $apValue = round(($q * 167) / $a, 2);

            $classification = $this->fabricClassificationService->resolveByApValue($apValue);
            $formulaSubstitution = sprintf('AP = (%.4f x 167) / %.4f = %.2f mm/s', $q, $a, $apValue);

            $result = TestResult::query()->create([
                'param_id' => $parameter->param_id,
                'session_id' => $session->session_id,
                'ap_value_mms' => $apValue,
                'formula_used' => 'AP = (Q x 167) / A',
                'formula_substitution' => $formulaSubstitution,
                'classification_id' => $classification->classification_id,
                'calculated_at' => now(),
            ]);

            $evaluation = $this->specificationEvaluatorService->evaluate($result);

            $nextSequence = (int) TestHistory::query()
                ->where('session_id', $session->session_id)
                ->max('sequence_no') + 1;

            TestHistory::query()->create([
                'session_id' => $session->session_id,
                'result_id' => $result->result_id,
                'evaluation_id' => $evaluation->evaluation_id,
                'sequence_no' => $nextSequence,
                'is_deleted' => false,
                'recorded_at' => now(),
            ]);

            return $result->load([
                'parameter',
                'classification',
                'evaluation',
            ]);
        });
    }

    public function storeSpecification(TestSession $session, array $payload): TestResult
    {
        return DB::transaction(function () use ($session, $payload): TestResult {
            $result = TestResult::query()
                ->where('session_id', $session->session_id)
                ->latest('calculated_at')
                ->first();

            if (! $result instanceof TestResult) {
                throw ValidationException::withMessages([
                    'result' => 'No calculated result found for this session.',
                ]);
            }

            $specification = SpecificationTarget::query()->updateOrCreate(
                ['result_id' => $result->result_id],
                [
                    'set_by' => $payload['set_by'],
                    'standard_ref' => 'ISO 9237',
                    'min_value_mms' => $payload['spec_min'],
                    'max_value_mms' => $payload['spec_max'],
                ]
            );

            $evaluation = $this->specificationEvaluatorService->evaluate($result, $specification);

            TestHistory::query()
                ->where('session_id', $session->session_id)
                ->where('result_id', $result->result_id)
                ->update(['evaluation_id' => $evaluation->evaluation_id]);

            return $result->load([
                'parameter',
                'classification',
                'evaluation',
            ]);
        });
    }

    public function normalizeAirflowUnit(string $value): AirflowUnit
    {
        return AirflowUnit::from($value);
    }

    public function getSessionById(string $sessionId): ?TestSession
    {
        return TestSession::query()->find($sessionId);
    }

    public function getLatestParameter(TestSession $session): ?TestParameter
    {
        return TestParameter::query()
            ->where('session_id', $session->session_id)
            ->latest('created_at')
            ->first();
    }

    public function getLatestResult(TestSession $session): ?TestResult
    {
        return TestResult::query()
            ->with(['parameter', 'classification', 'evaluation'])
            ->where('session_id', $session->session_id)
            ->latest('calculated_at')
            ->first();
    }

    public function getHistory(TestSession $session): Collection
    {
        return TestHistory::query()
            ->with(['result.parameter', 'result.classification', 'evaluation'])
            ->where('session_id', $session->session_id)
            ->where('is_deleted', false)
            ->orderBy('sequence_no')
            ->get();
    }

    public function clearHistory(TestSession $session): void
    {
        TestHistory::query()
            ->where('session_id', $session->session_id)
            ->update(['is_deleted' => true]);
    }
}
