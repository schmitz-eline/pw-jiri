<?php

namespace App\Livewire\Forms;

use App\Models\Exam;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ExamForm extends Form
{
    public ?Exam $exam = null;

    #[Validate('required|min:5|max:255')]
    public string $exam_name = '';

    #[Validate('required|date')]
    public string $exam_date = '';

    #[Validate('required')]
    public string $start_time = '';

    #[Validate('required|after:start_time')]
    public string $end_time = '';

    public function setExam(Exam $exam): void
    {
        $this->exam = $exam;

        $this->exam_name = $exam->name;
        $this->exam_date = $exam->date->format('Y-m-d');
        $this->start_time = $exam->start_time->format('H:i');
        $this->end_time = $exam->end_time->format('H:i');
    }

    public function store(): Exam
    {
        $this->validate();

        return auth()->user()->exams()->create(
            [
                'name' => $this->exam_name,
                'date' => $this->exam_date,
                'start_time' => $this->start_time,
                'end_time' => $this->end_time
            ]
        );
    }

    public function update(): void
    {
        $this->validate();

        $this->exam->update(
            [
                'name' => $this->exam_name,
                'date' => $this->exam_date,
                'start_time' => $this->start_time,
                'end_time' => $this->end_time
            ]
        );
    }

    public function delete(): void
    {
        $this->exam->delete();
    }
}
