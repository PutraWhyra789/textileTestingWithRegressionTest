<?php

namespace Database\Factories;

use App\Models\BomItem;
use App\Models\TechPack;
use Illuminate\Database\Eloquent\Factories\Factory;

class BomItemFactory extends Factory
{
    protected $model = BomItem::class;

    public function definition(): array
    {
        return [
            'id' => \Illuminate\Support\Str::uuid()->toString(),
            'tech_pack_id' => TechPack::factory(),
            'item_code' => strtoupper(fake()->bothify('???-####')),
            'material_name' => fake()->randomElement(['Cotton', 'Polyester', 'Silk', 'Linen', 'Wool']),
            'quantity' => fake()->randomFloat(3, 0.5, 5),
            'unit' => 'meter',
        ];
    }
}