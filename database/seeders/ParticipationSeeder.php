<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Participation;
use Illuminate\Database\Seeder;

class ParticipationSeeder extends Seeder
{
    public function run(): void
    {
        $exams = Exam::with('user.contacts')->get();

        foreach ($exams as $exam) {
            foreach ($exam->user->contacts as $contact) {
                $role = str_ends_with($contact->email, '@student.hepl.be')
                    ? Participation::ROLE_STUDENT
                    : Participation::ROLE_EVALUATOR;

                $exam->participants()->attach($contact->id, ['role' => $role]);
            }
        }
    }
}
