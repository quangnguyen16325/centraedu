<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SystemAlertMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly string $alertSubject,
        public readonly string $heading,
        public readonly array $lines,
        public readonly bool $isIncident
    ) {
    }

    /**
     * Build the system alert email.
     *
     * @return self
     */
    public function build(): self
    {
        return $this->from(config('mail.from.address'), 'Kotora Ops')
            ->subject($this->alertSubject)
            ->view('emails.system_alert');
    }
}
