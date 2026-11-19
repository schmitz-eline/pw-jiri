<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            [
                'first_name' => 'Camille',
                'last_name' => 'Bernard',
                'email' => 'camille.bernard@student.hepl.be',
                'phone' => '+32 488 85 41 84'
            ],
            [
                'first_name' => 'Antoine',
                'last_name' => 'Dubois',
                'email' => 'antoine.dubois@student.hepl.be',
                'phone' => '+32 470 97 59 10'
            ],
            [
                'first_name' => 'Nicolas',
                'last_name' => 'Durand',
                'email' => 'nicolas.durand@student.hepl.be',
                'phone' => '+32 480 12 44 03'
            ],
            [
                'first_name' => 'Thomas',
                'last_name' => 'Leroy',
                'email' => 'thomas.leroy@student.hepl.be',
                'phone' => '+32 496 21 04 69'
            ],
            [
                'first_name' => 'Lucas',
                'last_name' => 'Martin',
                'email' => 'lucas.martin@student.hepl.be',
                'phone' => '+32 465 68 30 21'
            ],
            [
                'first_name' => 'Julie',
                'last_name' => 'Moreau',
                'email' => 'julie.moreau@student.hepl.be',
                'phone' => '+32 479 60 58 54'
            ],
            [
                'first_name' => 'Chloé',
                'last_name' => 'Petit',
                'email' => 'chloe.petit@student.hepl.be',
                'phone' => '+32 483 56 20 67'
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Richard',
                'email' => 'sarah.richard@student.hepl.be',
                'phone' => '+32 452 28 96 37',
            ],
            [
                'first_name' => 'Maxime',
                'last_name' => 'Robert',
                'email' => 'maxime.robert@student.hepl.be',
                'phone' => '+32 474 13 50 99'
            ],
            [
                'first_name' => 'Manon',
                'last_name' => 'Thomas',
                'email' => 'manon.thomas@student.hepl.be',
                'phone' => '+32 473 18 76 34'
            ]
        ];

        $users = [
            User::whereEmail('myriam.dupont@hepl.be')->first(),
            User::whereEmail('dylan.jacquet@hepl.be')->first(),
            User::whereEmail('daniel.schreurs@hepl.be')->first(),
            User::whereEmail('dominique.vilain@hepl.be')->first()
        ];

        foreach ($users as $user) {
            $counter = 0;
            $mod = rand(1, count($contacts));
            foreach ($contacts as $contact) {
                if ($counter % $mod) {
                    $user->contacts()->create($contact);
                }
                $counter++;
            }
        }
    }
}
