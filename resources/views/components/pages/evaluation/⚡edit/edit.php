<?php

use App\Livewire\Forms\EvaluationForm;
use App\Models\Evaluation;
use App\Models\Exam;
use App\Models\Participation;
use App\Services\EvaluationCompletion;
use App\Services\EvaluationProgress;
use App\Services\ImpressionService;
use App\Services\PerformanceService;
use App\Services\ScoreService;
use App\Services\SubmissionResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

new #[Title('common.evaluation.page_title')]
class extends Component {

    public Exam $exam;
    public Participation $participation;

    public EvaluationForm $form;

    public array $evaluation_progress = [];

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
            'impressions',
            'evaluations'
        ]);

        $this->form->setParticipation($this->participation);

        $this->evaluation_progress = app(EvaluationProgress::class)
            ->build($this->participation);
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

    private function persistEvaluation(
        ScoreService       $score_service,
        ImpressionService  $impression_service,
        SubmissionResource $resource_service,
        PerformanceService $performance_service,
        ?Closure           $after_save = null,
        bool               $validate_submissions = false
    ): void
    {
        $this->authorize('update', $this->exam);

        $this->form->update(
            $this->participation,
            $score_service,
            $impression_service,
            $resource_service,
            $performance_service,
            $after_save,
            $validate_submissions
        );

        $this->participation->refresh()->load([
            'implementations.assignment.project',
            'implementations.assignment.requirements',
            'implementations.resources',
            'implementations.submissions',
            'implementations.scores',
            'impressions',
            'evaluations'
        ]);

        $this->evaluation_progress = app(EvaluationProgress::class)
            ->build($this->participation);
    }

    public function validateSubmissions(
        ScoreService         $score_service,
        ImpressionService    $impression_service,
        SubmissionResource   $resource_service,
        PerformanceService   $performance_service,
        EvaluationCompletion $completion_service
    ): void
    {
        $this->persistEvaluation(
            $score_service,
            $impression_service,
            $resource_service,
            $performance_service,
            fn($participation) => $completion_service->validateSubmissions($participation),
            true
        );

        $this->dispatch(
            'success-message',
            message: __('common.modal_messages.submissions_validated')
        );
    }

    public function completeEvaluation(
        ScoreService         $score_service,
        ImpressionService    $impression_service,
        SubmissionResource   $resource_service,
        PerformanceService   $performance_service,
        EvaluationCompletion $completion_service
    ): void
    {
        $this->persistEvaluation(
            $score_service,
            $impression_service,
            $resource_service,
            $performance_service,
            fn($participation) => $completion_service->completeEvaluation($participation),
            true
        );

        $this->dispatch(
            'success-message',
            message: __('common.modal_messages.evaluation_completed')
        );
    }

    public function isEvaluationCompleted(): bool
    {
        $evaluator = $this->exam->user;

        return $this->participation->evaluations
            ->contains(fn(Evaluation $evaluation) => $evaluation->evaluator_type === $evaluator->getMorphClass()
                && $evaluation->evaluator_id === $evaluator->id
                && $evaluation->completed_at !== null
            );
    }

    public function updated(
        string $property,
        mixed  $value
    ): void
    {
        if (!preg_match(
            '/^form\.implementations\.([^.]+)\.requirements\.([^.]+)\.file$/',
            $property,
            $matches
        )) {
            return;
        }

        if (!$value instanceof TemporaryUploadedFile) {
            return;
        }

        $implementation_id = $matches[1];
        $requirement_id = $matches[2];

        $this->form->implementations[$implementation_id]['requirements'][$requirement_id]['remove_file'] = false;
    }

    public function refreshEvaluationProgress(EvaluationProgress $progress_service): void
    {
        $this->authorize('update', $this->exam);
        $this->evaluation_progress = $progress_service
            ->build($this->participation);
    }

    public function save(
        ScoreService       $score_service,
        ImpressionService  $impression_service,
        SubmissionResource $resource_service,
        PerformanceService $performance_service,
    ): void
    {
        $this->persistEvaluation(
            $score_service,
            $impression_service,
            $resource_service,
            $performance_service
        );

        $this->dispatch(
            'success-message',
            message: __('common.modal_messages.evaluation_saved')
        );
    }
};
