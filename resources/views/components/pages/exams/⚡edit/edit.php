<?php

use App\Livewire\Concerns\HasParticipants;
use App\Livewire\Forms\ExamForm;
use App\Models\Exam;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.exams.page_titles.edit')]
class extends Component {

    use AuthorizesRequests, HasParticipants;

    public Exam $exam;
    public ExamForm $form;

    public function mount(Exam $exam): void
    {
        $this->form->setExam(
            $exam->load([
                'students',
                'evaluators'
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
