<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            'Portfolio' => [
                'desc' => 'Création d’un portfolio personnel.',
                'resources' => [
                    ['name' => 'Consignes', 'type' => 'file']
                ]
            ],
            'Projet Client' => [
                'desc' => 'Développement d’un site complet pour un client réel.',
                'resources' => [
                    ['name' => 'Consignes', 'type' => 'file'],
                    ['name' => 'Cahier des charges', 'type' => 'file']
                ]
            ],
            'Reproduction' => [
                'desc' => 'Reproduction complète d’un site existant, avec comme sujet son objet fétiche.',
                'resources' => [
                    ['name' => 'Consignes', 'type' => 'file']
                ]
            ],
            'Refuge animalier' => [
                'desc' => 'Développement d’une application web en Laravel.',
                'resources' => [
                    ['name' => 'Cahier des charges', 'type' => 'link']
                ]
            ],
            'Jiri' => [
                'desc' => 'Développement d’une application web en Laravel.',
                'resources' => [
                    ['name' => 'Cahier des charges', 'type' => 'link']
                ]
            ],
            'Projet de fin d’études' => [
                'desc' => 'Projet de fin d’études réalisé en autonomie.',
                'resources' => [
                    ['name' => 'Consignes', 'type' => 'file']
                ]
            ],
            'Application mobile' => [
                'desc' => 'Développement d’une application mobile Flutter.',
                'resources' => [
                    ['name' => 'Consignes', 'type' => 'file']
                ]
            ]
        ];

        User::all()->each(function (User $user) use ($projects) {
            foreach ($projects as $name => $data) {
                $project = $user->projects()->create([
                    'name' => $name,
                    'desc' => $data['desc']
                ]);

                foreach ($data['resources'] as $resource) {
                    $type = $resource['type'];

                    if ($type === 'file') {
                        $path = 'resources/' . Str::uuid() . '.pdf';

                        Storage::disk(config('filesystems.uploads_disk'))->put(
                            $path,
                            "Document de test : {$resource['name']}\n"
                        );
                    }

                    $project->resources()->create([
                        'name' => $resource['name'],
                        'type' => $type,
                        'url' => $type === 'file' ? $path : fake()->url()
                    ]);
                }
            }
        });
    }
}
