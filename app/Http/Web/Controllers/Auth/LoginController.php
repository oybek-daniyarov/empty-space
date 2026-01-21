<?php

declare(strict_types=1);

namespace App\Http\Web\Controllers\Auth;

use App\Actions\Auth\LoginAction;
use App\Actions\Auth\LogoutAction;
use App\Data\Auth\LoginData;
use App\Http\Web\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use OybekDaniyarov\LaravelTrpc\Attributes\TypedRoute;

class LoginController
{
    public function create(): Response
    {
        return Inertia::render('auth/login', [
            'status' => session('status'),
        ]);
    }

    #[TypedRoute(request: LoginData::class)]
    public function store(LoginRequest $request, LoginAction $action): RedirectResponse
    {
        $action(LoginData::from($request->validated()));

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(LogoutAction $action): RedirectResponse
    {
        $action();

        return redirect()->route('login');
    }
}
