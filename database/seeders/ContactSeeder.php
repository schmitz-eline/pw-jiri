<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'first_name' => 'Camille',
                'last_name' => 'Bernard',
                'email' => 'camille.bernard@student.hepl.be'
            ],
            [
                'first_name' => 'Antoine',
                'last_name' => 'Dubois',
                'email' => 'antoine.dubois@student.hepl.be'
            ],
            [
                'first_name' => 'Nicolas',
                'last_name' => 'Durand',
                'email' => 'nicolas.durand@student.hepl.be'
            ],
            [
                'first_name' => 'Thomas',
                'last_name' => 'Leroy',
                'email' => 'thomas.leroy@student.hepl.be'
            ],
            [
                'first_name' => 'Lucas',
                'last_name' => 'Martin',
                'email' => 'lucas.martin@student.hepl.be'
            ],
            [
                'first_name' => 'Julie',
                'last_name' => 'Moreau',
                'email' => 'julie.moreau@student.hepl.be'
            ],
            [
                'first_name' => 'Chloé',
                'last_name' => 'Petit',
                'email' => 'chloe.petit@student.hepl.be'
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Richard',
                'email' => 'sarah.richard@student.hepl.be'
            ],
            [
                'first_name' => 'Maxime',
                'last_name' => 'Robert',
                'email' => 'maxime.robert@student.hepl.be'
            ],
            [
                'first_name' => 'Manon',
                'last_name' => 'Thomas',
                'email' => 'manon.thomas@student.hepl.be'
            ]
        ];

        $teachers = [
            [
                'first_name' => 'Myriam',
                'last_name' => 'Dupont',
                'email' => 'myriam.dupont@hepl.be'
            ],
            [
                'first_name' => 'Dylan',
                'last_name' => 'Jacquet',
                'email' => 'dylan.jacquet@hepl.be'
            ],
            [
                'first_name' => 'Daniel',
                'last_name' => 'Schreurs',
                'email' => 'daniel.schreurs@hepl.be'
            ],
            [
                'first_name' => 'Dominique',
                'last_name' => 'Vilain',
                'email' => 'dominique.vilain@hepl.be'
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
            $mod = rand(1, count($students));

            foreach ($students as $student) {
                if ($counter % $mod) {
                    $user->contacts()->create($student);
                }
                $counter++;
            }

            $user->contacts()->createMany(
                collect()->times(rand(40, 100), fn() => [
                    'first_name' => fake('fr_BE')->firstName(),
                    'last_name' => fake('fr_BE')->lastName(),
                    'email' => fake('fr_BE')->unique()->safeEmail(),
                ])->toArray()
            );

            if ($user->is($users[0])) {
                $user->contacts()->createMany([
                    $teachers[1],
                    $teachers[2],
                    $teachers[3],
                ]);
            } elseif ($user->is($users[1])) {
                $user->contacts()->createMany([
                    $teachers[0],
                    $teachers[2],
                    $teachers[3],
                ]);
            } elseif ($user->is($users[2])) {
                $user->contacts()->createMany([
                    $teachers[0],
                    $teachers[1],
                    $teachers[3]
                ]);
            } elseif ($user->is($users[3])) {
                $user->contacts()->createMany([
                    $teachers[0],
                    $teachers[1],
                    $teachers[2]
                ]);
            }
        }
    }
}
