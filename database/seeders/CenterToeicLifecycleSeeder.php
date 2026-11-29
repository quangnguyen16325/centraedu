<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Seeds a full TOEIC English lifecycle: Program → Subjects → Classes → Lectures → Materials
 * → Quizzes → Exams → Quiz/Exam Questions → Attempts with realistic scores.
 * Also adds more data to existing programs.
 */
class CenterToeicLifecycleSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // ──────────────────────────────────────────────
        // 1) PROGRAM: Tiếng Anh TOEIC 550+
        // ──────────────────────────────────────────────
        $programId = DB::table('table_center_program')->insertGetId([
            'ten'        => 'Tiếng Anh TOEIC 550+ (3 học phần)',
            'mota'       => 'Chương trình đào tạo Tiếng Anh TOEIC chuẩn đầu ra 550 điểm, gồm 3 học phần: English 1 (Foundations), English 2 (Intermediate), English 3 (Advanced TOEIC). Phù hợp sinh viên chính quy cần đạt chuẩn ngoại ngữ.',
            'tags'       => 'toeic, english, ngoại ngữ, chuẩn đầu ra',
            'trang_thai' => 'dang_dien_ra',
            'created_by' => 'admin',
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $this->command->info("✅ Program: Tiếng Anh TOEIC 550+ (ID: {$programId})");

        // ──────────────────────────────────────────────
        // 2) SUBJECTS: Tiếng Anh 1, 2, 3
        // ──────────────────────────────────────────────
        $subjects = [
            ['ma' => 'ENG101', 'ten' => 'Tiếng Anh 1 — Foundations', 'tc' => 3, 'mota' => 'Nền tảng: Grammar, Vocabulary cơ bản, Listening Part 1-2, Reading cơ bản'],
            ['ma' => 'ENG201', 'ten' => 'Tiếng Anh 2 — Intermediate', 'tc' => 3, 'mota' => 'Trung cấp: Grammar nâng cao, Listening Part 3-4, Reading Part 5-7, Writing cơ bản'],
            ['ma' => 'ENG301', 'ten' => 'Tiếng Anh 3 — TOEIC Advanced', 'tc' => 3, 'mota' => 'Nâng cao: Full TOEIC Practice Test, Strategies, Speaking & Writing'],
        ];
        $subjectIds = [];
        foreach ($subjects as $s) {
            $subjectIds[] = DB::table('table_center_monhoc')->insertGetId([
                'ma_monhoc'   => $s['ma'],
                'ten_monhoc'  => $s['ten'],
                'mo_ta'       => $s['mota'],
                'so_tin_chi'  => $s['tc'],
                'so_tiet_ly_thuyet' => 30, 'so_tiet_thuc_hanh' => 15,
                'is_active'   => 1,
                'created_at'  => $now, 'updated_at' => $now,
            ]);
        }
        $this->command->info("✅ 3 Subjects created: ENG101, ENG201, ENG301");

        // ──────────────────────────────────────────────
        // 3) CLASSES: 2-3 sections per subject
        // ──────────────────────────────────────────────
        $classDefs = [
            ['ENG101-A', 'Tiếng Anh 1 — Lớp A (Sáng T2-T4)', 0, '2026-02-15', '2026-06-15', json_encode([['thu'=>'T2','gio_bat_dau'=>'07:00','gio_ket_thuc'=>'09:30'],['thu'=>'T4','gio_bat_dau'=>'07:00','gio_ket_thuc'=>'09:30']]), 'A201'],
            ['ENG101-B', 'Tiếng Anh 1 — Lớp B (Chiều T3-T5)', 0, '2026-02-15', '2026-06-15', json_encode([['thu'=>'T3','gio_bat_dau'=>'13:30','gio_ket_thuc'=>'16:00'],['thu'=>'T5','gio_bat_dau'=>'13:30','gio_ket_thuc'=>'16:00']]), 'B305'],
            ['ENG201-A', 'Tiếng Anh 2 — Lớp A (Sáng T2-T6)', 1, '2026-02-20', '2026-06-20', json_encode([['thu'=>'T2','gio_bat_dau'=>'09:30','gio_ket_thuc'=>'12:00'],['thu'=>'T6','gio_bat_dau'=>'07:00','gio_ket_thuc'=>'09:30']]), 'A301'],
            ['ENG201-B', 'Tiếng Anh 2 — Lớp B (Tối T3-T5)', 1, '2026-02-20', '2026-06-20', json_encode([['thu'=>'T3','gio_bat_dau'=>'18:00','gio_ket_thuc'=>'20:30'],['thu'=>'T5','gio_bat_dau'=>'18:00','gio_ket_thuc'=>'20:30']]), 'C101'],
            ['ENG201-C', 'Tiếng Anh 2 — Lớp C (Thứ 7)', 1, '2026-03-01', '2026-07-01', json_encode([['thu'=>'T7','gio_bat_dau'=>'08:00','gio_ket_thuc'=>'11:30']]), 'A201'],
            ['ENG301-A', 'Tiếng Anh 3 TOEIC — Lớp A (Sáng T3-T5)', 2, '2026-03-01', '2026-07-01', json_encode([['thu'=>'T3','gio_bat_dau'=>'07:00','gio_ket_thuc'=>'09:30'],['thu'=>'T5','gio_bat_dau'=>'07:00','gio_ket_thuc'=>'09:30']]), 'A401'],
            ['ENG301-B', 'Tiếng Anh 3 TOEIC — Lớp B (Tối T2-T4)', 2, '2026-03-01', '2026-07-01', json_encode([['thu'=>'T2','gio_bat_dau'=>'18:00','gio_ket_thuc'=>'20:30'],['thu'=>'T4','gio_bat_dau'=>'18:00','gio_ket_thuc'=>'20:30']]), 'B201'],
        ];
        $classIds = [];
        foreach ($classDefs as $c) {
            $classIds[] = DB::table('table_center_lophocphan')->insertGetId([
                'ten_lop'       => $c[1],
                'ma_lop'        => $c[0],
                'program_id'    => $programId,
                'id_hocphan'    => $subjectIds[$c[2]],
                'id_gv'         => rand(1, 9),
                'ngay_bat_dau'  => $c[3],
                'ngay_ket_thuc' => $c[4],
                'lich_hoc'      => $c[5],
                'phong'         => $c[6],
                'so_luong_toi_da' => rand(25, 40),
                'trang_thai'    => 'dang_hoc',
                'created_by'    => 'admin',
                'created_at'    => $now, 'updated_at' => $now,
            ]);
        }
        $this->command->info("✅ 7 Classes created (ENG101 x2, ENG201 x3, ENG301 x2)");

        // ──────────────────────────────────────────────
        // 4) LECTURES: ~120 bài giảng (video + audio)
        // ──────────────────────────────────────────────
        $lectureTemplates = [
            // ENG101
            [0, [
                ['Bài 1: English Alphabet & Phonics', 'video', 40],
                ['Bài 2: Greetings & Self-Introduction', 'video', 35],
                ['Bài 3: Numbers, Dates & Time Expressions', 'video', 38],
                ['Bài 4: Present Simple Tense', 'video', 45],
                ['Bài 5: Present Continuous Tense', 'video', 42],
                ['Bài 6: Past Simple Tense — Regular & Irregular Verbs', 'video', 50],
                ['Bài 7: Future Tenses (will/going to)', 'video', 44],
                ['Bài 8: Nouns, Articles & Determiners', 'video', 40],
                ['Bài 9: Adjectives & Adverbs', 'video', 38],
                ['Bài 10: Prepositions of Time & Place', 'video', 35],
                ['Bài 11: Listening Practice — TOEIC Part 1 (Photos)', 'audio', 30],
                ['Bài 12: Listening Practice — TOEIC Part 2 (Q&A)', 'audio', 32],
                ['Bài 13: Reading — Vocabulary for Workplace', 'video', 40],
                ['Bài 14: Reading — Short Passages & Emails', 'video', 45],
                ['Bài 15: Review & Mini Test — Units 1-14', 'video', 55],
            ]],
            // ENG201
            [1, [
                ['Bài 1: Perfect Tenses (Present/Past/Future)', 'video', 50],
                ['Bài 2: Passive Voice & Active Voice', 'video', 45],
                ['Bài 3: Conditional Sentences (If-clauses)', 'video', 48],
                ['Bài 4: Relative Clauses (who/which/that)', 'video', 42],
                ['Bài 5: Reported Speech & Indirect Questions', 'video', 46],
                ['Bài 6: Modal Verbs (can/could/may/might/must)', 'video', 40],
                ['Bài 7: Gerunds vs Infinitives', 'video', 38],
                ['Bài 8: Comparison (Comparative & Superlative)', 'video', 35],
                ['Bài 9: TOEIC Listening Part 3 — Conversations', 'audio', 40],
                ['Bài 10: TOEIC Listening Part 4 — Talks & Announcements', 'audio', 42],
                ['Bài 11: TOEIC Reading Part 5 — Incomplete Sentences', 'video', 50],
                ['Bài 12: TOEIC Reading Part 6 — Text Completion', 'video', 48],
                ['Bài 13: TOEIC Reading Part 7 — Single Passages', 'video', 55],
                ['Bài 14: TOEIC Reading Part 7 — Double Passages', 'video', 58],
                ['Bài 15: Vocabulary — Business & Office', 'video', 35],
                ['Bài 16: Vocabulary — Travel & Transportation', 'video', 32],
                ['Bài 17: Vocabulary — Shopping & Finance', 'video', 34],
                ['Bài 18: Practice Test — Listening Section Full', 'audio', 45],
                ['Bài 19: Practice Test — Reading Section Full', 'video', 75],
                ['Bài 20: Review & Strategy Summary', 'video', 60],
            ]],
            // ENG301
            [2, [
                ['Bài 1: TOEIC Test Format & Scoring Overview', 'video', 30],
                ['Bài 2: Advanced Listening — Part 1 Strategies', 'video', 40],
                ['Bài 3: Advanced Listening — Part 2 Strategies', 'video', 42],
                ['Bài 4: Advanced Listening — Part 3 Strategies', 'video', 45],
                ['Bài 5: Advanced Listening — Part 4 Strategies', 'video', 48],
                ['Bài 6: Full Listening Mock Test 1', 'audio', 45],
                ['Bài 7: Full Listening Mock Test 2', 'audio', 45],
                ['Bài 8: Advanced Reading — Part 5 Strategies', 'video', 50],
                ['Bài 9: Advanced Reading — Part 6 Strategies', 'video', 42],
                ['Bài 10: Advanced Reading — Part 7 Single', 'video', 55],
                ['Bài 11: Advanced Reading — Part 7 Double/Triple', 'video', 60],
                ['Bài 12: Full Reading Mock Test 1', 'video', 75],
                ['Bài 13: Full Reading Mock Test 2', 'video', 75],
                ['Bài 14: Time Management & Test-Day Tips', 'video', 25],
                ['Bài 15: Comprehensive Mock TOEIC — Full Test', 'video', 120],
            ]],
        ];

        $ytVideos = [
            'https://www.youtube.com/watch?v=6p9Il_j0zjc',
            'https://www.youtube.com/watch?v=s6DKRp2F-eg',
            'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'https://www.youtube.com/watch?v=JGwWNGJdvx8',
            'https://www.youtube.com/watch?v=kJQP7kiw5Fk',
        ];

        $lectureCount = 0;
        foreach ($lectureTemplates as [$subIdx, $lectures]) {
            // Assign to all classes of that subject
            $relClasses = array_filter(array_keys($classDefs), function ($k) use ($classDefs, $subIdx) {
                return $classDefs[$k][2] == $subIdx;
            });
            $firstClassId = $classIds[array_values($relClasses)[0]];

            foreach ($lectures as $sortOrder => $l) {
                DB::table('table_center_baigiang')->insert([
                    'ten'              => $l[0],
                    'mo_ta'            => "Nội dung chi tiết bài giảng: {$l[0]} — Chương trình TOEIC 550+",
                    'loai'             => $l[1],
                    'url'              => $l[1] === 'video' ? $ytVideos[array_rand($ytVideos)] : null,
                    'duration_minutes' => $l[2],
                    'monhoc_id'        => $subjectIds[$subIdx],
                    'program_id'       => $programId,
                    'center_lhp_id'    => $firstClassId,
                    'created_by'       => 'admin',
                    'view_count'       => rand(10, 500),
                    'is_active'        => 1,
                    'sort_order'       => $sortOrder + 1,
                    'created_at'       => $now->copy()->subDays(rand(1, 60)),
                    'updated_at'       => $now,
                ]);
                $lectureCount++;
            }
        }
        $this->command->info("✅ {$lectureCount} Lectures created");

        // ──────────────────────────────────────────────
        // 5) MATERIALS: ~80 tài liệu
        // ──────────────────────────────────────────────
        $matTypes = ['pdf', 'pptx', 'docx', 'xlsx'];
        $matTemplates = [
            [0, [
                'Giáo trình Tiếng Anh 1 — Grammar Essentials',
                'Bảng từ vựng cơ bản 500 từ TOEIC',
                'Handout — Pronunciation Guide',
                'Listening Scripts — Part 1 & 2',
                'Practice Worksheets — Tenses',
                'Slides — Greetings & Introduction',
                'Slides — Numbers & Time',
                'Slides — Articles & Determiners',
                'Mini Test — Units 1-7',
                'Mini Test — Units 8-14',
                'Answer Key — Mini Tests',
                'Flashcard Set — 200 Essential Words',
            ]],
            [1, [
                'Giáo trình Tiếng Anh 2 — Intermediate Grammar',
                'TOEIC Vocabulary 1000 Words (thematic)',
                'Listening Scripts — Part 3 & 4',
                'Reading Passages — Business Emails',
                'Reading Passages — Advertisements',
                'Reading Passages — News Articles',
                'Slides — Passive Voice',
                'Slides — Conditional Sentences',
                'Slides — Relative Clauses',
                'Worksheet — Part 5 Practice (100 questions)',
                'Worksheet — Part 6 Practice (50 questions)',
                'Worksheet — Part 7 Single Passage (30 sets)',
                'Practice Test 1 — Full Listening Section',
                'Practice Test 1 — Full Reading Section',
                'Answer Key + Explanation',
                'Vocabulary Thematic — Office & Business',
                'Vocabulary Thematic — Travel & Hotel',
            ]],
            [2, [
                'Giáo trình Tiếng Anh 3 — TOEIC Strategies',
                'Complete TOEIC Word List (2500 words)',
                'Mock Test 1 — Full Test Booklet',
                'Mock Test 1 — Answer Sheet',
                'Mock Test 2 — Full Test Booklet',
                'Mock Test 2 — Answer Sheet',
                'Listening Strategy Cards',
                'Reading Speed Practice — Timed Tests',
                'Part 5 Grammar Quick Reference',
                'Part 7 Reading Techniques',
                'Score Conversion Table',
                'Test-Day Checklist & Tips',
                'Slides — Time Management',
                'Final Review Summary — All Parts',
            ]],
        ];
        $matCount = 0;
        foreach ($matTemplates as [$subIdx, $mats]) {
            foreach ($mats as $m) {
                $type = $matTypes[array_rand($matTypes)];
                DB::table('table_center_tailieu')->insert([
                    'ten'            => $m,
                    'mo_ta'          => "Tài liệu học phần {$subjects[$subIdx]['ten']}",
                    'loai'           => $type,
                    'file_path'      => "/storage/center_tailieu/toeic/{$subjectIds[$subIdx]}/" . Str::slug($m) . ".{$type}",
                    'file_name'      => Str::slug($m) . ".{$type}",
                    'file_size'      => rand(200000, 8000000),
                    'monhoc_id'      => $subjectIds[$subIdx],
                    'program_id'     => $programId,
                    'uploaded_by'    => 'admin',
                    'download_count' => rand(5, 200),
                    'is_public'      => 1,
                    'created_at'     => $now->copy()->subDays(rand(1, 45)),
                    'updated_at'     => $now,
                ]);
                $matCount++;
            }
        }
        $this->command->info("✅ {$matCount} Materials created");

        // ──────────────────────────────────────────────
        // 6) QUIZZES: 3-5 per class
        // ──────────────────────────────────────────────
        $quizTitles = [
            0 => ['Quiz 1 — Grammar Basics', 'Quiz 2 — Vocabulary Test', 'Quiz 3 — Tenses Review', 'Quiz 4 — Listening Part 1-2', 'Mini Test — Midterm'],
            1 => ['Quiz 1 — Perfect Tenses', 'Quiz 2 — Passive & Conditionals', 'Quiz 3 — Vocabulary Business', 'Quiz 4 — Reading Part 5-6', 'Midterm Quiz'],
            2 => ['Mock Quiz — Listening Full', 'Mock Quiz — Reading Full', 'Strategy Quiz — Part 5', 'Final Review Quiz'],
        ];

        $quizQuestions = $this->getToeicQuizQuestions();
        $quizIds = [];
        foreach ($classIds as $ci => $cid) {
            $subIdx = $classDefs[$ci][2];
            $titles = $quizTitles[$subIdx];
            foreach ($titles as $qi => $title) {
                $qid = DB::table('table_center_quiz')->insertGetId([
                    'center_lhp_id'  => $cid,
                    'title'          => $title,
                    'description'    => "Quiz cho lớp {$classDefs[$ci][1]}",
                    'duration_minutes' => rand(15, 30),
                    'max_attempts'   => 3,
                    'pass_score'     => 5,
                    'status'         => 'published',
                    'is_active'      => 1,
                    'created_at'     => $now->copy()->subDays(rand(5, 30)),
                    'updated_at'     => $now,
                ]);
                $quizIds[] = $qid;

                // Add 8-12 questions per quiz
                $numQ = rand(8, 12);
                $pool = $quizQuestions[$subIdx];
                shuffle($pool);
                foreach (array_slice($pool, 0, $numQ) as $sortO => $q) {
                    DB::table('table_center_quiz_question')->insert([
                        'quiz_id'    => $qid,
                        'type'       => 'multiple_choice',
                        'content'    => json_encode($q),
                        'points'     => '1.00',
                        'sort_order' => $sortO + 1,
                        'created_at' => $now, 'updated_at' => $now,
                    ]);
                }
            }
        }
        $this->command->info("✅ " . count($quizIds) . " Quizzes created with questions");

        // ──────────────────────────────────────────────
        // 7) EXAMS: 1-2 per class
        // ──────────────────────────────────────────────
        $examTitles = [
            0 => ['Midterm Exam — Tiếng Anh 1', 'Final Exam — Tiếng Anh 1'],
            1 => ['Midterm Exam — Tiếng Anh 2', 'Final Exam — Tiếng Anh 2'],
            2 => ['Mock TOEIC — Midterm', 'Mock TOEIC — Final Exam'],
        ];
        $examIds = [];
        foreach ($classIds as $ci => $cid) {
            $subIdx = $classDefs[$ci][2];
            foreach ($examTitles[$subIdx] as $title) {
                $eid = DB::table('table_center_exam')->insertGetId([
                    'center_lhp_id'    => $cid,
                    'title'            => $title,
                    'description'      => "Bài thi chính thức — {$classDefs[$ci][1]}",
                    'duration_minutes' => rand(45, 90),
                    'max_attempts'     => 1,
                    'pass_score'       => 5,
                    'start_time'       => $now->copy()->subDays(rand(1, 20)),
                    'end_time'         => $now->copy()->addDays(rand(5, 30)),
                    'status'           => 'published',
                    'created_by'       => 'admin',
                    'is_active'        => 1,
                    'created_at'       => $now->copy()->subDays(rand(5, 25)),
                    'updated_at'       => $now,
                ]);
                $examIds[] = $eid;

                // 15-25 questions per exam
                $numQ = rand(15, 25);
                $pool = $quizQuestions[$subIdx];
                shuffle($pool);
                foreach (array_slice($pool, 0, $numQ) as $sortO => $q) {
                    DB::table('table_center_exam_question')->insert([
                        'exam_id'    => $eid,
                        'type'       => 'multiple_choice',
                        'content'    => json_encode($q),
                        'points'     => '1.00',
                        'sort_order' => $sortO + 1,
                        'created_at' => $now, 'updated_at' => $now,
                    ]);
                }
            }
        }
        $this->command->info("✅ " . count($examIds) . " Exams created with questions");

        // ──────────────────────────────────────────────
        // 8) STUDENT ATTEMPTS: ~600 quiz + ~300 exam
        // ──────────────────────────────────────────────
        $students = DB::table('table_sinhvien')->limit(50)->pluck('masv')->toArray();
        if (empty($students)) {
            $this->command->warn('⚠ No students found, skipping attempts');
            return;
        }

        $quizAttempts = [];
        foreach ($quizIds as $qid) {
            $numStudents = rand(10, min(20, count($students)));
            $shuffled = $students; shuffle($shuffled);
            foreach (array_slice($shuffled, 0, $numStudents) as $masv) {
                $totalQ = rand(8, 12);
                $correct = rand(2, $totalQ);
                $score = round(($correct / $totalQ) * 10, 2);
                $started = $now->copy()->subDays(rand(1, 30))->subHours(rand(0, 12));
                $quizAttempts[] = [
                    'quiz_id' => $qid, 'masv' => $masv,
                    'answers' => json_encode($this->randAnswers($totalQ)),
                    'score' => $score, 'correct_count' => $correct,
                    'total_questions' => $totalQ, 'status' => 'submitted',
                    'started_at' => $started,
                    'submitted_at' => $started->copy()->addMinutes(rand(8, 25)),
                    'created_at' => $started, 'updated_at' => $started,
                ];
            }
        }
        foreach (array_chunk($quizAttempts, 200) as $chunk) {
            DB::table('table_center_quiz_attempt')->insert($chunk);
        }
        $this->command->info("✅ " . count($quizAttempts) . " Quiz attempts seeded");

        $examAttempts = [];
        foreach ($examIds as $eid) {
            $numStudents = rand(12, min(25, count($students)));
            $shuffled = $students; shuffle($shuffled);
            foreach (array_slice($shuffled, 0, $numStudents) as $masv) {
                $totalQ = rand(15, 25);
                $correct = rand(4, $totalQ);
                $score = round(($correct / $totalQ) * 10, 2);
                $started = $now->copy()->subDays(rand(1, 20))->subHours(rand(0, 8));
                $examAttempts[] = [
                    'exam_id' => $eid, 'masv' => $masv,
                    'answers' => json_encode($this->randAnswers($totalQ)),
                    'score' => $score, 'correct_count' => $correct,
                    'total_questions' => $totalQ, 'status' => 'submitted',
                    'started_at' => $started,
                    'submitted_at' => $started->copy()->addMinutes(rand(30, 80)),
                    'created_at' => $started, 'updated_at' => $started,
                ];
            }
        }
        foreach (array_chunk($examAttempts, 200) as $chunk) {
            DB::table('table_center_exam_attempt')->insert($chunk);
        }
        $this->command->info("✅ " . count($examAttempts) . " Exam attempts seeded");

        // ──────────────────────────────────────────────
        // 9) BONUS: More lectures & materials for EXISTING programs
        // ──────────────────────────────────────────────
        $existingPrograms = DB::table('table_center_program')
            ->where('id', '!=', $programId)
            ->whereNull('deleted_at')
            ->pluck('id')->toArray();
        $existingSubjects = DB::table('table_center_monhoc')
            ->whereNotIn('id', $subjectIds)
            ->pluck('id')->toArray();
        $existingClasses = DB::table('table_center_lophocphan')
            ->whereNotIn('id', $classIds)
            ->whereNull('deleted_at')
            ->pluck('id')->toArray();

        $bonusLectures = [
            'Tổng quan ngữ pháp cơ bản', 'Từ vựng theo chủ đề — Giao tiếp hàng ngày',
            'Luyện nghe hội thoại ngắn', 'Reading: Email & Memo', 'Phát âm và ngữ điệu',
            'Từ loại & cách sử dụng', 'Cấu trúc câu phức', 'Luyện đọc hiểu đoạn văn',
            'Thực hành viết đoạn văn ngắn', 'Nghe hiểu bài nói dài', 'Ôn tập cuối kỳ',
            'Giới thiệu cấu trúc bài thi', 'Kỹ thuật làm bài Part 5', 'Luyện Part 7 chuyên sâu',
            'Từ vựng ngành CNTT', 'Từ vựng ngành du lịch', 'Giao tiếp tại nơi làm việc',
            'Thuyết trình bằng ngoại ngữ', 'Kỹ năng phỏng vấn tiếng Anh', 'Luyện viết thư từ',
        ];
        $bonusLectureCount = 0;
        foreach ($bonusLectures as $i => $title) {
            DB::table('table_center_baigiang')->insert([
                'ten'              => $title,
                'mo_ta'            => "Bài giảng bổ sung: {$title}",
                'loai'             => $i % 4 == 3 ? 'audio' : 'video',
                'url'              => $ytVideos[array_rand($ytVideos)],
                'duration_minutes' => rand(20, 60),
                'monhoc_id'        => !empty($existingSubjects) ? $existingSubjects[array_rand($existingSubjects)] : null,
                'program_id'       => !empty($existingPrograms) ? $existingPrograms[array_rand($existingPrograms)] : null,
                'center_lhp_id'    => !empty($existingClasses) ? $existingClasses[array_rand($existingClasses)] : null,
                'created_by'       => 'admin',
                'view_count'       => rand(5, 300),
                'is_active'        => 1,
                'sort_order'       => $i + 1,
                'created_at'       => $now->copy()->subDays(rand(1, 60)),
                'updated_at'       => $now,
            ]);
            $bonusLectureCount++;
        }

        $bonusMats = [
            'Bảng tổng kết ngữ pháp', 'Từ vựng N5-N4 tổng hợp', 'Flashcard 300 Kanji',
            'Listening Scripts TOPIK', 'Đề thi mẫu JLPT N3', 'Bảng chia động từ',
            'Bài tập đọc hiểu', 'Slides bài giảng tuần 1-4', 'Giáo trình chính',
            'Đề kiểm tra giữa kỳ', 'Đáp án kiểm tra giữa kỳ', 'Bài tập về nhà tuần 5',
            'Tài liệu tham khảo TOPIK II', 'Hướng dẫn viết luận', 'Mẫu câu giao tiếp',
            'Vocabulary Builder — 500 words', 'Grammar Cheatsheet', 'Pronunciation Guide',
            'Culture Notes — Japan/Korea', 'Project Guidelines',
        ];
        $bonusMatCount = 0;
        foreach ($bonusMats as $m) {
            $type = $matTypes[array_rand($matTypes)];
            DB::table('table_center_tailieu')->insert([
                'ten'            => $m,
                'mo_ta'          => "Tài liệu bổ sung cho trung tâm",
                'loai'           => $type,
                'file_path'      => '/storage/center_tailieu/bonus/' . Str::slug($m) . ".{$type}",
                'file_name'      => Str::slug($m) . ".{$type}",
                'file_size'      => rand(100000, 5000000),
                'monhoc_id'      => !empty($existingSubjects) ? $existingSubjects[array_rand($existingSubjects)] : null,
                'program_id'     => !empty($existingPrograms) ? $existingPrograms[array_rand($existingPrograms)] : null,
                'uploaded_by'    => 'admin',
                'download_count' => rand(3, 150),
                'is_public'      => 1,
                'created_at'     => $now->copy()->subDays(rand(1, 40)),
                'updated_at'     => $now,
            ]);
            $bonusMatCount++;
        }
        $this->command->info("✅ Bonus: {$bonusLectureCount} lectures + {$bonusMatCount} materials for existing programs");

        $this->command->info("\n🎉 DONE — Full TOEIC lifecycle seeded!");
    }

    private function randAnswers(int $total): array
    {
        $a = [];
        for ($i = 1; $i <= $total; $i++) $a[(string)$i] = [(string)rand(1, 4)];
        return $a;
    }

    /**
     * Returns pool of TOEIC-style questions per subject level
     */
    private function getToeicQuizQuestions(): array
    {
        return [
            // ENG101 — Foundations
            0 => [
                ['question' => 'Choose the correct form: "She _____ to school every day."', 'options' => ['go', 'goes', 'going', 'gone'], 'answer' => 1],
                ['question' => '"I _____ breakfast this morning."', 'options' => ['have', 'had', 'has', 'having'], 'answer' => 1],
                ['question' => 'Which is a noun?', 'options' => ['quickly', 'beautiful', 'happiness', 'run'], 'answer' => 2],
                ['question' => '"There _____ many people at the meeting."', 'options' => ['is', 'was', 'were', 'be'], 'answer' => 2],
                ['question' => 'What time _____ the meeting start?', 'options' => ['do', 'does', 'is', 'are'], 'answer' => 1],
                ['question' => '"He has _____ working here for 5 years."', 'options' => ['be', 'been', 'being', 'was'], 'answer' => 1],
                ['question' => 'Select the correct preposition: "I arrive _____ 8 AM."', 'options' => ['in', 'on', 'at', 'to'], 'answer' => 2],
                ['question' => '"They _____ to the office right now."', 'options' => ['drive', 'drives', 'are driving', 'drove'], 'answer' => 2],
                ['question' => 'Which sentence is correct?', 'options' => ['He don\'t like coffee.', 'He doesn\'t like coffee.', 'He not like coffee.', 'He isn\'t like coffee.'], 'answer' => 1],
                ['question' => '"The report _____ submitted yesterday."', 'options' => ['is', 'was', 'were', 'be'], 'answer' => 1],
                ['question' => 'Choose the plural: "child"', 'options' => ['childs', 'childen', 'children', 'child\'s'], 'answer' => 2],
                ['question' => '"We need _____ information."', 'options' => ['a', 'an', 'some', 'any'], 'answer' => 2],
                ['question' => 'Opposite of "expensive":', 'options' => ['cheap', 'rich', 'poor', 'free'], 'answer' => 0],
                ['question' => '"Please _____ the door."', 'options' => ['close', 'closes', 'closed', 'closing'], 'answer' => 0],
                ['question' => 'What does "deadline" mean?', 'options' => ['A dead line', 'Time limit', 'End of day', 'Finish line'], 'answer' => 1],
            ],
            // ENG201 — Intermediate
            1 => [
                ['question' => '"If I _____ rich, I would travel the world."', 'options' => ['am', 'was', 'were', 'be'], 'answer' => 2],
                ['question' => '"The letter _____ by the secretary."', 'options' => ['was written', 'wrote', 'has wrote', 'writing'], 'answer' => 0],
                ['question' => '"She asked me where I _____."', 'options' => ['live', 'lived', 'living', 'lives'], 'answer' => 1],
                ['question' => '"The man _____ car was stolen called the police."', 'options' => ['who', 'which', 'whose', 'whom'], 'answer' => 2],
                ['question' => '"You _____ finish the report by Friday."', 'options' => ['must', 'can', 'might', 'would'], 'answer' => 0],
                ['question' => '"I enjoy _____ in the morning."', 'options' => ['run', 'running', 'to run', 'ran'], 'answer' => 1],
                ['question' => '"This is _____ book I have ever read."', 'options' => ['the best', 'the better', 'more good', 'gooder'], 'answer' => 0],
                ['question' => '"Had I known, I _____ differently."', 'options' => ['would act', 'would have acted', 'will act', 'acted'], 'answer' => 1],
                ['question' => 'TOEIC: "The shipment will arrive _____ Monday."', 'options' => ['in', 'at', 'on', 'to'], 'answer' => 2],
                ['question' => '"We look forward _____ hearing from you."', 'options' => ['with', 'for', 'to', 'at'], 'answer' => 2],
                ['question' => 'Choose: "She is _____ than her sister."', 'options' => ['tallest', 'more tall', 'taller', 'most tall'], 'answer' => 2],
                ['question' => '"The meeting has been _____ until next week."', 'options' => ['postponed', 'postpond', 'postponing', 'postpone'], 'answer' => 0],
                ['question' => '"He suggested _____ the project early."', 'options' => ['start', 'starting', 'to start', 'started'], 'answer' => 1],
                ['question' => '"_____ the rain, the event continued."', 'options' => ['Despite', 'Although', 'Because', 'However'], 'answer' => 0],
                ['question' => '"The budget needs to be _____ before submission."', 'options' => ['review', 'reviewed', 'reviewing', 'reviews'], 'answer' => 1],
            ],
            // ENG301 — Advanced TOEIC
            2 => [
                ['question' => 'TOEIC Part 5: "The CEO _____ the quarterly results during the meeting."', 'options' => ['presenting', 'presented', 'present', 'to present'], 'answer' => 1],
                ['question' => '"Employees are _____ to submit their timesheets by Friday."', 'options' => ['required', 'requiring', 'require', 'requirement'], 'answer' => 0],
                ['question' => '"The new policy _____ into effect next month."', 'options' => ['go', 'goes', 'going', 'gone'], 'answer' => 1],
                ['question' => '"Ms. Park is _____ qualified for the position."', 'options' => ['high', 'highest', 'highly', 'higher'], 'answer' => 2],
                ['question' => '"The report was completed _____ schedule."', 'options' => ['ahead of', 'behind', 'according', 'apart from'], 'answer' => 0],
                ['question' => '"All _____ must be received by March 15."', 'options' => ['apply', 'applications', 'applicants', 'applicable'], 'answer' => 1],
                ['question' => '"The company plans to _____ its operations to Southeast Asia."', 'options' => ['expand', 'expend', 'expect', 'export'], 'answer' => 0],
                ['question' => '"_____ than 500 participants attended the conference."', 'options' => ['Much', 'More', 'Most', 'Many'], 'answer' => 1],
                ['question' => '"The warranty _____ manufacturing defects only."', 'options' => ['covers', 'cover', 'covering', 'covered'], 'answer' => 0],
                ['question' => '"Please find _____ the updated invoice."', 'options' => ['attach', 'attached', 'attaching', 'attachment'], 'answer' => 1],
                ['question' => '"The training session was _____ informative."', 'options' => ['extreme', 'extremely', 'extremity', 'extremes'], 'answer' => 1],
                ['question' => '"Due to _____ demand, the sale has been extended."', 'options' => ['increase', 'increased', 'increasing', 'increasingly'], 'answer' => 1],
                ['question' => '"Ms. Lee, _____ has 10 years of experience, will lead the project."', 'options' => ['who', 'which', 'whom', 'whose'], 'answer' => 0],
                ['question' => '"The merger is _____ to be finalized next quarter."', 'options' => ['expect', 'expected', 'expecting', 'expectation'], 'answer' => 1],
                ['question' => '"Staff members should _____ their ID badges at all times."', 'options' => ['wear', 'wearing', 'wore', 'worn'], 'answer' => 0],
            ],
        ];
    }
}
