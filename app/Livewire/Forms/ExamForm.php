<?php

namespace App\Livewire\Forms;

use App\Models\Assignment;
use App\Models\Contact;
use App\Models\Exam;
use App\Models\Participation;
use App\Models\Requirement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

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
        'assignments.*.id' => 'exists:projects,id',
        'assignments.*.weight' => ['required', 'integer', 'between:0,100'],

        'assignments.*.requirements' => ['required', 'array', 'min:1'],
        'assignments.*.requirements.*.id' => ['nullable', 'uuid'],
        'assignments.*.requirements.*.key' => ['required', 'uuid'],
        'assignments.*.requirements.*.name' => ['required', 'string', 'min:3', 'max:255'],
        'assignments.*.requirements.*.type' => ['required', 'in:link,file'],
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
                'email' => $contact->email,
                'participation_id' => $contact->pivot->id
            ])->toArray();

        $this->evaluators = $exam->evaluators
            ->map(fn(Contact $contact) => [
                'id' => $contact->id,
                'full_name' => mb_strtoupper($contact->last_name, 'UTF-8') . ' ' . $contact->first_name,
                'email' => $contact->email
            ])->toArray();

        $this->assignments = $exam->assignments
            ->map(function (Assignment $assignment) {
                $requirements = $assignment->requirements
                    ->map(fn(Requirement $requirement) => [
                        'id' => $requirement->id,
                        'key' => $requirement->id,
                        'name' => $requirement->name,
                        'type' => $requirement->type
                    ])
                    ->toArray();

                if (empty($requirements)) {
                    $requirements = [
                        [
                            'id' => null,
                            'key' => Str::uuid()->toString(),
                            'name' => '',
                            'type' => 'link'
                        ]
                    ];
                }

                return [
                    'id' => $assignment->project->id,
                    'name' => $assignment->project->name,
                    'desc' => $assignment->project->desc,
                    'weight' => $assignment->weight,
                    'requirements' => $requirements
                ];
            })
            ->toArray();
    }

    function syncParticipations(Exam $exam): void
    {
        $participants = [];

        foreach ($this->students as $student) {
            $participants[$student['id']] = Participation::ROLE_STUDENT;
        }

        foreach ($this->evaluators as $evaluator) {
            $participants[$evaluator['id']] = Participation::ROLE_EVALUATOR;
        }

        $exam->participations()
            ->whereNotIn('contact_id', array_keys($participants))
            ->delete();

        foreach ($participants as $contact_id => $role) {
            $exam->participations()->updateOrCreate(
                ['contact_id' => $contact_id],
                ['role' => $role]
            );
        }
    }

    public function syncAssignments(Exam $exam): void
    {
        $project_ids = collect($this->assignments)
            ->pluck('id')
            ->unique()
            ->values()
            ->all();

        foreach ($this->assignments as $item) {
            $assignment = $exam->assignments()->updateOrCreate(
                ['project_id' => $item['id']],
                ['weight' => $item['weight']]
            );

            $this->syncRequirements($assignment, $item['requirements']);
        }

        $exam->assignments()
            ->whereNotIn('project_id', $project_ids)
            ->get()
            ->each(fn(Assignment $assignment) => $assignment->delete());
    }

    private function syncRequirements(Assignment $assignment, array $requirements): void
    {
        $kept_ids = collect($requirements)->pluck('id')->all();

        foreach ($requirements as $requirement) {
            $id = $requirement['id'] ?? null;
            if (!$id) {
                continue;
            }

            $exists = $assignment->requirements()->whereKey($id)->exists();
            if (!$exists) {
                throw ValidationException::withMessages([
                    'form.assignments' => __('common.exams.requirements.invalid_id')
                ]);
            }
        }

        $assignment->requirements()->whereNotIn('id', $kept_ids)->delete();

        foreach ($requirements as $requirement) {
            $data = [
                'name' => $requirement['name'],
                'type' => $requirement['type']
            ];

            $id = $requirement['id'] ?? null;

            if ($id) {
                $assignment->requirements()
                    ->whereKey($id)
                    ->firstOrFail()
                    ->update($data);
            } else {
                $assignment->requirements()->create($data);
            }
        }
    }

    private function syncImplementations(Exam $exam): void
    {
        $participations = $exam->participations()
            ->where('role', Participation::ROLE_STUDENT)
            ->get();

        $assignments = $exam->assignments()->get();

        foreach ($participations as $participation) {
            foreach ($assignments as $assignment) {
                $participation->implementations()::firstOrCreate([
                    'assignment_id' => $assignment->id
                ]);
            }
        }
    }

    private function validateParticipantsRoles(): void
    {
        $student_ids = collect($this->students)->pluck('id');
        $evaluator_ids = collect($this->evaluators)->pluck('id');

        if ($student_ids->intersect($evaluator_ids)->isNotEmpty()) {
            throw ValidationException::withMessages([
                'form.students' => __('common.exams.participants.validate_role')
            ]);
        }
    }

    private function validateRequirementsNames(): void
    {
        foreach ($this->assignments as $assignment_index => $assignment) {
            $names = [];

            foreach ($assignment['requirements'] as $requirement_index => $requirement) {
                $name = mb_strtolower(trim($requirement['name']));

                if (in_array($name, $names, true)) {
                    throw ValidationException::withMessages([
                        "form.assignments.$assignment_index.requirements.$requirement_index.name" => __('common.exams.requirements.already_used')
                    ]);
                }
                $names[] = $name;
            }
        }
    }

    private function validateAssignmentsWeight(): void
    {
        $total = collect($this->assignments)->sum(fn($assignment) => (int)($assignment['weight'] ?? 0));

        if ($total > 100) {
            throw ValidationException::withMessages([
                'form.assignments' => __('common.exams.assignments.weight.must_not_exceed')
            ]);
        }
    }

    /**
     * @throws Throwable
     */
    public function store(): Exam
    {
        $this->validate();
        $this->validateParticipantsRoles();
        $this->validateRequirementsNames();
        $this->validateAssignmentsWeight();

        return DB::transaction(function () {
            $exam = auth()->user()->exams()->create(
                [
                    'name' => $this->exam_name,
                    'date' => $this->exam_date,
                    'start_time' => $this->start_time,
                    'end_time' => $this->end_time
                ]
            );

            $this->syncParticipations($exam);
            $this->syncAssignments($exam);
            $this->syncImplementations($exam);

            return $exam;
        });
    }

    /**
     * @throws Throwable
     */
    public function update(): void
    {
        $this->validate();
        $this->validateParticipantsRoles();
        $this->validateRequirementsNames();
        $this->validateAssignmentsWeight();

        DB::transaction(function () {
            $this->exam->update(
                [
                    'name' => $this->exam_name,
                    'date' => $this->exam_date,
                    'start_time' => $this->start_time,
                    'end_time' => $this->end_time
                ]
            );

            $this->syncParticipations($this->exam);
            $this->syncAssignments($this->exam);
            $this->syncImplementations($this->exam);
        });
    }

    public function delete(): void
    {
        if (!$this->exam) {
            return;
        }

        $this->exam->delete();
        $this->exam = null;
    }
}
