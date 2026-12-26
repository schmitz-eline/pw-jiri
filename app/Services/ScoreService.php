<?php

namespace App\Services;

use App\Models\Implementation;
use App\Models\Score;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ScoreService
{
    public function save(
        Implementation $implementation,
        User           $evaluator,
        array          $data
    ): ?Score
    {
        $implementation = Implementation::query()
            ->with('assignment.exam')
            ->findOrFail($implementation->id);

        if ($implementation->assignment->exam->user_id !== $evaluator->id) {
            abort(403);
        }

        if ($implementation->is_exempt) {
            throw ValidationException::withMessages([
                'score' => __('common.evaluation.score.exempt')
            ]);
        }

        if (($data['grade'] ?? null) === '') {
            $data['grade'] = null;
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

        $not_evaluated = (bool)$validated['is_not_evaluated'];

        $has_grade = !$not_evaluated && isset($validated['grade']);

        $has_comment = isset($validated['comment']) && trim($validated['comment']) !== '';

        if (!$has_grade && !$has_comment && !$not_evaluated) {
            $existing_score = $evaluator->scores()
                ->where('implementation_id', $implementation->id)
                ->first();

            if (!$existing_score) {
                return null;
            }
        }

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
    }
}
