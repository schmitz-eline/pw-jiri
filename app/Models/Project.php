<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable(['user_id', 'name', 'desc'])]
class Project extends Model
{
    use HasUuids, HasFactory;

    function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function resources(): MorphMany
    {
        return $this->morphMany(Resource::class, 'resourceable');
    }

    public function exams(): BelongsToMany
    {
        return $this->belongsToMany(Exam::class, 'assignments')
            ->using(Assignment::class)
            ->as('assignment')
            ->withTimestamps();
    }
}
