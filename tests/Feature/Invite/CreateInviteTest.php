<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\UserInvite;
use App\Notifications\UserInviteNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

it('displays the invites index page for admins', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    $response = $this->get('/invites');

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->component('invites/index'));
});

it('does not allow non-admin users to access invites', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->get('/invites');

    $response->assertForbidden();
});

it('allows admin to create an invite', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    $response = $this->post('/invites', [
        'email' => 'newuser@example.com',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('user_invites', [
        'email' => 'newuser@example.com',
        'invited_by' => $admin->id,
        'status' => 'pending',
    ]);

    $invite = UserInvite::where('email', 'newuser@example.com')->first();
    Notification::assertSentTo($invite, UserInviteNotification::class);
});

it('validates email is required', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    $response = $this->post('/invites', [
        'email' => '',
    ]);

    $response->assertSessionHasErrors('email');
});

it('does not allow invite for existing user', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->create(['email' => 'existing@example.com']);

    $this->actingAs($admin);

    $response = $this->post('/invites', [
        'email' => 'existing@example.com',
    ]);

    $response->assertSessionHasErrors('email');
});

it('does not allow duplicate pending invites', function () {
    $admin = User::factory()->admin()->create();
    UserInvite::factory()->pending()->create([
        'email' => 'invited@example.com',
        'invited_by' => $admin->id,
    ]);

    $this->actingAs($admin);

    $response = $this->post('/invites', [
        'email' => 'invited@example.com',
    ]);

    $response->assertSessionHasErrors('email');
});

it('allows admin to resend an invite', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create();
    $invite = UserInvite::factory()->pending()->create([
        'invited_by' => $admin->id,
    ]);

    $this->actingAs($admin);

    $response = $this->post("/invites/{$invite->id}/resend");

    $response->assertRedirect();
    $response->assertSessionHas('success');

    Notification::assertSentTo($invite->fresh(), UserInviteNotification::class);
});

it('allows admin to delete a pending invite', function () {
    $admin = User::factory()->admin()->create();
    $invite = UserInvite::factory()->pending()->create([
        'invited_by' => $admin->id,
    ]);

    $this->actingAs($admin);

    $response = $this->delete("/invites/{$invite->id}");

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertDatabaseMissing('user_invites', ['id' => $invite->id]);
});

it('does not allow deleting accepted invites', function () {
    $admin = User::factory()->admin()->create();
    $invite = UserInvite::factory()->accepted()->create([
        'invited_by' => $admin->id,
    ]);

    $this->actingAs($admin);

    $response = $this->delete("/invites/{$invite->id}");

    $response->assertSessionHasErrors('invite');
});
