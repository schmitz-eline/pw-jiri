<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Fillable(['contact_id', 'exam_id', 'role'])]
class Participation extends Pivot
{
    protected $table = 'participations';

    public const string ROLE_STUDENT = 'student';
    public const string ROLE_EVALUATOR = 'evaluator';
}
