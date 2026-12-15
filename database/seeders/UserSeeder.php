<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'first_name' => 'Dominique',
            'last_name' => 'Vilain',
            'email' => 'admin@test.be',
            'password' => 'Password1234',
        ]);

        User::factory()->count(5)->create();
    }
}
