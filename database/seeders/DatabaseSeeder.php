<?php

namespace Database\Seeders;

use App\Models\ParticipationSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);

        $this->call(ContactSeeder::class);
        $this->call(ExamSeeder::class);
        $this->call(ProjectSeeder::class);

        $this->call(ParticipationSeeder::class);
    }
}
