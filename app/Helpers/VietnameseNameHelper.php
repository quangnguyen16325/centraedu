<?php

namespace App\Helpers;

final class VietnameseNameHelper
{
    /**
     * Split a full name into hodem, ten, and normalized full_name.
     *
     * @param string $fullName
     *
     * @return array
     */
    public static function parseFullName(string $fullName): array
    {
        $clean = preg_replace('/\s+/u', ' ', trim($fullName));

        if ('' === $clean || null === $clean) {
            return [
                'hodem' => '',
                'ten' => '',
                'full_name' => '',
            ];
        }

        $parts = explode(' ', $clean);

        if (1 === count($parts)) {
            return [
                'hodem' => '',
                'ten' => $parts[0],
                'full_name' => $parts[0],
            ];
        }

        $ten = array_pop($parts);
        $hodem = implode(' ', $parts);

        return [
            'hodem' => $hodem,
            'ten' => $ten,
            'full_name' => $clean,
        ];
    }
}
