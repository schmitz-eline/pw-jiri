<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['user_id', 'first_name', 'last_name', 'email', 'image'])]
class Contact extends Model
{
    use HasUuids;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function exams(): BelongsToMany
    {
        return $this->belongsToMany(Exam::class, 'contact_exam')
            ->using(Participation::class)
            ->as('participation')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function studentExams(): BelongsToMany
    {
        return $this->exams()->wherePivot('role', Participation::ROLE_STUDENT);
    }

    public function evaluatorExams(): BelongsToMany
    {
        return $this->exams()->wherePivot('role', Participation::ROLE_EVALUATOR);
    }
}
