<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('registers new accounts with the user role even if an admin role is submitted', function () {
    $response = $this->post('/register', [
        'name' => 'New User',
        'email' => 'new-user@example.test',
        'password' => 'secure-password-123',
        'password_confirmation' => 'secure-password-123',
        'role' => 'admin',
    ]);

    $response->assertRedirect('/courses');

    $this->assertDatabaseHas('users', [
        'email' => 'new-user@example.test',
        'role' => 'user',
    ]);
});

test('authenticates users with valid credentials', function () {
    $user = User::factory()->create([
        'password' => 'correct-password',
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'correct-password',
    ]);

    $response->assertRedirect('/courses');
    $this->assertAuthenticatedAs($user);
});

test('rejects login when the email is unknown', function () {
    $response = $this->post('/login', [
        'email' => 'missing@example.test',
        'password' => 'correct-password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('rejects login when the password is incorrect', function () {
    $user = User::factory()->create([
        'password' => 'correct-password',
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'incorrect-password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('logs out and denies later access to protected pages', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $this->post('/logout')->assertRedirect('/login');
    $this->assertGuest();

    $this->get('/courses')->assertRedirect('/login');
});

test('regenerates the session id after login', function () {
    $user = User::factory()->create([
        'password' => 'correct-password',
    ]);

    $this->withSession(['session-marker' => 'before-login']);
    $originalSessionId = $this->app['session']->driver()->getId();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'correct-password',
    ]);

    $response->assertRedirect('/courses');

    expect($this->app['session']->driver()->getId())->not->toBe($originalSessionId);
});

test('stores registered passwords as hashes', function () {
    $plainTextPassword = 'secure-password-123';

    $this->post('/register', [
        'name' => 'Password Test',
        'email' => 'password-test@example.test',
        'password' => $plainTextPassword,
        'password_confirmation' => $plainTextPassword,
    ])->assertRedirect('/courses');

    $user = User::where('email', 'password-test@example.test')->firstOrFail();

    expect($user->password)->not->toBe($plainTextPassword);
    expect(Hash::check($plainTextPassword, $user->password))->toBeTrue();
});
