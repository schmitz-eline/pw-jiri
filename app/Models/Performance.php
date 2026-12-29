<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'participation_id',
    'calculated_grade',
    'deliberated_grade',
    'is_incomplete',
    'deliberation_needs_review',
    'calculated_at'
])]
class Performance extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'calculated_grade' => 'decimal:2',
            'deliberated_grade' => 'decimal:2',
            'is_incomplete' => 'boolean',
            'deliberation_needs_review' => 'boolean',
            'calculated_at' => 'datetime'
        ];
    }

    public function participation(): BelongsTo
    {
        return $this->belongsTo(Participation::class);
    }

    public function getFinalGradeAttribute(): ?string
    {
        return $this->deliberated_grade ?? $this->calculated_grade;
    }
}
