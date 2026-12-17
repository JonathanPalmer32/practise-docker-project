<?php

namespace Tests\Feature\Jobs;

use App\Jobs\SendReminderEmail;
use App\Models\Reminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReminderDueMail;

class SendReminderEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_emails_the_owner_and_marks_the_reminder_as_sent(): void
    {
        Mail::fake();
        $reminder = Reminder::factory()->due()->create();

        (new SendReminderEmail($reminder))->handle();

        Mail::assertSent(
            ReminderDueMail::class,
            fn (ReminderDueMail $mail) => $mail->hasTo($reminder->user->email)
        );

        $this->assertNotNull($reminder->fresh()->sent_at);
    }

    public function test_marking_it_sent_is_audited_as_a_system_action(): void
    {
        Mail::fake();
        $reminder = Reminder::factory()->due()->create();

        (new SendReminderEmail($reminder))->handle();

        $audit = $reminder->audits()->where('event', 'updated')->firstOrFail();

        $this->assertArrayHasKey('sent_at', $audit->getModified());
        $this->assertNull($audit->user_id);
    }

    public function test_it_does_not_email_a_reminder_that_was_already_sent(): void
    {
        Mail::fake();
        $reminder = Reminder::factory()->due()->sent()->create();

        (new SendReminderEmail($reminder))->handle();

        Mail::assertNothingSent();
    }

    public function test_each_reminder_has_its_own_uniqueness_key(): void
    {
        $reminder = Reminder::factory()->create();

        $this->assertSame((string) $reminder->id, (new SendReminderEmail($reminder))->uniqueId());
    }
}
