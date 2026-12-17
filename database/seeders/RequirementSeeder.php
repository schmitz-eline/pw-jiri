<?php

namespace Database\Seeders;

use App\Models\Assignment;
use Illuminate\Database\Seeder;

class RequirementSeeder extends Seeder
{
    public function run(): void
    {
        Assignment::with('project')->get()
            ->each(function (Assignment $assignment) {
                $requirements = match ($assignment->project->name) {
                    'Portfolio' => [
                        ['name' => 'Lien vers le site', 'type' => 'link'],
                        ['name' => 'Lien vers le dépôt GitHub', 'type' => 'link']
                    ],
                    'Projet Client' => [
                        ['name' => 'Lien vers le site', 'type' => 'link'],
                        ['name' => 'Lien vers le dépôt GitHub', 'type' => 'link'],
                        ['name' => 'Cahier des charges', 'type' => 'file']
                    ],
                    'Reproduction' => [
                        ['name' => 'Lien vers le site', 'type' => 'link'],
                        ['name' => 'Lien vers le site de référence', 'type' => 'link'],
                        ['name' => 'Lien vers le dépôt GitHub', 'type' => 'link']
                    ],
                    'Refuge animalier' => [
                        ['name' => 'Lien vers l’application', 'type' => 'link'],
                        ['name' => 'Lien vers le dépôt GitHub', 'type' => 'link'],
                        ['name' => 'Cahier des charges', 'type' => 'file']
                    ],
                    'Jiri' => [
                        ['name' => 'Lien vers l’application', 'type' => 'link'],
                        ['name' => 'Lien vers le dépôt GitHub', 'type' => 'link'],
                        ['name' => 'Maquettes', 'type' => 'file']
                    ],
                    'Projet de fin d’études' => [
                        ['name' => 'Lien vers le projet', 'type' => 'link'],
                        ['name' => 'Cahier des charges', 'type' => 'file'],
                        ['name' => 'Maquettes', 'type' => 'file']
                    ],
                    'Application mobile' => [
                        ['name' => 'Lien vers le dépôt GitHub', 'type' => 'link'],
                        ['name' => 'Maquettes', 'type' => 'file']
                    ],
                    default => [
                        ['name' => 'Lien vers le projet', 'type' => 'link'],
                    ]
                };

                foreach ($requirements as $requirement) {
                    $assignment->requirements()->updateOrCreate(
                        ['name' => $requirement['name']],
                        ['type' => $requirement['type']]
                    );
                }
            });
    }
}
