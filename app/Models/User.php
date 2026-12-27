<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['first_name', 'last_name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use Notifiable, HasUuids, HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }

    public function upcomingExams(): HasMany
    {
        return $this->exams()
            ->where('date', '>', now())
            ->oldest('date');
    }

    public function draftExams(): HasMany
    {
        //TODO: changer en fonction de si on a entré tous les étudiants / évaluateurs / projets (au moins un de chaque)
        return $this->exams()->oldest('date');
    }

    public function ongoingExams(): HasMany
    {
        //TODO: changer en fonction de si on a cliqué sur 'Démarrer l’épreuve'
        return $this->exams()->oldest('date');
    }

    public function pastExams(): HasMany
    {
        //TODO: changer en fonction de si on a cliqué sur 'Terminer l’épreuve'
        return $this->exams()
            ->where('date', '<', now())
            ->orderByDesc('date');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class, 'user_id')->orderBy('last_name')->orderBy('first_name');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'user_id')->orderBy('name');
    }

    public function scores(): MorphMany
    {
        return $this->morphMany(Score::class, 'evaluator');
    }

    public function impressions(): MorphMany
    {
        return $this->morphMany(Impression::class, 'evaluator');
    }

    public function evaluations(): MorphMany
    {
        return $this->morphMany(Evaluation::class, 'evaluator');
    }
}
