<?php

namespace App\Services\Center;

use App\Constants\WebsiteMetaConstants;
use App\Repository\Center\WebsiteMetaRepository;

class WebsiteMetaService
{
    public function __construct(
        private readonly WebsiteMetaRepository $repository
    ) {
    }

    /**
     * Get website meta configuration with defaults.
     *
     * @return array
     */
    public function getWebsiteMeta(): array
    {
        $settings = WebsiteMetaConstants::SETTING_DEFAULTS;

        foreach ($this->repository->getSettingRows() as $row) {
            $settings[$row->key] = (string) ($row->value ?? '');
        }

        return [
            'title' => $settings[WebsiteMetaConstants::KEY_TITLE],
            'description' => $settings[WebsiteMetaConstants::KEY_DESCRIPTION],
            'keywords' => $settings[WebsiteMetaConstants::KEY_KEYWORDS],
            'site_name' => $settings[WebsiteMetaConstants::KEY_SITE_NAME],
            'image' => $settings[WebsiteMetaConstants::KEY_IMAGE],
        ];
    }

    /**
     * Get public meta tags payload for frontend layouts.
     *
     * @return array
     */
    public function getPublicMeta(): array
    {
        $meta = $this->getWebsiteMeta();
        $imageUrl = $this->resolvePublicUrl($meta['image']);

        return [
            'title' => $meta['title'] !== ''
                ? $meta['title']
                : WebsiteMetaConstants::DEFAULT_TITLE,
            'description' => $meta['description'] !== ''
                ? $meta['description']
                : WebsiteMetaConstants::DEFAULT_DESCRIPTION,
            'keywords' => $meta['keywords'],
            'siteName' => $meta['site_name'] !== ''
                ? $meta['site_name']
                : WebsiteMetaConstants::DEFAULT_SITE_NAME,
            'imageUrl' => $imageUrl,
            'hasImage' => $imageUrl !== '',
            'ogType' => WebsiteMetaConstants::OG_TYPE_WEBSITE,
            'twitterCard' => $imageUrl !== ''
                ? WebsiteMetaConstants::TWITTER_CARD_LARGE
                : WebsiteMetaConstants::TWITTER_CARD_SUMMARY,
        ];
    }

    /**
     * Resolve a stored path/URL into a browser-ready absolute URL.
     *
     * @param string $value
     *
     * @return string
     */
    private function resolvePublicUrl(string $value): string
    {
        $value = trim($value);

        if ($value === '') {
            return '';
        }

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        return asset(ltrim($value, '/'));
    }
}
