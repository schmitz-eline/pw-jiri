<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'implementation_id',
    'evaluator_type',
    'evaluator_id',
    'grade',
    'comment',
    'is_not_evaluated'
])]
class Score extends Model
{
    use HasUuids;

    public function casts(): array
    {
        return [
            'grade' => 'decimal:2',
            'is_not_evaluated' => 'boolean'
        ];
    }

    public function implementation(): BelongsTo
    {
        return $this->belongsTo(Implementation::class);
    }

    public function evaluator(): MorphTo
    {
        return $this->morphTo();
    }
}
