<?php

namespace Database\Factories;

use App\Models\TechPack;
use Illuminate\Database\Eloquent\Factories\Factory;

class TechPackFactory extends Factory
{
    protected $model = TechPack::class;

    public function definition(): array
    {
        return [
            'id' => \Illuminate\Support\Str::uuid()->toString(),
            'title' => fake()->sentence(3),
            'status' => 'DRAFT',
        ];
    }

    public function finalized(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'FINALIZED',
        ]);
    }

    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'AVAILABLE',
        ]);
    }

    public function incomplete(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'INCOMPLETE',
        ]);
    }
}