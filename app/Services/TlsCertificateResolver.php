<?php

namespace App\Services;

class TlsCertificateResolver
{
    private const CA_BUNDLE_CANDIDATES = [
        'D:/xampp/php/extras/ssl/cacert.pem',
        'C:/xampp/php/extras/ssl/cacert.pem',
        'E:/xampp/php/extras/ssl/cacert.pem',
    ];

    /**
     * Resolve a safe TLS verification option for Guzzle/Laravel HTTP clients (never disables verification in production).
     *
     * @return string|bool
     */
    public static function verifyOption(): string|bool
    {
        $configured = trim((string)config('app.ssl_ca_bundle', ''));

        if ('' !== $configured && is_file($configured)) {
            return $configured;
        }

        foreach ([(string)ini_get('curl.cainfo'), (string)ini_get('openssl.cafile')] as $iniPath) {
            $trimmed = trim($iniPath);

            if ('' !== $trimmed && is_file($trimmed)) {
                return $trimmed;
            }
        }

        $candidates = array_merge(self::CA_BUNDLE_CANDIDATES, [
            base_path('cacert.pem'),
        ]);

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return true;
    }
}
