<?php

namespace Tests\Feature\GraphQL\Auth\Mutation;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;
use Nuwave\Lighthouse\Testing\MakesGraphQLRequests;
use App\Models\User;

class LogoutTest extends TestCase
{
    use RefreshDatabase;
    use MakesGraphQLRequests;

    public function test_a_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->asSpa()
            ->logout()
            ->assertJsonPath('data.logout.id', (string) $user->id);

        $this->assertGuest();
    }

    public function test_a_guest_cannot_log_out(): void
    {
        $this
            ->asSpa()
            ->logout()
            ->assertJsonPath('errors.0.message', 'Unauthenticated.');
    }

    private function logout(): TestResponse
    {
        return $this->graphQL(
            /** @lang GraphQL */
            '
            mutation {
                logout {
                    id
                }
            }
        '
        );
    }
}
