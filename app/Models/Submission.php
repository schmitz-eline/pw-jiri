<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['implementation_id', 'requirement_id', 'is_missing'])]
class Submission extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'is_missing' => 'boolean',
        ];
    }

    public function implementation(): BelongsTo
    {
        return $this->belongsTo(Implementation::class);
    }

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(Requirement::class);
    }
}
