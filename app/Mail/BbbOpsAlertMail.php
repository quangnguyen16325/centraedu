<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BbbOpsAlertMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly array $alerts,
        public readonly array $recoveries
    ) {
    }

    /**
     * Build the BBB operations alert email.
     *
     * @return self
     */
    public function build(): self
    {
        return $this->from(config('mail.from.address'), 'Kotora Ops')
            ->subject($this->alertSubject())
            ->view('emails.bbb_ops_alert');
    }

    /**
     * Build the subject from the first alert or recovery.
     *
     * @return string
     */
    private function alertSubject(): string
    {
        if ([] !== $this->alerts) {
            $extra = count($this->alerts) > 1 ? ' (+' . (count($this->alerts) - 1) . ')' : '';

            return '[BBB] Sự cố: ' . $this->alerts[0]['label'] . $extra;
        }

        $extra = count($this->recoveries) > 1 ? ' (+' . (count($this->recoveries) - 1) . ')' : '';

        return '[BBB] Đã hồi phục: ' . $this->recoveries[0]['label'] . $extra;
    }
}
