<?php

namespace App\Services\AirPermeability;

use App\Enums\FabricClassificationLabel;
use App\Models\FabricClassification;
use Illuminate\Validation\ValidationException;

class FabricClassificationService
{
    public function resolveByApValue(float $apValue): FabricClassification
    {
        $classification = FabricClassification::query()
            ->where('ap_range_min', '<=', $apValue)
            ->where('ap_range_max', '>=', $apValue)
            ->first();

        if ($classification instanceof FabricClassification) {
            return $classification;
        }

        $fallback = FabricClassification::query()
            ->where('label', FabricClassificationLabel::VERY_OPEN->value)
            ->first();

        if (! $fallback instanceof FabricClassification) {
            throw ValidationException::withMessages([
                'classification' => 'Fabric classifications are not seeded.',
            ]);
        }

        return $fallback;
    }
}
