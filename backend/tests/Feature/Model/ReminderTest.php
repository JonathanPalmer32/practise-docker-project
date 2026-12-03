<?php

namespace Tests\Feature\Model\ReminderTest;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Reminder;

class ReminderTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_due_scope_returns_only_unset_reminders_that_are_due(): void
    {
        $due = Reminder::factory()->due()->create();
        Reminder::factory()->create();
        Reminder::factory()->due()->sent()->create();

        $this->assertSame([$due->id], Reminder::due()->pluck('id')->all());
    }
}
