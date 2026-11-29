<?php

namespace App\Repository\Center;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class CurriculumArchiveImportRepository
{
    private const TABLE = 'center_curriculum_archive_imports';

    /**
     * Create a pending archive import.
     *
     * @param array $data
     *
     * @return void
     */
    public function create(array $data): void
    {
        DB::table(self::TABLE)->insert($data + ['created_at' => now(), 'updated_at' => now()]);
    }

    /**
     * Find an import owned by the current center user.
     *
     * @param string $id
     * @param string $owner
     *
     * @return object|null
     */
    public function findForOwner(string $id, string $owner): ?object
    {
        return DB::table(self::TABLE)->where('id', $id)->where('owner', $owner)->first();
    }

    /**
     * Find an import by ID.
     *
     * @param string $id
     *
     * @return object|null
     */
    public function find(string $id): ?object
    {
        return DB::table(self::TABLE)->where('id', $id)->first();
    }

    /**
     * Change the import status if it still has the expected status.
     *
     * @param string $id
     * @param string $from
     * @param string $to
     *
     * @return bool
     */
    public function transition(string $id, string $from, string $to): bool
    {
        return 1 === DB::table(self::TABLE)
            ->where('id', $id)
            ->where('status', $from)
            ->update(['status' => $to, 'updated_at' => now()]);
    }

    /**
     * Store the completed import result.
     *
     * @param string $id
     * @param array $items
     *
     * @return void
     */
    public function complete(string $id, array $items): void
    {
        DB::table(self::TABLE)->where('id', $id)->update([
            'status' => 'completed',
            'items' => json_encode($items, JSON_UNESCAPED_UNICODE),
            'error' => null,
            'updated_at' => now(),
        ]);
    }

    /**
     * Store an import failure.
     *
     * @param string $id
     * @param string $message
     *
     * @return void
     */
    public function fail(string $id, string $message): void
    {
        DB::table(self::TABLE)
            ->where('id', $id)
            ->whereIn('status', ['awaiting_upload', 'queued', 'processing'])
            ->update([
                'status' => 'failed',
                'error' => $message,
                'updated_at' => now(),
            ]);
    }

    /**
     * Find imports that can no longer finish.
     *
     * @return Collection
     */
    public function stale(): Collection
    {
        return DB::table(self::TABLE)
            ->where(function ($query): void {
                $query->where('status', 'awaiting_upload')->where('updated_at', '<', now()->subHours(3));
            })
            ->orWhere(function ($query): void {
                $query->whereIn('status', ['queued', 'processing'])->where('updated_at', '<', now()->subHours(4));
            })
            ->get();
    }

    /**
     * Delete old finished import records.
     *
     * @return void
     */
    public function pruneFinished(): void
    {
        DB::table(self::TABLE)
            ->whereIn('status', ['completed', 'failed'])
            ->where('updated_at', '<', now()->subDays(30))
            ->delete();
    }
}
