<?php

declare(strict_types=1);

namespace App\Actions\Invite;

use App\Data\Invite\AcceptInviteData;
use App\Models\User;
use App\Models\UserInvite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AcceptInviteAction
{
    /**
     * @throws ValidationException
     */
    public function __invoke(AcceptInviteData $data): User
    {
        $invite = UserInvite::where('token', $data->token)->first();

        if (! $invite) {
            throw ValidationException::withMessages([
                'token' => 'Invalid invite token.',
            ]);
        }

        if (! $invite->isValid()) {
            throw ValidationException::withMessages([
                'token' => 'This invite has expired or already been used.',
            ]);
        }

        $user = User::create([
            'name' => $data->name,
            'email' => $invite->email,
            'password' => Hash::make($data->password),
            'email_verified_at' => now(),
            'invited_by_id' => $invite->invited_by_id,
        ]);

        $invite->markAsAccepted();

        Auth::login($user);

        return $user;
    }
}
