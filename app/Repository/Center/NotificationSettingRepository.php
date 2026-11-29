<?php

namespace App\Repository\Center;

use App\Constants\CenterNotificationSettingConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class NotificationSettingRepository
{
    /**
     * Get all notification settings.
     *
     * @return Collection
     */
    public function getAll(): Collection
    {
        return DB::table(CenterNotificationSettingConstants::TABLE)
            ->orderBy('id')
            ->get();
    }

    /**
     * Find the setting for one event and recipient type.
     *
     * @param string $event
     * @param string $recipient
     *
     * @return stdClass|null
     */
    public function findSetting(string $event, string $recipient): ?stdClass
    {
        return DB::table(CenterNotificationSettingConstants::TABLE)
            ->where('event_key', $event)
            ->where('recipient', $recipient)
            ->first();
    }

    /**
     * Create or update the setting for one event and recipient type.
     *
     * @param string $event
     * @param string $recipient
     * @param array $data
     *
     * @return void
     */
    public function saveSetting(string $event, string $recipient, array $data): void
    {
        $exists = DB::table(CenterNotificationSettingConstants::TABLE)
            ->where('event_key', $event)
            ->where('recipient', $recipient)
            ->exists();

        if ($exists) {
            DB::table(CenterNotificationSettingConstants::TABLE)
                ->where('event_key', $event)
                ->where('recipient', $recipient)
                ->update($data);

            return;
        }

        DB::table(CenterNotificationSettingConstants::TABLE)->insert(array_merge([
            'event_key' => $event,
            'recipient' => $recipient,
            'created_at' => $data['updated_at'] ?? now(),
        ], $data));
    }
}
