<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HouseRule>
 */
class HouseRuleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'identifier' => fake()->word(),
            'name_en' => fake()->word(),
            'name_de' => fake()->word(),
            'description_en' => fake()->sentence(),
            'description_de' => fake()->sentence(),
            'enabled' => false,
        ];
    }
}
