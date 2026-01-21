<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Data\Auth\RegisterData;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterAction
{
    public function __invoke(RegisterData $data): User
    {
        $isFirstUser = User::query()->doesntExist();

        $user = User::create([
            'name' => $data->name,
            'email' => $data->email,
            'password' => Hash::make($data->password),
            'is_admin' => $isFirstUser,
        ]);

        Auth::login($user);

        return $user;
    }
}
