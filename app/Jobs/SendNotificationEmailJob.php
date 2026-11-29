<?php

namespace App\Jobs;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * SendNotificationEmailJob — queue-based email delivery for center notifications.
 *
 * Dispatched in batches of 50 emails to avoid Gmail SMTP rate limits (500/day).
 * Each batch is staggered by 10 seconds.
 */
class SendNotificationEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 30;

    /**
     * Create a queued notification email batch.
     *
     * @param string[] $emails
     * @param string $title
     * @param string $content
     * @param int $notificationId
     * @param string|null $emailSubject
     * @param string|null $emailBody
     *
     * @return void
     */
    public function __construct(
        public array $emails,
        public string $title,
        public string $content,
        public int $notificationId,
        public ?string $emailSubject = null,
        public ?string $emailBody = null
    ) {
    }

    /**
     * Send the notification emails and update the delivery count.
     *
     * @return void
     */
    public function handle(): void
    {
        $sentCount = 0;

        foreach ($this->emails as $email) {
            try {
                if ($this->emailSubject && $this->emailBody) {
                    Mail::html($this->emailBody, function ($message) use ($email): void {
                        $message->to($email)->subject($this->emailSubject);
                    });
                } else {
                    Mail::send('emails.center_notification', [
                        'notifTitle' => $this->title,
                        'notifContent' => $this->content,
                    ], function ($message) use ($email): void {
                        $message->to($email)->subject($this->title);
                    });
                }
                $sentCount++;
            } catch (Exception $e) {
                Log::warning("Notification email failed [{$email}]: " . $e->getMessage());
            }
        }

        if ($sentCount > 0) {
            DB::table('table_center_notification')
                ->where('id', $this->notificationId)
                ->increment('email_sent_count', $sentCount);
        }
    }
}
