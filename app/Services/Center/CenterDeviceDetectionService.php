<?php

namespace App\Services\Center;

use App\Constants\CenterDeviceConstants;

class CenterDeviceDetectionService
{
    /**
     * Detect device type, OS and browser from a user agent.
     *
     * @param string|null $userAgent
     *
     * @return array
     */
    public function detect(?string $userAgent): array
    {
        $userAgent = trim((string)$userAgent);

        if ('' === $userAgent) {
            return [];
        }

        $osName = $this->detectOsName($userAgent);

        return [
            CenterDeviceConstants::DEVICE_TYPE => $this->detectDeviceType($userAgent),
            CenterDeviceConstants::OS_NAME => $osName,
            CenterDeviceConstants::BROWSER_NAME => $this->detectBrowserName($userAgent, $osName),
            CenterDeviceConstants::USER_AGENT => mb_substr($userAgent, 0, CenterDeviceConstants::USER_AGENT_MAX_LENGTH),
        ];
    }

    /**
     * Get the display label for a stored device type.
     *
     * @param string|null $deviceType
     *
     * @return string
     */
    public function deviceLabel(?string $deviceType): string
    {
        return CenterDeviceConstants::DEVICE_LABELS[(string)$deviceType] ?? CenterDeviceConstants::UNKNOWN_LABEL;
    }

    /**
     * Build one short device summary for tables and exports.
     *
     * @param object $row
     *
     * @return string
     */
    public function summary(object $row): string
    {
        if ('' === trim((string)($row->device_type ?? ''))) {
            return '';
        }

        return implode(' · ', array_filter([
            $this->deviceLabel($row->device_type),
            (string)($row->os_name ?? ''),
            (string)($row->browser_name ?? ''),
        ], static fn (string $part): bool => '' !== $part));
    }

    /**
     * Detect whether the user agent belongs to a phone, tablet or computer.
     *
     * @param string $userAgent
     *
     * @return string
     */
    private function detectDeviceType(string $userAgent): string
    {
        // Android tablets omit the "Mobile" token that Android phones always send.
        if (
            preg_match('/iPad|Kindle|Silk|PlayBook|Tablet(?! PC)/i', $userAgent)
            || (preg_match('/Android/i', $userAgent) && !preg_match('/Mobile/i', $userAgent))
        ) {
            return CenterDeviceConstants::DEVICE_TABLET;
        }

        if (preg_match('/Mobi|iPhone|iPod|Android|Windows Phone|Opera Mini/i', $userAgent)) {
            return CenterDeviceConstants::DEVICE_MOBILE;
        }

        return CenterDeviceConstants::DEVICE_DESKTOP;
    }

    /**
     * Detect the operating system name.
     *
     * @param string $userAgent
     *
     * @return string
     */
    private function detectOsName(string $userAgent): string
    {
        foreach (CenterDeviceConstants::OS_PATTERNS as $name => $pattern) {
            if (preg_match($pattern, $userAgent)) {
                return $name;
            }
        }

        return CenterDeviceConstants::OS_OTHER;
    }

    /**
     * Detect the browser, including in-app browsers from social apps.
     *
     * @param string $userAgent
     * @param string $osName
     *
     * @return string
     */
    private function detectBrowserName(string $userAgent, string $osName): string
    {
        foreach (CenterDeviceConstants::IN_APP_BROWSER_PATTERNS as $name => $pattern) {
            if (preg_match($pattern, $userAgent)) {
                return $name;
            }
        }

        // Unidentified Android WebViews also include Chrome and Safari tokens.
        if (preg_match('/; wv\)/', $userAgent)) {
            return CenterDeviceConstants::BROWSER_OTHER_IN_APP;
        }

        foreach (CenterDeviceConstants::BROWSER_PATTERNS as $name => $pattern) {
            if (preg_match($pattern, $userAgent)) {
                return $name;
            }
        }

        if ('iOS' === $osName && !preg_match('/Safari\//', $userAgent)) {
            return CenterDeviceConstants::BROWSER_OTHER_IN_APP;
        }

        return CenterDeviceConstants::BROWSER_OTHER;
    }
}
