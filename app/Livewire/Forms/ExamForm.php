<?php

namespace App\Livewire\Forms;

use App\Enums\ExamStatus;
use App\Models\Assignment;
use App\Models\Contact;
use App\Models\Exam;
use App\Models\Participation;
use App\Models\Requirement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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
        'assignments.*.coefficient' => ['required', 'integer', 'between:1,10'],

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
                'email' => $contact->email,
                'participation_id' => $contact->pivot->id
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
                    'coefficient' => $assignment->coefficient,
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

        foreach ($this->assignments as $position => $item) {
            $assignment = $exam->assignments()->updateOrCreate(
                ['project_id' => $item['id']],
                [
                    'coefficient' => $item['coefficient'],
                    'position' => $position
                ]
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
                $participation->implementations()->firstOrCreate([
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

    private function validateOwnership(bool $include_assignments = true): void
    {
        $rules = [
            'students.*.id' => [
                'required',
                'distinct',
                Rule::exists('contacts', 'id')
                    ->where('user_id', auth()->id())
            ],
            'evaluators.*.id' => [
                'required',
                'distinct',
                Rule::exists('contacts', 'id')
                    ->where('user_id', auth()->id())
            ]
        ];

        if ($include_assignments) {
            $rules['assignments.*.id'] = [
                'required',
                'distinct',
                Rule::exists('projects', 'id')
                    ->where('user_id', auth()->id())
            ];
        }

        $this->validate($rules);
    }

    /**
     * @throws Throwable
     */
    public function store(): Exam
    {
        $this->validate();
        $this->validateOwnership();
        $this->validateParticipantsRoles();
        $this->validateRequirementsNames();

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
        $this->validateOwnership();
        $this->validateParticipantsRoles();
        $this->validateRequirementsNames();

        DB::transaction(function () {
            $exam = Exam::query()
                ->whereKey($this->exam->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($exam->status, [
                ExamStatus::Draft,
                ExamStatus::Upcoming
            ], true)) {
                throw ValidationException::withMessages([
                    'lifecycle' => __('common.exams.lifecycle.invalid_status')
                ]);
            }

            $this->exam = $exam;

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

    /**
     * @throws Throwable
     */
    public function updateParticipants(): void
    {
        $contact_rule = Rule::exists('contacts', 'id')
            ->where('user_id', auth()->id());

        $this->validate([
            'students' => ['array'],
            'evaluators' => ['array']
        ]);

        $this->validateOwnership(false);
        $this->validateParticipantsRoles();

        DB::transaction(function () {
            $exam = Exam::query()
                ->whereKey($this->exam->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($exam->status !== ExamStatus::Ongoing) {
                throw ValidationException::withMessages([
                    'lifecycle' => __('common.exams.lifecycle.invalid_status')
                ]);
            }

            $existing = $exam->participations()->get()->keyBy('contact_id');

            $participants = collect($this->students)
                ->mapWithKeys(fn($student) => [
                    $student['id'] => Participation::ROLE_STUDENT
                ])
                ->merge(
                    collect($this->evaluators)
                        ->mapWithKeys(fn($evaluator) => [
                            $evaluator['id'] => Participation::ROLE_EVALUATOR
                        ])
                );

            foreach ($existing as $contact_id => $participation) {
                if (!isset($participants[$contact_id])) {
                    throw ValidationException::withMessages([
                        'form.students' => __('common.exams.lifecycle.ongoing.cannot_remove_participant')
                    ]);
                }

                if ($participants[$contact_id] !== $participation->role) {
                    throw ValidationException::withMessages([
                        'form.students' => __('common.exams.lifecycle.ongoing.cannot_change_role')
                    ]);
                }
            }

            foreach ($participants as $contact_id => $role) {
                if ($existing->has($contact_id)) {
                    continue;
                }

                $exam->participations()->create([
                    'contact_id' => $contact_id,
                    'role' => $role
                ]);
            }

            $this->syncImplementations($exam);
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
