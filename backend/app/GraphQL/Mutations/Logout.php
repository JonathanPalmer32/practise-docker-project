<?php

namespace App\GraphQL\Mutations;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\Auth;

final class Logout
{
    public function __invoke(): ?Authenticatable
    {
        /** @var StatefulGuard $guard */
        $guard = Auth::guard('web');
        $user = $guard->user();

        $guard->logout();

        if (request()->hasSession()) {
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }

        return $user;
    }
}
