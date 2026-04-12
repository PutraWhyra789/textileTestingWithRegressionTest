<?php

namespace App\Services;

use App\Models\TechPack;

class TechPackService
{
    public function getDetailsForVendor(string $uuid): array
    {
        $techPack = TechPack::with(['design', 'measurements', 'bomItems'])
            ->findOrFail($uuid);

        $isFinalized = in_array($techPack->status, ['AVAILABLE', 'FINALIZED']);

        return [
            'techPack' => $techPack,
            'isFinalized' => $isFinalized,
            'warning' => !$isFinalized ? 'Tech Pack is not finalized.' : null,
        ];
    }
}