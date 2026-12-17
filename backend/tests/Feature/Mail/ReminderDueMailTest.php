<?php

namespace Tests\Feature\Mail;

use App\Mail\ReminderDueMail;
use App\Models\Reminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReminderDueMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_has_the_reminder_title_in_the_subject_and_body(): void
    {
        $reminder = Reminder::factory()->create(['title' => 'Pay rent', 'body' => 'Before Friday']);

        $mailable = new ReminderDueMail($reminder);

        $mailable->assertHasSubject('Reminder: Pay rent');
        $mailable->assertSeeInHtml('Pay rent');
        $mailable->assertSeeInHtml('Before Friday');
    }
}
