<?php

use App\Models\Exam;
use App\Models\Participation;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.evaluation.page_title')]
class extends Component {

    public Exam $exam;
    public Participation $participation;

    use AuthorizesRequests;

    public function mount(Exam $exam, Participation $participation): void
    {
        $this->authorize('update', $exam);

        abort_unless(
            $participation->exam_id === $exam->id
            && $participation->role === Participation::ROLE_STUDENT,
            404
        );

        $this->exam = $exam;
        $this->participation = $participation->load([
            'contact',
            'implementations.assignment.project.resources',
            'implementations.assignment.requirements',
            'implementations.resources'
        ]);
    }
};
