<?php

use App\Livewire\Concerns\HasParticipants;
use App\Livewire\Forms\ExamForm;
use App\Models\Exam;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.exams.page_titles.create')]
class extends Component {

    use AuthorizesRequests, HasParticipants;

    public ExamForm $form;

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
};
