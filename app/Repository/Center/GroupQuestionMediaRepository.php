<?php

namespace App\Repository\Center;

use Illuminate\Support\Facades\DB;

class GroupQuestionMediaRepository
{
    /**
     * Get media paths already attached to the edited group or copied questions.
     *
     * @param int|null $groupId
     * @param array $questions
     *
     * @return array
     */
    public function getAllowedPaths(?int $groupId, array $questions): array
    {
        $paths = [];
        $sourceIds = collect($questions)->pluck('source_group_item_id')->filter()->map(fn ($id) => (int)$id)->all();
        $bankIds = collect($questions)->pluck('bank_question_id')->filter()->map(fn ($id) => (int)$id)->all();
        $items = !$groupId && !$sourceIds ? collect() : DB::table('table_center_question_group_item')
            ->where(function ($query) use ($groupId, $sourceIds) {
                if ($groupId) {
                    $query->where('group_id', $groupId);
                }
                if ($sourceIds) {
                    $query->orWhereIn('id', $sourceIds);
                }
            })
            ->get(['file_dinh_kem', 'media_files']);

        foreach ($items as $item) {
            $this->addPath($paths, $item->file_dinh_kem);
            foreach (json_decode((string)($item->media_files ?? '[]'), true) ?: [] as $media) {
                $this->addPath($paths, $media['path'] ?? null);
            }
        }

        if ($bankIds) {
            foreach (DB::table('table_center_question_bank')->whereIn('id', $bankIds)->get(['media_file', 'file_dinh_kem']) as $bankQuestion) {
                $this->addPath($paths, $bankQuestion->media_file);
                $this->addPath($paths, $bankQuestion->file_dinh_kem);
            }
        }

        return $paths;
    }

    /**
     * Add a nonempty path to the lookup.
     *
     * @param array $paths
     * @param string|null $path
     *
     * @return void
     */
    private function addPath(array &$paths, ?string $path): void
    {
        if ($path) {
            $paths[$path] = true;
        }
    }
}
