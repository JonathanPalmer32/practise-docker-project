<?php

namespace Tests\Feature\Console;

use App\Jobs\SendReminderEmail;
use App\Models\Reminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class DispatchDueRemindersTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_queues_an_email_for_each_due_unsent_reminder(): void
    {
        Queue::fake();

        $due = Reminder::factory()->due()->create();
        Reminder::factory()->create(); // not due yet
        Reminder::factory()->due()->sent()->create(); // already emailed

        $this
            ->artisan('reminders:dispatch-due')
            ->expectsOutput('Dispatched 1 reminder email(s).')
            ->assertExitCode(0);

        Queue::assertPushed(SendReminderEmail::class, 1);
        Queue::assertPushed(
            SendReminderEmail::class,
            fn (SendReminderEmail $job) => $job->reminder->is($due)
        );
    }

    public function test_the_command_is_scheduled(): void
    {
        $this
            ->artisan('schedule:list')
            ->expectsOutputToContain('reminders:dispatch-due')
            ->assertExitCode(0);
    }
}
