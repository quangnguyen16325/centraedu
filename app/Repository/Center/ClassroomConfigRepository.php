<?php

namespace App\Repository\Center;

use Illuminate\Support\Facades\DB;

class ClassroomConfigRepository
{
    /**
     * Find classroom configuration by class identifier.
     *
     * @param int $lhpId
     *
     * @return object|null
     */
    public function findByClassId(int $lhpId): ?object
    {
        return DB::table('table_center_classroom_config')
            ->where('center_lhp_id', $lhpId)
            ->first();
    }

    /**
     * Find classroom configuration by room name.
     *
     * @param string $roomName
     *
     * @return object|null
     */
    public function findByRoomName(string $roomName): ?object
    {
        return DB::table('table_center_classroom_config')
            ->where('room_name', $roomName)
            ->first();
    }

    /**
     * Insert classroom configuration.
     *
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        return DB::table('table_center_classroom_config')->insertGetId($data);
    }

    /**
     * Update classroom configuration by class identifier.
     *
     * @param int $lhpId
     * @param array $data
     *
     * @return int
     */
    public function updateByClassId(int $lhpId, array $data): int
    {
        return DB::table('table_center_classroom_config')
            ->where('center_lhp_id', $lhpId)
            ->update($data);
    }
}
