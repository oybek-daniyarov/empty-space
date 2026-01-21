<?php

declare(strict_types=1);

namespace App\Http\Web\Controllers\Auth;

use App\Actions\Auth\ResetPasswordAction;
use App\Data\Auth\ResetPasswordData;
use App\Http\Web\Requests\Auth\ResetPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use OybekDaniyarov\LaravelTrpc\Attributes\TypedRoute;

class ResetPasswordController
{
    public function create(Request $request, string $token): Response
    {
        return Inertia::render('auth/reset-password', [
            'email' => $request->query('email', ''),
            'token' => $token,
        ]);
    }

    #[TypedRoute(request: ResetPasswordData::class)]
    public function store(ResetPasswordRequest $request, ResetPasswordAction $action): RedirectResponse
    {
        $action(ResetPasswordData::from($request->validated()));

        return redirect()->route('login')->with('status', __('passwords.reset'));
    }
}
