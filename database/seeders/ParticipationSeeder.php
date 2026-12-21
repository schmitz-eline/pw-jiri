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
            $total = $contacts->count();

            if ($total === 0) {
                return;
            }

            $students_count = 0;
            $evaluators_count = 0;

            switch (rand(1, 10)) {
                case 1:
                    break;
                case 2:
                    $students_count = rand(1, min(8, $total));
                    break;
                case 3:
                    $evaluators_count = rand(0, min(3, $total));
                    break;
                default:
                    $students_count = rand(1, min(8, $total));
                    $remaining_count = $total - $students_count;
                    $evaluators_count = rand(0, min(3, $remaining_count));
                    break;
            }

            $students = $contacts->take($students_count);
            $remaining = $contacts->diff($students);
            $evaluators = $remaining->take($evaluators_count);

            foreach ($students as $student) {
                $exam->participations()->create([
                    'contact_id' => $student->id,
                    'role' => Participation::ROLE_STUDENT
                ]);
            }

            foreach ($evaluators as $evaluator) {
                $exam->participations()->create([
                    'contact_id' => $evaluator->id,
                    'role' => Participation::ROLE_EVALUATOR
                ]);
            }
        });
    }
}
