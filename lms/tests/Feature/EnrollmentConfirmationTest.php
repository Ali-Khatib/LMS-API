<?php

use App\Jobs\EnrollmentConfirmationJob;
use App\Mail\EnrollmentConfirmationMail;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;

it('dispatches a confirmation job after enrollment', function () {
    Queue::fake();

    $learner = User::factory()->create([
        'role' => 'learner',
    ]);

    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    Sanctum::actingAs($learner);

    $response = $this->postJson(
        "/api/courses/{$course->id}/enroll"
    );

    $response->assertStatus(200);

    Queue::assertPushed(EnrollmentConfirmationJob::class);
});

it('does not dispatch duplicate enrollment confirmation jobs', function () {
    Queue::fake();

    $learner = User::factory()->create([
        'role' => 'learner',
    ]);

    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    Sanctum::actingAs($learner);

    $this->postJson("/api/courses/{$course->id}/enroll")
        ->assertStatus(200);

    $this->postJson("/api/courses/{$course->id}/enroll")
        ->assertStatus(200);

    Queue::assertPushed(EnrollmentConfirmationJob::class, 1);
});

it('sends the correct enrollment confirmation details', function () {
    Mail::fake();

    $job = new EnrollmentConfirmationJob(
        'learner@example.com',
        'Test Learner',
        'Python Fundamentals'
    );

    $job->handle();

    Mail::assertSent(
        EnrollmentConfirmationMail::class,
        function ($mail) {
            return $mail->hasTo('learner@example.com')
                && $mail->learnerName === 'Test Learner'
                && $mail->courseTitle === 'Python Fundamentals';
        }
    );
});
