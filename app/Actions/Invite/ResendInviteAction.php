<?php

declare(strict_types=1);

namespace App\Actions\Invite;

use App\Models\UserInvite;
use App\Notifications\UserInviteNotification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResendInviteAction
{
    /**
     * @throws ValidationException
     */
    public function __invoke(UserInvite $invite): UserInvite
    {
        if ($invite->isAccepted()) {
            throw ValidationException::withMessages([
                'invite' => 'This invite has already been accepted.',
            ]);
        }

        $invite->update([
            'token' => Str::random(64),
            'expires_at' => now()->addDays(7),
        ]);

        if ($invite->isExpired()) {
            $invite->update(['status' => 'pending']);
        }

        $invite->notify(new UserInviteNotification($invite));

        return $invite;
    }
}
