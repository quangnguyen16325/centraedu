<?php

namespace App\Services\Center;

use App\Constants\CenterProgramConstants;
use App\Constants\CenterProgramContactConstants;

class ProgramContactService
{
    /**
     * Build contact section data for program detail views.
     *
     * @param int|null $programId
     *
     * @return array
     */
    public function getContactDetailData(?int $programId = null): array
    {
        return [
            'contactPartial' => CenterProgramConstants::VIEW_CONTACT_PARTIAL,
            'contactTitle' => CenterProgramContactConstants::TAB_TITLE,
            'contactTabIcon' => CenterProgramContactConstants::TAB_ICON,
            'contactGroups' => $this->getContactGroups($programId),
            'iconPhone' => CenterProgramContactConstants::ICON_PHONE,
            'iconEmail' => CenterProgramContactConstants::ICON_EMAIL,
            'iconOnline' => CenterProgramContactConstants::ICON_ONLINE,
        ];
    }

    /**
     * Get center contact information.
     *
     * @param int|null $programId
     *
     * @return array
     */
    public function getContactGroups(?int $programId = null): array
    {
        $host = strtolower(request()->getHost());
        $isKotoraHost = 'kotora.edu.vn' === $host
            || str_ends_with($host, '.kotora.edu.vn')
            || (app()->environment('local') && in_array($host, ['127.0.0.1', 'localhost'], true));

        return [
            [
                'key' => 'center_info',
                'title' => CenterProgramContactConstants::CENTER_TITLE,
                'desc' => CenterProgramContactConstants::CENTER_DESC,
                'icon' => CenterProgramContactConstants::CENTER_ICON,
                'badge' => 'Kênh chính thức',
                'badgeColor' => '#dcfce7',
                'badgeTextColor' => '#15803d',
                'items' => [
                    [
                        'type' => 'online',
                        'label' => 'Website trung tâm',
                        'value' => $isKotoraHost ? CenterProgramContactConstants::KOTORA_WEBSITE_LABEL : CenterProgramContactConstants::WEBSITE_LABEL,
                        'link' => $isKotoraHost ? CenterProgramContactConstants::KOTORA_WEBSITE_URL : CenterProgramContactConstants::WEBSITE_URL,
                        'icon' => CenterProgramContactConstants::ICON_ONLINE,
                        'actionLabel' => 'Truy cập',
                    ],
                    [
                        'type' => 'phone',
                        'label' => 'Hotline',
                        'value' => $isKotoraHost ? CenterProgramContactConstants::KOTORA_HOTLINE : CenterProgramContactConstants::HOTLINE,
                        'link' => $isKotoraHost ? CenterProgramContactConstants::KOTORA_HOTLINE_TEL : CenterProgramContactConstants::HOTLINE_TEL,
                        'icon' => CenterProgramContactConstants::ICON_PHONE,
                        'actionLabel' => 'Gọi ngay',
                    ],
                    [
                        'type' => 'email',
                        'label' => 'Email phòng đào tạo',
                        'value' => $isKotoraHost ? CenterProgramContactConstants::KOTORA_EMAIL : CenterProgramContactConstants::EMAIL_MASKED,
                        'link' => $isKotoraHost ? CenterProgramContactConstants::KOTORA_EMAIL_COMPOSE_URL : CenterProgramContactConstants::EMAIL_COMPOSE_URL,
                        'icon' => CenterProgramContactConstants::ICON_EMAIL,
                        'actionLabel' => 'Soạn email',
                    ],
                ],
            ],
        ];
    }
}
