<?php

namespace Tests\Feature\GraphQL\Reminder\Mutation;

use App\Models\User;
use App\Models\Reminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;
use Nuwave\Lighthouse\Testing\MakesGraphQLRequests;


class CreateReminderTest extends TestCase
{
    use RefreshDatabase, MakesGraphQLRequests;

    public function test_guest_cannot_create_a_reminder(): void
    {
        $this
            ->createReminder(
                [
                    'input' => [
                        'title' => "Call dentist",
                        'remindAt' => "2023-01-01 10:00:00"
                    ]
                ],
            )
            ->assertJsonPath('errors.0.message', 'Unauthenticated.');
    }

    public function test_user_can_create_a_reminder(): void
    {
        $user = user::factory()->create();

        $this
            ->actingAs($user)
            ->createReminder(
                [
                    'input' => [
                        'title' => "Call dentist",
                        'remindAt' => "2023-01-01 10:00:00"
                    ]
                ],
            )
            ->assertJson(['data' => ['createReminder' => ['title' => "Call dentist"]]]);

        $this->assertDatabaseHas('reminders', [
            'user_id' => $user->id,
            'title' => "Call dentist",
        ]);
    }

    public function test_creating_a_reminder_is_audited_with_the_user(): void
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
