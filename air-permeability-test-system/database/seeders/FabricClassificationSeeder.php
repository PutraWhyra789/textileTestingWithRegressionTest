<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FabricClassificationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('fabric_classifications')->insert([
            ['classification_id' => (string) Str::uuid(), 'label' => 'very_dense', 'ap_range_min' => 0.00, 'ap_range_max' => 20.00, 'display_color' => '#1F2937'],
            ['classification_id' => (string) Str::uuid(), 'label' => 'dense', 'ap_range_min' => 20.01, 'ap_range_max' => 80.00, 'display_color' => '#374151'],
            ['classification_id' => (string) Str::uuid(), 'label' => 'medium', 'ap_range_min' => 80.01, 'ap_range_max' => 200.00, 'display_color' => '#6B7280'],
            ['classification_id' => (string) Str::uuid(), 'label' => 'open', 'ap_range_min' => 200.01, 'ap_range_max' => 500.00, 'display_color' => '#9CA3AF'],
            ['classification_id' => (string) Str::uuid(), 'label' => 'very_open', 'ap_range_min' => 500.01, 'ap_range_max' => 999999.00, 'display_color' => '#D1D5DB'],
        ]);
    }
}
