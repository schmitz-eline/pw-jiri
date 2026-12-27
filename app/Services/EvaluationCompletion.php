<?php

namespace App\Services;

use App\Models\Implementation;
use App\Models\Participation;
use Illuminate\Support\Facades\Storage;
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
                $submission = $requirement->submissions
                    ->firstWhere('requirement_id', $requirement->id);

                if ($submission?->is_missing) {
                    continue;
                }

                $resource = $implementation->resources
                    ->firstWhere('requirement_id', $requirement->id);

                $is_valid = match ($requirement->type) {
                    'link' => $resource
                        && $resource->type === 'link'
                        && filter_var($resource->url, FILTER_VALIDATE_URL),

                    'file' => $resource
                        && $resource->type === 'file'
                        && !empty($resource->url)
                        && Storage::disk(config('filesystems.uploads_disk'))->exists($resource->url),

                    default => false
                };

                if (!$is_valid) {
                    $errors["implementations.$implementation->id.requirements.$requirement->id"] = __('common.evaluation.completion.missing_submission');
                }
            }
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }

    public function validateEvaluation(Participation $participation): void
    {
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
                $errors["implementations.$implementation->id.score.grade"] = __('common.evaluation.completion.missing_score');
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
                $errors['impression.grade'] = __('common.evaluation.completion.missing_general_grade');
            }

            if (!filled($impression?->comment ?? '')) {
                $errors['impression.comment'] = __('common.evaluation.completion.missing_general_comment');
            }
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }
}
