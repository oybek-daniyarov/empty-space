<?php

declare(strict_types=1);

use App\Enums\InviteStatus;
use App\Models\User;
use App\Models\UserInvite;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('has an inviter relationship', function () {
    $admin = User::factory()->create();
    $invite = UserInvite::factory()->create(['invited_by' => $admin->id]);

    expect($invite->inviter)->toBeInstanceOf(User::class);
    expect($invite->inviter->id)->toBe($admin->id);
});

it('can check if expired', function () {
    $expiredInvite = UserInvite::factory()->expired()->create();
    $validInvite = UserInvite::factory()->pending()->create();

    expect($expiredInvite->isExpired())->toBeTrue();
    expect($validInvite->isExpired())->toBeFalse();
});

it('can check if pending', function () {
    $pendingInvite = UserInvite::factory()->pending()->create();
    $acceptedInvite = UserInvite::factory()->accepted()->create();

    expect($pendingInvite->isPending())->toBeTrue();
    expect($acceptedInvite->isPending())->toBeFalse();
});

it('can check if accepted', function () {
    $pendingInvite = UserInvite::factory()->pending()->create();
    $acceptedInvite = UserInvite::factory()->accepted()->create();

    expect($pendingInvite->isAccepted())->toBeFalse();
    expect($acceptedInvite->isAccepted())->toBeTrue();
});

it('can check if valid', function () {
    $validInvite = UserInvite::factory()->pending()->create();
    $expiredInvite = UserInvite::factory()->expired()->create();
    $acceptedInvite = UserInvite::factory()->accepted()->create();

    expect($validInvite->isValid())->toBeTrue();
    expect($expiredInvite->isValid())->toBeFalse();
    expect($acceptedInvite->isValid())->toBeFalse();
});

it('can mark as accepted', function () {
    $invite = UserInvite::factory()->pending()->create();

    $invite->markAsAccepted();

    expect($invite->fresh()->status)->toBe(InviteStatus::Accepted);
    expect($invite->fresh()->accepted_at)->not->toBeNull();
});

it('can mark as expired', function () {
    $invite = UserInvite::factory()->pending()->create();

    $invite->markAsExpired();

    expect($invite->fresh()->status)->toBe(InviteStatus::Expired);
});

it('can query pending invites', function () {
    UserInvite::factory()->pending()->count(3)->create();
    UserInvite::factory()->accepted()->count(2)->create();

    $pendingInvites = UserInvite::query()->pending()->get();

    expect($pendingInvites)->toHaveCount(3);
});

it('can query valid invites', function () {
    UserInvite::factory()->pending()->count(2)->create();
    UserInvite::factory()->expired()->count(2)->create();
    UserInvite::factory()->accepted()->count(1)->create();

    $validInvites = UserInvite::query()->valid()->get();

    expect($validInvites)->toHaveCount(2);
});

it('can query invites by email', function () {
    UserInvite::factory()->create(['email' => 'specific@example.com']);
    UserInvite::factory()->count(3)->create();

    $invites = UserInvite::query()->forEmail('specific@example.com')->get();

    expect($invites)->toHaveCount(1);
    expect($invites->first()->email)->toBe('specific@example.com');
});
