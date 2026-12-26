<?php

namespace App\Services;

use App\Models\Implementation;
use App\Models\Score;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Throwable;

class ScoreService
{
    /**
     * @throws Throwable
     */
    public function save(Implementation $implementation, User $evaluator, array $data): Score
    {
        return DB::transaction(function () use ($implementation, $evaluator, $data) {
            $implementation = Implementation::query()
                ->with('assignment')
                ->lockForUpdate()
                ->find($implementation->id);

            if (
                $implementation->assignment->exam_id !==
                $evaluator->exams()->whereKey($implementation->assignment->exam_id)->value('id')
            ) {
                abort(403);
            }

            if ($implementation->is_exempt) {
                throw ValidationException::withMessages([
                    'score' => __('common.evaluation.score.exempt')
                ]);
            }

            $validated = Validator::make($data, [
                'grade' => [
                    'nullable',
                    'numeric',
                    'between:0,20',
                    'decimal:0,2'
                ],
                'comment' => [
                    'nullable',
                    'string'
                ],
                'is_not_evaluated' => [
                    'required',
                    'boolean'
                ]
            ])->validate();

            $not_evaluated = (bool) $validated['is_not_evaluated'];

            $score = $evaluator->scores()->firstOrNew([
                'implementation_id' => $implementation->id
            ]);

            $attributes = [
                'grade' => $not_evaluated
                    ? null
                    : ($validated['grade'] ?? null),
                'is_not_evaluated' => $not_evaluated
            ];

            if (array_key_exists('comment', $validated)) {
                $attributes['comment'] = $validated['comment'];
            }

            $score->fill($attributes);
            $score->save();

            return $score;
        });
    }
}
