<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable(['contact_id', 'exam_id', 'role', 'submissions_validated_at'])]
class Participation extends Model
{
    use HasUuids;

    protected $table = 'participations';

    public const string ROLE_STUDENT = 'student';
    public const string ROLE_EVALUATOR = 'evaluator';

    public function casts(): array
    {
        return ['submissions_validated_at' => 'datetime'];
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function implementations(): HasMany
    {
        return $this->hasMany(Implementation::class);
    }

    public function scores(): MorphMany
    {
        return $this->morphMany(Score::class, 'evaluator');
    }

    public function impressions(): HasMany
    {
        return $this->hasMany(Impression::class);
    }

    public function givenImpressions(): MorphMany
    {
        return $this->morphMany(Impression::class, 'evaluator');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    public function givenEvaluations(): MorphMany
    {
        return $this->morphMany(Evaluation::class, 'evaluator');
    }

    public function performance(): HasOne
    {
        return $this->hasOne(Performance::class);
    }
}
