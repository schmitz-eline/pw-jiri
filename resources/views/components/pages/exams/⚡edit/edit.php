<?php

use App\Enums\ExamStatus;
use App\Livewire\Concerns\AuthorizesExamChanges;
use App\Livewire\Concerns\HasAssignments;
use App\Livewire\Concerns\HasParticipants;
use App\Livewire\Concerns\HasRequirements;
use App\Livewire\Forms\ContactForm;
use App\Livewire\Forms\ExamForm;
use App\Livewire\Forms\ProjectForm;
use App\Models\Exam;
use App\Services\ExamLifecycle;
use App\Services\ExamReadiness;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.exams.page_titles.edit')]
class extends Component {

    use AuthorizesRequests,
        AuthorizesExamChanges,
        HasParticipants,
        HasAssignments,
        HasRequirements;

    public Exam $exam;
    public ExamForm $form;
    public ContactForm $contactForm;
    public ProjectForm $projectForm;

    public string $contact_role = '';

    public function mount(Exam $exam): void
    {
        $this->authorize('view', $exam);

        $this->form->setExam(
            $exam->load([
                'students',
                'evaluators',
                'assignments.project',
                'assignments.requirements'
            ])
        );
    }

    public function save(): void
    {
        $this->exam->refresh();

        if ($this->exam->status === ExamStatus::Ongoing) {
            $this->authorize('updateParticipants', $this->exam);

            $this->form->updateParticipants();

            $this->form->setExam(
                $this->exam->fresh()->load([
                    'students',
                    'evaluators',
                    'assignments.project',
                    'assignments.requirements'
                ])
            );
        } else {
            $this->authorize('update', $this->exam);
            $this->form->update();
        }

        $this->dispatch(
            'success-message',
            message: __('common.modal_messages.exam_updated')
        );
    }

    public function openContactDrawer(string $role, string $search): void
    {
        $this->contact_role = $role;
        $this->contactForm->contact_first_name = $search;
    }

    public function openProjectDrawer(string $search): void
    {
        $this->projectForm->project_name = $search;
    }

    public function saveContact(): void
    {
        $contact = $this->contactForm->store();

        if ($this->contact_role === 'student') {
            $this->addStudent($contact->id);
        }

        if ($this->contact_role === 'evaluator') {
            $this->addEvaluator($contact->id);
        }

        $this->dispatch(
            'success-message',
            message: __('common.modal_messages.contact_created')
        );

        $this->dispatch('close-drawer');
    }

    public function saveProject(): void
    {
        $project = $this->projectForm->store();
        $this->addProject($project->id);
        $this->dispatch(
            'success-message',
            message: __('common.modal_messages.project_created')
        );
        $this->dispatch('close-drawer');
    }

    public function completePreparation(
        ExamReadiness $readiness,
        ExamLifecycle $lifecycle
    ): void
    {
        $this->authorize('transition', $this->exam);
        $this->authorize('update', $this->exam);

        DB::transaction(function () use ($readiness, $lifecycle) {
            $exam = Exam::query()
                ->whereKey($this->exam->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($exam->status !== ExamStatus::Draft) {
                throw ValidationException::withMessages([
                    'lifecycle' => __('common.exams.lifecycle.invalid_status')
                ]);
            }

            $this->form->exam = $exam;
            $this->form->update();

            $issues = $readiness->issues($exam);

            if ($issues !== []) {
                throw ValidationException::withMessages(
                    collect($issues)->mapWithKeys(
                        fn($message, $key) => ["form.$key" => $message]
                    )->all()
                );
            }

            $lifecycle->transitionTo($exam, ExamStatus::Upcoming);
        });

        $this->exam->refresh();

        $this->dispatch(
            'success-message',
            message: __('common.modal_messages.exam_preparation_completed')
        );
    }

    public function delete(): void
    {
        $this->authorize('delete', $this->form->exam);
        $this->form->delete();
        session()->flash(
            'success-message',
            ['message' => __('common.modal_messages.exam_deleted')]
        );
        $this->redirectRoute('exams.index');
    }
};
