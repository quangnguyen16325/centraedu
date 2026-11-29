<?php

namespace App\Repository\Center;

use Illuminate\Support\Facades\DB;

class SupportCategoryRepository
{
    private const SETTING_KEY = 'center.support.enabled_categories';

    /**
     * Read the configured support categories.
     *
     * @return string|null
     */
    public function getEnabledCategories(): ?string
    {
        return DB::table('table_settings')->where('key', self::SETTING_KEY)->value('value');
    }

    /**
     * Save the configured support categories.
     *
     * @param array $categories
     *
     * @return void
     */
    public function saveEnabledCategories(array $categories): void
    {
        DB::table('table_settings')->upsert([
            ['key' => self::SETTING_KEY, 'value' => json_encode(array_values($categories)), 'group' => 'center', 'created_at' => now(), 'updated_at' => now()],
        ], ['key'], ['value', 'updated_at']);
    }
}
