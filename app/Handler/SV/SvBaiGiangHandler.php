<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;

class SvBaiGiangHandler
{
    /**
     * Load syllabus lessons, completions, attachments, and taught dates for a class.
     *
     * @param mixed $lhpId
     * @param string $masv
     *
     * @return array|null
     */
    public function getClassLessonsData($lhpId, string $masv): ?array
    {
        $lhp = DB::table('table_lophocphan')->where('id', $lhpId)->first();

        if (!$lhp) {
            return null;
        }

        $hocphan = DB::table('table_hocphan')->where('id', $lhp->id_hocphan)->first();
        $lessons = DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $lhp->id_hocphan)
            ->orderBy('thu_tu', 'asc')
            ->orderBy('buoi', 'asc')
            ->get();

        $lessonIds = $lessons->pluck('id')->toArray();
        $completions = [];

        if (!empty($lessonIds)) {
            $raw = DB::table('table_sinhvien_baihoc_hoanthanh')
                ->where('masv', $masv)
                ->whereIn('hocphan_noidung_id', $lessonIds)
                ->get();

            foreach ($raw as $item) {
                $completions[$item->hocphan_noidung_id] = $item;
            }
        }

        $tailieu = [];

        if (!empty($lessonIds)) {
            $files = DB::table('table_hocphan_noidung_tailieu')
                ->whereIn('id_noidung', $lessonIds)
                ->get();

            foreach ($files as $file) {
                $tailieu[$file->id_noidung][] = $file;
            }
        }

        $taughtDates = DB::table('table_lophocphan_noidung')
            ->where('lhp_id', $lhpId)
            ->whereNotNull('hocphan_noidung_id')
            ->select('hocphan_noidung_id', 'ngaytao')
            ->get()
            ->keyBy('hocphan_noidung_id');

        $completedCount = count(array_filter($completions, fn ($c) => 2 == $c->trang_thai));
        $totalCount = count($lessons);

        return [
            'lhp' => $lhp,
            'hocphan' => $hocphan,
            'lessons' => $lessons,
            'completions' => $completions,
            'tailieu' => $tailieu,
            'taughtDates' => $taughtDates,
            'completedCount' => $completedCount,
            'totalCount' => $totalCount,
            'lhp_id' => $lhpId,
            'masv' => $masv,
        ];
    }

    /**
     * Load lesson detail, attachments, and completion status for a student.
     *
     * @param mixed $lhpId
     * @param mixed $lessonId
     * @param string $masv
     *
     * @return array|null
     */
    public function getLessonDetailData($lhpId, $lessonId, string $masv): ?array
    {
        $lhp = DB::table('table_lophocphan')->where('id', $lhpId)->first();

        if (!$lhp) {
            return null;
        }

        $hocphan = DB::table('table_hocphan')->where('id', $lhp->id_hocphan)->first();
        $lesson = DB::table('table_hocphan_noidung')->where('id', $lessonId)->first();

        if (!$lesson) {
            return null;
        }

        $files = DB::table('table_hocphan_noidung_tailieu')
            ->where('id_noidung', $lessonId)
            ->get();

        $completion = DB::table('table_sinhvien_baihoc_hoanthanh')
            ->where('masv', $masv)
            ->where('hocphan_noidung_id', $lessonId)
            ->first();

        return [
            'lhp' => $lhp,
            'hocphan' => $hocphan,
            'lesson' => $lesson,
            'files' => $files,
            'completion' => $completion,
            'lhp_id' => $lhpId,
            'masv' => $masv,
        ];
    }

    /**
     * Toggle lesson completion state for a student and return the resulting status code.
     *
     * @param string $masv
     * @param mixed $lessonId
     *
     * @return int
     */
    public function toggleLessonCompletion(string $masv, $lessonId): int
    {
        $existing = DB::table('table_sinhvien_baihoc_hoanthanh')
            ->where('masv', $masv)
            ->where('hocphan_noidung_id', $lessonId)
            ->first();

        if ($existing) {
            if (2 == $existing->trang_thai) {
                DB::table('table_sinhvien_baihoc_hoanthanh')
                    ->where('id', $existing->id)
                    ->update(['trang_thai' => 0, 'completed_at' => null, 'updated_at' => now()]);

                return 0;
            }

            DB::table('table_sinhvien_baihoc_hoanthanh')
                ->where('id', $existing->id)
                ->update(['trang_thai' => 2, 'completed_at' => now(), 'updated_at' => now()]);

            return 2;
        }

        DB::table('table_sinhvien_baihoc_hoanthanh')->insert([
            'masv' => $masv,
            'hocphan_noidung_id' => $lessonId,
            'trang_thai' => 2,
            'completed_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return 2;
    }
}
