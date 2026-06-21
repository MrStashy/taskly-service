<?php

namespace Database\Factories;

use App\Models\task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<task>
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
            'description' => fake()->sentence(12),
            'title' => fake()->sentence(2),
            'status' => fake()->randomElement(['to_do', 'in_progress', 'done']),
            'due_date' => fake()->dateTimeBetween('now', '+1 year'),
        ];
    }
}
