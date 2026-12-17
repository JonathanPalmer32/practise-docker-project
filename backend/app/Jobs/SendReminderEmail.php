<?php

namespace App\Jobs;

use App\Mail\ReminderDueMail;
use App\Models\Reminder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendReminderEmail implements ShouldQueue, ShouldBeUnique
{
    use Queueable;

    public int $tries = 3;

    /** Release the uniquness lock even if a worker dies mid-job */
    public int $uniqueFor = 600;

    /** If the reminder was deleted qhile queued, drop the job quietly */
    public bool $deleteWhenMissingModels = true;

    /**
     * Create a new job instance.
     */
    public function __construct(public Reminder $reminder)
    {
        //
    }

    public function uniqueId(): string
    {
        return (string) $this->reminder->getKey();
    }

    /** @return list<int> */
    public function backoff(): array
    {
        return [10, 60];
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $reminder = $this->reminder->fresh();

        // Idempotent: skip if it was already sent (or deleted) since this job was queued.
        if ($reminder === null || $reminder->sent_at !== null) {
            return;
        }

        Mail::to($reminder->user)->send(new ReminderDueMail($reminder));

        // A model update, note a query-builder update, so it's audited.
        $reminder->update(['sent_at' => now()]);
    }
}
