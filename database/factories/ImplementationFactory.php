<?php

namespace Database\Factories;

use App\Models\Assignment;
use App\Models\Implementation;
use App\Models\Participation;
use Illuminate\Database\Eloquent\Factories\Factory;
use InvalidArgumentException;

class ImplementationFactory extends Factory
{
    protected $model = Implementation::class;

    public function definition(): array
    {
        return [];
    }

    public function forStudentAssignment(
        Participation $participation,
        Assignment    $assignment
    ): static
    {
        if ($participation->role !== Participation::ROLE_STUDENT) {
            throw new InvalidArgumentException(__('common.evaluation.implementations.belongs_to'));
        }

        if ($participation->exam_id !== $assignment->exam_id) {
            throw new InvalidArgumentException(__('common.evaluation.implementations.same_exam'));
        }

        return $this->state(fn() => [
            'participation_id' => $participation->id,
            'assignment_id' => $assignment->id
        ]);
    }
}
