<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(function ($user) {
            Exam::factory()->count(rand(5, 10))->for($user)->create();
        });
    }
}
