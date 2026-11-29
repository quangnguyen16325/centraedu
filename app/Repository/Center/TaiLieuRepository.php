<?php

namespace App\Repository\Center;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TaiLieuRepository
{
    private string $table = 'table_center_tailieu';

    /**
     * Find single material by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function find(int $id): ?object
    {
        return DB::table($this->table)->where('id', $id)->first();
    }

    /**
     * Count material placements in program lessons.
     *
     * @param array $materialIds
     *
     * @return array
     */
    public function getProgramUsageCounts(array $materialIds): array
    {
        $counts = array_fill_keys($materialIds, 0);

        if (!$counts) {
            return $counts;
        }

        $materialTypes = [
            'doc', 'document', 'pdf', 'ppt', 'slide_ppt', 'word', 'excel', 'file',
            'image', 'youtube', 'drive', 'flashcard', 'dialogue', 'vocabulary',
            'homework_template', 'speaking_prompt', 'ai_prompt', 'other',
        ];

        foreach (DB::table('table_center_program_hocphan')->whereNotNull('sessions_json')->cursor() as $subject) {
            $sessions = json_decode((string)$subject->sessions_json, true);

            foreach (is_array($sessions) ? $sessions : [] as $session) {
                $items = is_array($session) ? ($session['comps'] ?? $session['items'] ?? []) : [];

                foreach (is_array($items) ? $items : [] as $item) {
                    if (!is_array($item) || !in_array($item['type'] ?? '', $materialTypes, true)) {
                        continue;
                    }

                    $sourceId = $item['sourceId'] ?? $item['source_id'] ?? null;

                    if (is_numeric($sourceId) && array_key_exists((int)$sourceId, $counts)) {
                        $counts[(int)$sourceId]++;
                    }
                }
            }
        }

        return $counts;
    }

    /**
     * Store new material record.
     *
     * @param array $data
     *
     * @return int
     */
    public function store(array $data): int
    {
        if (Schema::hasColumn($this->table, 'monhoc_id') && !array_key_exists('monhoc_id', $data)) {
            $data['monhoc_id'] = null;
        }

        if (Schema::hasColumn($this->table, 'program_id') && !array_key_exists('program_id', $data)) {
            $data['program_id'] = null;
        }

        if (Schema::hasColumn($this->table, 'is_public') && !array_key_exists('is_public', $data)) {
            $data['is_public'] = 1;
        }

        if (Schema::hasColumn($this->table, 'category_id') && !array_key_exists('category_id', $data)) {
            $data['category_id'] = null;
        }

        $data['created_at'] = now();
        $data['updated_at'] = now();

        return DB::table($this->table)->insertGetId($data);
    }

    /**
     * Update material record.
     *
     * @param int $id
     * @param array $data
     *
     * @return int
     */
    public function update(int $id, array $data): int
    {
        if (Schema::hasColumn($this->table, 'monhoc_id') && array_key_exists('monhoc_id', $data)) {
            $data['monhoc_id'] = $data['monhoc_id'] ?: null;
        }

        if (Schema::hasColumn($this->table, 'program_id') && array_key_exists('program_id', $data)) {
            $data['program_id'] = $data['program_id'] ?: null;
        }

        if (Schema::hasColumn($this->table, 'is_public') && array_key_exists('is_public', $data)) {
            $data['is_public'] = (int)(bool)$data['is_public'];
        }

        if (Schema::hasColumn($this->table, 'category_id') && array_key_exists('category_id', $data)) {
            $data['category_id'] = $data['category_id'] ?: null;
        }

        $data['updated_at'] = now();

        return DB::table($this->table)->where('id', $id)->update($data);
    }

    /**
     * Delete material record.
     *
     * @param int $id
     *
     * @return int
     */
    public function delete(int $id): int
    {
        return DB::table($this->table)->where('id', $id)->delete();
    }
}
