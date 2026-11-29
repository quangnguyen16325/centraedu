<?php

namespace App\Handler\SV;

use Exception;
use Illuminate\Support\Facades\DB;

class SvProgressHandler
{
    /**
     * Build student learning progress dashboard data for the active term.
     *
     * @param string|null $masv
     * @param mixed $namhocId
     * @param mixed $hocky
     *
     * @return array
     */
    public function getDashboardData(?string $masv, $namhocId, $hocky): array
    {
        if (!$namhocId || !$hocky) {
            $hienhanh = DB::table('table_namhoc_hocky')->where('hienhanh', 1)->first();

            if ($hienhanh) {
                $namhocId = $namhocId ?: $hienhanh->id;
                $hocky = $hocky ?: $hienhanh->hocky;
            }
        }

        $query = DB::table('table_svlophocphan as svlhp')
            ->leftJoin('table_lophocphan as lhp', 'svlhp.idlop', '=', 'lhp.id')
            ->leftJoin('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->where('svlhp.masv', $masv)
            ->select('lhp.id as lhp_id', 'lhp.tenlop', 'hp.tenhocphan', 'hp.soTC', 'hp.mahocphan');

        if ($namhocId) {
            $query->where('lhp.namhoc', $namhocId);
        }

        if ($hocky) {
            if (2 == $hocky) {
                $query->whereIn('lhp.hocky', [2, 3]);
            } else {
                $query->where('lhp.hocky', $hocky);
            }
        }

        $enrolledClasses = $query->get();
        $lhpIds = $enrolledClasses->pluck('lhp_id')->filter()->toArray();

        $lessonCounts = [];

        if (!empty($lhpIds)) {
            $lessonCounts = DB::table('table_lophocphan_noidung')
                ->whereIn('lhp_id', $lhpIds)
                ->groupBy('lhp_id')
                ->selectRaw('lhp_id, COUNT(*) as total_lessons')
                ->pluck('total_lessons', 'lhp_id')
                ->toArray();
        }

        $lessonCompletions = [];

        try {
            if (!empty($lhpIds)) {
                $lessonCompletions = DB::table('table_sinhvien_baihoc_hoanthanh')
                    ->where('masv', $masv)
                    ->whereIn('lhp_id', $lhpIds)
                    ->groupBy('lhp_id')
                    ->selectRaw('lhp_id, COUNT(*) as completed')
                    ->pluck('completed', 'lhp_id')
                    ->toArray();
            }
        } catch (Exception $e) {
            // Optional table may not exist in all environments.
        }

        $examData = collect();

        if (!empty($lhpIds)) {
            $examData = DB::table('table_exam_attempt as ea')
                ->join('table_exam as e', 'ea.exam_id', '=', 'e.id')
                ->where('ea.masv', $masv)
                ->whereIn('ea.status', ['submitted', 'graded'])
                ->whereIn('e.lophocphan_id', $lhpIds)
                ->selectRaw('e.lophocphan_id, MAX(ea.score) as best_score, COUNT(*) as attempts')
                ->groupBy('e.lophocphan_id')
                ->get()
                ->keyBy('lophocphan_id');
        }

        $upcomingExams = DB::table('table_exam as e')
            ->whereIn('e.lophocphan_id', $lhpIds)
            ->where('e.status', 'published')
            ->where(function ($q) {
                $q->whereNull('e.end_time')->orWhere('e.end_time', '>', now());
            })
            ->leftJoin('table_lophocphan as lhp', 'e.lophocphan_id', '=', 'lhp.id')
            ->leftJoin('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->select('e.*', 'lhp.tenlop', 'hp.tenhocphan')
            ->orderBy('e.end_time', 'asc')
            ->limit(5)
            ->get();

        $classProgress = $enrolledClasses->map(function ($class) use ($lessonCounts, $lessonCompletions, $examData) {
            $lhpId = $class->lhp_id;
            $totalLessons = $lessonCounts[$lhpId] ?? 0;
            $completedLessons = $lessonCompletions[$lhpId] ?? 0;
            $lessonPercent = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
            $exam = $examData[$lhpId] ?? null;

            return (object)[
                'lhp_id' => $lhpId,
                'tenlop' => $class->tenlop,
                'tenhocphan' => $class->tenhocphan,
                'soTC' => $class->soTC,
                'total_lessons' => $totalLessons,
                'completed_lessons' => $completedLessons,
                'lesson_percent' => $lessonPercent,
                'best_score' => $exam ? $exam->best_score : null,
                'exam_attempts' => $exam ? $exam->attempts : 0,
            ];
        });

        $totalClasses = $enrolledClasses->count();
        $totalLessonsAll = array_sum($lessonCounts);
        $totalCompletedAll = array_sum($lessonCompletions);
        $overallPercent = $totalLessonsAll > 0 ? round(($totalCompletedAll / $totalLessonsAll) * 100) : 0;
        $avgExamScore = $examData->isNotEmpty() ? $examData->avg('best_score') : null;

        return compact(
            'classProgress',
            'upcomingExams',
            'totalClasses',
            'totalLessonsAll',
            'totalCompletedAll',
            'overallPercent',
            'avgExamScore'
        );
    }
}
