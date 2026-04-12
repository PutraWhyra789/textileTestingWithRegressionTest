<?php

namespace Database\Seeders;

use App\Models\TechPack;
use Illuminate\Database\Seeder;

class TechPackSeeder extends Seeder
{
    public function run(): void
    {
        TechPack::create([
            'id' => 'a0a0a0a0-a0a0-a0a0-a0a0-a0a0a0a0a0a',
            'title' => 'Test Tech Pack',
            'status' => 'FINALIZED',
        ]);
    }
}