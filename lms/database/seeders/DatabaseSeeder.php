<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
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
        $trainers = User::factory()->trainer()->count(5)->create();

        $learners = User::factory()->learner()->count(20)->create();

        foreach ($trainers as $trainer) {
            $courses = Course::factory()->count(5)->create([
                'trainer_id' => $trainer->id,
            ]);

            foreach ($courses as $course) {
                Lesson::factory()->count(4)->create([
                    'course_id' => $course->id,
                ]);
            }
        }

        $allCourses = Course::whereIn('trainer_id', $trainers->modelKeys())
            ->with('lessons')->get();

        foreach ($learners->skip(1) as $learner) {

            $selectedCourses = $allCourses->random(rand(1, 3));

            foreach ($selectedCourses as $course) {

                $learner->enrolledCourses()->attach($course->id);

                $completedLessons = $course->lessons->random(rand(0, $course->lessons->count()));

                foreach ($completedLessons as $lesson) {
                    $learner->completedLessons()->attach($lesson->id, ['completed_at' => now()]);
                }
            }
        }
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
