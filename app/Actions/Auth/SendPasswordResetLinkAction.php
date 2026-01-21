<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Data\Auth\ForgotPasswordData;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class SendPasswordResetLinkAction
{
    /**
     * @throws ValidationException
     */
    public function __invoke(ForgotPasswordData $data): void
    {
        $status = Password::sendResetLink([
            'email' => $data->email,
        ]);

        if ($status !== Password::RESET_LINK_SENT) {
            throw ValidationException::withMessages([
                'email' => __($status),
            ]);
        }
    }
}
