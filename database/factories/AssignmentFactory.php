<?php

namespace Database\Factories;

use App\Models\Assignment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assignment>
 */
class AssignmentFactory extends Factory
{
    public function definition(): array
    {
        return [];
    }

    public function forExamAndProject(string $exam_id, string $project_id): static
    {
        return $this->state(fn() => [
            'exam_id' => $exam_id,
            'project_id' => $project_id
        ]);
    }
}
