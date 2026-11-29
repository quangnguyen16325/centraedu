<?php

namespace App\Service;

use Illuminate\Support\Facades\DB;
use App\Traits\HasAuditTrail;

/**
 * Service to read settings from table_settings with in-memory cache.
 * Usage: app(SettingService::class)->get('email.domain')
 * Or via helper: setting('email.domain')
 */
class SettingService
{
    use HasAuditTrail;
    private array $cache = [];
    private bool $loaded = false;

    /**
     * Get a setting value by key.
     */
    public function get(string $key, string $default = ''): string
    {
        if (!$this->loaded) {
            $this->loadAll();
        }

        return $this->cache[$key] ?? $default;
    }

    /**
     * Get all settings for a group.
     */
    public function group(string $group): array
    {
        if (!$this->loaded) {
            $this->loadAll();
        }

        return array_filter($this->cache, function ($k) use ($group) {
            return str_starts_with($k, $group . '.');
        }, ARRAY_FILTER_USE_KEY);
    }

    /**
     * Set a setting value (persists to DB and updates cache).
     */
    public function set(string $key, string $value): void
    {
        DB::table('table_settings')->updateOrInsert(
            ['key' => $key],
            ['value' => $value, 'updated_at' => now()]
        );
        $this->cache[$key] = $value;
        $this->trail('setting.set', ['key' => $key]);
    }

    /**
     * Reload settings from DB (flush in-memory cache).
     */
    public function reload(): void
    {
        $this->loaded = false;
        $this->cache = [];
        $this->loadAll();
    }

    private function loadAll(): void
    {
        try {
            $rows = DB::table('table_settings')->select('key', 'value')->get();

            foreach ($rows as $row) {
                $this->cache[$row->key] = (string)$row->value;
            }
        } catch (\Exception $e) {
            // Table may not exist during migration; silently fail.
        }
        $this->loaded = true;
    }
}
