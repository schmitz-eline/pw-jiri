<?php

namespace App\Models;

use App\Enums\ExamStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'name', 'date', 'start_time', 'end_time'])]
class Exam extends Model
{
    use HasUuids, HasFactory;

    /**
     * @property ExamStatus $status
     */
    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'status' => ExamStatus::class
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function participations(): HasMany
    {
        return $this->hasMany(Participation::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Contact::class, 'participations')
            ->withPivot('id', 'role')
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

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class)
            ->orderBy('position');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'assignments')
            ->withPivot('id')
            ->withTimestamps();
    }
}
