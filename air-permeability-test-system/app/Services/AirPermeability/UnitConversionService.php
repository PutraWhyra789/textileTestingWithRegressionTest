<?php

namespace App\Services\AirPermeability;

use App\Enums\AirflowUnit;

class UnitConversionService
{
    public function toMillilitersPerSecond(float $value, AirflowUnit $unit): float
    {
        return match ($unit) {
            AirflowUnit::L_PER_MIN => $value * (1000 / 60),
            AirflowUnit::MM_PER_S, AirflowUnit::ML_PER_S => $value,
        };
    }
}
