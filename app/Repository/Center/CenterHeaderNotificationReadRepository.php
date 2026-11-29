<?php

namespace App\Repository\Center;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CenterHeaderNotificationReadRepository
{
    private const TABLE = 'table_center_header_notification_reads';
    private const TYPE_ALL = 'all';
    private const TABLE_EXISTS_CACHE_KEY = 'center_header_notifications:read_table_exists:v1';
    private const READ_STATE_CACHE_PREFIX = 'center_header_notifications:read_state:v1:';
    private const READ_STATE_TTL_SECONDS = 45;

    /**
     * Check whether the read tracking table exists.
     *
     * @return bool
     */
    public function isAvailable(): bool
    {
        if (true === Cache::get(self::TABLE_EXISTS_CACHE_KEY)) {
            return true;
        }

        if (!Schema::hasTable(self::TABLE)) {
            return false;
        }

        Cache::put(self::TABLE_EXISTS_CACHE_KEY, true, 3600);

        return true;
    }

    /**
     * Get the time the user last marked everything as read.
     *
     * @param string $userEmail
     *
     * @return int
     */
    public function getAllReadTimestamp(string $userEmail): int
    {
        return (int)($this->getUserReadState($userEmail)['all_read_at'] ?? 0);
    }

    /**
     * Get keys of items the user has read individually.
     *
     * @param string $userEmail
     *
     * @return array
     */
    public function getReadKeys(string $userEmail): array
    {
        return $this->getUserReadState($userEmail)['read_keys'] ?? [];
    }

    /**
     * Mark a single item as read.
     *
     * @param string $userEmail
     * @param string $itemType
     * @param int $itemId
     *
     * @return void
     */
    public function markRead(string $userEmail, string $itemType, int $itemId): void
    {
        DB::table(self::TABLE)->updateOrInsert(
            ['user_email' => $userEmail, 'item_type' => $itemType, 'item_id' => $itemId],
            ['read_at' => now()]
        );

        Cache::forget(self::readStateCacheKey($userEmail));
    }

    /**
     * Mark every current item as read.
     *
     * @param string $userEmail
     *
     * @return void
     */
    public function markAllRead(string $userEmail): void
    {
        $this->markRead($userEmail, self::TYPE_ALL, 0);
    }

    /**
     * Load all read markers for one user in a single cached query.
     *
     * @param string $userEmail
     *
     * @return array{all_read_at: int, read_keys: array<int, string>}
     */
    private function getUserReadState(string $userEmail): array
    {
        $cacheKey = self::readStateCacheKey($userEmail);
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return $cached;
        }

        $rows = DB::table(self::TABLE)
            ->where('user_email', $userEmail)
            ->get(['item_type', 'item_id', 'read_at']);

        $allReadAt = 0;
        $readKeys = [];

        foreach ($rows as $row) {
            if (self::TYPE_ALL === $row->item_type) {
                $ts = $row->read_at ? strtotime((string)$row->read_at) : 0;
                $allReadAt = max($allReadAt, $ts ?: 0);
                continue;
            }

            $readKeys[] = $row->item_type . ':' . $row->item_id;
        }

        $state = [
            'all_read_at' => $allReadAt,
            'read_keys' => $readKeys,
        ];

        Cache::put($cacheKey, $state, self::READ_STATE_TTL_SECONDS);

        return $state;
    }

    /**
     * Build the per-user read state cache key.
     *
     * @param string $userEmail
     *
     * @return string
     */
    private static function readStateCacheKey(string $userEmail): string
    {
        return self::READ_STATE_CACHE_PREFIX . sha1(strtolower(trim($userEmail)));
    }
}
