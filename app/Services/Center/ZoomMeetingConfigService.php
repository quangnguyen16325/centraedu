<?php

namespace App\Services\Center;

use App\Constants\ZoomMeetingConstants;

class ZoomMeetingConfigService
{
    /**
     * Check whether a class allows direct Zoom access by shared link.
     *
     * @param mixed $source
     *
     * @return bool
     */
    public function isPublicAccessEnabled(mixed $source): bool
    {
        if (is_object($source)) {
            $source = $source->cau_hinh_truc_tuyen ?? null;
        }

        if (is_string($source)) {
            $source = json_decode($source, true);
        }

        return is_array($source)
            && true === filter_var(
                $source[ZoomMeetingConstants::CONFIG_PUBLIC_ACCESS] ?? false,
                FILTER_VALIDATE_BOOLEAN
            );
    }
}
