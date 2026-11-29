<?php

namespace App\Services\Center;

use App\Constants\HomepageConfigConstants;
use App\Repository\Center\HomepageConfigRepository;
use Illuminate\Support\Collection;

class HomepageConfigService
{
    public function __construct(
        private readonly HomepageConfigRepository $repository
    ) {
    }

    /**
     * Map homepage settings for forms and public views.
     *
     * @return array
     */
    public function getHomepageConfig(): array
    {
        $settings = HomepageConfigConstants::SETTING_DEFAULTS;

        foreach ($this->repository->getSettingRows() as $row) {
            $settings[$row->key] = (string) $row->value;
        }

        return [
            'banner_title' => $settings[HomepageConfigConstants::KEY_BANNER_TITLE],
            'banner_description' => $settings[HomepageConfigConstants::KEY_BANNER_DESCRIPTION],
            'banner_badge_text' => $settings[HomepageConfigConstants::KEY_BANNER_BADGE_TEXT],
            'banner_search_placeholder' => $settings[HomepageConfigConstants::KEY_BANNER_SEARCH_PLACEHOLDER],
            'banner_primary_cta' => $settings[HomepageConfigConstants::KEY_BANNER_PRIMARY_CTA],
            'banner_secondary_cta' => $settings[HomepageConfigConstants::KEY_BANNER_SECONDARY_CTA],
            'courses_title' => $settings[HomepageConfigConstants::KEY_COURSES_TITLE],
            'courses_subtitle' => $settings[HomepageConfigConstants::KEY_COURSES_SUBTITLE],
            'courses_view_all_label' => $settings[HomepageConfigConstants::KEY_COURSES_VIEW_ALL_LABEL],
            'courses_limit' => (int) $settings[HomepageConfigConstants::KEY_COURSES_LIMIT],
            'courses_ids' => $this->decodeIntegerIds($settings[HomepageConfigConstants::KEY_COURSES_IDS]),
            'free_courses_title' => $settings[HomepageConfigConstants::KEY_FREE_COURSES_TITLE],
            'free_courses_subtitle' => $settings[HomepageConfigConstants::KEY_FREE_COURSES_SUBTITLE],
            'free_courses_limit' => (int) $settings[HomepageConfigConstants::KEY_FREE_COURSES_LIMIT],
            'free_courses_ids' => $this->decodeIntegerIds($settings[HomepageConfigConstants::KEY_FREE_COURSES_IDS]),
            'free_register_title' => $settings[HomepageConfigConstants::KEY_FREE_REGISTER_TITLE],
            'free_register_description' => $settings[HomepageConfigConstants::KEY_FREE_REGISTER_DESCRIPTION],
            'free_register_button_label' => $settings[HomepageConfigConstants::KEY_FREE_REGISTER_BUTTON_LABEL],
            'free_register_enabled' => $settings[HomepageConfigConstants::KEY_FREE_REGISTER_ENABLED],
            'partners_title' => $settings[HomepageConfigConstants::KEY_PARTNERS_TITLE],
            'partners_subtitle' => $settings[HomepageConfigConstants::KEY_PARTNERS_SUBTITLE],
            'partners_enabled' => $settings[HomepageConfigConstants::KEY_PARTNERS_ENABLED],
            'partners' => $this->decodePartners($settings[HomepageConfigConstants::KEY_PARTNERS_ITEMS]),
        ];
    }

    /**
     * Get public homepage content configuration.
     *
     * @return array
     */
    public function getPublicConfig(): array
    {
        $config = $this->getHomepageConfig();

        return [
            'banner' => [
                'title' => $config['banner_title'],
                'description' => $config['banner_description'],
                'badge_text' => $config['banner_badge_text'],
                'search_placeholder' => $config['banner_search_placeholder'],
                'primary_cta' => $config['banner_primary_cta'],
                'secondary_cta' => $config['banner_secondary_cta'],
            ],
            'courses' => [
                'title' => $config['courses_title'],
                'subtitle' => $config['courses_subtitle'],
                'view_all_label' => $config['courses_view_all_label'],
                'limit' => $config['courses_limit'],
                'ids' => $config['courses_ids'],
            ],
            'free_courses' => [
                'title' => $config['free_courses_title'],
                'subtitle' => $config['free_courses_subtitle'],
                'limit' => $config['free_courses_limit'],
                'ids' => $config['free_courses_ids'],
            ],
            'free_register' => [
                'title' => $config['free_register_title'],
                'description' => $config['free_register_description'],
                'button_label' => $config['free_register_button_label'],
                'enabled' => $config['free_register_enabled'] === HomepageConfigConstants::ENABLED_YES,
            ],
            'partners' => [
                'title' => $config['partners_title'],
                'subtitle' => $config['partners_subtitle'],
                'enabled' => $config['partners_enabled'] === HomepageConfigConstants::ENABLED_YES,
                'items' => $config['partners'],
            ],
        ];
    }

    /**
     * Get configured course cards for the public homepage.
     *
     * @param array $courseIds
     *
     * @return Collection
     */
    public function getConfiguredCourses(array $courseIds): Collection
    {
        $normalizedIds = $this->normalizeCourseIds(
            $this->repository->filterActiveCourseIds($courseIds)
        );

        if ($normalizedIds === []) {
            return collect();
        }

        return $this->repository->getCoursesByIds($normalizedIds)->values();
    }

    /**
     * Get configured free course cards for the public homepage.
     *
     * @param array $courseIds
     *
     * @return Collection
     */
    public function getConfiguredFreeCourses(array $courseIds): Collection
    {
        $normalizedIds = $this->normalizeCourseIds(
            $this->repository->filterFreeCourseIds($courseIds)
        );

        if ($normalizedIds === []) {
            return collect();
        }

        return $this->repository->getCoursesByIds($normalizedIds)->values();
    }

    /**
     * Normalize selected course ids (keep selection order, hard-cap for safety).
     *
     * @param array $courseIds
     *
     * @return array
     */
    private function normalizeCourseIds(array $courseIds): array
    {
        $normalizedIds = array_values(array_unique(array_filter(
            array_map('intval', $courseIds),
            fn (int $id): bool => $id > 0
        )));

        return array_slice($normalizedIds, 0, HomepageConfigConstants::COURSES_LIMIT_MAX);
    }

    /**
     * Decode JSON integer id list.
     *
     * @param string $value
     *
     * @return array
     */
    private function decodeIntegerIds(string $value): array
    {
        $decoded = json_decode($value, true);

        if (!is_array($decoded)) {
            return [];
        }

        return array_values(array_filter(
            array_map('intval', $decoded),
            fn (int $id): bool => $id > 0
        ));
    }

    /**
     * Decode partner items JSON.
     *
     * @param string $value
     *
     * @return array
     */
    private function decodePartners(string $value): array
    {
        $decoded = json_decode($value, true);

        if (!is_array($decoded)) {
            return [];
        }

        return collect($decoded)
            ->filter(fn ($item) => is_array($item))
            ->map(function (array $item): array {
                return [
                    'name' => trim((string) ($item['name'] ?? '')),
                    'logo' => trim((string) ($item['logo'] ?? '')),
                    'url' => trim((string) ($item['url'] ?? '')),
                    'description' => trim((string) ($item['description'] ?? '')),
                ];
            })
            ->filter(fn (array $item): bool => $item['name'] !== '')
            ->values()
            ->all();
    }
}
