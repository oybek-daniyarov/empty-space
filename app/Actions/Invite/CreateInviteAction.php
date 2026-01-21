<?php

declare(strict_types=1);

namespace App\Actions\Invite;

use App\Data\Invite\CreateInviteData;
use App\Models\User;
use App\Models\UserInvite;
use App\Notifications\UserInviteNotification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateInviteAction
{
    /**
     * @throws ValidationException
     */
    public function __invoke(CreateInviteData $data, User $inviter): UserInvite
    {
        if (User::where('email', $data->email)->exists()) {
            throw ValidationException::withMessages([
                'email' => 'A user with this email already exists.',
            ]);
        }

        $existingInvite = UserInvite::query()
            ->forEmail($data->email)
            ->valid()
            ->first();

        if ($existingInvite) {
            throw ValidationException::withMessages([
                'email' => 'An active invite already exists for this email.',
            ]);
        }

        $invite = UserInvite::create([
            'email' => $data->email,
            'token' => Str::random(64),
            'invited_by' => $inviter->id,
            'expires_at' => now()->addDays(7),
        ]);

        $invite->notify(new UserInviteNotification($invite));

        return $invite;
    }
}
