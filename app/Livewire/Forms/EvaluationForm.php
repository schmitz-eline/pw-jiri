<?php

namespace App\Livewire\Forms;

use App\Models\Participation;
use App\Services\ImpressionService;
use App\Services\ScoreService;
use App\Services\SubmissionResource;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Form;
use Throwable;

class EvaluationForm extends Form
{
    public array $implementations = [];

    public array $impression = [
        'grade' => null,
        'comment' => ''
    ];

    private const array ALLOWED_RESOURCE_TYPES = [
        'pdf',
        'doc', 'docx',
        'xls', 'xlsx',
        'ppt', 'pptx',
        'zip',
    ];

    public function setParticipation(Participation $participation): void
    {
        $this->implementations = [];

        $evaluator = $participation->exam->user;

        $impression = $participation->impressions
            ->first(fn($impression) => $impression->evaluator_type === $evaluator->getMorphClass()
                && $impression->evaluator_id === $evaluator->id
            );

        $this->impression = [
            'grade' => $impression?->grade,
            'comment' => $impression?->comment ?? ''
        ];

        foreach ($participation->implementations as $implementation) {
            $requirements = [];

            foreach ($implementation->assignment->requirements as $requirement) {
                $resource = $implementation->resources
                    ->firstWhere('requirement_id', $requirement->id);

                $submission = $implementation->submissions
                    ->firstWhere('requirement_id', $requirement->id);

                $requirements[$requirement->id] = [
                    'is_missing' => $submission?->is_missing ?? false,
                    'url' => $requirement->type === 'link'
                        ? ($resource?->url ?? '')
                        : '',
                    'file' => null,
                    'remove_file' => false
                ];
            }

            $score = $implementation->scores
                ->first(fn($score) => $score->evaluator_type === $participation->exam->user->getMorphClass()
                    && $score->evaluator_id === $participation->exam->user_id
                );

            $this->implementations[$implementation->id] = [
                'is_exempt' => $implementation->is_exempt,
                'requirements' => $requirements,
                'score' => [
                    'grade' => $score?->grade,
                    'comment' => $score?->comment ?? '',
                    'is_not_evaluated' => $score?->is_not_evaluated ?? false
                ]
            ];
        }
    }

    public function rulesFor(Participation $participation): array
    {
        $rules = [
            'implementations' => ['array']
        ];

        if ($this->hasActiveImplementations() && !$this->allNotEvaluated()) {
            $rules['impression.grade'] = [
                'nullable',
                'numeric',
                'between:0,20',
                'decimal:0,2'
            ];

            $rules['impression.comment'] = [
                'nullable',
                'string'
            ];
        }

        foreach ($participation->implementations as $implementation) {
            $field = "implementations.$implementation->id";

            $rules["$field.is_exempt"] = [
                'required',
                'boolean'
            ];

            $is_exempt = $this->implementations[$implementation->id]['is_exempt'] ?? false;

            if ($is_exempt) {
                continue;
            }

            $rules["$field.score.grade"] = [
                'nullable',
                'numeric',
                'between:0,20',
                'decimal:0,2'
            ];
            $rules["$field.score.comment"] = [
                'nullable',
                'string'
            ];
            $rules["$field.score.is_not_evaluated"] = [
                'required',
                'boolean'
            ];

            foreach ($implementation->assignment->requirements as $requirement) {
                $field = "implementations.$implementation->id.requirements.$requirement->id";

                $rules["$field.is_missing"] = [
                    'required',
                    'boolean'
                ];

                $is_missing = $this->implementations[$implementation->id]['requirements'][$requirement->id]['is_missing'] ?? false;

                if ($is_missing) {
                    continue;
                }

                if ($requirement->type === 'link') {
                    $rules["$field.url"] = [
                        'nullable',
                        'url',
                        'max:2048'
                    ];
                }

                if ($requirement->type === 'file') {
                    $rules["$field.file"] = [
                        'nullable',
                        'file',
                        'mimes:' . implode(',', self::ALLOWED_RESOURCE_TYPES),
                        'extensions:' . implode(',', self::ALLOWED_RESOURCE_TYPES),
                        'max:10240'
                    ];
                }
            }
        }
        return $rules;
    }

    public function removeFile(string $implementation_id, string $requirement_id): void
    {
        if (!isset($this->implementations[$implementation_id]['requirements'][$requirement_id])) {
            return;
        }

        $this->implementations[$implementation_id]['requirements'][$requirement_id]['file'] = null;
        $this->implementations[$implementation_id]['requirements'][$requirement_id]['remove_file'] = true;
    }

    private function activeImplementations(): Collection
    {
        return collect($this->implementations)
            ->filter(
                fn($implementation) => !($implementation['is_exempt'] ?? false)
            );
    }

    public function hasActiveImplementations(): bool
    {
        return $this->activeImplementations()->isNotEmpty();
    }

    public function allNotEvaluated(): bool
    {
        $active = $this->activeImplementations();

        return $active->isNotEmpty()
            && $active->every(
                fn($implementation) => $implementation['score']['is_not_evaluated'] ?? false
            );
    }

    public function markAllAsNotEvaluated(bool $not_evaluated): void
    {
        foreach ($this->implementations as &$implementation) {
            if ($implementation['is_exempt'] ?? false) {
                continue;
            }

            $implementation['score']['is_not_evaluated'] = $not_evaluated;
        }

        unset($implementation);
    }

    /**
     * @throws Throwable
     */
    public function update(
        Participation      $participation,
        ScoreService       $score_service,
        ImpressionService  $impression_service,
        SubmissionResource $resource_service
    ): void
    {
        $this->validate($this->rulesFor($participation));

        try {
            DB::transaction(function () use (
                $participation,
                $score_service,
                $impression_service,
                $resource_service
            ) {
                foreach ($participation->implementations as $implementation) {
                    $is_exempt = $this->implementations[$implementation->id]['is_exempt'] ?? false;

                    $implementation->update(['is_exempt' => $is_exempt]);

                    if ($is_exempt) {
                        continue;
                    }

                    $score_service->save(
                        $implementation,
                        $participation->exam->user,
                        $this->implementations[$implementation->id]['score']
                    );

                    foreach ($implementation->assignment->requirements as $requirement) {
                        $data = $this->implementations[$implementation->id]['requirements'][$requirement->id] ?? [];
                        $resource_service->save($implementation, $requirement, $data);
                    }
                }

                if ($this->hasActiveImplementations() && !$this->allNotEvaluated()) {
                    $impression_service->save(
                        $participation,
                        $participation->exam->user,
                        $this->impression
                    );
                }
            });
        } catch (Throwable $exception) {
            $resource_service->rollbackFiles();
            throw $exception;
        }

        $resource_service->cleanupOldFiles();

        $this->setParticipation(
            $participation->fresh()->load([
                'implementations.assignment.requirements',
                'implementations.resources',
                'implementations.submissions',
                'implementations.scores',
                'exam.user',
                'impressions'
            ])
        );
    }
}
