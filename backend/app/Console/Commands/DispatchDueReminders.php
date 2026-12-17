<?php

namespace App\Console\Commands;

use App\Jobs\SendReminderEmail;
use App\Models\Reminder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;

#[Signature('reminders:dispatch-due')]
#[Description('Queue an email for every reminder that is due and not yet sent')]
class DispatchDueReminders extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = 0;

        Reminder::query()->due()->chunkById(100, function (Collection $reminders) use (&$count): void {
            foreach ($reminders as $reminder) {
                SendReminderEmail::dispatch($reminder);
                $count++;
            }
        });

        $this->info("Dispatched {$count} reminder email(s).");

        return self::SUCCESS;
    }
}
