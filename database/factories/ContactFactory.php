<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'first_name' => fake('fr_BE')->firstName(),
            'last_name' => fake('fr_BE')->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'photo' => null,
        ];
    }
}
