<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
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
        $trainers=User::factory()->trainer()->count(5)->create();

        User::factory()->learner()->count(20)->create();

        foreach($trainers as $trainer){
            $courses = Course::factory()->count(5)->create([
                'trainer_id'=>$trainer->id,
            ]);
        

        foreach($courses as $course){
            Lesson::factory()->count(4)->create([
                'course_id'=> $course->id,
            ]);
        }

        }
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
