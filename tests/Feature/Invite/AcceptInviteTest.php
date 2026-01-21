<?php

declare(strict_types=1);

use App\Enums\InviteStatus;
use App\Models\User;
use App\Models\UserInvite;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('displays the accept invite page for valid token', function () {
    $admin = User::factory()->admin()->create();
    $invite = UserInvite::factory()->pending()->create([
        'invited_by' => $admin->id,
    ]);

    $response = $this->get("/invites/accept/{$invite->token}");

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('invites/accept')
        ->has('invite')
        ->has('token'));
});

it('redirects for invalid token', function () {
    $response = $this->get('/invites/accept/invalid-token');

    $response->assertRedirect('/login');
    $response->assertSessionHas('error');
});

it('redirects for expired invite', function () {
    $admin = User::factory()->admin()->create();
    $invite = UserInvite::factory()->expired()->create([
        'invited_by' => $admin->id,
    ]);

    $response = $this->get("/invites/accept/{$invite->token}");

    $response->assertRedirect('/login');
    $response->assertSessionHas('error');
});

it('allows accepting an invite', function () {
    $admin = User::factory()->admin()->create();
    $invite = UserInvite::factory()->pending()->create([
        'email' => 'invited@example.com',
        'invited_by' => $admin->id,
    ]);

    $response = $this->post('/invites/accept', [
        'token' => $invite->token,
        'name' => 'New User',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticated();

    $this->assertDatabaseHas('users', [
        'name' => 'New User',
        'email' => 'invited@example.com',
    ]);

    $invite->refresh();
    expect($invite->status)->toBe(InviteStatus::Accepted);
    expect($invite->accepted_at)->not->toBeNull();
});

it('validates name is required', function () {
    $admin = User::factory()->admin()->create();
    $invite = UserInvite::factory()->pending()->create([
        'invited_by' => $admin->id,
    ]);

    $response = $this->post('/invites/accept', [
        'token' => $invite->token,
        'name' => '',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertSessionHasErrors('name');
});

it('validates password confirmation', function () {
    $admin = User::factory()->admin()->create();
    $invite = UserInvite::factory()->pending()->create([
        'invited_by' => $admin->id,
    ]);

    $response = $this->post('/invites/accept', [
        'token' => $invite->token,
        'name' => 'New User',
        'password' => 'password123',
        'password_confirmation' => 'different-password',
    ]);

    $response->assertSessionHasErrors('password');
});

it('does not allow accepting with invalid token', function () {
    $response = $this->post('/invites/accept', [
        'token' => 'invalid-token',
        'name' => 'New User',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertSessionHasErrors('token');
});

it('does not allow accepting expired invite', function () {
    $admin = User::factory()->admin()->create();
    $invite = UserInvite::factory()->expired()->create([
        'invited_by' => $admin->id,
    ]);

    $response = $this->post('/invites/accept', [
        'token' => $invite->token,
        'name' => 'New User',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertSessionHasErrors('token');
});

it('does not allow accepting already accepted invite', function () {
    $admin = User::factory()->admin()->create();
    $invite = UserInvite::factory()->accepted()->create([
        'invited_by' => $admin->id,
    ]);

    $response = $this->post('/invites/accept', [
        'token' => $invite->token,
        'name' => 'New User',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertSessionHasErrors('token');
});
