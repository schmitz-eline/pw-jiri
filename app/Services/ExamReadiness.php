<?php

namespace App\Services;

use App\Models\Exam;

class ExamReadiness
{
    public function issues(Exam $exam): array
    {
        $issues = [];

        if (!$exam->students()->exists()) {
            $issues['students'] = __('common.exams.transitions.readiness.no_students');
        }

        if (!$exam->assignments()->exists()) {
            $issues['assignments'] = __('common.exams.transitions.readiness.no_assignments');
        }

        return $issues;
    }

    public function isReady(Exam $exam): bool
    {
        return $this->issues($exam) === [];
    }
}
