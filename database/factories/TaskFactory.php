<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'status' => 'pending',
            'priority' => fake()->randomElement(config('tasks.priorities')),
            'assigned_to_id' => User::factory(),
            'project_id' => Project::factory(),
            'due_date' => now()->addDays(7)->toDateString(),
        ];
    }
}