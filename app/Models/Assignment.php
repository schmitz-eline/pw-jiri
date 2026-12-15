<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Fillable(['exam_id', 'project_id'])]
class Assignment extends Pivot
{
    protected $table = 'assignments';

    public function requirements(): MorphMany
    {
        return $this->morphMany(Resource::class, 'resourceable');
    }
}
