<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->randomElement(['Bag', 'NoteBook', 'Ruler']),
            'price' => $this->faker->randomElement([2, 3, 5]),
            'qty' => $this->faker->randomElement([10, 40, 30]),
        ];
    }
}
