<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    public function run(): void
    {
        Exam::with('user.projects')->get()->each(function (Exam $exam) {

            $projects = $exam->user
                ->projects
                ->shuffle();

            $selectedProjects = $projects->take(
                rand(1, max(1, $projects->count()))
            );

            $exam->assignments()->attach(
                $selectedProjects->pluck('id')
            );
        });
    }
}
