<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Participation;
use Illuminate\Database\Seeder;

class ParticipationSeeder extends Seeder
{
    public function run(): void
    {
        Exam::with('user.contacts')->get()->each(function (Exam $exam) {

            $contacts = $exam->user
                ->contacts
                ->shuffle();

            $students = $contacts->take(
                rand(2, min(8, $contacts->count()))
            );

            $remaining = $contacts->diff($students);
            $evaluators = $remaining->take(rand(1, min(3, max(1, $remaining->count()))));

            foreach ($students as $student) {
                $exam->participants()->attach(
                    $student->id,
                    ['role' => Participation::ROLE_STUDENT]
                );
            }

            foreach ($evaluators as $evaluator) {
                $exam->participants()->attach(
                    $evaluator->id,
                    ['role' => Participation::ROLE_EVALUATOR]
                );
            }
        });
    }
}
