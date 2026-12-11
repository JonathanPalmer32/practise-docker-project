<?php

namespace App\GraphQL\Mutations;

use App\Models\User;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\Auth;

final class Register
{
    /** @param array{name: string, email: string, password: string} $args  */
    public function __invoke(mixed $root, array $args): User
    {
        $user = User::create($args); // the password is hashed by the model's cast

        /** @var StatefulGuard $guard */
        $guard = Auth::guard('web');
        $guard->login($user);

        return $user;
    }
}
