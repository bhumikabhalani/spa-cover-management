<?php

namespace Database\Factories;

use App\Enums\ShapeType;
use App\Models\SpaModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SpaModel>
 */
class SpaModelFactory extends Factory
{
    protected $model = SpaModel::class;

    public function definition(): array
    {
        $shapeType = fake()->randomElement(ShapeType::cases());

        return [
            'name' => fake()->words(2, true) . ' Spa',
            'width' => fake()->numberBetween(60, 120),
            'height' => fake()->numberBetween(60, 120),
            'corner_radius' => $shapeType === ShapeType::RoundedRectangle
                ? fake()->numberBetween(4, 20)
                : 0,
            'shape_type' => $shapeType,
            'hinge_position' => fake()->randomElement(['Left', 'Right', 'Center', 'Dual']),
            'color' => fake()->hexColor(),
            'description' => fake()->sentence(),
        ];
    }
}
