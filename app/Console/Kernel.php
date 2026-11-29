<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        Commands\SendDeadlineReminders::class,
        Commands\ZoomGenerateLinks::class,
        Commands\CenterAiAnalyze::class,
        Commands\CenterRefreshLeaderboardCache::class,
        Commands\CenterSyncXp::class,
        Commands\CenterCloseLeaderboard::class,
        Commands\RefreshGoogleDriveToken::class,
        Commands\TranscodeExistingVideos::class,
        Commands\AutoSubmitExpiredAttempts::class,
        Commands\BbbAutoEndMeetings::class,
        Commands\CleanupCurriculumArchiveImports::class,
        Commands\BackupDatabase::class,
        Commands\SendCenterStudentReminders::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param Schedule $schedule
     *
     * @return void
     */
    protected function schedule(Schedule $schedule): void
    {
        // Due events run sequentially, so exam-critical tasks are registered first.
        $schedule->command('db:health-check')->everyMinute()->withoutOverlapping(5)->runInBackground();
        $schedule->command('app:auto-submit-expired-attempts')->everyMinute()->withoutOverlapping(10);
        $schedule->command('queue:work exam_mail --queue=exam-mail --stop-when-empty --max-time=50 --tries=3')
            ->everyMinute()
            ->withoutOverlapping(10)
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/queue-exam-mail.log'));
        $leaveMailConnection = config('queue.center_leave_mail_connection');

        if ('database' === config('queue.connections.' . $leaveMailConnection . '.driver')) {
            $schedule->command('queue:work ' . $leaveMailConnection . ' --queue=center-leave-mail --stop-when-empty --max-time=50 --tries=3')
                ->everyMinute()
                ->withoutOverlapping(10)
                ->runInBackground()
                ->appendOutputTo(storage_path('logs/queue-center-leave-mail.log'));
        }
        $schedule->command('queue:work curriculum_import --queue=curriculum-import --stop-when-empty --max-jobs=1 --timeout=1800 --memory=256')
            ->everyMinute()
            ->withoutOverlapping(40)
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/queue-curriculum-import.log'));
        $defaultQueueConnection = (string)config('queue.default', 'sync');

        if ('database' === config('queue.connections.' . $defaultQueueConnection . '.driver')) {
            $schedule->command('queue:work ' . $defaultQueueConnection . ' --queue=default --stop-when-empty --max-time=50 --tries=3')
                ->everyMinute()
                ->withoutOverlapping(10)
                ->runInBackground()
                ->appendOutputTo(storage_path('logs/queue-default.log'));
        }
        $schedule->command('center:cleanup-curriculum-imports')->hourly()->withoutOverlapping(10);
        $schedule->command('reminders:send-deadline')->dailyAt('07:00')->withoutOverlapping(30)->runInBackground();
        $schedule->command('center:send-student-reminders --type=class --type=exam')->everyFiveMinutes()->withoutOverlapping(10)->runInBackground();
        $schedule->command('center:send-student-reminders --type=expiring')->dailyAt('08:00')->withoutOverlapping(30)->runInBackground();
        $schedule->command('zoom:generate-links')->everyFiveMinutes()->withoutOverlapping(10);
        $schedule->command('center:ai-analyze')->dailyAt('06:00')->withoutOverlapping(60)->runInBackground();
        $schedule->command('center:xp-sync --recent-hours=24')
            ->everyFifteenMinutes()
            ->withoutOverlapping(30);
        $schedule->command('center:leaderboard-refresh')
            ->hourly()
            ->withoutOverlapping(60);
        $schedule->command('center:leaderboard-close week')->weeklyOn(1, '00:20')->withoutOverlapping();
        $schedule->command('center:leaderboard-close month')->monthlyOn(1, '00:40')->withoutOverlapping();
        $schedule->command('bbb:auto-end-meetings')->everyFiveMinutes()->withoutOverlapping(10);
        $schedule->command('bbb:ops-check')->everyMinute()->withoutOverlapping(5);
        $schedule->command('db:backup')
            ->dailyAt('01:00')
            ->withoutOverlapping(120)
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/db-backup.log'));
    }

    /**
     * Register the Closure based commands for the application.
     *
     * @return void
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
