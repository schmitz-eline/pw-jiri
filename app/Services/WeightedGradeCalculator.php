<?php

namespace App\Services;

use App\Models\Participation;

class WeightedGradeCalculator
{
    public function calculate(Participation $participation): array
    {
        $participation->load([
            'implementations.assignment',
            'implementations.scores'
        ]);

        $assignments = [];
        $weighted_grades_sum = 0.0;
        $total_coefficient = 0;
        $has_missing_grades = false;

        foreach ($participation->implementations as $implementation) {
            $assignment = $implementation->assignment;
            $coefficient = (int)$assignment->coefficient;

            if ($implementation->is_exempt) {
                $assignments[$assignment->id] = [
                    'assignment_average' => null,
                    'coefficient' => $coefficient,
                    'effective_coefficient' => 0,
                    'is_exempt' => true,
                    'has_grades' => false
                ];
                continue;
            }

            $assignment_grades = $implementation->scores
                ->filter(
                    fn($score) => !$score->is_not_evaluated && $score->grade !== null
                )
                ->map(fn($score) => (float)$score->grade);

            $has_grades = $assignment_grades->isNotEmpty();

            if (!$has_grades) {
                $has_missing_grades = true;
            }

            $assignment_average = $has_grades
                ? $assignment_grades->avg()
                : null;

            $effective_coefficient = $has_grades
                ? $coefficient
                : 0;

            if ($has_grades) {
                $weighted_grades_sum += $assignment_average * $coefficient;
                $total_coefficient += $coefficient;
            }

            $assignments[$assignment->id] = [
                'assignment_average' => $assignment_average === null
                    ? null
                    : round($assignment_average, 2),
                'coefficient' => $coefficient,
                'effective_coefficient' => $effective_coefficient,
                'is_exempt' => false,
                'has_grades' => $has_grades
            ];
        }

        return [
            'weighted_average' => $total_coefficient > 0
                ? round($weighted_grades_sum / $total_coefficient, 2)
                : null,
            'is_incomplete' => $has_missing_grades || $total_coefficient === 0,
            'assignments' => $assignments
        ];
    }
}
