<?php

namespace Database\Seeders;

use App\Models\Resource;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            'Portfolio' => 'Création d’un portfolio personnel.',
            'Projet Client' => 'Développement d’un site complet pour un client réel.',
            'Reproduction' => 'Reproduction complète d’un site existant, avec comme sujet son objet fétiche.',
            'Refuge animalier' => 'Développement d’une application web en Laravel.',
            'Jiri' => 'Développement d’une application web en Laravel.',
            'Projet de fin d’études' => 'Projet de fin d’études réalisé en autonomie.',
            'Application mobile' => 'Développement d’une application mobile Flutter.'
        ];

        User::all()->each(function (User $user) use ($projects) {
            foreach ($projects as $name => $desc) {
                $project = $user->projects()->create([
                    'name' => $name,
                    'desc' => $desc
                ]);
                Resource::factory()
                    ->count(rand(0, 4))
                    ->for($project, 'resourceable')
                    ->create();
            }
        });
    }
}
