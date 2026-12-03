<?php

namespace Tests\Feature\GraphQL\Reminder\Query;

use App\Models\Reminder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;
use Nuwave\Lighthouse\Testing\MakesGraphQLRequests;

class ViewReminderTest extends TestCase
{

    use RefreshDatabase, MakesGraphQLRequests;

    public function test_user_only_sees_their_own_reminders(): void
    {
        //TODO This might change when I add ability to lookup each user's reminders
        $user = User::factory()->create();
        Reminder::factory()->for($user)->create();
        Reminder::factory()->create();

        $this->actingAs($user)
            ->reminder()
            ->assertJsonCount(1, 'data.reminders');
    }

    private function reminder(): TestResponse
    {
        return $this->graphQL(
            /** @lang GraphQL */
            '{ reminders { id } }'
        );
    }
}
