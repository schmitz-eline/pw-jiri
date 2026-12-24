<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    public function run(): void
    {
        Exam::with('user.projects')->get()->each(function (Exam $exam) {

            $projects = $exam->user->projects;

            if (str_contains($exam->name, 'DW')) {
                $projects = $projects->whereIn('name', [
                    'Portfolio',
                    'Projet Client',
                    'Reproduction',
                ]);
            } elseif (str_contains($exam->name, 'PW')) {
                $projects = $projects->whereIn('name', [
                    'Refuge animalier',
                    'Jiri',
                ]);
            } elseif (str_contains($exam->name, 'PFE')) {
                $projects = $projects->where('name', 'Projet de fin d’études');
            } elseif (str_contains($exam->name, 'DAM')) {
                $projects = $projects->where('name', 'Application mobile');
            }

            $projects = $projects->values();
            $count = $projects->count();

            if ($count === 0) {
                return;
            }

            foreach ($projects as $project) {
                $exam->assignments()->firstOrCreate(
                    ['project_id' => $project->id],
                    ['coefficient' => 1]
                );
            }
        });
    }
}
