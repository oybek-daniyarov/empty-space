<?php

declare(strict_types=1);

namespace App\Http\Web\Controllers\Auth;

use App\Actions\Auth\RegisterAction;
use App\Data\Auth\RegisterData;
use App\Data\UserData;
use App\Http\Web\Requests\Auth\RegisterRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use OybekDaniyarov\LaravelTrpc\Attributes\TypedRoute;

class RegisterController
{
    public function create(): Response
    {
        return Inertia::render('auth/register');
    }

    #[TypedRoute(request: RegisterData::class, response: UserData::class)]
    public function store(RegisterRequest $request, RegisterAction $action): RedirectResponse
    {
        $action(RegisterData::from($request->validated()));

        return redirect()->route('dashboard');
    }
}
