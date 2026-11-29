<?php

namespace App\Services\Center;

use App\Constants\CenterReferralConstants;
use Illuminate\Validation\ValidationException;

class CenterReferralLinkService
{
    /**
     * Parse pasted links locally without opening external destinations.
     *
     * @param string $input
     *
     * @return array
     */
    public function parseLinks(string $input): array
    {
        $lines = preg_split('/\s+/u', trim($input), -1, PREG_SPLIT_NO_EMPTY);

        if (false === $lines || [] === $lines) {
            throw ValidationException::withMessages(['links' => 'Vui lòng nhập ít nhất một link hợp lệ.']);
        }

        if (count($lines) > CenterReferralConstants::LINK_IMPORT_LIMIT) {
            throw ValidationException::withMessages(['links' => 'Mỗi lần nhập tối đa ' . CenterReferralConstants::LINK_IMPORT_LIMIT . ' link.']);
        }

        $rows = [];
        $seen = [];

        foreach ($lines as $index => $line) {
            $row = $this->parseLink($line);
            $row['line'] = $index + 1;
            $row['input'] = $line;

            if (isset($row['url_hash'])) {
                if (isset($seen[$row['url_hash']])) {
                    $row['error'] = 'Trùng link trong danh sách vừa dán.';
                }
                $seen[$row['url_hash']] = true;
            }
            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * Validate and normalize a single tracking URL.
     *
     * @param string $input
     *
     * @return array
     */
    private function parseLink(string $input): array
    {
        $url = preg_match('~^[a-z][a-z0-9+.-]*://~i', $input) ? $input : 'https://' . $input;
        $parts = parse_url($url);

        if (mb_strlen($url) > CenterReferralConstants::UTM_LANDING_URL_MAX_LENGTH || !filter_var($url, FILTER_VALIDATE_URL) || !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) || isset($parts['user']) || isset($parts['pass'])) {
            return ['error' => 'Link không hợp lệ. Chỉ hỗ trợ HTTP/HTTPS, không chứa thông tin đăng nhập.'];
        }
        parse_str($parts['query'] ?? '', $query);
        $utm = [];

        foreach ([CenterReferralConstants::UTM_SOURCE => CenterReferralConstants::UTM_SOURCE_MAX_LENGTH, CenterReferralConstants::UTM_MEDIUM => CenterReferralConstants::UTM_MEDIUM_MAX_LENGTH, CenterReferralConstants::UTM_CAMPAIGN => CenterReferralConstants::UTM_CAMPAIGN_MAX_LENGTH] as $key => $limit) {
            $value = $query[$key] ?? null;

            if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || '' === trim($value) || mb_strlen($value) > $limit || preg_match('/[\x00-\x1F\x7F]/', $value)) {
                return ['error' => 'Thiếu hoặc không hợp lệ: ' . $key];
            }
            $utm[$key] = trim($value);
        }

        $base = strtolower($parts['scheme']) . '://' . strtolower($parts['host']) . (isset($parts['port']) ? ':' . $parts['port'] : '') . ($parts['path'] ?? '/');
        $landingQuery = array_filter($query, static fn (string $key): bool => !str_starts_with($key, 'utm_'), ARRAY_FILTER_USE_KEY);
        ksort($query);
        $canonical = $base . '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

        return array_merge($utm, [
            'url_hash' => hash('sha256', $canonical),
            'landing_url' => $base . ($landingQuery ? '?' . http_build_query($landingQuery, '', '&', PHP_QUERY_RFC3986) : ''),
            'tracking_url' => $canonical . $fragment,
            'error' => null,
        ]);
    }
}
