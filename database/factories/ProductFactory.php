<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product'     => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'status'      => fake()->randomElement(['A', 'C', 'H', 'X']),
            'user_id'     => User::factory(),
        ];
    }
}