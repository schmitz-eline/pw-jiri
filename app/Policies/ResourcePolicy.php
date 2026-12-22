<?php

namespace App\Policies;

use App\Models\Implementation;
use App\Models\Project;
use App\Models\Resource;
use App\Models\User;

class ResourcePolicy
{
    public function download(User $user, Resource $resource): bool
    {
        $resourceable = $resource->resourceable;

        if ($resourceable instanceof Project) {
            return $user->can('update', $resourceable);
        }

        if ($resourceable instanceof Implementation) {
            return $user->can('update', $resourceable->assignment->exam);
        }

        return false;
    }
}
