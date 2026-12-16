<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class BugFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'description' => fake()->paragraph(),
            'project_id' => Project::factory(),
            'reporter_id' => fn (array $fields) => Project::findOrFail($fields['project_id'])->owner_id,
            'severity' => 'medium', 'priority' => 'medium', 'status' => 'open',
        ];
    }
}
