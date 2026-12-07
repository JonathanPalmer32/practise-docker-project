<?php

namespace Tests\Feature\Model;

use App\Models\Reminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ReminderAuditTest extends TestCase
{

    use RefreshDatabase;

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
}
