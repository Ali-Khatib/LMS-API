<?php

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('allows enrolled learners to complete lessons', function () {
    $learner = User::factory()->create([
        'role' => 'learner',
    ]);

    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    $lesson = Lesson::factory()->create([
        'course_id' => $course->id,
    ]);

    $learner->enrolledCourses()->attach($course->id);

    Sanctum::actingAs($learner);

    $response = $this->postJson("/api/lessons/{$lesson->id}/complete");

    $response->assertStatus(200);

    $this->assertDatabaseHas('lesson_completions', [
        'user_id' => $learner->id,
        'lesson_id' => $lesson->id,
    ]);
});

it('prevents duplicate lesson completions', function () {
    $learner = User::factory()->create([
        'role' => 'learner',
    ]);

    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    $lesson = Lesson::factory()->create([
        'course_id' => $course->id,
    ]);

    $learner->enrolledCourses()->attach($course->id);

    Sanctum::actingAs($learner);

    $this->postJson("/api/lessons/{$lesson->id}/complete")
        ->assertStatus(200);

    $this->postJson("/api/lessons/{$lesson->id}/complete")
        ->assertStatus(200);

    $this->assertDatabaseCount('lesson_completions', 1);
});

it('prevents unenrolled learners from completing lessons', function () {
    $learner = User::factory()->create([
        'role' => 'learner',
    ]);

    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    $lesson = Lesson::factory()->create([
        'course_id' => $course->id,
    ]);

    Sanctum::actingAs($learner);

    $response = $this->postJson("/api/lessons/{$lesson->id}/complete");

    $response->assertStatus(403);

    $this->assertDatabaseCount('lesson_completions', 0);
});
