<?php

namespace Tests\Feature\GraphQL\Auth\Mutation;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;
use Nuwave\Lighthouse\Testing\MakesGraphQLRequests;
use App\Models\User;

class LoginTest extends TestCase
{
    use RefreshDatabase;
    use MakesGraphQLRequests;

    public const THROTTLE_LIMIT = 5;

    public function test_a_user_can_log_in(): void
    {
        $user = User::factory()->create(['password' => 'correct-horse-battery']);

        $respons = $this
            ->asSpa()
            ->login([
                'input' => [
                    'email' => $user->email,
                    'password' => 'correct-horse-battery'
                ]
            ])
            ->assertJsonPath('data.login.id', (string) $user->id);

        $this->assertAuthenticatedAs($user);
    }

    public function test_a_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => 'correct-horse-battery']);

        $this
            ->asSpa()
            ->login([
                'input' => [
                    'email' => $user->email,
                    'password' => 'not-the-password'
                ]
            ])
            ->assertGraphQLValidationKeys(['email']);
    }

    public function test_login_is_throttled_after_repeat_failures(): void
    {
        $user = User::factory()->create(['password' => 'correct-horse-battery']);

        for ($i = 0; $i < self::THROTTLE_LIMIT; $i++) {
            $this
                ->asSpa()
                ->login([
                    'input' => [
                        'email' => $user->email,
                        'password' => 'not-the-password'
                    ]
                ])
                ->assertGraphQLValidationKeys(['email']);
        }

        // The correct password is now refused too, because the limiter has locked this email and IP
        $this
            ->asSpa()
            ->login([
                'input' => [
                    'email' => $user->email,
                    'password' => 'password'
                ]
            ])
            ->assertGraphQLValidationKeys(['email']);

        $this->assertGuest();
    }

    private function login(array $args): TestResponse
    {
        return $this->graphQL(
            /** @lang GraphQL */
            '
            mutation Login($input: LoginInput!){
                login(input: $input)
                {
                    id
                    email
                }
            }
        ',
            $args
        );
    }
}
