<?php

namespace Database\Factories;

use App\Enums\ShapeType;
use App\Models\SvgDesign;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SvgDesign>
 */
class SvgDesignFactory extends Factory
{
    protected $model = SvgDesign::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'width' => fake()->numberBetween(60, 200),
            'height' => fake()->numberBetween(60, 200),
            'corner_radius' => fake()->numberBetween(0, 24),
            'color' => fake()->hexColor(),
            'shape_type' => fake()->randomElement(ShapeType::cases()),
        ];
    }
}
