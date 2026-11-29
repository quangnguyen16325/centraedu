<?php

namespace App\Console\Commands;

use App\Constants\CenterClassAssignmentConstants;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CenterAiAnalyze extends Command
{
    protected $signature = 'center:ai-analyze {--dry-run : Show alerts without saving}';

    protected $description = 'Run AI analysis rules to generate alerts for the training center';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $dryRun = (bool)$this->option('dry-run');
        $alerts = [];
        $activeStatus = CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE;
        $isSqlite = 'sqlite' === DB::getDriverName();

        $this->info('🤖 Running AI analysis...');

        // Rule 1: At-Risk Student (attendance < 60%)
        $this->info('  → Rule 1: At-risk students...');
        try {
            $studentsQuery = DB::table('table_center_sv_lophocphan AS sl')
                ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id');

            if ($isSqlite) {
                $studentsQuery->leftJoin('table_sinhvien AS sv', 'sl.masv', '=', 'sv.masv')
                    ->select('sl.masv', 'sl.center_lhp_id', 'l.ten_lop', DB::raw("TRIM(COALESCE(sv.hodem, '') || ' ' || COALESCE(sv.ten, '')) AS ho_ten"));
            } else {
                $studentsQuery->leftJoin('table_sinhvien AS sv', DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
                    ->select('sl.masv', 'sl.center_lhp_id', 'l.ten_lop', DB::raw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,'')) AS ho_ten"));
            }

            $students = $studentsQuery
                ->where('sl.trang_thai', $activeStatus)
                ->get();

            $classIds = $students->pluck('center_lhp_id')->unique()->values()->all();
            $sessionsByClass = empty($classIds)
                ? []
                : DB::table('table_center_online_session')
                    ->whereIn('center_lhp_id', $classIds)
                    ->where('trang_thai', 'da_hoc')
                    ->select('center_lhp_id', DB::raw('COUNT(*) AS total'))
                    ->groupBy('center_lhp_id')
                    ->pluck('total', 'center_lhp_id')
                    ->all();

            $attendedByKey = [];

            if (!empty($classIds)) {
                $attendedRows = DB::table('table_center_diemdanh')
                    ->whereIn('center_lhp_id', $classIds)
                    ->where('trang_thai', 'present')
                    ->select('center_lhp_id', 'masv', DB::raw('COUNT(*) AS total'))
                    ->groupBy('center_lhp_id', 'masv')
                    ->get();

                foreach ($attendedRows as $row) {
                    $attendedByKey[(int)$row->center_lhp_id . '|' . strtolower((string)$row->masv)] = (int)$row->total;
                }
            }

            foreach ($students as $s) {
                $totalSessions = (int)($sessionsByClass[$s->center_lhp_id] ?? 0);

                if ($totalSessions < 3) {
                    continue;
                }

                $attended = (int)($attendedByKey[(int)$s->center_lhp_id . '|' . strtolower((string)$s->masv)] ?? 0);
                $rate = round($attended / $totalSessions * 100);

                if ($rate < 60) {
                    $alerts[] = [
                        'alert_type' => 'at_risk_student',
                        'severity' => $rate < 40 ? 'critical' : 'warning',
                        'target_type' => 'student',
                        'target_id' => $s->masv,
                        'title' => "HV {$s->ho_ten} ({$s->masv}) — Điểm danh thấp {$rate}%",
                        'description' => "Học viên tại lớp {$s->ten_lop} chỉ tham gia {$attended}/{$totalSessions} buổi ({$rate}%). Cần can thiệp sớm.",
                        'data_snapshot' => json_encode(['masv' => $s->masv, 'lhp_id' => $s->center_lhp_id, 'attended' => $attended, 'total' => $totalSessions, 'rate' => $rate]),
                    ];
                }
            }
        } catch (Exception $e) {
            $this->warn("  ✗ Rule 1 error: {$e->getMessage()}");
        }

        // Rule 2: Failing Student (avg exam < 4.0)
        $this->info('  → Rule 2: Failing students...');
        try {
            $failing = DB::table('table_center_exam_attempt')
                ->select('masv', DB::raw('AVG(score) AS avg_score'), DB::raw('COUNT(*) AS attempts'))
                ->where('status', 'submitted')
                ->groupBy('masv')
                ->having(DB::raw('AVG(score)'), '<', 4.0)
                ->having(DB::raw('COUNT(*)'), '>=', 2)
                ->get();

            foreach ($failing as $f) {
                $alerts[] = [
                    'alert_type' => 'failing_student',
                    'severity' => 'critical',
                    'target_type' => 'student',
                    'target_id' => $f->masv,
                    'title' => "HV {$f->masv} — Điểm thi trung bình thấp " . round($f->avg_score, 1),
                    'description' => "Điểm trung bình qua {$f->attempts} bài thi là " . round($f->avg_score, 1) . '/10. Cần hỗ trợ học tập.',
                    'data_snapshot' => json_encode(['masv' => $f->masv, 'avg_score' => $f->avg_score, 'attempts' => $f->attempts]),
                ];
            }
        } catch (Exception $e) {
            $this->warn("  ✗ Rule 2 error: {$e->getMessage()}");
        }

        // Rule 3: Low Attendance Class (avg < 70% in last 2 weeks)
        $this->info('  → Rule 3: Low attendance classes...');
        try {
            $twoWeeksAgo = Carbon::now()->subWeeks(2)->toDateString();
            $classes = DB::table('table_center_lophocphan')->whereNull('deleted_at')->get();
            $allClassIds = $classes->pluck('id')->all();

            $recentSessionsByClass = empty($allClassIds)
                ? []
                : DB::table('table_center_online_session')
                    ->whereIn('center_lhp_id', $allClassIds)
                    ->where('trang_thai', 'da_hoc')
                    ->where('ngay_hoc', '>=', $twoWeeksAgo)
                    ->select('center_lhp_id', DB::raw('COUNT(*) AS total'))
                    ->groupBy('center_lhp_id')
                    ->pluck('total', 'center_lhp_id')
                    ->all();

            $activeStudentsByClass = empty($allClassIds)
                ? []
                : DB::table('table_center_sv_lophocphan')
                    ->whereIn('center_lhp_id', $allClassIds)
                    ->where('trang_thai', $activeStatus)
                    ->select('center_lhp_id', DB::raw('COUNT(*) AS total'))
                    ->groupBy('center_lhp_id')
                    ->pluck('total', 'center_lhp_id')
                    ->all();

            $recentAttendanceByClass = empty($allClassIds)
                ? []
                : DB::table('table_center_diemdanh')
                    ->whereIn('center_lhp_id', $allClassIds)
                    ->where('trang_thai', 'present')
                    ->where('ngay', '>=', $twoWeeksAgo)
                    ->select('center_lhp_id', DB::raw('COUNT(*) AS total'))
                    ->groupBy('center_lhp_id')
                    ->pluck('total', 'center_lhp_id')
                    ->all();

            foreach ($classes as $c) {
                $totalSessions = (int)($recentSessionsByClass[$c->id] ?? 0);

                if ($totalSessions < 2) {
                    continue;
                }

                $totalStudents = (int)($activeStudentsByClass[$c->id] ?? 0);

                if (0 === $totalStudents) {
                    continue;
                }

                $totalAttendance = (int)($recentAttendanceByClass[$c->id] ?? 0);
                $expected = $totalSessions * $totalStudents;
                $rate = $expected > 0 ? round($totalAttendance / $expected * 100) : 100;

                if ($rate < 70) {
                    $alerts[] = [
                        'alert_type' => 'low_attendance_class',
                        'severity' => 'warning',
                        'target_type' => 'class',
                        'target_id' => (string)$c->id,
                        'title' => "Lớp {$c->ten_lop} — Tỷ lệ điểm danh thấp {$rate}%",
                        'description' => "Tỷ lệ điểm danh 2 tuần qua: {$rate}% ({$totalAttendance}/{$expected}). Cần xem xét.",
                        'data_snapshot' => json_encode(['lhp_id' => $c->id, 'rate' => $rate, 'attendance' => $totalAttendance, 'expected' => $expected]),
                    ];
                }
            }
        } catch (Exception $e) {
            $this->warn("  ✗ Rule 3 error: {$e->getMessage()}");
        }

        // Rule 4: Instructor Overload (> 30 hours in current week)
        $this->info('  → Rule 4: Instructor overload...');
        try {
            $weekStart = Carbon::now()->startOfWeek()->toDateString();
            $weekEnd = Carbon::now()->endOfWeek()->toDateString();

            if (!$isSqlite) {
                $gvLoad = DB::table('table_center_online_session AS s')
                    ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
                    ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
                    ->whereBetween('s.ngay_hoc', [$weekStart, $weekEnd])
                    ->select('gv.id AS gv_id', DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) AS ho_ten"), DB::raw('COUNT(*) AS sessions'), DB::raw('SUM(TIMESTAMPDIFF(HOUR, s.gio_bat_dau, s.gio_ket_thuc)) AS total_hours'))
                    ->groupBy('gv.id', 'gv.hodem', 'gv.ten')
                    ->having('total_hours', '>', 30)
                    ->get();

                foreach ($gvLoad as $g) {
                    $alerts[] = [
                        'alert_type' => 'instructor_overload',
                        'severity' => 'info',
                        'target_type' => 'instructor',
                        'target_id' => (string)($g->gv_id ?? 0),
                        'title' => "GV {$g->ho_ten} — Quá tải {$g->total_hours}h tuần này",
                        'description' => "{$g->sessions} buổi, {$g->total_hours} giờ trong tuần. Đề xuất điều phối lại lịch.",
                        'data_snapshot' => json_encode(['gv_id' => $g->gv_id, 'sessions' => $g->sessions, 'hours' => $g->total_hours]),
                    ];
                }
            }
        } catch (Exception $e) {
            $this->warn("  ✗ Rule 4 error: {$e->getMessage()}");
        }

        // Rule 5: Enrollment Drop (weekly new registrations down > 40% vs 4-week avg)
        $this->info('  → Rule 5: Enrollment drop...');
        try {
            $thisWeek = DB::table('table_center_sv_lophocphan')
                ->where('created_at', '>=', Carbon::now()->startOfWeek())
                ->count();

            $fourWeekAvg = DB::table('table_center_sv_lophocphan')
                ->where('created_at', '>=', Carbon::now()->subWeeks(4)->startOfWeek())
                ->where('created_at', '<', Carbon::now()->startOfWeek())
                ->count();
            $weeklyAvg = $fourWeekAvg / 4;

            if ($weeklyAvg > 5 && $thisWeek < $weeklyAvg * 0.6) {
                $dropPct = round((1 - $thisWeek / $weeklyAvg) * 100);
                $alerts[] = [
                    'alert_type' => 'enrollment_drop',
                    'severity' => 'info',
                    'target_type' => 'system',
                    'target_id' => 'enrollment',
                    'title' => "Đăng ký giảm {$dropPct}% so với TB 4 tuần",
                    'description' => "Tuần này: {$thisWeek} đăng ký mới vs TB {$weeklyAvg}/tuần. Cần xem xét chiến lược tuyển sinh.",
                    'data_snapshot' => json_encode(['this_week' => $thisWeek, 'weekly_avg' => $weeklyAvg, 'drop_pct' => $dropPct]),
                ];
            }
        } catch (Exception $e) {
            $this->warn("  ✗ Rule 5 error: {$e->getMessage()}");
        }

        // Rule 6: Inactive Student (no progress in 14+ days while enrolled)
        $this->info('  → Rule 6: Inactive students...');
        try {
            $fourteenDaysAgo = Carbon::now()->subDays(14);
            $activeStudents = DB::table('table_center_sv_lophocphan')
                ->where('trang_thai', $activeStatus)
                ->select('masv', 'center_lhp_id')
                ->get();

            $activeMasvs = $activeStudents->pluck('masv')->unique()->values()->all();
            $lastActivityByMasv = [];

            if (!empty($activeMasvs)) {
                $progressRows = DB::table('table_center_progress')
                    ->whereIn('masv', $activeMasvs)
                    ->select('masv', DB::raw('MAX(updated_at) AS last_activity'))
                    ->groupBy('masv')
                    ->get();

                foreach ($progressRows as $row) {
                    $lastActivityByMasv[strtolower((string)$row->masv)] = $row->last_activity;
                }
            }

            foreach ($activeStudents as $s) {
                $lastActivity = $lastActivityByMasv[strtolower((string)$s->masv)] ?? null;

                if ($lastActivity && Carbon::parse($lastActivity)->lt($fourteenDaysAgo)) {
                    $days = Carbon::parse($lastActivity)->diffInDays(Carbon::now());
                    $alerts[] = [
                        'alert_type' => 'inactive_student',
                        'severity' => 'warning',
                        'target_type' => 'student',
                        'target_id' => $s->masv,
                        'title' => "HV {$s->masv} — Không hoạt động {$days} ngày",
                        'description' => 'Hoạt động cuối: ' . Carbon::parse($lastActivity)->format('d/m/Y') . '. Vẫn đang enrolled nhưng không có tiến độ mới.',
                        'data_snapshot' => json_encode(['masv' => $s->masv, 'last_activity' => $lastActivity, 'inactive_days' => $days]),
                    ];
                }
            }
        } catch (Exception $e) {
            $this->warn("  ✗ Rule 6 error: {$e->getMessage()}");
        }

        // Summary
        $this->info('');
        $this->info('📊 Analysis complete: ' . count($alerts) . ' alerts generated');
        $criticals = collect($alerts)->where('severity', 'critical')->count();
        $warnings = collect($alerts)->where('severity', 'warning')->count();
        $infos = collect($alerts)->where('severity', 'info')->count();
        $this->info("   🔴 Critical: {$criticals}  ⚠️ Warning: {$warnings}  ℹ️ Info: {$infos}");

        if ($dryRun) {
            $this->warn('   [DRY RUN] No alerts saved.');

            foreach ($alerts as $a) {
                $icon = 'critical' === $a['severity'] ? '🔴' : ('warning' === $a['severity'] ? '⚠️' : 'ℹ️');
                $this->line("   {$icon} {$a['title']}");
            }

            return self::SUCCESS;
        }

        // Deduplicate: skip alerts that match existing unresolved alerts
        $saved = 0;

        foreach ($alerts as $a) {
            $exists = DB::table('table_center_ai_alerts')
                ->where('alert_type', $a['alert_type'])
                ->where('target_type', $a['target_type'])
                ->where('target_id', $a['target_id'])
                ->where('is_resolved', false)
                ->exists();

            if (!$exists) {
                DB::table('table_center_ai_alerts')->insert(array_merge($a, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
                $saved++;
            }
        }

        $this->info("   ✅ Saved {$saved} new alerts (skipped " . (count($alerts) - $saved) . ' duplicates)');

        return self::SUCCESS;
    }
}
