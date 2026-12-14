<?php

use App\Livewire\Concerns\HasParticipants;
use App\Livewire\Forms\ContactForm;
use App\Livewire\Forms\ExamForm;
use App\Models\Exam;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.exams.page_titles.create')]
class extends Component {

    use AuthorizesRequests, HasParticipants;

    public ExamForm $form;
    public ContactForm $contactForm;

    public string $contact_role = '';

    public function mount(): void
    {
        $this->authorize('create', Exam::class);
    }

    public function save(): void
    {
        $exam = $this->form->store();
        session()->flash(
            'success-message',
            ['message' => __('common.modal_messages.exam_created')]
        );
        $this->redirectRoute('exams.edit', $exam);
    }

    public function openContactDrawer(string $role, string $search): void
    {
        $this->contact_role = $role;
        $this->contactForm->contact_first_name = $search;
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
};
