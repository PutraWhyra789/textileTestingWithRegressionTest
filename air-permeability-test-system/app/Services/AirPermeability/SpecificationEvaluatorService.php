<?php

namespace App\Services\AirPermeability;

use App\Enums\PassFailStatus;
use App\Models\PassFailEvaluation;
use App\Models\SpecificationTarget;
use App\Models\TestResult;

class SpecificationEvaluatorService
{
    public function evaluate(TestResult $result, ?SpecificationTarget $specificationTarget = null): PassFailEvaluation
    {
        $status = PassFailStatus::NO_TARGET_SPECIFICATION;

        if ($specificationTarget instanceof SpecificationTarget
            && $specificationTarget->min_value_mms !== null
            && $specificationTarget->max_value_mms !== null) {
            $apValue = (float) $result->ap_value_mms;
            $min = (float) $specificationTarget->min_value_mms;
            $max = (float) $specificationTarget->max_value_mms;

            $status = $apValue >= $min && $apValue <= $max
                ? PassFailStatus::PASS
                : PassFailStatus::FAIL;
        }

        return PassFailEvaluation::query()->updateOrCreate(
            ['result_id' => $result->result_id],
            [
                'spec_id' => $specificationTarget?->spec_id,
                'status' => $status,
                'is_locked' => true,
                'evaluated_at' => now(),
            ]
        );
    }
}
