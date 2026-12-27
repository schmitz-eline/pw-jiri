<?php

use App\Livewire\Forms\EvaluationForm;
use App\Models\Exam;
use App\Models\Participation;
use App\Services\ImpressionService;
use App\Services\ScoreService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('common.evaluation.page_title')]
class extends Component {

    public Exam $exam;
    public Participation $participation;

    public EvaluationForm $form;

    use AuthorizesRequests, WithFileUploads;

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
            'exam.user',
            'implementations.assignment.project.resources',
            'implementations.assignment.requirements',
            'implementations.resources',
            'implementations.submissions',
            'implementations.scores',
            'impressions'
        ]);

        $this->form->setParticipation($this->participation);
    }

    public function removeRequirementFile(string $implementation_id, string $requirement_id): void
    {
        $this->authorize('update', $this->exam);

        $this->form->removeFile($implementation_id, $requirement_id);
    }

    public function markAllAsNotEvaluated(bool $not_evaluated): void
    {
        $this->authorize('update', $this->exam);

        $this->form->markAllAsNotEvaluated($not_evaluated);
    }

    #[Computed]
    public function allNotEvaluated(): bool
    {
        $active = collect($this->form->implementations)
            ->filter(fn($implementation) => !($implementation['is_exempt'] ?? false));

        return $active->isNotEmpty()
            && $active->every(
                fn($implementation) => $implementation['score']['is_not_evaluated'] ?? false
            );
    }

    #[Computed]
    public function canEvaluateImpression(): bool
    {
        $active = collect($this->form->implementations)
            ->filter(fn($implementation) => !($implementation['is_exempt'] ?? false));

        return $active->isNotEmpty()
            && !$active->every(
                fn($implementation) => $implementation['score']['is_not_evaluated'] ?? false
            );
    }

    public function save(
        ScoreService      $score_service,
        ImpressionService $impression_service
    ): void
    {
        $this->authorize('update', $this->exam);

        $this->form->update(
            $this->participation,
            $score_service,
            $impression_service
        );

        $this->participation->load([
            'implementations.assignment.project',
            'implementations.assignment.requirements',
            'implementations.resources',
            'implementations.submissions',
            'implementations.scores',
            'impressions'
        ]);

        $this->dispatch(
            'success-message',
            message: __('common.modal_messages.evaluation_saved')
        );
    }
};
