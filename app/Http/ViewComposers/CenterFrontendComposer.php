<?php

namespace App\Http\ViewComposers;

use App\Handler\Center\CenterCartHandler;
use App\Services\Center\WebsiteMetaService;
use Illuminate\View\View;

class CenterFrontendComposer
{
    public function __construct(
        private readonly CenterCartHandler $cartHandler,
        private readonly WebsiteMetaService $websiteMetaService
    ) {
    }

    /**
     * Share center frontend layout data.
     *
     * @param View $view
     *
     * @return void
     */
    public function compose(View $view): void
    {
        $leadId = session('center_lead_id');
        $normalizedLeadId = $leadId ? (int)$leadId : null;
        $cartCount = $this->cartHandler->getCartCount($normalizedLeadId);
        $centerLead = $this->cartHandler->getLayoutLead($normalizedLeadId);
        $brand = $this->resolveBrand();

        $view->with('leadId', $normalizedLeadId);
        $view->with('cartCount', $cartCount);
        $view->with('centerLead', $centerLead);
        $view->with('websiteMeta', $this->websiteMetaService->getPublicMeta());
        $view->with($brand);
    }

    /**
     * Resolve the frontend brand and palette for the exact request host.
     *
     * @return array
     */
    private function resolveBrand(): array
    {
        $host = strtolower(request()->getHost());
        $hostBrands = config('center_brand.hosts', []);
        $hostBrand = $hostBrands[$host] ?? [];
        $centerName = (string)($hostBrand['name'] ?? setting('center.name', 'Centra Edu'));
        $centerTagline = (string)($hostBrand['tagline'] ?? setting('center.tagline', 'Nền tảng đào tạo thông minh & Tiếng Nhật ứng dụng'));
        [$centerLogo, $centerLogoFallback] = $this->resolveImageUrls(
            (string)($hostBrand['logo'] ?? setting('center.logo_url', '/images/centra/logo-centra-edu.webp'))
        );
        [$centerFaviconUrl, $centerFaviconFallbackUrl] = $this->resolveImageUrls(
            (string)($hostBrand['favicon'] ?? setting('center.favicon_url', '/images/centra/favicon-centra-edu.png')),
            true
        );
        $centerFooterText = isset($hostBrand['footer_name'])
            ? '© ' . date('Y') . ' ' . $hostBrand['footer_name'] . '. All rights reserved.'
            : setting('center.footer_text', '© ' . date('Y') . ' ' . $centerName . '. All rights reserved.');

        $colors = $this->resolveThemeColors($hostBrand);

        return [
            'centerName' => $centerName,
            'centerTagline' => $centerTagline,
            'centerLogo' => $centerLogo,
            'centerLogoFallback' => $centerLogoFallback,
            'centerFaviconUrl' => $centerFaviconUrl,
            'centerFaviconFallbackUrl' => $centerFaviconFallbackUrl,
            'centerFooterText' => $centerFooterText,
            'centerFooterVariant' => $hostBrand['footer_variant'] ?? 'default',
            'centerThemeColors' => $colors,
            'centerThemeRgb' => [
                'primary' => $this->hexToRgb($colors['primary']),
                'accent' => $this->hexToRgb($colors['accent']),
                'secondary' => $this->hexToRgb($colors['secondary']),
            ],
        ];
    }

    /**
     * Apply host-specific colors while preserving configured center defaults.
     *
     * @param array $hostBrand
     *
     * @return array
     */
    private function resolveThemeColors(array $hostBrand): array
    {
        return array_replace([
            'primary' => setting('center.primary_color', '#1E3A8A'),
            'primary_dark' => setting('center.primary_dark', '#172554'),
            'primary_light' => setting('center.primary_light', '#3B82F6'),
            'secondary' => setting('center.secondary_color', '#0F766E'),
            'accent' => setting('center.accent_color', '#06B6D4'),
            'bg' => setting('center.bg_color', '#F8FAFC'),
            'text' => setting('center.text_color', '#0F172A'),
            'nav_bg' => setting('center.nav_bg', '#ffffff'),
            'footer_bg' => setting('center.footer_bg', '#0F172A'),
        ], $hostBrand['colors'] ?? []);
    }

    /**
     * Convert a theme hex color to CSS RGB channels.
     *
     * @param string $hex
     *
     * @return string
     */
    private function hexToRgb(string $hex): string
    {
        $hex = ltrim($hex, '#');

        if (3 === strlen($hex)) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        if (6 !== strlen($hex) || !ctype_xdigit($hex)) {
            return '13, 27, 61';
        }

        return implode(', ', array_map('hexdec', str_split($hex, 2)));
    }

    private function resolveImageUrls(string $value, bool $versioned = false): array
    {
        $value = trim($value);

        if ('' === $value) {
            return ['', ''];
        }

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return [$value, ''];
        }

        $normalizedPath = ltrim($value, '/');

        if (!str_contains($normalizedPath, '/')) {
            $normalizedPath = 'images/' . $normalizedPath;
        }

        $version = $versioned ? '?v=2' : '';

        return [
            asset($normalizedPath) . $version,
            asset('public/' . $normalizedPath) . $version,
        ];
    }
}
