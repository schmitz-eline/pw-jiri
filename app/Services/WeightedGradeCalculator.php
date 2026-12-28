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
        $weighted_sum = 0.0;
        $total_coefficient = 0;
        $has_missing_grades = false;

        foreach ($participation->implementations as $implementation) {
            $assignment = $implementation->assignment;
            $coefficient = (int)$assignment->coefficient;

            if ($implementation->is_exempt) {
                $assignments[$assignment->id] = [
                    'average' => null,
                    'coefficient' => $coefficient,
                    'effective_coefficient' => 0,
                    'is_exempt' => true,
                    'has_grades' => false
                ];
                continue;
            }

            $grades = $implementation->scores
                ->filter(
                    fn($score) => !$score->is_not_evaluated && $score->grade !== null
                )
                ->map(fn($score) => (float)$score->grade);

            $has_grades = $grades->isNotEmpty();

            if (!$has_grades) {
                $has_missing_grades = true;
            }

            $average = $has_grades
                ? $grades->avg()
                : null;

            $effective_coefficient = $has_grades
                ? $coefficient
                : 0;

            if ($has_grades) {
                $weighted_sum += $average * $coefficient;
                $total_coefficient += $coefficient;
            }

            $assignments[$assignment->id] = [
                'average' => $average === null
                    ? null
                    : round($average, 2),
                'coefficient' => $coefficient,
                'effective_coefficient' => $effective_coefficient,
                'is_exempt' => false,
                'has_grades' => $has_grades
            ];
        }

        return [
            'grade' => $total_coefficient > 0
                ? round($weighted_sum / $total_coefficient, 2)
                : null,
            'is_incomplete' => $has_missing_grades || $total_coefficient === 0,
            'assignments' => $assignments
        ];
    }
}
