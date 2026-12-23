<?php

use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('limits login requests to five per minute', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/login', [
            'email' => 'unknown@example.com',
            'password' => 'wrongpassword',
        ])->assertStatus(401);
    }

    $this->postJson('/api/login', [
        'email' => 'unknown@example.com',
        'password' => 'wrongpassword',
    ])->assertStatus(429);
});

it('limits registration requests to five per minute', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/register', [])
            ->assertStatus(422);
    }

    $this->postJson('/api/register', [])
        ->assertStatus(429);
});

it('limits refresh requests to ten per minute', function () {
    for ($i = 0; $i < 10; $i++) {
        $this->postJson('/api/refresh', [
            'refresh_token' => str_repeat('a', 64),
        ])->assertStatus(401);
    }

    $this->postJson('/api/refresh', [
        'refresh_token' => str_repeat('a', 64),
    ])->assertStatus(429);
});

it('shares the protected rate limit across endpoints', function () {
    $learner = User::factory()->learner()->create();

    Sanctum::actingAs($learner);

    for ($i = 0; $i < 30; $i++) {
        $this->getJson('/api/user')->assertStatus(200);
        $this->getJson('/api/courses')->assertStatus(200);
    }

    $this->getJson('/api/user')->assertStatus(429);
});

it('resets the login rate limit after one minute', function () {
    for ($i = 0; $i < 6; $i++) {
        $response = $this->postJson('/api/login', [
            'email' => 'unknown@example.com',
            'password' => 'wrongpassword',
        ]);
    }

    $response->assertStatus(429);

    $this->travel(61)->seconds();

    $this->postJson('/api/login', [
        'email' => 'unknown@example.com',
        'password' => 'wrongpassword',
    ])->assertStatus(401);
});
