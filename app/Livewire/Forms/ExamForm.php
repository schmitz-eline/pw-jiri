<?php

namespace App\Livewire\Forms;

use App\Models\Contact;
use App\Models\Exam;
use App\Models\Participation;
use App\Models\Project;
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

    #[Validate([
        'students' => 'array',
        'students.*.id' => 'exists:contacts,id'
    ])]
    public array $students = [];

    #[Validate([
        'evaluators' => 'array',
        'evaluators.*.id' => 'exists:contacts,id'
    ])]
    public array $evaluators = [];

    #[Validate([
        'assignments' => 'array',
        'assignments.*.id' => 'exists:projects,id'
    ])]
    public array $assignments = [];

    public function setExam(Exam $exam): void
    {
        $this->exam = $exam;

        $this->exam_name = $exam->name;
        $this->exam_date = $exam->date->format('Y-m-d');
        $this->start_time = $exam->start_time->format('H:i');
        $this->end_time = $exam->end_time->format('H:i');

        $this->students = $exam->students
            ->map(fn(Contact $contact) => [
                'id' => $contact->id,
                'full_name' => mb_strtoupper($contact->last_name, 'UTF-8') . ' ' . $contact->first_name,
                'email' => $contact->email
            ])->toArray();

        $this->evaluators = $exam->evaluators
            ->map(fn(Contact $contact) => [
                'id' => $contact->id,
                'full_name' => mb_strtoupper($contact->last_name, 'UTF-8') . ' ' . $contact->first_name,
                'email' => $contact->email
            ])->toArray();

        $this->assignments = $exam->assignments
            ->map(fn(Project $project) => [
                'id' => $project->id,
                'name' => $project->name,
                'desc' => $project->desc
            ])->toArray();
    }

    public function store(): Exam
    {
        $this->validate();

        $exam = auth()->user()->exams()->create(
            [
                'name' => $this->exam_name,
                'date' => $this->exam_date,
                'start_time' => $this->start_time,
                'end_time' => $this->end_time
            ]
        );

        foreach ($this->students as $student) {
            $exam->participants()->attach(
                $student['id'],
                ['role' => Participation::ROLE_STUDENT]
            );
        }

        foreach ($this->evaluators as $evaluator) {
            $exam->participants()->attach(
                $evaluator['id'],
                ['role' => Participation::ROLE_EVALUATOR]
            );
        }

        $exam->assignments()->sync(
            collect($this->assignments)->pluck('id')->toArray()
        );

        return $exam;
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

        $participants = [];

        foreach ($this->students as $student) {
            $participants[$student['id']] = ['role' => Participation::ROLE_STUDENT];
        }

        foreach ($this->evaluators as $evaluator) {
            $participants[$evaluator['id']] = ['role' => Participation::ROLE_EVALUATOR];
        }

        $this->exam->participants()->sync($participants);

        $this->exam->assignments()->sync(
            collect($this->assignments)->pluck('id')->toArray()
        );
    }

    public function delete(): void
    {
        $this->exam->delete();
    }
}
