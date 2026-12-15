<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(function (User $user) {
            Contact::factory()->count(rand(40, 80))->for($user)->create();
        });
    }
}
