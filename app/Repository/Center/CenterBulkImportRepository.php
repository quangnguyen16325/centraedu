<?php

namespace App\Repository\Center;

use App\Constants\CenterExamResultConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class CenterBulkImportRepository
{
    /**
     * Fetch counts for various dashboard items.
     *
     * @return array
     */
    public function getDashboardStats(): array
    {
        return [
            'programs' => DB::table('table_center_program')->whereNull('deleted_at')->count(),
            'courses' => DB::table('table_center_khoa_hoc')->count(),
            'students' => DB::table('table_center_sv_lophocphan')->distinct('masv')->count('masv'),
            'questions' => DB::table('table_center_question_bank')->count(),
            'exams' => DB::table('table_center_exam')->count(),
        ];
    }

    /**
     * Get published exams for result import dropdown.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getPublishedExams(int $limit = 100): Collection
    {
        return DB::table('table_center_exam')
            ->select('id', 'title')
            ->where('status', 'published')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Find a published exam by its ID.
     *
     * @param int $id
     *
     * @return stdClass|null
     */
    public function findPublishedExamById(int $id): ?stdClass
    {
        return DB::table('table_center_exam')
            ->where('id', $id)
            ->where('status', 'published')
            ->first();
    }

    /**
     * Validate student codes exist in the database.
     *
     * @param array $codes
     *
     * @return array
     */
    public function getValidStudentCodes(array $codes): array
    {
        if (empty($codes)) {
            return [];
        }

        return DB::table('table_sinhvien')
            ->whereIn('masv', $codes)
            ->pluck('masv')
            ->toArray();
    }

    /**
     * Find existing attempts for a set of student codes.
     *
     * @param int $examId
     * @param array $codes
     *
     * @return array
     */
    public function getExistingAttempts(int $examId, array $codes): array
    {
        if (empty($codes)) {
            return [];
        }

        return DB::table('table_center_exam_attempt')
            ->where('exam_id', $examId)
            ->whereIn('masv', $codes)
            ->select('id', 'masv', 'status', 'score')
            ->get()
            ->keyBy('masv')
            ->map(fn ($item) => [
                'id' => $item->id,
                'status' => $item->status,
                'score' => $item->score,
            ])
            ->toArray();
    }

    /**
     * Get student codes that are enrolled in the given class.
     *
     * @param int $classId
     * @param array $codes
     *
     * @return array
     */
    public function getStudentsEnrolledInClass(int $classId, array $codes): array
    {
        if (empty($codes)) {
            return [];
        }

        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->whereIn('masv', $codes)
            ->pluck('masv')
            ->toArray();
    }


    /**
     * Save exam attempts into database using transaction.
     *
     * @param array $insertPayloads
     * @param array $updatePayloads
     *
     * @return void
     */
    public function saveExamAttempts(array $insertPayloads, array $updatePayloads): void
    {
        DB::transaction(function () use ($insertPayloads, $updatePayloads) {
            if (!empty($insertPayloads)) {
                foreach (array_chunk($insertPayloads, CenterExamResultConstants::BATCH_SIZE) as $chunk) {
                    DB::table('table_center_exam_attempt')->insert($chunk);
                }
            }

            if (!empty($updatePayloads)) {
                foreach ($updatePayloads as $up) {
                    DB::table('table_center_exam_attempt')
                        ->where('id', $up['id'])
                        ->update([
                            'score' => $up['score'],
                            'updated_at' => now(),
                        ]);
                }
            }
        });
    }
}
