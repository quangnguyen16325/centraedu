<?php

namespace App\Services\Center;

class CenterExamSiteService
{
    /**
     * Resolve the exam site code of the current request host.
     *
     * @return string|null
     */
    public function resolveRequestSiteCode(): ?string
    {
        $hosts = config('center_brand.hosts', []);

        $host = strtolower(request()->getHost());

        return $hosts[$host]['site_code'] ?? config('center_brand.default_site', 'centra_edu');
    }

    /**
     * Check whether the current site lists JFT mock exams.
     *
     * @return bool
     */
    public function canShowJftExams(): bool
    {
        $siteCode = $this->resolveRequestSiteCode();

        return null !== $siteCode && true === ($this->resolveBrand($siteCode)['jft_enabled'] ?? false);
    }

    /**
     * Resolve brand details for a stored exam site code.
     *
     * @param string|null $siteCode
     *
     * @return array
     */
    public function resolveBrand(?string $siteCode): array
    {
        $sites = config('center_brand.sites', []);

        return $sites[(string)$siteCode] ?? $sites[config('center_brand.default_site')];
    }
}
