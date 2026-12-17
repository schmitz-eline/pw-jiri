<?php

namespace Database\Factories;

use App\Models\Requirement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Requirement>
 */
class RequirementFactory extends Factory
{
    public function definition(): array
    {
        return fake()->randomElement([
            ['name' => 'Lien vers le site', 'type' => 'link'],
            ['name' => 'Cahier des charges', 'type' => 'file'],
            ['name' => 'Dépôt GitHub', 'type' => 'link'],
            ['name' => 'Maquettes', 'type' => 'file'],
            ['name' => 'Moodboard', 'type' => 'file'],
        ]);
    }
}
