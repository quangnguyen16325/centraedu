<?php

namespace App\Console\Commands;

use App\Services\Center\CenterStudentEventNotificationService;
use Illuminate\Console\Command;

class SendCenterStudentReminders extends Command
{
    private const TYPE_CLASS = 'class';
    private const TYPE_EXPIRING = 'expiring';
    private const TYPE_EXAM = 'exam';

    protected $signature = 'center:send-student-reminders {--type=* : class, expiring or exam (default: all)}';

    protected $description = 'Send automatic class, class expiry and exam reminders to center students';

    /**
     * Send the selected automatic student reminders.
     *
     * @param CenterStudentEventNotificationService $service
     *
     * @return int
     */
    public function handle(CenterStudentEventNotificationService $service): int
    {
        $types = $this->option('type') ?: [self::TYPE_CLASS, self::TYPE_EXPIRING, self::TYPE_EXAM];

        if (in_array(self::TYPE_CLASS, $types, true)) {
            $this->info('Class reminders: ' . $service->sendClassReminders());
        }

        if (in_array(self::TYPE_EXPIRING, $types, true)) {
            $this->info('Class expiring reminders: ' . $service->sendClassExpiringReminders());
        }

        if (in_array(self::TYPE_EXAM, $types, true)) {
            $this->info('Exam reminders: ' . $service->sendExamReminders());
        }

        return self::SUCCESS;
    }
}
