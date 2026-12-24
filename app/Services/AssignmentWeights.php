<?php

namespace App\Services;

use Illuminate\Support\Collection;

class AssignmentWeights
{
    public static function percentages(Collection $assignments): array
    {
        $total = $assignments->sum(
            fn ($assignment) => (int) data_get($assignment, 'coefficient', 0)
        );

        if ($total <= 0) {
            return [];
        }

        return $assignments
            ->mapWithKeys(function ($assignment) use ($total) {
               $coefficient = (int) data_get($assignment, 'coefficient', 0);

               return [
                   data_get($assignment, 'id') => $coefficient / $total * 100
               ];
            })->all();
    }
}
