<?php

namespace Database\Factories;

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
        $date = fake()->dateTimeBetween('-2 years', '+2 years');

        return [
            'user_id' => User::factory(),

            'name' => fake('fr_BE')->randomElement([
                    'Examen de PW janvier',
                    'Examen de PW juin',
                    'Défense de PFE juin',
                    'Défense de PFE janvier',
                    'Jury de DW juin',
                    'Jury de DW septembre'
                ]) . ' ' . $date->format('Y'),
            'date' => $date->format('Y-m-d'),
            'start_time' => '08:30',
            'end_time' => '17:30',
        ];
    }
}
