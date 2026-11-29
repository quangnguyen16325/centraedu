<?php

namespace App\Repository\Api;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\HocVienLearningContentConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use stdClass;

class HocVienLearningContentApiRepository
{
    /**
     * Check whether a student is actively enrolled in a class.
     *
     * @param string $studentCode
     * @param int $classId
     *
     * @return bool
     */
    public function isStudentEnrolled(string $studentCode, int $classId): bool
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $studentCode)
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', 0)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->exists();
    }

    /**
     * Preserve legacy progress without changing scoped class records.
     *
     * @param string $studentCode
     * @param int $contentId
     *
     * @return void
     */
    public function markLegacyLessonCompleted(string $studentCode, int $contentId): void
    {
        DB::table('table_center_progress')->updateOrInsert(
            [
                'masv' => $studentCode,
                'center_lhp_id' => null,
                'content_type' => HocVienLearningContentConstants::CONTENT_TYPE_LESSON,
                'content_id' => $contentId,
            ],
            ['completed' => 1, 'updated_at' => now()]
        );
    }

    /**
     * Find a public document available to mobile students.
     *
     * @param int $assetId
     *
     * @return stdClass|null
     */
    public function findPublicDocument(int $assetId): ?stdClass
    {
        return DB::table('table_center_tailieu')
            ->where('id', $assetId)
            ->where('is_public', 1)
            ->first(['id', 'ten', 'loai', 'file_path', 'file_name', 'file_size']);
    }
}
