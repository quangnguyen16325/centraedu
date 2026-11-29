<?php

namespace App\Repository\Center;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterTaiLieuRepository
{
    /**
     * Get all documents ordered by newest first.
     *
     * @return Collection
     */
    public function getAllOrdered(): Collection
    {
        return DB::table('table_center_tailieu')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Insert a new center document record.
     *
     * @param array $data
     *
     * @return void
     */
    public function insertDocument(array $data): void
    {
        DB::table('table_center_tailieu')->insert($data);
    }

    /**
     * Delete a center document record by ID.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteDocument(int $id): void
    {
        DB::table('table_center_tailieu')->where('id', $id)->delete();
    }

    /**
     * Find a center document record by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findDocument(int $id): ?object
    {
        return DB::table('table_center_tailieu')->where('id', $id)->first();
    }
}
