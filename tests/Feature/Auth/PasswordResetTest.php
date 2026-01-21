<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

uses(RefreshDatabase::class);

it('displays the forgot password page', function () {
    $response = $this->get('/forgot-password');

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->component('auth/forgot-password'));
});

it('sends password reset link', function () {
    Notification::fake();

    $user = User::factory()->create(['email' => 'test@example.com']);

    $response = $this->post('/forgot-password', [
        'email' => 'test@example.com',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('status');

    Notification::assertSentTo($user, ResetPassword::class);
});

it('validates email is required for password reset', function () {
    $response = $this->post('/forgot-password', [
        'email' => '',
    ]);

    $response->assertSessionHasErrors('email');
});

it('validates email exists for password reset', function () {
    $response = $this->post('/forgot-password', [
        'email' => 'nonexistent@example.com',
    ]);

    $response->assertSessionHasErrors('email');
});

it('displays the reset password page', function () {
    $user = User::factory()->create();
    $token = Password::createToken($user);

    $response = $this->get("/reset-password/{$token}?email={$user->email}");

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('auth/reset-password')
        ->has('token')
        ->has('email'));
});

it('allows password reset with valid token', function () {
    $user = User::factory()->create(['email' => 'test@example.com']);
    $token = Password::createToken($user);

    $response = $this->post('/reset-password', [
        'token' => $token,
        'email' => 'test@example.com',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertRedirect('/login');
    $response->assertSessionHas('status');
});

it('does not allow password reset with invalid token', function () {
    $user = User::factory()->create(['email' => 'test@example.com']);

    $response = $this->post('/reset-password', [
        'token' => 'invalid-token',
        'email' => 'test@example.com',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertSessionHasErrors('email');
});
