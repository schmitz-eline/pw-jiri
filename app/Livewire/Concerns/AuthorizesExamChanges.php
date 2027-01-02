<?php

namespace App\Livewire\Concerns;

use App\Models\Exam;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

trait AuthorizesExamChanges
{
    use AuthorizesRequests;

    protected function authorizeExamChange(string $ability): void
    {
        if ($this->form->exam) {
            $this->authorize($ability, $this->form->exam);
        } else {
            $this->authorize('create', Exam::class);
        }
    }
}
