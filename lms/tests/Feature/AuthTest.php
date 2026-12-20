<?php

use App\Models\User;

it('allows a user to register successfully', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Test Learner',
        'email' => 'learner@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(201);

    $response->assertJsonStructure([
        'user',
        'token',
    ]);

    $this->assertDatabaseHas('users', [
        'email' => 'learner@example.com',
        'role' => 'learner',
    ]);
});


it('prevents registration with an existing email', function () {
    User::factory()->create([
        'email' => 'learner@example.com',
    ]);

    $response = $this->postJson('/api/register', [
        'name' => 'Another Learner',
        'email' => 'learner@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(422);

    $response->assertJsonValidationErrors(['email']);
});

it('allows a user to log in with valid credentials', function () {
    User::factory()->create([
        'email' => 'learner@example.com',
        'password' => 'password123',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'learner@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(200);

    $response->assertJsonStructure([
        'user',
        'token',
    ]);
});

it('rejects login with an incorrect password', function () {
    User::factory()->create([
        'email' => 'learner@example.com',
        'password' => 'password123',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'learner@example.com',
        'password' => 'wrongpassword',
    ]);

    $response->assertStatus(401);

    $response->assertJson([
        'message' => 'Invalid Credentials',
    ]);
});

it('prevents unauthenticated users from accessing protected routes', function () {
    $response = $this->getJson('/api/user');

    $response->assertStatus(401);
});

it('allows authenticated users to retrieve their profile', function () {
    $user = User::factory()->create();

    $token = $user->createToken('test_token')->plainTextToken;

    $response = $this->withToken($token)
        ->getJson('/api/user');

    $response->assertStatus(200);

    $response->assertJson([
        'id' => $user->id,
        'email' => $user->email,
    ]);
});

it('revokes the authentication token on logout', function () {
    $user = User::factory()->create();

    $token = $user->createToken('test_token')->plainTextToken;

    $response = $this->withToken($token)
        ->postJson('/api/logout');

    $response->assertStatus(200);

    $this->assertDatabaseMissing('personal_access_tokens', [
        'tokenable_id' => $user->id,
    ]);

    $this->app['auth']->forgetGuards();

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertStatus(401);
});



it('allows users to register as trainers', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Test Trainer',
        'email' => 'trainer@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'trainer',
    ]);

    $response->assertStatus(201);

    $this->assertDatabaseHas('users', [
        'email' => 'trainer@example.com',
        'role' => 'trainer',
    ]);
});

it('rejects registration with an invalid role', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Test User',
        'email' => 'user@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
    ]);

    $response->assertStatus(422);

    $response->assertJsonValidationErrors(['role']);
});