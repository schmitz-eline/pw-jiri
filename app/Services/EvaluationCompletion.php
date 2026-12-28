<?php

namespace App\Services;

use App\Models\Participation;
use Illuminate\Validation\ValidationException;

class EvaluationCompletion
{
    public function validateSubmissions(Participation $participation): void
    {
        $participation->load([
            'implementations.assignment.requirements',
            'implementations.resources',
            'implementations.submissions'
        ]);

        $errors = [];

        foreach ($participation->implementations as $implementation) {
            if ($implementation->is_exempt) {
                continue;
            }

            foreach ($implementation->assignment->requirements as $requirement) {
                $submission = $implementation->submissions
                    ->firstWhere('requirement_id', $requirement->id);

                if ($submission?->is_missing) {
                    continue;
                }

                $resource = $implementation->resources
                    ->firstWhere('requirement_id', $requirement->id);

                if (
                    !$submission
                    || !$resource
                    || $resource->type !== $requirement->type
                    || blank($resource->url)
                ) {
                    $errors["form.implementations.$implementation->id.requirements.$requirement->id"] = __('common.evaluation.completion.missing_submission');
                }
            }
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        $participation->update([
            'submissions_validated_at' => now()
        ]);
    }

    private function validateEvaluation(Participation $participation): void
    {
        if (!$participation->submissions_validated_at) {
            throw ValidationException::withMessages([
                'submissions' => __('common.evaluation.completion.submissions_not_validated')
            ]);
        }

        $participation->load([
            'exam.user',
            'implementations.scores',
            'impressions'
        ]);

        $evaluator = $participation->exam->user;
        $errors = [];

        $active_implementations = $participation->implementations
            ->reject(fn($implementation) => $implementation->is_exempt);

        foreach ($active_implementations as $implementation) {
            $score = $implementation->scores
                ->first(fn($score) => $score->evaluator_type === $evaluator->getMorphClass()
                    && $score->evaluator_id === $evaluator->id
                );

            if (!$score || (
                    $score->grade === null
                    && !$score->is_not_evaluated
                )) {
                $errors["form.implementations.$implementation->id.score.grade"] = __('common.evaluation.completion.missing_score');
            }
        }

        $all_not_evaluated = $active_implementations->isNotEmpty()
            && $active_implementations->every(function ($implementation) use ($evaluator) {
                $score = $implementation->scores
                    ->first(fn($score) => $score->evaluator_type === $evaluator->getMorphClass()
                        && $score->evaluator_id === $evaluator->id
                    );
                return $score?->is_not_evaluated ?? false;
            });

        if ($active_implementations->isNotEmpty() && !$all_not_evaluated) {
            $impression = $participation->impressions
                ->first(fn($impression) => $impression->evaluator_type === $evaluator->getMorphClass()
                    && $impression->evaluator_id === $evaluator->id
                );

            if ($impression?->grade === null) {
                $errors['form.impression.grade'] = __('common.evaluation.completion.missing_general_grade');
            }

            if (!filled($impression?->comment ?? '')) {
                $errors['form.impression.comment'] = __('common.evaluation.completion.missing_general_comment');
            }
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }

    public function completeEvaluation(Participation $participation): void
    {
        $this->validateEvaluation($participation);

        $evaluator = $participation->exam->user;

        $evaluation = $participation->evaluations()->firstOrCreate(
            [
                'evaluator_type' => $evaluator->getMorphClass(),
                'evaluator_id' => $evaluator->id
            ]
        );

        if (!$evaluation->completed_at) {
            $evaluation->update([
                'completed_at' => now()
            ]);
        }
    }
}
