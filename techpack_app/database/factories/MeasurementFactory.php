<?php

namespace Database\Factories;

use App\Models\Measurement;
use App\Models\TechPack;
use Illuminate\Database\Eloquent\Factories\Factory;

class MeasurementFactory extends Factory
{
    protected $model = Measurement::class;

    public function definition(): array
    {
        return [
            'id' => \Illuminate\Support\Str::uuid()->toString(),
            'tech_pack_id' => TechPack::factory(),
            'size_label' => fake()->randomElement(['XS', 'S', 'M', 'L', 'XL']),
            'chest' => fake()->randomFloat(2, 30, 50),
            'waist' => fake()->randomFloat(2, 25, 45),
            'hip' => fake()->randomFloat(2, 30, 50),
            'unit' => 'cm',
        ];
    }
}