<?php

namespace App\Console\Commands;

use App\Services\CloudStorageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RefreshGoogleDriveToken extends Command
{
    protected $signature = 'drive:refresh-token';

    protected $description = 'Proactively refresh Google Drive OAuth2 access token before it expires';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $tokenPath = storage_path('app/google-drive-token.json');

        if (!file_exists($tokenPath)) {
            $this->error('Token file not found. Run /google-drive-authorize first.');

            return self::FAILURE;
        }

        $token = json_decode(file_get_contents($tokenPath), true);

        if (!$token || empty($token['refresh_token'])) {
            $this->error('Token file invalid or missing refresh_token.');

            return self::FAILURE;
        }

        $client = CloudStorageService::createOAuthClient();
        $client->setAccessToken($token);

        if (!$client->isAccessTokenExpired()) {
            $remaining = ($token['created'] ?? 0) + ($token['expires_in'] ?? 3600) - time();
            $this->info("Access token still valid. Expires in {$remaining}s.");

            if ($remaining > 300) {
                return self::SUCCESS;
            }

            $this->info('Less than 5 minutes remaining, refreshing proactively...');
        }

        try {
            $newToken = $client->fetchAccessTokenWithRefreshToken($token['refresh_token']);

            if (isset($newToken['error'])) {
                $desc = $newToken['error_description'] ?? $newToken['error'];
                $this->error("Refresh failed: {$desc}");
                Log::error("[drive:refresh-token] Refresh failed: {$desc}");

                return self::FAILURE;
            }

            $newToken['refresh_token'] = $token['refresh_token'];
            $newToken['account_email'] = $newToken['account_email'] ?? $token['account_email'] ?? null;
            $newToken['account_name'] = $newToken['account_name'] ?? $token['account_name'] ?? null;
            $newToken['created'] = $newToken['created'] ?? time();
            file_put_contents($tokenPath, json_encode($newToken, JSON_PRETTY_PRINT));

            $expiresIn = $newToken['expires_in'] ?? 'unknown';
            $this->info("Token refreshed successfully. New access token expires in {$expiresIn}s.");
            Log::info("[drive:refresh-token] Token refreshed, expires_in={$expiresIn}");

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Exception: {$e->getMessage()}");
            Log::error("[drive:refresh-token] Exception: {$e->getMessage()}");

            return self::FAILURE;
        }
    }
}
