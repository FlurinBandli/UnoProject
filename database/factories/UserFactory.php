<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Counter
     */
    protected static int $counter = 1;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $num = self::$counter++;

        return [
            'name' => 'player{$num}',
            'email' => 'player{$num}@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password{$num}'), // password
            'remember_token' => Str::random(10),
            'games_played' => fake()->numberBetween(0, 99),
            'games_won' => fake()->numberBetween(0, 99),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return static
     */
    public function unverified()
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
