<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Auth;

class LogoutAction
{
    public function __invoke(): void
    {
        Auth::logout();

        session()->invalidate();
        session()->regenerateToken();
    }
}
