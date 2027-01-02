<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Str;

/**
 * @method void authorizeExamChange(string $ability)
 */
trait HasRequirements
{
    public function addRequirement(int $assignment_index): void
    {
        $this->authorizeExamChange('update');

        if (!isset($this->form->assignments[$assignment_index])) {
            return;
        }

        $this->form->assignments[$assignment_index]['requirements'][] = [
            'id' => null,
            'key' => Str::Uuid()->toString(),
            'name' => '',
            'type' => 'link'
        ];
    }

    public function removeRequirement(int $assignmentIndex, int $requirementIndex): void
    {
        $this->authorizeExamChange('update');

        if (!isset($this->form->assignments[$assignmentIndex])) {
            return;
        }

        $requirements = &$this->form->assignments[$assignmentIndex]['requirements'];

        if (count($requirements) <= 1) {
            return;
        }

        unset($requirements[$requirementIndex]);

        $requirements = array_values($requirements);
    }
}
