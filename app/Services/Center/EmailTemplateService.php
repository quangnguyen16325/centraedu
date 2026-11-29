<?php

namespace App\Services\Center;

use App\Repository\Center\EmailTemplateRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class EmailTemplateService
{
    /**
     * @param EmailTemplateRepository $repository
     */
    public function __construct(
        private readonly EmailTemplateRepository $repository
    ) {
    }

    /**
     * @param UploadedFile $image
     *
     * @return string
     */
    public function uploadImage(UploadedFile $image): string
    {
        $path = $image->storePublicly('email-templates', 'r2');

        return Storage::disk('r2')->url($path);
    }

    /**
     * @param string $email
     * @param string $subject
     * @param string $body
     *
     * @return void
     */
    public function send(string $email, string $subject, string $body): void
    {
        $body = $this->normalizeEmbeddedLinks($body);

        Mail::html($body, function ($message) use ($email, $subject) {
            $message->to($email)->subject($subject);
        });
    }

    /**
     * @param string $code
     * @param string $language
     * @param array $variables
     *
     * @return array|null
     */
    public function render(string $code, string $language, array $variables = []): ?array
    {
        $template = $this->repository->findActiveByCodeAndLanguage($code, $language);

        if (!$template) {
            return null;
        }

        return [
            'subject' => $this->replaceVariables((string)$template->subject, $variables),
            'body' => $this->normalizeEmbeddedLinks(
                $this->replaceVariables((string)$template->body, $variables)
            ),
        ];
    }

    /**
     * Convert embedded media markup to email-compatible links.
     *
     * @param string $body
     *
     * @return string
     */
    public function normalizeEmbeddedLinks(string $body): string
    {
        return (string)preg_replace_callback(
            '/<oembed\s+url=(["\'])(.*?)\1\s*><\/oembed>/i',
            static function (array $matches): string {
                $url = html_entity_decode($matches[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');

                if (!filter_var($url, FILTER_VALIDATE_URL)) {
                    return $matches[0];
                }

                $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');

                return '<a href="' . $safeUrl . '" target="_blank" rel="noopener noreferrer" '
                    . 'style="display:inline-block;padding:10px 14px;border-radius:8px;'
                    . 'background:#f1f5f9;color:#2563eb;font-weight:600;text-decoration:none;">'
                    . 'Xem nội dung liên kết: ' . $safeUrl . '</a>';
            },
            $body
        );
    }

    /**
     * @param string $content
     * @param array $variables
     *
     * @return string
     */
    private function replaceVariables(string $content, array $variables): string
    {
        $replacements = [];

        foreach ($variables as $key => $value) {
            $replacements['{{' . $key . '}}'] = (string)$value;
        }

        return strtr($content, $replacements);
    }
}
