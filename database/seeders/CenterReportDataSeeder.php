<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CenterReportDataSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🌱 Seeding report data...');

        // Get existing data to build upon
        $classes = DB::table('table_center_lophocphan')->whereNull('deleted_at')->get();
        $enrollments = DB::table('table_center_sv_lophocphan')->get();
        $sessions = DB::table('table_center_online_session')->pluck('id', 'center_lhp_id')->toArray();
        $students = $enrollments->pluck('masv')->unique()->values();

        if ($classes->isEmpty()) {
            $this->command->warn('No classes found. Skipping.');
            return;
        }

        $this->command->info("  Found {$classes->count()} classes, {$enrollments->count()} enrollments, {$students->count()} students");

        // ── 1. Seed điểm danh (expand from 17 to ~2000) ──
        $this->command->info('  → Seeding điểm danh...');
        $ddInserts = [];
        foreach ($enrollments as $e) {
            // Get sessions for this class
            $classSessions = DB::table('table_center_online_session')
                ->where('center_lhp_id', $e->center_lhp_id)
                ->where('trang_thai', 'da_hoc')
                ->pluck('ngay_hoc')
                ->toArray();

            foreach ($classSessions as $ngay) {
                // Skip if already exists
                $exists = DB::table('table_center_diemdanh')
                    ->where('masv', $e->masv)
                    ->where('center_lhp_id', $e->center_lhp_id)
                    ->where('ngay', $ngay)
                    ->exists();
                if ($exists) continue;

                // 80% present, 10% late, 10% absent
                $rand = rand(1, 100);
                $status = $rand <= 80 ? 'present' : ($rand <= 90 ? 'late' : 'absent');

                $ddInserts[] = [
                    'masv' => $e->masv,
                    'center_lhp_id' => $e->center_lhp_id,
                    'ngay' => $ngay,
                    'trang_thai' => $status,
                    'ghi_chu' => null,
                    'created_at' => $ngay . ' 08:00:00',
                    'updated_at' => $ngay . ' 08:00:00',
                ];

                // Batch insert every 200
                if (count($ddInserts) >= 200) {
                    DB::table('table_center_diemdanh')->insert($ddInserts);
                    $ddInserts = [];
                }
            }
        }
        if (!empty($ddInserts)) DB::table('table_center_diemdanh')->insert($ddInserts);
        $this->command->info('    ✓ Điểm danh: ' . DB::table('table_center_diemdanh')->count());

        // ── 2. Seed progress (learning progress per student) ──
        $this->command->info('  → Seeding progress...');
        $existingProgress = DB::table('table_center_progress')->count();
        if ($existingProgress < 500) {
            $pInserts = [];
            foreach ($enrollments as $e) {
                // Get lessons for this class's program
                $programId = DB::table('table_center_lophocphan')->where('id', $e->center_lhp_id)->value('program_id');
                if (!$programId) continue;

                $lessons = DB::table('table_center_baigiang')
                    ->where('program_id', $programId)
                    ->where('is_active', 1)
                    ->pluck('id')
                    ->toArray();

                if (empty($lessons)) continue;

                $completedCount = rand(0, count($lessons));
                $completedLessons = array_rand(array_flip($lessons), min($completedCount, count($lessons)));
                if (!is_array($completedLessons)) $completedLessons = $completedLessons ? [$completedLessons] : [];

                foreach ($lessons as $lessonId) {
                    $exists = DB::table('table_center_progress')
                        ->where('masv', $e->masv)
                        ->where('content_id', $lessonId)
                        ->where('content_type', 'baigiang')
                        ->exists();
                    if ($exists) continue;

                    $completed = in_array($lessonId, $completedLessons);
                    $daysAgo = rand(1, 60);

                    $pInserts[] = [
                        'masv' => $e->masv,
                        'center_lhp_id' => $e->center_lhp_id,
                        'content_type' => 'baigiang',
                        'content_id' => $lessonId,
                        'completed' => $completed ? 1 : 0,
                        'progress_pct' => $completed ? 100 : rand(0, 95),
                        'last_accessed' => Carbon::now()->subDays(rand(0, $daysAgo)),
                        'created_at' => Carbon::now()->subDays($daysAgo),
                        'updated_at' => Carbon::now()->subDays(rand(0, $daysAgo)),
                    ];

                    if (count($pInserts) >= 200) {
                        DB::table('table_center_progress')->insert($pInserts);
                        $pInserts = [];
                    }
                }
            }
            if (!empty($pInserts)) DB::table('table_center_progress')->insert($pInserts);
        }
        $this->command->info('    ✓ Progress: ' . DB::table('table_center_progress')->count());

        // ── 3. Update enrollments with scores ──
        $this->command->info('  → Updating enrollment scores...');
        $enrollmentsNoScore = DB::table('table_center_sv_lophocphan')->whereNull('diem_cuoi_ky')->get();
        foreach ($enrollmentsNoScore as $e) {
            // 70% have scores
            if (rand(1, 100) <= 70) {
                $score = round(rand(20, 100) / 10, 1); // 2.0 - 10.0
                DB::table('table_center_sv_lophocphan')
                    ->where('id', $e->id)
                    ->update(['diem_cuoi_ky' => $score]);
            }
        }
        $this->command->info('    ✓ Updated scores');

        // ── 4. Seed vào muộn (expand) ──
        $this->command->info('  → Seeding vào muộn...');
        if (DB::table('table_center_vao_muon')->count() < 100) {
            $vmInserts = [];
            for ($i = 0; $i < 80; $i++) {
                $isGv = rand(0, 1);
                $daysAgo = rand(1, 60);
                $vmInserts[] = [
                    'doi_tuong' => $isGv ? 'gv' : 'hv',
                    'email_or_masv' => $isGv
                        ? (DB::table('table_giangvien')->inRandomOrder()->value('email') ?? 'gv@test.com')
                        : $students->random(),
                    'center_lhp_id' => $classes->random()->id,
                    'ngay' => Carbon::now()->subDays($daysAgo)->toDateString(),
                    'gio_vao' => sprintf('%02d:%02d:00', rand(8, 10), rand(5, 55)),
                    'gio_bat_dau' => sprintf('%02d:00:00', rand(7, 9)),
                    'muon_phut' => rand(5, 30),
                    'ly_do' => collect(['Kẹt xe', 'Quên giờ', 'Sự cố cá nhân', 'Mạng chậm', null])->random(),
                    'created_at' => Carbon::now()->subDays($daysAgo),
                    'updated_at' => Carbon::now()->subDays($daysAgo),
                ];
            }
            try {
                DB::table('table_center_vao_muon')->insert($vmInserts);
            } catch (\Exception $e) {
                $this->command->warn('    ✗ vao_muon insert error (column mismatch, seeding what we can)');
            }
        }
        $this->command->info('    ✓ Vào muộn: ' . DB::table('table_center_vao_muon')->count());

        // ── 5. Seed more bài tập nộp ──
        $this->command->info('  → Seeding bài tập nộp...');
        $baiTaps = DB::table('table_center_bai_tap')->pluck('id')->toArray();
        if (!empty($baiTaps) && DB::table('table_center_baitap_nop')->count() < 100) {
            $btInserts = [];
            foreach ($students->take(80) as $masv) {
                $bt = $baiTaps[array_rand($baiTaps)];
                $exists = DB::table('table_center_baitap_nop')->where('baitap_id', $bt)->where('masv', $masv)->exists();
                if ($exists) continue;

                $daysAgo = rand(1, 45);
                $diem = rand(0, 100) <= 70 ? round(rand(30, 100) / 10, 1) : null;
                $btInserts[] = [
                    'baitap_id' => $bt,
                    'masv' => $masv,
                    'noi_dung_bai_lam' => 'Bài làm của ' . $masv,
                    'file_dinh_kem' => null,
                    'diem' => $diem,
                    'nhan_xet' => $diem ? collect(['Tốt', 'Khá', 'Trung bình', 'Cần cải thiện'])->random() : null,
                    'ngay_nop' => Carbon::now()->subDays($daysAgo),
                    'ngay_cham' => $diem ? Carbon::now()->subDays(max(0, $daysAgo - 3)) : null,
                    'created_at' => Carbon::now()->subDays($daysAgo),
                    'updated_at' => Carbon::now()->subDays(max(0, $daysAgo - 3)),
                ];
            }
            if (!empty($btInserts)) {
                try {
                    DB::table('table_center_baitap_nop')->insert($btInserts);
                } catch (\Exception $e) {
                    $this->command->warn('    ✗ baitap_nop batch insert error, trying one-by-one...');
                    foreach ($btInserts as $row) {
                        try { DB::table('table_center_baitap_nop')->insert($row); } catch (\Exception $e2) {}
                    }
                }
            }
        }
        $this->command->info('    ✓ Bài tập nộp: ' . DB::table('table_center_baitap_nop')->count());

        // ── 6. Ensure GV is linked to classes ──
        $this->command->info('  → Linking GV to classes...');
        $gvIds = DB::table('table_giangvien')->pluck('id')->toArray();
        if (!empty($gvIds)) {
            $classesNoGv = DB::table('table_center_lophocphan')->whereNull('id_gv')->orWhere('id_gv', 0)->get();
            foreach ($classesNoGv as $c) {
                DB::table('table_center_lophocphan')
                    ->where('id', $c->id)
                    ->update(['id_gv' => $gvIds[array_rand($gvIds)]]);
            }
        }
        $this->command->info('    ✓ GV linked to classes');

        // ── 7. Ensure enrollment trang_thai is set properly ──
        $this->command->info('  → Fixing enrollment trang_thai...');
        DB::table('table_center_sv_lophocphan')
            ->where('trang_thai', 0)
            ->update(['trang_thai' => 'active']);
        DB::table('table_center_sv_lophocphan')
            ->where('trang_thai', 1)
            ->update(['trang_thai' => 'completed']);
        $this->command->info('    ✓ Fixed trang_thai');

        // ── 8. Ensure created_at on enrollments for trend chart ──
        $this->command->info('  → Spreading enrollment dates for trend chart...');
        $enrollmentsNoDate = DB::table('table_center_sv_lophocphan')->whereNull('created_at')->pluck('id')->toArray();
        foreach ($enrollmentsNoDate as $id) {
            $daysAgo = rand(1, 90);
            DB::table('table_center_sv_lophocphan')
                ->where('id', $id)
                ->update([
                    'created_at' => Carbon::now()->subDays($daysAgo),
                    'updated_at' => Carbon::now()->subDays(rand(0, $daysAgo)),
                ]);
        }
        $this->command->info('    ✓ Enrollment dates spread');

        $this->command->info('');
        $this->command->info('✅ Report data seeding complete!');
        $this->command->info('   Enrollments: ' . DB::table('table_center_sv_lophocphan')->count());
        $this->command->info('   Sessions: ' . DB::table('table_center_online_session')->count());
        $this->command->info('   Điểm danh: ' . DB::table('table_center_diemdanh')->count());
        $this->command->info('   Progress: ' . DB::table('table_center_progress')->count());
        $this->command->info('   Quiz attempts: ' . DB::table('table_center_quiz_attempt')->count());
        $this->command->info('   Exam attempts: ' . DB::table('table_center_exam_attempt')->count());
        $this->command->info('   Bài tập nộp: ' . DB::table('table_center_baitap_nop')->count());
        $this->command->info('   Vào muộn: ' . DB::table('table_center_vao_muon')->count());
    }
}
