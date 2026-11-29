<?php

namespace App\Helpers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailHelper
{
    /**
     * Send an email using PHPMailer.
     *
     * @param string|array $to Recipients (string or array of strings)
     * @param string $subject Email subject
     * @param string $body Email body (HTML)
     * @param string|array $cc CC recipients (optional)
     * @param string|array $bcc BCC recipients (optional)
     * @param array $attachments Array of file paths to attach (optional)
     * @return bool True if sent successfully, false otherwise
     * @throws Exception
     */
    public static function send($to, $subject, $body, $cc = [], $bcc = [], $attachments = [])
    {
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->SMTPDebug = 0;                      // Enable verbose debug output
            $mail->isSMTP();                                            // Send using SMTP
            $mail->Host = env('MAIL_HOST');                    // Set the SMTP server to send through
            $mail->SMTPAuth = true;                                   // Enable SMTP authentication
            $mail->Username = env('MAIL_USERNAME');                     // SMTP username
            $mail->Password = env('MAIL_PASSWORD');                               // SMTP password
            $mail->SMTPSecure = env('MAIL_ENCRYPTION', 'tls');         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
            $mail->Port = env('MAIL_PORT', 587);                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

            // Recipients
            $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME', env('APP_NAME', 'VKU Training Management')));

            if (is_array($to)) {
                foreach ($to as $recipient) {
                    $mail->addAddress($recipient);
                }
            } else {
                $mail->addAddress($to);
            }

            if (!empty($cc)) {
                if (is_array($cc)) {
                    foreach ($cc as $recipient) {
                        $mail->addCC($recipient);
                    }
                } else {
                    $mail->addCC($cc);
                }
            }

            if (!empty($bcc)) {
                if (is_array($bcc)) {
                    foreach ($bcc as $recipient) {
                        $mail->addBCC($recipient);
                    }
                } else {
                    $mail->addBCC($bcc);
                }
            }

            // Attachments
            if (!empty($attachments)) {
                foreach ($attachments as $attachment) {
                    if (file_exists($attachment)) {
                        $mail->addAttachment($attachment);
                    }
                }
            }

            // Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->CharSet = 'UTF-8';

            $mail->send();

            return true;
        } catch (Exception $e) {
            // Log the error
            \Illuminate\Support\Facades\Log::error("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");

            // Re-throw to be caught by the caller for error notification
            throw $e;
        }
    }

    /**
     * Send an error notification email.
     *
     * @param \Exception $e The exception that occurred
     * @param string $context Additional context about where the error occurred
     */
    public static function sendErrorNotification(\Exception $e, $context = '')
    {
        try {
            $subject = '[SYSTEM ERROR] Error in ' . $context;
            $body = '<h3>An error occurred in the system:</h3>';
            $body .= '<p><strong>Context:</strong> ' . $context . '</p>';
            $body .= '<p><strong>Message:</strong> ' . $e->getMessage() . '</p>';
            $body .= '<p><strong>File:</strong> ' . $e->getFile() . '</p>';
            $body .= '<p><strong>Line:</strong> ' . $e->getLine() . '</p>';
            $body .= '<h4>Stack Trace:</h4>';
            $body .= '<pre>' . $e->getTraceAsString() . '</pre>';

            // Send to a dedicated error logging email or the admin
            // For now, sending to the configured mail username (self)
            self::send(env('MAIL_USERNAME'), $subject, $body);
        } catch (\Exception $emailException) {
            // If sending the error email fails, just log it to avoid infinite loops
            \Illuminate\Support\Facades\Log::error('Failed to send error notification email: ' . $emailException->getMessage());
        }
    }
}
