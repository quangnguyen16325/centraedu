<?php

namespace App\Repository\Center;

use App\Constants\WebsiteMetaConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class WebsiteMetaRepository
{
    /**
     * Get website meta setting rows.
     *
     * @return Collection
     */
    public function getSettingRows(): Collection
    {
        return DB::table('table_settings')
            ->whereIn('key', array_keys(WebsiteMetaConstants::SETTING_DEFAULTS))
            ->get(['key', 'value']);
    }

    /**
     * Persist website meta settings.
     *
     * @param array $settings
     *
     * @return void
     */
    public function saveWebsiteMeta(array $settings): void
    {
        $now = now();

        foreach ($settings as $key => $value) {
            if ($value === null) {
                continue;
            }

            DB::table('table_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => (string) $value,
                    'group' => WebsiteMetaConstants::SETTINGS_GROUP,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
