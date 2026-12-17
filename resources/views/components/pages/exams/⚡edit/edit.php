<?php

use App\Livewire\Concerns\HasAssignments;
use App\Livewire\Concerns\HasParticipants;
use App\Livewire\Concerns\HasRequirements;
use App\Livewire\Forms\ContactForm;
use App\Livewire\Forms\ExamForm;
use App\Livewire\Forms\ProjectForm;
use App\Models\Exam;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.exams.page_titles.edit')]
class extends Component {

    use AuthorizesRequests, HasParticipants, HasAssignments, HasRequirements;

    public Exam $exam;
    public ExamForm $form;
    public ContactForm $contactForm;
    public ProjectForm $projectForm;

    public string $contact_role = '';

    public function mount(Exam $exam): void
    {
        $this->authorize('update', $exam);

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
        $this->authorize('update', $this->form->exam);
        $this->form->update();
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
            'success',
            message: __('common.modal_messages.project_created')
        );
        $this->dispatch('close-drawer');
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
