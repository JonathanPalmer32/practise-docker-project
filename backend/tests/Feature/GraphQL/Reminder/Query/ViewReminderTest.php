<?php

namespace Tests\Feature\GraphQL\Reminder\Query;

use App\Models\Reminder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;
use Nuwave\Lighthouse\Testing\MakesGraphQLRequests;
use Illuminate\Support\Facades\Log;

class ViewReminderTest extends TestCase
{

    use RefreshDatabase, MakesGraphQLRequests;

    public function test_user_only_sees_their_own_reminders(): void
    {
        //TODO This might change when I add ability to lookup each user's reminders
        $user = User::factory()->create();
        Reminder::factory()->for($user)->create();
        Reminder::factory()->create();

        // Log::debug(
        //     $this->actingAs($user)
        //         ->reminder()
        // );

        $this->actingAs($user)
            ->reminder()
            ->assertJsonCount(1, 'data.reminders');
    }

    public function test_user_can_read_the_audit_history_of_their_reminder(): void
    {
        $user = User::factory()->create();
        $reminder = Reminder::factory()->for($user)->create(['title' => 'Pay rent']);
        $reminder->update(['title' => 'Pay rent today']);

        $this
            ->actingAs($user)
            ->reminder()
            ->assertJsonCount(2, 'data.reminders.0.audits')
            ->assertJsonPath('data.reminders.0.audits.1.event', 'updated')
            ->assertJsonPath('data.reminders.0.audits.1.changes.0.new', 'Pay rent today');
    }

    private function reminder(): TestResponse
    {
        return $this->graphQL(
            /** @lang GraphQL */
            '{ reminders {
                id
                audits {
                    event
                    changes {
                        field
                        old
                        new
                    }
                }
             } }'
        );
    }
}
