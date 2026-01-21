<?php

declare(strict_types=1);

namespace App\Http\Web\Controllers\Auth;

use App\Actions\Auth\SendPasswordResetLinkAction;
use App\Data\Auth\ForgotPasswordData;
use App\Http\Web\Requests\Auth\ForgotPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use OybekDaniyarov\LaravelTrpc\Attributes\TypedRoute;

class ForgotPasswordController
{
    public function create(): Response
    {
        return Inertia::render('auth/forgot-password', [
            'status' => session('status'),
        ]);
    }

    #[TypedRoute(request: ForgotPasswordData::class)]
    public function store(ForgotPasswordRequest $request, SendPasswordResetLinkAction $action): RedirectResponse
    {
        $action(ForgotPasswordData::from($request->validated()));

        return back()->with('status', __('passwords.sent'));
    }
}
