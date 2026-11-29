<?php

namespace App\Repository\Center;

use App\Constants\CenterNotificationTemplateConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class NotificationTemplateRepository
{
    /**
     * Get all notification templates in creation order.
     *
     * @return Collection
     */
    public function getAll(): Collection
    {
        return DB::table(CenterNotificationTemplateConstants::TABLE)
            ->orderBy('id')
            ->get();
    }

    /**
     * Find a notification template by id.
     *
     * @param int $id
     *
     * @return stdClass|null
     */
    public function findById(int $id): ?stdClass
    {
        return DB::table(CenterNotificationTemplateConstants::TABLE)
            ->where('id', $id)
            ->first();
    }

    /**
     * Insert a notification template.
     *
     * @param array $data
     *
     * @return int
     */
    public function insert(array $data): int
    {
        return (int)DB::table(CenterNotificationTemplateConstants::TABLE)->insertGetId($data);
    }

    /**
     * Update a notification template.
     *
     * @param int $id
     * @param array $data
     *
     * @return int
     */
    public function update(int $id, array $data): int
    {
        return DB::table(CenterNotificationTemplateConstants::TABLE)
            ->where('id', $id)
            ->update($data);
    }

    /**
     * Delete a notification template.
     *
     * @param int $id
     *
     * @return int
     */
    public function delete(int $id): int
    {
        return DB::table(CenterNotificationTemplateConstants::TABLE)
            ->where('id', $id)
            ->delete();
    }
}
