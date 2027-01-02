<?php

use App\Enums\ExamStatus;
use App\Livewire\Forms\ExamForm;
use App\Models\Exam;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Component;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('prevents configuration updates on ongoing exams', function () {
    $this->seed();

    $exam = Exam::firstOrFail();

    $exam->status = ExamStatus::Ongoing;
    $exam->save();

    $originalName = $exam->name;

    Livewire::actingAs($exam->user)
        ->test('pages::exams.edit', ['exam' => $exam])
        ->set('form.exam_name', 'Modification interdite')
        ->call('save');

    expect($exam->fresh()->name)->toBe($originalName);
});

it('prevents removing existing students from ongoing exams', function () {
    $this->seed();

    $exam = Exam::has('students')->firstOrFail();

    $exam->status = ExamStatus::Ongoing;
    $exam->save();

    $student = $exam->students()->firstOrFail();

    $students = $exam->students()
        ->get()
        ->map(fn($contact) => [
            'id' => $contact->id,
            'full_name' => $contact->last_name . ' ' . $contact->first_name,
            'email' => $contact->email,
            'participation_id' => $contact->pivot->id,
        ])
        ->reject(fn($contact) => $contact['id'] === $student->id)
        ->values()
        ->all();

    Livewire::actingAs($exam->user)
        ->test('pages::exams.edit', ['exam' => $exam])
        ->set('form.students', $students)
        ->call('save')
        ->assertHasErrors(['form.students']);

    expect(
        $exam->participations()
            ->where('contact_id', $student->id)
            ->exists()
    )->toBeTrue();
});

it('prevents changing student roles on ongoing exams', function () {
    $this->seed();

    $exam = Exam::has('students')->firstOrFail();

    $exam->status = ExamStatus::Ongoing;
    $exam->save();

    $student = $exam->students()->firstOrFail();

    $students = $exam->students()
        ->get()
        ->reject(fn($contact) => $contact->id === $student->id)
        ->map(fn($contact) => [
            'id' => $contact->id,
            'full_name' => $contact->last_name . ' ' . $contact->first_name,
            'email' => $contact->email,
            'participation_id' => $contact->pivot->id,
        ])
        ->values()
        ->all();

    $evaluators = $exam->evaluators()
        ->get()
        ->map(fn($contact) => [
            'id' => $contact->id,
            'full_name' => $contact->last_name . ' ' . $contact->first_name,
            'email' => $contact->email,
            'participation_id' => $contact->pivot->id,
        ])
        ->push([
            'id' => $student->id,
            'full_name' => $student->last_name . ' ' . $student->first_name,
            'email' => $student->email,
            'participation_id' => $student->pivot->id,
        ])
        ->all();

    Livewire::actingAs($exam->user)
        ->test('pages::exams.edit', ['exam' => $exam])
        ->set('form.students', $students)
        ->set('form.evaluators', $evaluators)
        ->call('save')
        ->assertHasErrors(['form.students']);

    expect(
        $exam->participations()
            ->where('contact_id', $student->id)
            ->firstOrFail()
            ->role
    )->toBe('student');
});

it('prevents direct configuration updates on ongoing exams', function () {
    $this->seed();

    $exam = Exam::firstOrFail();

    $exam->status = ExamStatus::Ongoing;
    $exam->save();

    $originalName = $exam->name;

    $component = new class extends Component {
        public ExamForm $form;

        public function mount(Exam $exam): void
        {
            $this->form->setExam(
                $exam->load([
                    'students',
                    'evaluators',
                    'assignments.project',
                    'assignments.requirements',
                ])
            );
        }

        public function updateConfiguration(): void
        {
            $this->form->update();
        }

        public function render(): string
        {
            return '<div></div>';
        }
    };

    Livewire::actingAs($exam->user)
        ->test($component::class, ['exam' => $exam])
        ->set('form.exam_name', 'Modification interdite')
        ->call('updateConfiguration')
        ->assertHasErrors(['lifecycle']);

    expect($exam->fresh()->name)->toBe($originalName);
});
