<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['participation_id', 'evaluator_type', 'evaluator_id', 'completed_at'])]
class Evaluation extends Model
{
    use HasUuids;

    public function casts(): array
    {
        return ['submissions_validated_at' => 'datetime'];
    }

    public function participation(): BelongsTo
    {
        return $this->belongsTo(Participation::class);
    }

    public function evaluator(): MorphTo
    {
        return $this->morphTo();
    }
}
