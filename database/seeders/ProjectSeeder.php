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
        foreach ($dwProjects as $project) {
            $myriam->projects()->create(['name' => $project]);
            $dylan->projects()->create(['name' => $project]);
        }

        $pwProjects = ['Jiri', 'Refuge animalier'];
        foreach ($pwProjects as $project) {
            $dominique->projects()->create(['name' => $project]);
        }

        $pfeProjects = ['Projet de fin d’études'];
        foreach ($pfeProjects as $project) {
            $dominique->projects()->create(['name' => $project]);
            $daniel->projects()->create(['name' => $project]);
        }
    }
}
