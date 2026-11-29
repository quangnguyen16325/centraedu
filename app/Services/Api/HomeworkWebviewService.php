<?php

namespace App\Services\Api;

use App\Constants\HocVienAssessmentConstants;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class HomeworkWebviewService
{
    /**
     * Store only a hash of a short-lived, origin-bound launch ticket.
     *
     * @param array $context
     * @param string $purpose
     *
     * @return array
     */
    public function issue(array $context, string $purpose = ''): array
    {
        $ticket = Str::random(64);
        $expiresAt = now()->addSeconds(HocVienAssessmentConstants::HOMEWORK_WEBVIEW_TICKET_SECONDS);
        $context['expires_at'] = $expiresAt->timestamp;
        abort_unless(Cache::put($this->key($ticket, $purpose), $context, $expiresAt), 503, 'Chưa thể mở nội dung. Vui lòng thử lại.');

        return ['ticket' => $ticket, 'expires_at' => $expiresAt->toIso8601String()];
    }

    /**
     * Consume a valid ticket once under a cache lock.
     *
     * @param string $ticket
     * @param string $origin
     * @param string $purpose
     *
     * @return array|null
     */
    public function consume(string $ticket, string $origin, string $purpose = ''): ?array
    {
        $key = $this->key($ticket, $purpose);

        if (!Cache::has($key)) {
            return null;
        }

        $result = Cache::lock($key . ':lock', 5)->get(function () use ($key, $origin): ?array {
            $context = Cache::get($key);

            if (!is_array($context) || ($context['origin'] ?? '') !== $origin || ($context['expires_at'] ?? 0) <= now()->timestamp) {
                return null;
            }

            abort_unless(Cache::forget($key), 503, 'Chưa thể mở nội dung. Vui lòng thử lại.');

            return $context;
        });

        return is_array($result) ? $result : null;
    }

    /**
     * Derive a cache key without persisting the bearer credential.
     *
     * @param string $ticket
     * @param string $purpose
     *
     * @return string
     */
    private function key(string $ticket, string $purpose): string
    {
        return HocVienAssessmentConstants::HOMEWORK_WEBVIEW_TICKET_PREFIX . ('' !== $purpose ? $purpose . ':' : '') . hash('sha256', $ticket);
    }
}
