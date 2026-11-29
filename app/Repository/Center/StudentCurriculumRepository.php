<?php

namespace App\Repository\Center;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StudentCurriculumRepository
{
    /**
     * Save completion atomically for an active student enrollment and content.
     *
     * @param string $studentCode
     * @param int $classId
     * @param int $contentId
     * @param bool $completed
     *
     * @return void
     */
    public function setLessonCompletion(string $studentCode, int $classId, int $contentId, bool $completed): void
    {
        DB::transaction(function () use ($studentCode, $classId, $contentId, $completed): void {
            $enrolled = DB::table('table_center_sv_lophocphan')->where('center_lhp_id', $classId)->where('masv', $studentCode)->where('trang_thai', 0)->lockForUpdate()->first(['id']);
            $class = DB::table('table_center_lophocphan')->where('id', $classId)->whereNull('deleted_at')->exists();
            abort_unless($class && $enrolled, 403, 'Bạn không còn quyền truy cập lớp học.');
            DB::table('table_center_progress')->updateOrInsert([
                'masv' => $studentCode,
                'center_lhp_id' => $classId,
                'content_type' => 'lesson',
                'content_id' => $contentId,
            ], [
                'completed' => (int)$completed,
                'progress_pct' => $completed ? 100 : 0,
                'last_accessed' => now(),
                'updated_at' => now(),
            ]);
        }, 3);
    }

    /**
     * Fetch completed lesson IDs grouped by their enrollment class.
     *
     * @param string $studentCode
     * @param array $classIds
     * @param array $contentIds
     *
     * @return array
     */
    public function completedProgressByClass(string $studentCode, array $classIds, array $contentIds): array
    {
        if (empty($contentIds)) {
            return [];
        }

        return DB::table('table_center_progress')
            ->where('masv', $studentCode)
            ->whereIn('center_lhp_id', $classIds)
            ->where('content_type', 'lesson')
            ->where('completed', 1)
            ->whereIn('content_id', $contentIds)
            ->get(['center_lhp_id', 'content_id'])
            ->groupBy('center_lhp_id')
            ->map(fn ($rows): array => $rows->pluck('content_id')->map(fn ($id): int => (int)$id)->all())
            ->all();
    }

    /**
     * Load playback metadata for class-linked lectures in one query.
     *
     * @param array $lectureIds
     *
     * @return Collection
     */
    public function getLectureAssetMetadata(array $lectureIds): Collection
    {
        if (empty($lectureIds)) {
            return collect();
        }

        return DB::table('table_center_baigiang')
            ->whereIn('id', $lectureIds)
            ->get(['id', 'url', 'file_path', 'file_name', 'r2_key', 'storage_type', 'duration_seconds', 'hls_status'])
            ->keyBy('id');
    }

    /**
     * Batch-load course program fallbacks for class curricula.
     *
     * @param array $courseIds
     *
     * @return array
     */
    public function getCourseProgramFallbacks(array $courseIds): array
    {
        if (empty($courseIds)) {
            return [];
        }

        $courses = DB::table('table_center_khoa_hoc')
            ->whereIn('id', $courseIds)
            ->get(['id', 'program_id']);
        $pivots = DB::table('table_center_khoa_hoc_program')
            ->whereIn('khoa_hoc_id', $courseIds)
            ->orderBy('khoa_hoc_id')
            ->orderBy('thu_tu')
            ->get(['khoa_hoc_id', 'program_id']);
        $fallbacks = [];

        foreach ($courses as $course) {
            $fallbacks[(int)$course->id] = [
                'program_id' => $course->program_id,
                'pivots' => [],
            ];
        }

        foreach ($pivots as $pivot) {
            $fallbacks[(int)$pivot->khoa_hoc_id]['pivots'][] = (int)$pivot->program_id;
        }

        return $fallbacks;
    }

    /**
     * Fetch programs keyed by ID.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getProgramsByIds(array $programIds): Collection
    {
        if (empty($programIds)) {
            return collect();
        }

        return DB::table('table_center_program')
            ->whereIn('id', $programIds)
            ->get(['id', 'ten'])
            ->keyBy('id');
    }

    /**
     * Fetch program subjects grouped by program ID.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getProgramHocphansByProgramIds(array $programIds): Collection
    {
        if (empty($programIds)) {
            return collect();
        }

        return DB::table('table_center_program_hocphan AS ph')
            ->leftJoin('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->whereIn('ph.program_id', $programIds)
            ->orderBy('ph.thu_tu')
            ->select(
                'ph.id',
                'ph.program_id',
                'ph.id_hocphan',
                'ph.thu_tu',
                'm.ten_monhoc',
                DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS lesson_sessions_json')
            )
            ->get()
            ->groupBy('program_id');
    }

    /**
     * Fetch standalone exam assignments grouped by program ID.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getStandaloneExamIdsByProgramIds(array $programIds): Collection
    {
        if (empty($programIds)) {
            return collect();
        }

        return DB::table('table_center_program_exam AS pe')
            ->whereIn('pe.program_id', $programIds)
            ->orderBy('pe.program_id')
            ->orderBy('pe.thu_tu')
            ->orderBy('pe.id')
            ->get([
                'pe.id',
                'pe.program_id',
                'pe.exam_id',
                'pe.thu_tu',
            ])
            ->groupBy('program_id');
    }

    /**
     * Fetch shared resources required to build program curricula.
     *
     * @return array
     */
    public function getProgramCurriculumResources(): array
    {
        return [
            'baigiang' => DB::table('table_center_baigiang')
                ->where('is_active', 1)
                ->get([
                    'id',
                    'loai',
                    'ten',
                    'url',
                    'file_path',
                    'file_name',
                    'scorm_package_url',
                    'r2_key',
                    'hls_status',
                    'mo_ta',
                    'duration_seconds',
                    'storage_type',
                ])
                ->keyBy('id'),
            'baitap' => DB::table('table_center_bai_tap')
                ->get(['id', 'ten', 'mo_ta', 'ti_le_dat', 'total_score', 'max_attempts'])
                ->keyBy('id'),
            'dethi' => DB::table('table_center_de_thi')
                ->get([
                    'id',
                    'ten',
                    'mo_ta',
                    'thoi_gian_phut',
                    'so_cau',
                    'so_lan_thi_toi_da',
                    'ti_le_dat',
                    'diem_toi_da',
                    'diem_sai',
                ])
                ->keyBy('id'),
            'centerExams' => DB::table('table_center_exam AS e')
                ->leftJoin(
                    DB::raw('(SELECT exam_id, COUNT(*) AS real_question_count FROM table_center_exam_question GROUP BY exam_id) AS q'),
                    'e.id',
                    '=',
                    'q.exam_id'
                )
                ->select(
                    'e.id',
                    'e.title',
                    'e.description',
                    'e.duration_minutes',
                    'e.mc_count',
                    'e.essay_count',
                    'e.max_attempts',
                    'e.pass_score',
                    'e.total_score',
                    'q.real_question_count'
                )
                ->get()
                ->keyBy('id'),
            'tailieu' => DB::table('table_center_tailieu')
                ->get(['id', 'ten', 'loai', 'mo_ta', 'file_path', 'file_name', 'file_size', 'payload'])
                ->keyBy('id'),
        ];
    }

    /**
     * Fetch only resources referenced by the requested class curricula.
     *
     * @param array $resourceIds
     *
     * @return array
     */
    public function getProgramCurriculumResourcesByIds(array $resourceIds): array
    {
        return [
            'baigiang' => empty($resourceIds['baigiang']) ? collect() : DB::table('table_center_baigiang')
                ->whereIn('id', $resourceIds['baigiang'])
                ->where('is_active', 1)
                ->get([
                    'id',
                    'loai',
                    'ten',
                    'url',
                    'file_path',
                    'file_name',
                    'scorm_package_url',
                    'r2_key',
                    'hls_status',
                    'mo_ta',
                    'duration_seconds',
                    'storage_type',
                ])
                ->keyBy('id'),
            'baitap' => empty($resourceIds['baitap']) ? collect() : DB::table('table_center_bai_tap')
                ->whereIn('id', $resourceIds['baitap'])
                ->get(['id', 'ten', 'mo_ta', 'ti_le_dat', 'total_score', 'max_attempts'])
                ->keyBy('id'),
            'dethi' => empty($resourceIds['dethi']) ? collect() : DB::table('table_center_de_thi')
                ->whereIn('id', $resourceIds['dethi'])
                ->get([
                    'id',
                    'ten',
                    'mo_ta',
                    'thoi_gian_phut',
                    'so_cau',
                    'so_lan_thi_toi_da',
                    'ti_le_dat',
                    'diem_toi_da',
                    'diem_sai',
                ])
                ->keyBy('id'),
            'centerExams' => empty($resourceIds['centerExams']) ? collect() : DB::table('table_center_exam AS e')
                ->whereIn('e.id', $resourceIds['centerExams'])
                ->select([
                    'e.id', 'e.title', 'e.description', 'e.duration_minutes', 'e.mc_count',
                    'e.essay_count', 'e.max_attempts', 'e.pass_score', 'e.total_score',
                ])
                ->selectSub(function (Builder $query): void {
                    $query->from('table_center_exam_question AS question')
                        ->whereColumn('question.exam_id', 'e.id')
                        ->selectRaw('COUNT(*)');
                }, 'real_question_count')
                ->get()
                ->keyBy('id'),
            'tailieu' => empty($resourceIds['tailieu']) ? collect() : DB::table('table_center_tailieu')
                ->whereIn('id', $resourceIds['tailieu'])
                ->get(['id', 'ten', 'loai', 'mo_ta', 'file_path', 'file_name', 'file_size', 'payload'])
                ->keyBy('id'),
        ];
    }
}
