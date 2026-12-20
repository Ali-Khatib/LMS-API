<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    protected $model = Lesson::class;
    
    public function definition(): array
    {
        return [
            'course_id'=>Course::factory(),
            'title'=> fake()->sentence(4),
            'content'=> fake()->paragraph(),

        ];
    }
}
