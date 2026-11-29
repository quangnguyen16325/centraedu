<?php

namespace App\Services;

use App\Constants\BbbConstants;
use Illuminate\Support\Facades\Lang;

class BbbPrejoinLocaleService
{
    /**
     * Normalize a request locale without changing application or session state.
     *
     * @param mixed $locale
     *
     * @return string
     */
    public function normalize(mixed $locale): string
    {
        return is_string($locale) && in_array($locale, BbbConstants::PREJOIN_LOCALES, true)
            ? $locale
            : BbbConstants::PREJOIN_DEFAULT_LOCALE;
    }

    /**
     * Resolve a complete catalogue with Vietnamese fallback for missing entries.
     *
     * @param string $locale
     *
     * @return array
     */
    public function messages(string $locale): array
    {
        $fallback = Lang::get('bbb_prejoin', [], BbbConstants::PREJOIN_DEFAULT_LOCALE, false);
        $translated = Lang::get('bbb_prejoin', [], $this->normalize($locale), false);

        return array_replace($fallback, is_array($translated)
            ? array_filter($translated, static fn ($value): bool => is_string($value) && '' !== trim($value))
            : []);
    }

    /**
     * Preserve the selected locale on the participant return URL.
     *
     * @param string $url
     * @param string $locale
     *
     * @return string
     */
    public function withLocale(string $url, string $locale): string
    {
        $parts = explode('#', $url, 2);
        $address = explode('?', $parts[0], 2);
        parse_str($address[1] ?? '', $query);
        $query['lang'] = $this->normalize($locale);

        return $address[0] . '?' . http_build_query($query)
            . (isset($parts[1]) ? '#' . $parts[1] : '');
    }

    /**
     * Localize legacy integration errors without exposing unknown exception details.
     *
     * @param string $message
     * @param string $locale
     *
     * @return string
     */
    public function translate(string $message, string $locale): string
    {
        $key = array_search($message, $this->messages(BbbConstants::PREJOIN_DEFAULT_LOCALE), true);
        $messages = $this->messages($locale);

        return false === $key ? $messages['join_failed'] : $messages[$key];
    }
}
