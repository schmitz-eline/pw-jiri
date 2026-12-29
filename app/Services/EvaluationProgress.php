<?php

namespace App\Services;

use App\Models\Participation;

readonly class EvaluationProgress
{

    public function __construct(
        private WeightedGradeCalculator $calculator
    )
    {
    }

    public function build(Participation $participation): array
    {
        $participation->load([
            'exam.user',
            'exam.assignments',
            'exam.participations.contact',
            'implementations.assignment.project',
            'implementations.scores'
        ]);

        $exam = $participation->exam;
        $lead_teacher = $exam->user;

        $percentages = AssignmentWeights::percentages(
            $exam->assignments
        );

        $evaluators = collect([
            [
                'type' => $lead_teacher->getMorphClass(),
                'id' => $lead_teacher->id,
                'name' => __('common.evaluation.progress.lead_teacher')
            ]
        ]);

        $external_evaluators = $exam->participations
            ->where('role', Participation::ROLE_EVALUATOR)
            ->sortBy(
                fn($evaluator) => mb_strtolower($evaluator->contact->last_name . ' ' . $evaluator->contact->first_name, 'UTF-8')
            );

        foreach ($external_evaluators as $evaluator) {
            $evaluators->push([
                'type' => $evaluator->getMorphClass(),
                'id' => $evaluator->id,
                'name' => mb_strtoupper($evaluator->contact->last_name, 'UTF-8') . ' ' . $evaluator->contact->first_name
            ]);
        }

        $calculation = $this->calculator->calculate($participation);
        $assignments = [];

        foreach (
            $participation->implementations
                ->sortBy(fn($implementation) => $implementation->assignment->position)
            as $implementation
        ) {
            $assignment = $implementation->assignment;
            $result = $calculation['assignments'][$assignment->id];
            $scores = [];

            foreach ($evaluators as $evaluator) {
                $score = $implementation->scores->first(
                    fn($score) => $score->evaluator_type === $evaluator['type']
                        && $score->evaluator_id === $evaluator['id']
                );

                $scores[] = [
                    'grade' => $score?->is_not_evaluated
                        ? null
                        : $score?->grade,
                    'is_not_evaluated' => $score?->is_not_evaluated ?? false
                ];
            }

            $assignments[] = [
                'name' => $assignment->project->name,
                'coefficient' => $result['coefficient'],
                'percentage' => $percentages[$assignment->id] ?? 0,
                'is_exempt' => $result['is_exempt'],
                'assignment_average' => $result['assignment_average'],
                'scores' => $scores
            ];
        }

        return [
            'evaluators' => $evaluators->all(),
            'assignments' => $assignments,
            'weighted_average' => $calculation['weighted_average'],
            'is_incomplete' => $calculation['is_incomplete']
        ];
    }
}
