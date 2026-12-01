<?php

use App\Livewire\Forms\ExamForm;
use App\Models\Exam;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.exams.page_titles.create')]
class extends Component {

    use AuthorizesRequests;

    public ExamForm $form;

    public function mount(): void
    {
        $this->authorize('create', Exam::class);
    }

    public function save()
    {
        $exam = $this->form->store();
        session()->flash(
            'success-message',
            ['message' => __('common.modal_messages.exam_created')]
        );
        return $this->redirect(route('exams.edit', $exam));
    }
};
