<?php

namespace App\Services;

use App\Models\Impression;
use App\Models\Participation;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class ImpressionService
{
    public function save(
        Participation $participation,
        User          $evaluator,
        array         $data
    ): ?Impression
    {
        $participation = Participation::query()
            ->with('exam')
            ->findOrFail($participation->id);

        if (
            $participation->role !== Participation::ROLE_STUDENT
            || $participation->exam->user_id !== $evaluator->id
        ) {
            abort(403);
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
            ]
        ])->validate();

        $has_grade = isset($validated['grade']);

        $has_comment = isset($validated['comment']) && trim($validated['comment']) !== '';

        if (!$has_grade && !$has_comment) {
            $existing_impression = $evaluator->impressions()
                ->where('participation_id', $participation->id)
                ->first();

            if (!$existing_impression) {
                return null;
            }
        }

        $impression = $evaluator->impressions()->firstOrNew([
            'participation_id' => $participation->id
        ]);

        $attributes = ['grade' => ($validated['grade'] ?? null)];

        if (array_key_exists('comment', $validated)) {
            $attributes['comment'] = $validated['comment'];
        }

        $impression->fill($attributes);
        $impression->save();

        return $impression;
    }
}
