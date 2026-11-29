<?php

namespace App\Console\Commands;

use App\Handler\Api\NotificationHandler;
use Illuminate\Console\Command;

class SendStreakReminders extends Command
{
    protected $signature = 'push:streak-reminders';

    protected $description = 'Send FCM push reminders to students who have not checked in today';

    public function handle(NotificationHandler $handler): int
    {
        $this->info('Sending streak reminders...');

        $sent = $handler->sendStreakReminders();

        $this->info("Done! Sent {$sent} reminders.");

        return self::SUCCESS;
    }
}
