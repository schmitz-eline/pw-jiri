<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        $myriam = User::where('email', 'myriam.dupont@hepl.be')->first();
        $dylan = User::where('email', 'dylan.jacquet@hepl.be')->first();
        $daniel = User::where('email', 'daniel.schreurs@hepl.be')->first();
        $dominique = User::where('email', 'dominique.vilain@hepl.be')->first();

        $daniel->exams()->create([
            'name' => 'PFE juin 2028',
            'date' => '2028-06-14',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $dominique->exams()->create([
            'name' => 'Examen de PW septembre 2027',
            'date' => '2027-09-06',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $myriam->exams()->create([
            'name' => 'Jury de DW septembre 2027',
            'date' => '2027-09-02',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $daniel->exams()->create([
            'name' => 'PFE juin 2027',
            'date' => '2027-06-17',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $myriam->exams()->create([
            'name' => 'Jury de DW juin 2027',
            'date' => '2027-06-06',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $daniel->exams()->create([
            'name' => 'PFE janvier 2027',
            'date' => '2027-01-28',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $dominique->exams()->create([
            'name' => 'Examen de PW janvier 2027',
            'date' => '2027-01-20',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $dominique->exams()->create([
            'name' => 'Examen de PW septembre 2026',
            'date' => '2026-09-04',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $dylan->exams()->create([
            'name' => 'Jury de DW septembre 2026',
            'date' => '2026-09-02',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $dominique->exams()->create([
            'name' => 'PFE juin 2026',
            'date' => '2026-06-16',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $dylan->exams()->create([
            'name' => 'Jury de DW juin 2026',
            'date' => '2026-06-04',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $daniel->exams()->create([
            'name' => 'PFE janvier 2026',
            'date' => '2026-01-26',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $dominique->exams()->create([
            'name' => 'Examen de PW janvier 2026',
            'date' => '2026-01-16',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $myriam->exams()->create([
            'name' => 'Jury de DW septembre 2025',
            'date' => '2025-09-09',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);

        $dominique->exams()->create([
            'name' => 'Examen de PW septembre 2025',
            'date' => '2025-09-03',
            'start_time' => '08:30',
            'end_time' => '17:30',
        ]);
    }
}
