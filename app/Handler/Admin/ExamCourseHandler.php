<?php

namespace App\Handler\Admin;

use Illuminate\Support\Facades\DB;

class ExamCourseHandler
{
    /**
     * List courses with syllabus content counts, exam counts, and curriculum filters.
     *
     * @param string $search
     * @param mixed $khungId
     *
     * @return array
     */
    public function getIndexData(string $search, $khungId): array
    {
        $query = DB::table('table_hocphan')
            ->select('table_hocphan.id', 'table_hocphan.mahocphan', 'table_hocphan.tenhocphan', 'table_hocphan.sotc as soTC');

        $selectedKhung = null;

        if ($khungId) {
            $query->join('table_khungchuongtrinh_hocphan as kthp', 'kthp.id_hocphan', '=', 'table_hocphan.id')
                ->where('kthp.id_khung', $khungId)
                ->addSelect('kthp.id_khung', 'kthp.hocky as hocky')
                ->orderBy('kthp.hocky', 'asc');
            $selectedKhung = DB::table('table_khungchuongtrinh')->where('id', $khungId)->first();
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('table_hocphan.tenhocphan', 'LIKE', "%{$search}%")
                    ->orWhere('table_hocphan.mahocphan', 'LIKE', "%{$search}%");
            });
        }

        if (!$khungId) {
            $query->orderBy('table_hocphan.tenhocphan', 'asc');
        }

        $dshp = $query->get();
        $hpIds = $dshp->pluck('id')->toArray();

        $noiDungCounts = [];
        $noiDungData = [];

        if (!empty($hpIds)) {
            $ndRaw = DB::table('table_hocphan_noidung')
                ->whereIn('id_hocphan', $hpIds)
                ->select('id_hocphan', 'noidung_chuong', 'buoi')
                ->orderBy('buoi')
                ->get();

            foreach ($ndRaw as $nd) {
                $noiDungCounts[$nd->id_hocphan] = ($noiDungCounts[$nd->id_hocphan] ?? 0) + 1;
                $noiDungData[$nd->id_hocphan][] = $nd->noidung_chuong;
            }
        }

        $examCounts = [];

        if (!empty($hpIds)) {
            $examCounts = DB::table('table_exam')
                ->whereIn('hocphan_id', $hpIds)
                ->selectRaw('hocphan_id, COUNT(*) as cnt')
                ->groupBy('hocphan_id')
                ->pluck('cnt', 'hocphan_id')
                ->toArray();
        }

        $allKhung = DB::table('table_khungchuongtrinh')
            ->whereNull('deleted_at')
            ->whereNotIn('id', function ($q) {
                $q->select('isKhungnangcao')
                    ->from('table_khungchuongtrinh')
                    ->where('isKhungnangcao', '!=', 0)
                    ->whereNull('deleted_at');
            })
            ->orderBy('tenkhungchuongtrinh')
            ->select('id', 'tenkhungchuongtrinh')
            ->get();

        return compact(
            'dshp',
            'noiDungCounts',
            'noiDungData',
            'examCounts',
            'search',
            'khungId',
            'allKhung',
            'selectedKhung'
        );
    }

    /**
     * Load lesson content, per-lesson exams, attempt stats, and question counts for a course.
     *
     * @param int $hocphanId
     *
     * @return array|null
     */
    public function getDetailData(int $hocphanId): ?array
    {
        $hocphan = DB::table('table_hocphan')
            ->where('id', $hocphanId)
            ->select('id', 'mahocphan', 'tenhocphan', 'sotc')
            ->first();

        if (!$hocphan) {
            return null;
        }

        $lessons = DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $hocphanId)
            ->orderBy('buoi')
            ->get();

        $lessonExams = DB::table('table_exam')
            ->where('hocphan_id', $hocphanId)
            ->whereNotNull('hocphan_noidung_id')
            ->get()
            ->groupBy('hocphan_noidung_id');

        $lessonExamIds = DB::table('table_exam')
            ->where('hocphan_id', $hocphanId)
            ->whereNotNull('hocphan_noidung_id')
            ->pluck('id')
            ->toArray();

        $lessonAttemptStats = [];

        if (!empty($lessonExamIds)) {
            $stats = DB::table('table_exam_attempt')
                ->whereIn('exam_id', $lessonExamIds)
                ->select(
                    'exam_id',
                    DB::raw('COUNT(*) as total_attempts'),
                    DB::raw('COUNT(DISTINCT masv) as student_count'),
                    DB::raw('AVG(score) as avg_score'),
                    DB::raw('MAX(score) as max_score')
                )
                ->groupBy('exam_id')
                ->get();

            foreach ($stats as $stat) {
                $lessonAttemptStats[$stat->exam_id] = $stat;
            }
        }

        $allExamIds = DB::table('table_exam')
            ->where('hocphan_id', $hocphanId)
            ->pluck('id')
            ->toArray();

        $questionCounts = [];

        if (!empty($allExamIds)) {
            $questionCounts = DB::table('table_exam_question')
                ->whereIn('exam_id', $allExamIds)
                ->selectRaw('exam_id, COUNT(*) as cnt')
                ->groupBy('exam_id')
                ->pluck('cnt', 'exam_id')
                ->toArray();
        }

        return compact('hocphan', 'lessons', 'lessonExams', 'lessonAttemptStats', 'questionCounts');
    }
}
