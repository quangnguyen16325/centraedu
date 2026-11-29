<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProgressFakeDataSeeder extends Seeder
{
    /**
     * Seed fake teaching content + attendance data so progress tracking has data to display.
     * 
     * Usage: php artisan db:seed --class=Database\\Seeders\\ProgressFakeDataSeeder
     */
    public function run(): void
    {
        $this->command->info('🎓 Seeding progress tracking demo data...');

        // 1. Get some existing LHP that have students enrolled
        $lhps = DB::table('table_lophocphan as lhp')
            ->join('table_svlophocphan as svlhp', 'svlhp.idlop', '=', 'lhp.id')
            ->leftJoin('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->leftJoin('table_giangvien as gv', 'lhp.id_gv', '=', 'gv.id')
            ->select('lhp.id', 'lhp.tenlop', 'lhp.tuan', 'lhp.id_gv', 'hp.tenhocphan')
            ->groupBy('lhp.id')
            ->havingRaw('COUNT(svlhp.masv) > 0')
            ->orderBy('lhp.id', 'desc')
            ->limit(10)
            ->get();

        if ($lhps->isEmpty()) {
            $this->command->warn('No LHP with enrolled students found. Skipping.');
            return;
        }

        $this->command->info("Found {$lhps->count()} LHP with students.");

        // Lesson content templates
        $lessonTemplates = [
            'Giới thiệu tổng quan học phần, phương pháp học, tài liệu tham khảo',
            'Chương 1: Các khái niệm cơ bản - Phần 1',
            'Chương 1: Các khái niệm cơ bản - Phần 2',
            'Chương 2: Phân tích và thiết kế - Phần 1',
            'Chương 2: Phân tích và thiết kế - Phần 2',
            'Chương 3: Triển khai và ứng dụng',
            'Chương 3: Thực hành và bài tập nhóm',
            'Chương 4: Nâng cao và mở rộng',
            'Chương 4: Case study và thảo luận',
            'Chương 5: Tổng hợp kiến thức',
            'Ôn tập giữa kỳ, giải đáp thắc mắc',
            'Kiểm tra giữa kỳ',
            'Chương 6: Chủ đề nâng cao',
            'Chương 6: Thực hành chuyên sâu',
            'Ôn tập cuối kỳ, tổng kết môn học',
        ];

        foreach ($lhps as $lhp) {
            $this->seedLhpContent($lhp, $lessonTemplates);
        }

        $this->command->info('✅ Progress fake data seeded successfully!');
    }

    private function seedLhpContent($lhp, array $lessonTemplates): void
    {
        $lhpId = $lhp->id;

        // Calculate total expected sessions from 'tuan' field
        $totalSessions = $this->calculateTotalSessions($lhp->tuan);
        if ($totalSessions < 1) $totalSessions = 15; // default

        // Determine how many sessions the GV has "taught" (60-90% of total)
        $taughtSessions = min($totalSessions, rand(
            (int)($totalSessions * 0.6),
            (int)($totalSessions * 0.9)
        ));
        if ($taughtSessions < 1) $taughtSessions = 1;

        // Check if lophocphan_noidung already has data
        $existingCount = DB::table('table_lophocphan_noidung')
            ->where('lhp_id', $lhpId)
            ->count();

        if ($existingCount >= $taughtSessions) {
            $this->command->line("  LHP #{$lhpId} ({$lhp->tenlop}): already has {$existingCount} records, skipping content.");
        } else {
            // Insert teaching content records
            $startDate = Carbon::now()->subWeeks($totalSessions);
            $insertData = [];
            for ($i = 0; $i < $taughtSessions; $i++) {
                $lessonDate = $startDate->copy()->addWeeks($i)->addHours(rand(7, 10));
                $insertData[] = [
                    'lhp_id' => $lhpId,
                    'noidung' => $lessonTemplates[$i % count($lessonTemplates)],
                    'ngaytao' => $lessonDate->format('Y-m-d H:i:s'),
                ];
            }
            // Remove existing and re-insert (clean seed)
            DB::table('table_lophocphan_noidung')->where('lhp_id', $lhpId)->delete();
            DB::table('table_lophocphan_noidung')->insert($insertData);
            $this->command->line("  LHP #{$lhpId} ({$lhp->tenlop}): inserted {$taughtSessions}/{$totalSessions} teaching sessions.");
        }

        // Get enrolled students
        $students = DB::table('table_svlophocphan')
            ->where('idlop', $lhpId)
            ->pluck('masv')
            ->toArray();

        if (empty($students)) return;

        // Seed attendance (vắng) data — each student misses 0‒3 sessions
        $taughtDates = DB::table('table_lophocphan_noidung')
            ->where('lhp_id', $lhpId)
            ->orderBy('ngaytao')
            ->pluck('ngaytao')
            ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
            ->unique()
            ->values()
            ->toArray();

        // Only insert if no existing attendance data
        $existingAttendance = DB::table('table_diemdanh')
            ->where('idlop', $lhpId)
            ->count();

        if ($existingAttendance == 0 && count($taughtDates) > 0) {
            $attendanceData = [];
            foreach ($students as $masv) {
                $absences = rand(0, min(3, count($taughtDates)));
                if ($absences > 0) {
                    $absentDates = array_rand(array_flip($taughtDates), $absences);
                    if (!is_array($absentDates)) $absentDates = [$absentDates];
                    foreach ($absentDates as $date) {
                        $attendanceData[] = [
                            'masv' => $masv,
                            'ngaynghi' => $date,
                            'idlop' => $lhpId,
                        ];
                    }
                }
            }
            if (!empty($attendanceData)) {
                DB::table('table_diemdanh')->insert($attendanceData);
                $absencesTotal = count($attendanceData);
                $this->command->line("    → Attendance: {$absencesTotal} absence records for " . count($students) . ' students.');
            }
        }

        // Seed official grades (if not already set) — give ~70-90% of students a grade
        $studentsWithoutGrades = DB::table('table_svlophocphan')
            ->where('idlop', $lhpId)
            ->whereNull('diemt10')
            ->pluck('masv')
            ->toArray();

        $gradedCount = 0;
        foreach ($studentsWithoutGrades as $masv) {
            if (rand(1, 100) <= 75) { // 75% chance of having a grade
                $score10 = round(rand(30, 100) / 10, 1); // 3.0 - 10.0
                $score4 = $this->convertTo4($score10);
                $letterGrade = $this->convertToLetter($score10);
                DB::table('table_svlophocphan')
                    ->where('idlop', $lhpId)
                    ->where('masv', $masv)
                    ->update([
                        'diemt10' => $score10,
                        'diemt4' => $score4,
                        'diemchu' => $letterGrade,
                    ]);
                $gradedCount++;
            }
        }
        if ($gradedCount > 0) {
            $this->command->line("    → Grades: {$gradedCount} students graded.");
        }
    }

    private function calculateTotalSessions(?string $tuan): int
    {
        if (empty($tuan)) return 15;
        $tuan = str_replace(', ', ',', $tuan);
        // Handle range format: "1->15"
        if (str_contains($tuan, '->')) {
            $parts = explode('->', $tuan);
            if (count($parts) == 2) {
                return max(1, (int)$parts[1] - (int)$parts[0] + 1);
            }
        }
        // Handle comma format: "1,2,3,5,6"
        if (str_contains($tuan, ',')) {
            return count(explode(',', $tuan));
        }
        return max(1, (int)$tuan);
    }

    private function convertTo4(float $score10): float
    {
        if ($score10 >= 8.5) return 4.0;
        if ($score10 >= 8.0) return 3.5;
        if ($score10 >= 7.0) return 3.0;
        if ($score10 >= 6.5) return 2.5;
        if ($score10 >= 5.5) return 2.0;
        if ($score10 >= 5.0) return 1.5;
        if ($score10 >= 4.0) return 1.0;
        return 0.0;
    }

    private function convertToLetter(float $score10): string
    {
        if ($score10 >= 8.5) return 'A';
        if ($score10 >= 8.0) return 'B+';
        if ($score10 >= 7.0) return 'B';
        if ($score10 >= 6.5) return 'C+';
        if ($score10 >= 5.5) return 'C';
        if ($score10 >= 5.0) return 'D+';
        if ($score10 >= 4.0) return 'D';
        return 'F';
    }
}
