<?php

namespace App\Helpers;

class CenterHomeworkFileTypeHelper
{
    /**
     * @param string|array|null $value
     * @param string|array|null $fallback
     *
     * @return array<int, string>
     */
    public static function toArray(string|array|null $value, string|array|null $fallback = null): array
    {
        $source = self::hasValue($value) ? $value : $fallback;

        if (!self::hasValue($source)) {
            return [];
        }

        $items = is_array($source) ? $source : explode(',', (string) $source);

        return collect($items)
            ->map(fn ($item) => strtolower(trim((string) $item)))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param string|array|null $value
     * @param string|array|null $fallback
     *
     * @return string|null
     */
    public static function toCsv(string|array|null $value, string|array|null $fallback = null): ?string
    {
        $items = self::toArray($value, $fallback);

        return empty($items) ? null : implode(',', $items);
    }

    /**
     * @param string|array|null $value
     * @param string|array|null $fallback
     *
     * @return string
     */
    public static function toAccept(string|array|null $value, string|array|null $fallback = null): string
    {
        $items = self::toArray($value, $fallback);

        return implode(',', array_map(fn ($item) => '.' . ltrim($item, '.'), $items));
    }

    /**
     * @param string|array|null $value
     *
     * @return bool
     */
    private static function hasValue(string|array|null $value): bool
    {
        if (is_array($value)) {
            return !empty($value);
        }

        return trim((string) $value) !== '';
    }
}
