<?php

namespace Tests\Feature\Model;

use App\Models\Reminder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;
use Nuwave\Lighthouse\Testing\MakesGraphQLRequests;

class ReminderAuditTest extends TestCase
{

    use RefreshDatabase, MakesGraphQLRequests;

    public function test_marking_a_reminder_as_sent_is_audited_with_a_user(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->createReminder([
                'input' => [
                    'title' => 'Call dentist',
                    'remindAt' => '2023-01-01 10:00:00',
                ],
            ])
            ->assertJsonMissingPath('errors');

        $audit = Reminder::firstOrFail()->audits()->firstOrFail();

        $this->assertSame('created', $audit->event);
        $this->assertSame($user->id, $audit->user_id);
        $this->assertSame('Call dentist', $audit->new_values['title']);
    }

    public function test_marking_a_reminder_as_sent_is_audited_without_a_user(): void
    {
        $reminder = Reminder::factory()->due()->create();

        $reminder->update(['sent_at' => now()]); // what the schedular will do

        $audit = $reminder->audits()->where('event', 'updated')->firstOrFail();
        $modifed = $audit->getModified();

        $this->assertArrayHasKey('sent_at', $modifed);
        $this->assertNull($modifed['sent_at']['old']);
        $this->assertNull($audit->user_id);
    }

    private function createReminder(array $args): TestResponse
    {
        return $this->graphQL(
            /** @lang GraphQL */
            '
            mutation CreateReminder($input: CreateReminderInput!){
                createReminder(input: $input)
                {
                    id
                    title
                    remindAt
                }
            }
        ',
            $args
        );
    }
}
