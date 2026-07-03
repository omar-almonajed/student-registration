<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->bothify('COURSE-###'),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'capacity' => 5,
            'credits' => 3,
        ];
    }
}
