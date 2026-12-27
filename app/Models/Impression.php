<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'participation_id',
    'evaluator_type',
    'evaluator_id',
    'grade',
    'comment'
])]
class Impression extends Model
{
    use HasUuids;

    public function casts(): array
    {
        return ['grade' => 'decimal:2'];
    }

    public function participation(): BelongsTo
    {
        return $this->belongsTo(Participation::class);
    }

    public function evaluator(): MorphTo
    {
        return $this->morphTo();
    }

    public function isComplete(): bool
    {
        return $this->grade !== null && filled(trim($this->comment ?? ''));
    }
}
