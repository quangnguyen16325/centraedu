<?php

namespace App\Repository\Center;

use Illuminate\Support\Facades\DB;

class ProgramContentSnapshotRepository
{
    /**
     * Lock and find a content item in a program subject.
     *
     * @param int $programId
     * @param int $subjectId
     * @param int $lessonIndex
     * @param int $itemIndex
     *
     * @return array|null
     */
    public function findForUpdate(int $programId, int $subjectId, int $lessonIndex, int $itemIndex): ?array
    {
        $link = DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_program AS p', 'p.id', '=', 'ph.program_id')
            ->where('ph.program_id', $programId)
            ->where('ph.id_hocphan', $subjectId)
            ->whereNull('p.deleted_at')
            ->select('ph.id', 'ph.sessions_json')
            ->lockForUpdate()
            ->first();

        if (!$link) {
            return null;
        }

        $sessionsJson = $link->sessions_json;

        if (null === $sessionsJson) {
            $sessionsJson = DB::table('table_center_monhoc')->where('id', $subjectId)->value('sessions_json');
        }

        $sessions = json_decode((string)$sessionsJson, true);

        if (!is_array($sessions) || !isset($sessions[$lessonIndex]) || !is_array($sessions[$lessonIndex])) {
            return null;
        }

        $key = isset($sessions[$lessonIndex]['comps']) ? 'comps' : 'items';
        $item = $sessions[$lessonIndex][$key][$itemIndex] ?? null;

        if (!is_array($item)) {
            return null;
        }

        return [
            'link_id' => (int)$link->id,
            'sessions' => $sessions,
            'key' => $key,
            'item' => $item,
        ];
    }

    /**
     * Attach a program-owned content snapshot to its lesson.
     *
     * @param array $target
     * @param int $lessonIndex
     * @param int $itemIndex
     * @param int $sourceId
     * @param int $snapshotId
     * @param string $name
     *
     * @return void
     */
    public function attach(array $target, int $lessonIndex, int $itemIndex, int $sourceId, int $snapshotId, string $name): void
    {
        $sessions = $target['sessions'];
        $item = &$sessions[$lessonIndex][$target['key']][$itemIndex];
        $item['sourceId'] = $snapshotId;
        $item['snapshot_source_id'] = $sourceId;
        $item['name'] = $name;
        $item['program_copy'] = true;

        DB::table('table_center_program_hocphan')
            ->where('id', $target['link_id'])
            ->update([
                'sessions_json' => json_encode($sessions, JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);
    }
}
