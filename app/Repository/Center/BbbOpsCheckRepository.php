<?php

namespace App\Repository\Center;

use App\Constants\BbbOpsConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BbbOpsCheckRepository
{
    /**
     * List all stored check states keyed by check key.
     *
     * @return Collection
     */
    public function allKeyed(): Collection
    {
        return DB::table(BbbOpsConstants::TABLE)
            ->orderBy('check_key')
            ->get()
            ->keyBy('check_key');
    }

    /**
     * Insert or update the state of one check.
     *
     * @param string $checkKey
     * @param array $data
     *
     * @return void
     */
    public function save(string $checkKey, array $data): void
    {
        $now = now();
        $query = DB::table(BbbOpsConstants::TABLE)->where('check_key', $checkKey);

        if ($query->exists()) {
            $query->update(array_merge($data, ['updated_at' => $now]));

            return;
        }

        DB::table(BbbOpsConstants::TABLE)->insert(array_merge($data, [
            'check_key' => $checkKey,
            'created_at' => $now,
            'updated_at' => $now,
        ]));
    }

    /**
     * Delete server checks that are no longer configured in Scalelite.
     *
     * @param array $keepKeys
     *
     * @return int
     */
    public function deleteStaleServerChecks(array $keepKeys): int
    {
        return DB::table(BbbOpsConstants::TABLE)
            ->where('check_key', 'like', BbbOpsConstants::CHECK_SERVER_PREFIX . '%')
            ->whereNotIn('check_key', $keepKeys)
            ->delete();
    }
}
