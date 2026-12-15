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

            $contacts = $exam->user->contacts->shuffle();

            switch (rand(1, 10)) {
                case 1:
                    $students_count = 0;
                    $evaluators_count = 0;
                    break;
                case 2:
                    $students_count = rand(1, min(8, $contacts->count()));
                    $evaluators_count = 0;
                    break;
                case 3:
                    $students_count = 0;
                    $evaluators_count = rand(0, min(3, $contacts->count()));
                    break;
                default:
                    $students_count = rand(1, min(8, $contacts->count()));
                    break;
            }

            $students = $contacts->take($students_count);
            $remaining = $contacts->diff($students);
            if (!isset($evaluators_count)) {
                $evaluators_count = rand(0, min(3, $remaining->count()));
            }
            $evaluators = $remaining->take($evaluators_count);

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
