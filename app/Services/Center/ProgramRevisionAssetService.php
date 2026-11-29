<?php

namespace App\Services\Center;

class ProgramRevisionAssetService
{
    private const FILE_FIELDS = [
        'cert_bg_image', 'file_path', 'file_dinh_kem', 'group_file',
        'hls_master_path', 'media_file', 'r2_key', 'scorm_package_url',
        'template_file_path', 'thumbnail',
    ];

    private const URL_FIELDS = ['image', 'image_url', 'src', 'url', 'path', 'video_intro_url'];

    /**
     * List source links retained by a saved structural revision.
     *
     * @param array $snapshot
     *
     * @return array
     */
    public function inspect(array $snapshot): array
    {
        $links = ['external_urls' => [], 'unresolved_paths' => []];
        $this->inspectValue($snapshot, '', $links);

        return [
            'external_urls' => array_values($links['external_urls']),
            'unresolved_paths' => array_values($links['unresolved_paths']),
        ];
    }

    /**
     * Find file and URL references inside nested or encoded content.
     *
     * @param mixed $value
     * @param string $field
     * @param array $links
     *
     * @return void
     */
    private function inspectValue(mixed $value, string $field, array &$links): void
    {
        if (is_array($value)) {
            foreach ($value as $key => $child) {
                $this->inspectValue($child, is_int($key) ? $field : (string)$key, $links);
            }

            return;
        }

        if (!is_string($value) || '' === trim($value)) {
            return;
        }

        if ('giao_trinh_files' === $field) {
            foreach (explode(',', $value) as $path) {
                $this->recordLink(trim($path), $links);
            }

            return;
        }

        if (in_array($field, self::FILE_FIELDS, true) || in_array($field, self::URL_FIELDS, true)) {
            $this->recordLink(trim($value), $links);

            return;
        }

        if (str_ends_with($field, '_json') || in_array($field, ['payload', 'media_files', 'group_media_files'], true)) {
            $decoded = json_decode($value, true);

            if (is_array($decoded)) {
                $this->inspectValue($decoded, '', $links);
            }
        }
    }

    /**
     * Record an external URL or a retained managed-file reference.
     *
     * @param string $path
     * @param array $links
     *
     * @return void
     */
    private function recordLink(string $path, array &$links): void
    {
        if ('' === $path) {
            return;
        }

        if (preg_match('~^https?://~i', $path)) {
            $host = strtolower((string)parse_url($path, PHP_URL_HOST));

            if ('kotora.edu.vn' !== $host
                && !str_ends_with($host, '.r2.dev')
                && !str_ends_with($host, '.r2.cloudflarestorage.com')
                && !str_ends_with($host, '.kotora.edu.vn')) {
                $links['external_urls'][$path] = $path;

                return;
            }
        }

        $links['unresolved_paths'][$path] = $path;
    }
}
