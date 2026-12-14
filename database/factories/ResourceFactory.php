<?php

namespace Database\Factories;

use App\Models\Resource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Resource>
 */
class ResourceFactory extends Factory
{
    protected $model = Resource::class;

    public function definition(): array
    {
        return [
            'name' => fake('fr_BE')->randomElement([
                'Consignes',
                'Cahier des charges',
                'Dépôt GitHub',
                'Documentation',
                'Présentation',
                'Repository starter',
                'Énoncé',
            ]),

            'url' => fake('fr_BE')->url(),
        ];
    }
}
