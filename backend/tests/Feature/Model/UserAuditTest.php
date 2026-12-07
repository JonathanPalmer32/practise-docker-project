<?php

namespace Tests\Feature\Model;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\Log;

class UserAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_changes_are_never_written_to_the_audit_log(): void
    {
        $user = User::factory()->create();

        $user->update(['name' => 'New Name', 'password' => 'a-new-password-123']);

        $audit = $user->audits()->where('event', 'updated')->firstOrFail();

        $this->assertArrayHasKey('name', $audit->new_values);
        $this->assertArrayNotHasKey('password', $audit->new_values);
    }
}
