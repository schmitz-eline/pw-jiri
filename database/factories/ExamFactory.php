<?php

namespace Database\Factories;

use App\Enums\ExamStatus;
use App\Models\Exam;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exam>
 */
class ExamFactory extends Factory
{
    protected $model = Exam::class;

    public function definition(): array
    {
        $examType = fake()->randomElement([
            ['name' => 'Examen de PW janvier', 'month' => 1],
            ['name' => 'Examen de PW juin', 'month' => 6],
            ['name' => 'Défense de PFE janvier', 'month' => 1],
            ['name' => 'Défense de PFE juin', 'month' => 6],
            ['name' => 'Jury de DW juin', 'month' => 6],
            ['name' => 'Jury de DW septembre', 'month' => 9],
            ['name' => 'Examen de DAM janvier', 'month' => 1],
            ['name' => 'Examen de DAM septembre', 'month' => 9]
        ]);

        $year = fake()->numberBetween(
            now()->year - 2,
            now()->year + 2
        );

        $date = fake()->dateTimeBetween(
            "{$year}-{$examType['month']}-01",
            "{$year}-{$examType['month']}-28"
        );

        return [
            'user_id' => User::factory(),

            'name' => "{$examType['name']} $year",
            'date' => $date->format('Y-m-d'),
            'start_time' => '08:30',
            'end_time' => '17:30',

            'status' => ExamStatus::Draft->value
        ];
    }
}
