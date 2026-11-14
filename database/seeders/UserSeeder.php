<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'first_name' => 'Myriam',
            'last_name' => 'Dupont',
            'email' => 'myriam.dupont@hepl.be',
            'password' => 'Password1234',
        ]);

        User::create([
            'first_name' => 'Dylan',
            'last_name' => 'Jacquet',
            'email' => 'dylan.jacquet@hepl.be',
            'password' => 'Password1234',
        ]);

        User::create([
            'first_name' => 'Daniel',
            'last_name' => 'Schreurs',
            'email' => 'daniel.schreurs@hepl.be',
            'password' => 'Password1234',
        ]);

        User::create([
            'first_name' => 'Dominique',
            'last_name' => 'Vilain',
            'email' => 'dominique.vilain@hepl.be',
            'password' => 'Password1234',
        ]);
    }
}
