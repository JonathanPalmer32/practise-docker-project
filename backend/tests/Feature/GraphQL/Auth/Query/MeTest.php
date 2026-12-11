<?php

namespace Tests\Feature\GraphQL\Auth\Query;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;
use Nuwave\Lighthouse\Testing\MakesGraphQLRequests;
use App\Models\User;

class MeTest extends TestCase
{
    use RefreshDatabase;
    use MakesGraphQLRequests;

    public function test_a_guest_gets_null(): void
    {
        $this
            ->me()
            ->assertJsonPath('data.me', null)
            ->assertJsonMissingPath('errors');
    }

    public function test_at_user_gets_themselves(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->me()
            ->assertJsonPath('data.me.email', $user->email);
    }

    private function me(): TestResponse
    {
        return $this->graphQL(
            /** @lang GraphQL */
            '
            {
                me {
                    id
                    email
                }
            }
        '
        );
    }
}
