<?php

namespace Database\Factories;

use App\Models\Goal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Goal>
 */
class GoalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $target = fake()->numberBetween(5, 50);

        return [
            'user_id' => User::factory(),
            'area' => fake()->randomElement(['school', 'piano', 'fitness', 'development', 'finance', 'productivity']),
            'title' => fake()->sentence(3),
            'target_value' => $target,
            'current_value' => fake()->numberBetween(0, $target),
            'unit' => fake()->randomElement(['lessen', 'km', 'uur', 'hoofdstukken']),
            'deadline' => fake()->dateTimeBetween('now', '+3 months'),
            'status' => 'active',
        ];
    }
}
