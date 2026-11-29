<?php

namespace App\Handler\Admin;

use App\Helpers\NamHocHelper;
use Exception;
use Illuminate\Support\Facades\DB;

class ProgressHandler
{
    /**
     * Build teaching and attendance progress overview by class section or by student.
     *
     * @param string $mode
     * @param string $search
     * @param mixed $selectedNamhoc
     *
     * @return array
     */
    public function getIndexData(string $mode, string $search, $selectedNamhoc): array
    {
        $namhocList = DB::table('table_namhoc_hocky')->orderBy('id', 'desc')->get();

        if (!$selectedNamhoc) {
            try {
                $nh = NamHocHelper::getPreferredNamHoc();
                $selectedNamhoc = $nh->id ?? null;
            } catch (Exception $e) {
                // Fallback to unfiltered when active term lookup fails.
            }
        }

        if ('student' === $mode && $search) {
            $studentData = $this->getStudentProgressData($search, $selectedNamhoc);

            if (!$studentData) {
                return ['view' => 'not_found', 'masv' => $search];
            }

            return ['view' => 'admincp.progress.student', 'data' => $studentData];
        }

        $query = DB::table('table_lophocphan as lhp')
            ->leftJoin('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->leftJoin('table_giangvien as gv', 'lhp.id_gv', '=', 'gv.id')
            ->select(
                'lhp.id',
                'lhp.tenlop',
                'lhp.id_hocphan',
                'hp.tenhocphan',
                'hp.mahocphan',
                DB::raw("CONCAT(COALESCE(gv.chucdanh,''), ' ', COALESCE(gv.hodem,''), ' ', COALESCE(gv.ten,'')) as ten_gv")
            );

        if ($selectedNamhoc) {
            $query->where('lhp.namhoc', $selectedNamhoc);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('lhp.tenlop', 'LIKE', "%{$search}%")
                    ->orWhere('hp.tenhocphan', 'LIKE', "%{$search}%")
                    ->orWhere('hp.mahocphan', 'LIKE', "%{$search}%");
            });
        }

        $classes = $query->orderBy('lhp.id', 'desc')->paginate(20);

        $classIds = $classes->pluck('id')->toArray();
        $hocphanIds = $classes->pluck('id_hocphan')->filter()->unique()->toArray();

        $studentCounts = collect();

        if (!empty($classIds)) {
            $studentCounts = DB::table('table_svlophocphan')
                ->whereIn('idlop', $classIds)
                ->groupBy('idlop')
                ->selectRaw('idlop, COUNT(*) as cnt')
                ->pluck('cnt', 'idlop');
        }

        $syllabusCountByLhp = collect();
        $syllabusCountByHp = collect();

        if (!empty($classIds)) {
            $syllabusCountByLhp = DB::table('table_hocphan_noidung')
                ->whereIn('id_lhp', $classIds)
                ->groupBy('id_lhp')
                ->selectRaw('id_lhp, COUNT(*) as cnt')
                ->pluck('cnt', 'id_lhp');
        }

        if (!empty($hocphanIds)) {
            $syllabusCountByHp = DB::table('table_hocphan_noidung')
                ->whereIn('id_hocphan', $hocphanIds)
                ->groupBy('id_hocphan')
                ->selectRaw('id_hocphan, COUNT(*) as cnt')
                ->pluck('cnt', 'id_hocphan');
        }

        $taughtCounts = collect();

        if (!empty($classIds)) {
            $taughtCounts = DB::table('table_lophocphan_noidung')
                ->whereIn('lhp_id', $classIds)
                ->groupBy('lhp_id')
                ->selectRaw('lhp_id, COUNT(DISTINCT DATE(ngaytao)) as cnt')
                ->pluck('cnt', 'lhp_id');
        }

        $attendanceStats = collect();

        if (!empty($classIds)) {
            $attendanceStats = DB::table('table_diemdanh')
                ->whereIn('idlop', $classIds)
                ->groupBy('idlop')
                ->selectRaw('idlop, COUNT(*) as total_absences, COUNT(DISTINCT masv) as students_absent')
                ->get()
                ->keyBy('idlop');
        }

        $examCounts = collect();

        if (!empty($hocphanIds)) {
            $examCounts = DB::table('table_exam')
                ->whereIn('hocphan_id', $hocphanIds)
                ->groupBy('hocphan_id')
                ->selectRaw('hocphan_id, COUNT(*) as cnt')
                ->pluck('cnt', 'hocphan_id');
        }

        $hasGrades = collect();

        if (!empty($classIds)) {
            $hasGrades = DB::table('table_svlophocphan')
                ->whereIn('idlop', $classIds)
                ->whereNotNull('diemt10')
                ->groupBy('idlop')
                ->selectRaw('idlop, COUNT(*) as graded')
                ->pluck('graded', 'idlop');
        }

        $totalClasses = $classes->total();
        $avgTeaching = 0;
        $avgAttendance = 0;
        $examCoverage = 0;

        if (count($classIds) > 0) {
            $teachingPcts = [];

            foreach ($classes as $class) {
                $totalS = $this->getSyllabusCount($class->id, $class->id_hocphan, $syllabusCountByLhp, $syllabusCountByHp);
                $taught = $taughtCounts[$class->id] ?? 0;

                if ($totalS > 0) {
                    $teachingPcts[] = min(100, ($taught / $totalS) * 100);
                }
            }

            $avgTeaching = count($teachingPcts) > 0 ? round(array_sum($teachingPcts) / count($teachingPcts)) : 0;

            $attendPcts = [];

            foreach ($classes as $class) {
                $totalS = $this->getSyllabusCount($class->id, $class->id_hocphan, $syllabusCountByLhp, $syllabusCountByHp);
                $svCount = $studentCounts[$class->id] ?? 0;
                $absences = isset($attendanceStats[$class->id]) ? $attendanceStats[$class->id]->total_absences : 0;

                if ($totalS > 0 && $svCount > 0) {
                    $pct = 100 - (($absences / ($svCount * $totalS)) * 100);
                    $attendPcts[] = max(0, $pct);
                }
            }

            $avgAttendance = count($attendPcts) > 0 ? round(array_sum($attendPcts) / count($attendPcts)) : 100;

            $withGrades = count(array_filter($classIds, fn ($id) => ($hasGrades[$id] ?? 0) > 0));
            $examCoverage = round(($withGrades / count($classIds)) * 100);
        }

        return [
            'view' => 'admincp.progress.index',
            'data' => compact(
                'classes',
                'studentCounts',
                'examCounts',
                'taughtCounts',
                'syllabusCountByLhp',
                'syllabusCountByHp',
                'attendanceStats',
                'hasGrades',
                'mode',
                'search',
                'namhocList',
                'selectedNamhoc',
                'totalClasses',
                'avgTeaching',
                'avgAttendance',
                'examCoverage'
            ),
        ];
    }

    /**
     * Build detailed teaching, attendance, exam, and completion progress for a class section.
     *
     * @param int $lhpId
     *
     * @return array|null
     */
    public function getClassDetailData(int $lhpId): ?array
    {
        $lhp = DB::table('table_lophocphan as lhp')
            ->leftJoin('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->leftJoin('table_giangvien as gv', 'lhp.id_gv', '=', 'gv.id')
            ->where('lhp.id', $lhpId)
            ->select(
                'lhp.*',
                'hp.tenhocphan',
                'hp.id as hocphan_id',
                DB::raw("CONCAT(COALESCE(gv.chucdanh,''), ' ', COALESCE(gv.hodem,''), ' ', COALESCE(gv.ten,'')) as ten_gv")
            )
            ->first();

        if (!$lhp) {
            return null;
        }

        $syllabusLessons = DB::table('table_hocphan_noidung')
            ->where('id_lhp', $lhpId)
            ->orderBy('buoi')
            ->select('id', 'buoi', 'noidung_chuong')
            ->get();

        if ($syllabusLessons->isEmpty() && $lhp->hocphan_id) {
            $syllabusLessons = DB::table('table_hocphan_noidung')
                ->where('id_hocphan', $lhp->hocphan_id)
                ->orderBy('buoi')
                ->select('id', 'buoi', 'noidung_chuong')
                ->get();
        }

        $totalSessions = $syllabusLessons->count();

        $taughtSessions = DB::table('table_lophocphan_noidung')
            ->where('lhp_id', $lhpId)
            ->selectRaw('COUNT(DISTINCT DATE(ngaytao)) as cnt')
            ->value('cnt') ?? 0;

        $taughtDates = DB::table('table_lophocphan_noidung')
            ->where('lhp_id', $lhpId)
            ->orderBy('ngaytao')
            ->selectRaw('DATE(ngaytao) as teach_date, noidung')
            ->get();

        $students = DB::table('table_svlophocphan as svlhp')
            ->leftJoin('table_sinhvien as sv', 'svlhp.masv', '=', 'sv.masv')
            ->where('svlhp.idlop', $lhpId)
            ->select(
                'sv.masv',
                'sv.hodem',
                'sv.ten',
                'sv.email',
                'svlhp.diemt10',
                'svlhp.diemchu',
                'svlhp.diemt4'
            )
            ->orderBy('sv.masv')
            ->get();

        $masvList = $students->pluck('masv')->toArray();

        $absenceCounts = collect();

        if (!empty($masvList)) {
            $absenceCounts = DB::table('table_diemdanh')
                ->where('idlop', $lhpId)
                ->whereIn('masv', $masvList)
                ->groupBy('masv')
                ->selectRaw('masv, COUNT(*) as absences')
                ->pluck('absences', 'masv');
        }

        $examResults = collect();

        if (!empty($masvList) && $lhp->hocphan_id) {
            try {
                $examResults = DB::table('table_exam_attempt as ea')
                    ->join('table_exam as e', 'ea.exam_id', '=', 'e.id')
                    ->where('e.hocphan_id', $lhp->hocphan_id)
                    ->whereIn('ea.masv', $masvList)
                    ->whereIn('ea.status', ['submitted', 'graded'])
                    ->selectRaw('ea.masv, MAX(ea.score) as best_score, COUNT(*) as attempts')
                    ->groupBy('ea.masv')
                    ->get()
                    ->keyBy('masv');
            } catch (Exception $e) {
                // Optional exam tables may not exist in minimal environments.
            }
        }

        $lessonCompletions = collect();

        try {
            if (!empty($masvList)) {
                $lessonCompletions = DB::table('table_sv_baihoc_hoanthanh')
                    ->where('lophocphan_id', $lhpId)
                    ->whereIn('masv', $masvList)
                    ->selectRaw('masv, COUNT(*) as completed')
                    ->groupBy('masv')
                    ->pluck('completed', 'masv');
            }
        } catch (Exception $e) {
            // Optional completion table may not exist.
        }

        $totalLessons = DB::table('table_lophocphan_noidung')
            ->where('lhp_id', $lhpId)
            ->count();

        $teachingPct = $totalSessions > 0 ? round(($taughtSessions / $totalSessions) * 100) : 0;
        $totalStudents = $students->count();
        $gradedStudents = $students->where('diemt10', '!=', null)->count();
        $avgAbsences = $totalStudents > 0 ? round($absenceCounts->sum() / $totalStudents, 1) : 0;

        return compact(
            'lhp',
            'students',
            'examResults',
            'lessonCompletions',
            'totalLessons',
            'totalSessions',
            'taughtSessions',
            'taughtDates',
            'syllabusLessons',
            'absenceCounts',
            'teachingPct',
            'totalStudents',
            'gradedStudents',
            'avgAbsences'
        );
    }

    /**
     * Merge syllabus lessons and delivered sessions into a JSON payload for a class section.
     *
     * @param int $lhpId
     *
     * @return array|null
     */
    public function getSessionsPayload(int $lhpId): ?array
    {
        $lhp = DB::table('table_lophocphan as lhp')
            ->leftJoin('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->where('lhp.id', $lhpId)
            ->select('lhp.id', 'lhp.tenlop', 'lhp.id_hocphan', 'hp.tenhocphan')
            ->first();

        if (!$lhp) {
            return null;
        }

        $syllabus = DB::table('table_hocphan_noidung')
            ->where('id_lhp', $lhpId)
            ->orderBy('buoi')
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get();

        if ($syllabus->isEmpty() && $lhp->id_hocphan) {
            $syllabus = DB::table('table_hocphan_noidung')
                ->where('id_hocphan', $lhp->id_hocphan)
                ->orderBy('buoi')
                ->orderBy('thu_tu')
                ->orderBy('id')
                ->get();
        }

        $taughtRaw = DB::table('table_lophocphan_noidung')
            ->where('lhp_id', $lhpId)
            ->orderBy('ngaytao')
            ->select('id', 'noidung', 'ngaytao', 'hocphan_noidung_id')
            ->get();

        $taughtByDate = [];

        foreach ($taughtRaw as $row) {
            $date = date('Y-m-d', strtotime($row->ngaytao));

            if (!isset($taughtByDate[$date])) {
                $taughtByDate[$date] = ['contents' => [], 'noidung_ids' => []];
            }

            $taughtByDate[$date]['contents'][] = $row->noidung;

            if ($row->hocphan_noidung_id) {
                $taughtByDate[$date]['noidung_ids'][] = (int)$row->hocphan_noidung_id;
            }
        }

        $taughtByNoidungId = [];

        foreach ($taughtByDate as $date => $info) {
            foreach ($info['noidung_ids'] as $nid) {
                $taughtByNoidungId[$nid] = $date;
            }
        }

        $studentCount = DB::table('table_svlophocphan')->where('idlop', $lhpId)->count();

        $absencesByDate = [];
        $absences = DB::table('table_diemdanh')
            ->where('idlop', $lhpId)
            ->select('masv', 'ngaynghi')
            ->get();

        foreach ($absences as $absence) {
            $date = date('Y-m-d', strtotime($absence->ngaynghi));
            $absencesByDate[$date][] = $absence->masv;
        }

        $quizCounts = [];
        $allSyllabusIds = $syllabus->pluck('id')->toArray();

        if (!empty($allSyllabusIds)) {
            try {
                $quizCounts = DB::table('table_exam')
                    ->whereIn('noidung_id', $allSyllabusIds)
                    ->groupBy('noidung_id')
                    ->selectRaw('noidung_id, COUNT(*) as cnt')
                    ->pluck('cnt', 'noidung_id')
                    ->toArray();
            } catch (Exception $e) {
                // Optional column/table may not exist.
            }
        }

        $sessions = [];
        $usedDates = [];

        if ($syllabus->isNotEmpty()) {
            $taughtDates = array_keys($taughtByDate);
            $taughtIdx = 0;

            foreach ($syllabus as $index => $lesson) {
                $matchDate = null;
                $taughtContent = '';
                $absentList = [];
                $quizCount = $quizCounts[$lesson->id] ?? 0;

                if (isset($taughtByNoidungId[$lesson->id])) {
                    $matchDate = $taughtByNoidungId[$lesson->id];
                    $taughtContent = implode('; ', array_filter($taughtByDate[$matchDate]['contents']));
                    $usedDates[$matchDate] = true;
                } elseif ($taughtIdx < count($taughtDates)) {
                    $date = $taughtDates[$taughtIdx];

                    if (!isset($usedDates[$date])) {
                        $matchDate = $date;
                        $taughtContent = implode('; ', array_filter($taughtByDate[$date]['contents']));
                        $usedDates[$date] = true;
                        $taughtIdx++;
                    }
                }

                if ($matchDate) {
                    $absentList = $absencesByDate[$matchDate] ?? [];
                }

                $sessions[] = [
                    'stt' => $index + 1,
                    'date' => $matchDate ? date('d/m/Y', strtotime($matchDate)) : '',
                    'date_raw' => $matchDate ?? '',
                    'syllabus_title' => $lesson->noidung_chuong ?? '',
                    'taught_content' => $taughtContent,
                    'status' => $matchDate ? 'done' : 'pending',
                    'absent_count' => count($absentList),
                    'absent_students' => $absentList,
                    'quiz_count' => $quizCount,
                ];
            }

            foreach ($taughtByDate as $date => $info) {
                if (!isset($usedDates[$date])) {
                    $absentList = $absencesByDate[$date] ?? [];
                    $sessions[] = [
                        'stt' => count($sessions) + 1,
                        'date' => date('d/m/Y', strtotime($date)),
                        'date_raw' => $date,
                        'syllabus_title' => '',
                        'taught_content' => implode('; ', array_filter($info['contents'])),
                        'status' => 'extra',
                        'absent_count' => count($absentList),
                        'absent_students' => $absentList,
                        'quiz_count' => 0,
                    ];
                }
            }
        } else {
            $stt = 1;

            foreach ($taughtByDate as $date => $info) {
                $absentList = $absencesByDate[$date] ?? [];
                $sessions[] = [
                    'stt' => $stt++,
                    'date' => date('d/m/Y', strtotime($date)),
                    'date_raw' => $date,
                    'syllabus_title' => '',
                    'taught_content' => implode('; ', array_filter($info['contents'])),
                    'status' => 'done',
                    'absent_count' => count($absentList),
                    'absent_students' => $absentList,
                    'quiz_count' => 0,
                ];
            }
        }

        return [
            'lhp' => [
                'id' => $lhp->id,
                'tenlop' => $lhp->tenlop,
                'tenhocphan' => $lhp->tenhocphan,
            ],
            'syllabus_total' => $syllabus->count(),
            'taught_total' => count($taughtByDate),
            'student_count' => $studentCount,
            'sessions' => $sessions,
        ];
    }

    /**
     * Load student progress across enrolled classes for a student code.
     *
     * @param string $masv
     * @param mixed $selectedNamhoc
     *
     * @return array|null
     */
    private function getStudentProgressData(string $masv, $selectedNamhoc = null): ?array
    {
        $sv = DB::table('table_sinhvien')->where('masv', $masv)->first();

        if (!$sv) {
            return null;
        }

        $query = DB::table('table_svlophocphan as svlhp')
            ->leftJoin('table_lophocphan as lhp', 'svlhp.idlop', '=', 'lhp.id')
            ->leftJoin('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->leftJoin('table_giangvien as gv', 'lhp.id_gv', '=', 'gv.id')
            ->where('svlhp.masv', $masv)
            ->select(
                'lhp.id as lhp_id',
                'lhp.tenlop',
                'lhp.id_hocphan',
                'hp.tenhocphan',
                'hp.id as hocphan_id',
                'svlhp.diemt10',
                'svlhp.diemchu',
                'svlhp.diemt4',
                DB::raw("CONCAT(COALESCE(gv.chucdanh,''), ' ', COALESCE(gv.hodem,''), ' ', COALESCE(gv.ten,'')) as ten_gv")
            );

        if ($selectedNamhoc) {
            $query->where('lhp.namhoc', $selectedNamhoc);
        }

        $classes = $query->get();

        $lhpIds = $classes->pluck('lhp_id')->filter()->toArray();
        $hocphanIds = $classes->pluck('hocphan_id')->filter()->unique()->toArray();

        $absenceCounts = collect();

        if (!empty($lhpIds)) {
            $absenceCounts = DB::table('table_diemdanh')
                ->where('masv', $masv)
                ->whereIn('idlop', $lhpIds)
                ->groupBy('idlop')
                ->selectRaw('idlop, COUNT(*) as absences')
                ->pluck('absences', 'idlop');
        }

        $syllabusCountByLhp = collect();
        $syllabusCountByHp = collect();

        if (!empty($lhpIds)) {
            $syllabusCountByLhp = DB::table('table_hocphan_noidung')
                ->whereIn('id_lhp', $lhpIds)
                ->groupBy('id_lhp')
                ->selectRaw('id_lhp, COUNT(*) as cnt')
                ->pluck('cnt', 'id_lhp');
        }

        if (!empty($hocphanIds)) {
            $syllabusCountByHp = DB::table('table_hocphan_noidung')
                ->whereIn('id_hocphan', $hocphanIds)
                ->groupBy('id_hocphan')
                ->selectRaw('id_hocphan, COUNT(*) as cnt')
                ->pluck('cnt', 'id_hocphan');
        }

        $taughtCounts = collect();

        if (!empty($lhpIds)) {
            $taughtCounts = DB::table('table_lophocphan_noidung')
                ->whereIn('lhp_id', $lhpIds)
                ->groupBy('lhp_id')
                ->selectRaw('lhp_id, COUNT(DISTINCT DATE(ngaytao)) as cnt')
                ->pluck('cnt', 'lhp_id');
        }

        $examResults = collect();

        if (!empty($hocphanIds)) {
            try {
                $examResults = DB::table('table_exam_attempt as ea')
                    ->join('table_exam as e', 'ea.exam_id', '=', 'e.id')
                    ->where('ea.masv', $masv)
                    ->whereIn('ea.status', ['submitted', 'graded'])
                    ->whereIn('e.hocphan_id', $hocphanIds)
                    ->selectRaw('e.hocphan_id, MAX(ea.score) as best_score')
                    ->groupBy('e.hocphan_id')
                    ->pluck('best_score', 'hocphan_id');
            } catch (Exception $e) {
                // Optional exam tables may not exist.
            }
        }

        return compact(
            'sv',
            'classes',
            'examResults',
            'masv',
            'absenceCounts',
            'taughtCounts',
            'syllabusCountByLhp',
            'syllabusCountByHp'
        );
    }

    /**
     * Resolve syllabus lesson count with class-specific priority and course fallback.
     *
     * @param mixed $lhpId
     * @param mixed $hocphanId
     * @param mixed $byLhp
     * @param mixed $byHp
     *
     * @return int
     */
    private function getSyllabusCount($lhpId, $hocphanId, $byLhp, $byHp): int
    {
        if (isset($byLhp[$lhpId]) && $byLhp[$lhpId] > 0) {
            return (int)$byLhp[$lhpId];
        }

        return (int)($byHp[$hocphanId] ?? 0);
    }
}
