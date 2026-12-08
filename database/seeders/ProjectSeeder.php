<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $myriam = User::whereEmail('myriam.dupont@hepl.be')->first();
        $dylan = User::whereEmail('dylan.jacquet@hepl.be')->first();
        $daniel = User::whereEmail('daniel.schreurs@hepl.be')->first();
        $dominique = User::whereEmail('dominique.vilain@hepl.be')->first();

        $dwProjects = ['Portfolio', 'Projet Client', 'Reproduction'];
        foreach ($dwProjects as $projectName) {
            $projectMyriam = $myriam->projects()->create([
                'name' => $projectName,
                'desc' => fake()->paragraph(5)
            ]);
            $projectDylan = $dylan->projects()->create([
                'name' => $projectName,
                'desc' => fake()->paragraph(5)
            ]);

            foreach ([$projectMyriam, $projectDylan] as $project) {
                $project->resources()->create([
                    'name' => 'Consignes',
                    'url' => fake()->url()
                ]);
            }
        }

        $pwProjects = ['Jiri', 'Refuge animalier'];
        foreach ($pwProjects as $projectName) {
            $project = $dominique->projects()->create([
                'name' => $projectName,
                'desc' => fake()->paragraph(5)
            ]);
            $project->resources()->create([
                'name' => 'Cahier des charges',
                'url' => fake()->url()
            ]);
        }

        $pfeProjects = ['Projet de fin d’études'];
        foreach ($pfeProjects as $projectName) {
            $dominique->projects()->create([
                'name' => $projectName,
                'desc' => fake()->paragraph(5)
            ]);
            $daniel->projects()->create([
                'name' => $projectName,
                'desc' => fake()->paragraph(5)
            ]);
        }
    }
}
