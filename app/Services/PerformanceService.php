<?php

namespace App\Services;

use App\Models\Participation;
use App\Models\Performance;

class PerformanceService
{
    public function __construct(
        private readonly WeightedGradeCalculator $calculator
    )
    {
    }

    public function sync(Participation $participation): Performance
    {
        $result = $this->calculator->calculate($participation);

        $performance = $participation->performance()->firstOrNew();

        $previous_grade = $performance->calculated_grade;
        $previous_incomplete = $performance->is_incomplete;

        $new_grade = $result['grade'] === null
            ? null
            : number_format($result['grade'], 2, '.', '');

        $grade_changed = $previous_grade !== $new_grade;

        $incomplete_changed = $performance->exists
            && $previous_incomplete !== $result['is_incomplete'];

        $performance->fill([
            'calculated_grade' => $new_grade,
            'is_incomplete' => $result['is_incomplete']
        ]);

        if (
            $performance->exists
            && $performance->deliberated_grade !== null
            && ($grade_changed || $incomplete_changed)
        ) {
            $performance->deliberation_needs_review = true;
        }

        if (!$performance->exists || $performance->isDirty()) {
            $performance->calculated_at = now();
            $performance->save();
        }

        return $performance;
    }
}
