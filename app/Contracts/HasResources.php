<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphMany;

interface HasResources
{
    public function resources(): MorphMany;
}
