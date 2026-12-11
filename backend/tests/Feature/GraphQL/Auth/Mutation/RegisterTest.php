<?php

namespace Tests\Feature\GraphQL\Auth\Mutation;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;
use Nuwave\Lighthouse\Testing\MakesGraphQLRequests;
use App\Models\User;

class RegisterTest extends TestCase
{
    use RefreshDatabase;
    use MakesGraphQLRequests;

    public function test_a_visitor_can_register_and_is_logged_in(): void
    {
        $this
            ->asSpa()
            ->register([
                'input' => [
                    'name' => 'Ada',
                    'email' => 'ada@example.com',
                    'password' => 'correct-horse-battery'
                ]
            ])
            ->assertJson(['data' => ['register' => ['email' => 'ada@example.com']]]);

        $this->assertDatabaseHas('users', ['email' => 'ada@example.com']);
        $this->assertAuthenticated();
    }

    public function test_registering_with_a_taken_email_fails_validation(): void
    {
        User::factory()->create(['email' => 'ada@example.com']);

        $this
            ->asSpa()
            ->register([
                'input' => [
                    'name' => 'Ada',
                    'email' => 'ada@example.com',
                    'password' => 'correct-horse-battery'
                ]
            ])
            ->assertGraphQLValidationKeys(['input.email']);
    }

    private function register(array $args): TestResponse
    {
        return $this->graphQL(
            /** @lang GraphQL */
            '
            mutation register($input: RegisterInput!) {
                register(input: $input)
                {
                    email
                }
            }
        ',
            $args
        );
    }
}
