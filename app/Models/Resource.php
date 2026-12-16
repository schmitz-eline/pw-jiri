<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['id', 'name', 'type', 'url'])]
class Resource extends Model
{
    use HasUuids, HasFactory;

    public function resourceable(): MorphTo
    {
        return $this->morphTo();
    }
}
