<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['user_id', 'name', 'date', 'start_time', 'end_time'])]
class Exam extends Model
{
    use HasUuids, HasFactory;

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Contact::class, 'participations')
            ->using(Participation::class)
            ->as('participation')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function students(): BelongsToMany
    {
        return $this->participants()->wherePivot('role', Participation::ROLE_STUDENT);
    }

    public function evaluators(): BelongsToMany
    {
        return $this->participants()->wherePivot('role', Participation::ROLE_EVALUATOR);
    }

    public function assignments(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'assignments')
            ->using(Assignment::class)
            ->as('assignment')
            ->withTimestamps();
    }
}
