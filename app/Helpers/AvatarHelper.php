<?php

namespace App\Helpers;

class AvatarHelper
{
    private static array $defaults = [
        0 => '/images/avatar_male.svg',
        1 => '/images/avatar_female.svg',
        'neutral' => '/images/avatar_neutral.svg',
    ];

    /**
     * Get the teacher avatar URL.
     *
     * @param object $gv
     * @param int|null $gioitinh
     *
     * @return string
     */
    public static function getGvAvatar($gv, ?int $gioitinh = null): string
    {
        if (!empty($gv->avatar_url)) {
            $url = $gv->avatar_url;

            if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
                return $url;
            }

            return url($url);
        }

        return self::getDefault($gioitinh);
    }

    /**
     * Get the student avatar URL.
     *
     * @param object $sv
     *
     * @return string
     */
    public static function getSvAvatar($sv): string
    {
        if (!empty($sv->avatar_url)) {
            $url = $sv->avatar_url;

            if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
                return $url;
            }

            return url($url);
        }

        if (!empty($sv->anhthe)) {
            $url = $sv->anhthe;

            if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
                return $url;
            }

            return url($url);
        }

        if (!empty($sv->avatar)) {
            $url = $sv->avatar;

            if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
                return $url;
            }

            return url($url);
        }

        return self::getDefault($sv->gioitinh ?? null);
    }

    /**
     * Get the default avatar URL by gender.
     *
     * @param int|null $gioitinh
     *
     * @return string
     */
    public static function getDefault(?int $gioitinh = null): string
    {
        if ($gioitinh === 0) {
            return asset(self::$defaults[0]);
        }

        if ($gioitinh === 1) {
            return asset(self::$defaults[1]);
        }

        return asset(self::$defaults['neutral']);
    }
}
