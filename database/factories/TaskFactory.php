<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'area' => fake()->randomElement(['school', 'piano', 'fitness', 'development', 'finance', 'productivity']),
            'title' => fake()->sentence(4),
            'due_date' => fake()->dateTimeBetween('-5 days', '+5 days'),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'estimated_minutes' => fake()->randomElement([15, 30, 45, 60, null]),
            'completed_at' => fake()->boolean(40) ? fake()->dateTimeBetween('-7 days', 'now') : null,
        ];
    }
}
