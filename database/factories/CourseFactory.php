<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Course;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('+0 days', '+1 month');
        $endDate = $this->faker->dateTimeBetween($startDate, '+3 months');

        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'location' => $this->faker->randomElement(['online', 'classroom', 'hybrid']),
            'instructor_id' => 3, 
            'fee' => $this->faker->randomFloat(2, 0, 500),
            'category_id'=> \App\Models\Category::inRandomOrder()->first()->id,
            'is_public' => true,
            'capacity' => $this->faker->numberBetween(5, 100),
        ];
    }
}
