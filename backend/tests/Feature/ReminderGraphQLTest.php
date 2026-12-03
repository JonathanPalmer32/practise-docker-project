<?php

namespace Tests\Feature;

use App\Models\Reminder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Nuwave\Lighthouse\Testing\MakesGraphQLRequests;


class ReminderGraphQLTest extends TestCase
{
    use RefreshDatabase, MakesGraphQLRequests;

    public function test_guest_cannot_create_a_reminder(): void
    {
        $this->createReminder(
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

        $this->actingAs($user)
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

    public function test_user_only_sees_their_own_reminders(): void
    {
        //TODO This might change when I add ability to lookup each user's reminders
        $user = User::factory()->create();
        Reminder::factory()->for($user)->create();
        Reminder::factory()->create();

        $this->actingAs($user)
            ->graphQL(
                /** @lang GraphQL */
                '
            { reminders { id } }
        '
            )->assertJsonCount(1, 'data.reminders');
    }

    private function createReminder(array $args)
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
