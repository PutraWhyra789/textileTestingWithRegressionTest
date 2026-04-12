<?php

namespace Database\Factories;

use App\Models\Design;
use App\Models\TechPack;
use Illuminate\Database\Eloquent\Factories\Factory;

class DesignFactory extends Factory
{
    protected $model = Design::class;

    public function definition(): array
    {
        return [
            'id' => \Illuminate\Support\Str::uuid()->toString(),
            'tech_pack_id' => TechPack::factory(),
            'description' => fake()->paragraph(),
            'file_url' => fake()->optional()->url(),
        ];
    }
}