<?php

declare(strict_types=1);

namespace App\Actions\Invite;

use App\Models\UserInvite;
use Illuminate\Validation\ValidationException;

class DeleteInviteAction
{
    /**
     * @throws ValidationException
     */
    public function __invoke(UserInvite $invite): void
    {
        if ($invite->isAccepted()) {
            throw ValidationException::withMessages([
                'invite' => 'Cannot delete an accepted invite.',
            ]);
        }

        $invite->delete();
    }
}
