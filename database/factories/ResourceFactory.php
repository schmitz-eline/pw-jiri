<?php

namespace Database\Factories;

use App\Models\Resource;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends Factory<Resource>
 */
class ResourceFactory extends Factory
{
    protected $model = Resource::class;

    public function definition(): array
    {
        $name = fake()->randomElement([
            'Consignes',
            'Cahier des charges',
            'Dépôt GitHub',
            'Documentation',
            'Présentation',
            'Énoncé',
        ]);

        $type = fake()->randomElement(['link', 'file']);

        if ($type === 'file') {
            $filename = Str::uuid() . '.txt';
            $path = 'resources/' . $filename;

            Storage::disk('public')
                ->put($path, "Document de test : {$name}\n");
        }

        return [
            'name' => $name,
            'type' => $type,
            'url' => $type === 'file' ? $path : fake()->url(),
        ];
    }
}
