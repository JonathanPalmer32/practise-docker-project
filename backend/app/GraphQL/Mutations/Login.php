<?php

namespace App\GraphQL\Mutations;

use App\Models\User;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class Login
{
    /** @param array{email: string, password: string} $args */
    public function __invoke(mixed $root, array $args): User
    {
        $key = Str::transliterate(Str::lower($args['email'] . '|' . request()->ip()));

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => [trans('auth.throttle', ['seconds' => $seconds, 'minutes' => ceil($seconds / 60)])],
            ]);
        }

        /** @var StatefulGuard $guard */
        $guard = Auth::guard('web');

        if (! $guard->attempt(['email' => $args['email'], 'password' => $args['password']])) {
            RateLimiter::hit($key);

            throw ValidationException::withMessages(['email' => [trans('auth.failed')]]);
        }

        RateLimiter::clear($key);

        /** @var User $user */
        $user = $guard->user();

        return $user;
    }
}
