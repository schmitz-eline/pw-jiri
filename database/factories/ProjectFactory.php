<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake('fr_BE')->randomElement([
                'Portfolio',
                'Projet Client',
                'Reproduction',
                'Refuge animalier',
                'Jiri',
                'Projet de fin d’études',
                'Application mobile'
            ]),
            'desc' => fake('fr_BE')->paragraphs(rand(1, 3), true)
        ];
    }

    public function configure(): Factory|ProjectFactory
    {
        return $this->afterCreating(function (Project $project) {
            Resource::factory()->count(rand(0, 3))->for($project, 'resourceable')->create();
        });
    }
}
