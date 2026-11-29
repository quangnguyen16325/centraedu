<?php

namespace App\Repository\Center;

use Illuminate\Support\Facades\DB;

class CenterPaymentConfigRepository
{
    /**
     * Get all payment configuration settings from table_settings.
     *
     * @return array<string, string|null>
     */
    public function getSettings(): array
    {
        $rows = DB::table('table_settings')
            ->select(['key', 'value'])
            ->where('key', 'like', 'center.%')
            ->get();

        $settings = [];
        
        foreach ($rows as $row) {
            $settings[$row->key] = $row->value;
        }

        return $settings;
    }

    /**
     * Save key-value settings to table_settings via upsert.
     *
     * @param array<string, string|null> $settings
     *
     * @return void
     */
    public function saveSettings(array $settings): void
    {
        foreach ($settings as $key => $value) {
            DB::table('table_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => (string) $value,
                    'updated_at' => now(),
                ]
            );
        }
    }
}
