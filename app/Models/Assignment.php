<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['exam_id', 'project_id', 'coefficient', 'position'])]
class Assignment extends Model
{
    use HasUuids;

    protected $table = 'assignments';

    protected function casts(): array
    {
        return [
            'coefficient' => 'integer',
            'position' => 'integer'
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(Requirement::class, 'assignment_id');
    }

    public function implementations(): HasMany
    {
        return $this->hasMany(Implementation::class);
    }
}
