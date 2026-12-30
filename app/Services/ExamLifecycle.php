<?php

namespace App\Services;

use App\Enums\ExamStatus;
use App\Models\Exam;
use DomainException;
use Illuminate\Support\Facades\DB;
use Throwable;

class ExamLifecycle
{
    public function canTransitionTo(Exam $exam, ExamStatus $status): bool
    {
        return match ($exam->status) {
            ExamStatus::Draft => $status === ExamStatus::Upcoming,
            ExamStatus::Upcoming => $status === ExamStatus::Ongoing,
            ExamStatus::Ongoing => $status === ExamStatus::Ended,
            ExamStatus::Ended => $status === ExamStatus::Completed,
            ExamStatus::Completed => false
        };
    }

    /**
     * @throws Throwable
     */
    public function transitionTo(Exam $exam, ExamStatus $status): void
    {
        DB::transaction(function () use ($exam, $status) {
            $locked_exam = Exam::query()
                ->whereKey($exam->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (!$this->canTransitionTo($locked_exam, $status)) {
                throw new DomainException('Invalid exam lifecycle transition.');
            }

            $locked_exam->status = $status;
            $locked_exam->save();
        });

        $exam->refresh();
    }
}
