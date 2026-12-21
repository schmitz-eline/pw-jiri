<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Participation;
use Illuminate\Database\Seeder;

class ImplementationSeeder extends Seeder
{
    public function run(): void
    {
        Exam::with([
            'participants' => fn($query) => $query->where('role', Participation::ROLE_STUDENT), 'assignments'
        ])->chunkById(100, function ($exams) {
            foreach ($exams as $exam) {
                foreach ($exam->participations as $participation) {
                    foreach ($exam->assignments as $assignment) {
                        $participation->implementations()
                            ->firstOrCreate([
                                'assignment_id' => $assignment->id
                            ]);
                    }
                }
            }
        });
    }
}
