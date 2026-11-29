<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Seed demo data for center training module (quiz, exam, homework).
 * Requires: at least 1 center_lophocphan record exists.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Find the first center class
        $lhp = DB::table('table_center_lophocphan')->first();
        if (!$lhp) return;

        $lhpId = $lhp->id;

        // ─── Demo Quiz ───
        $quizId = DB::table('table_center_quiz')->insertGetId([
            'center_lhp_id' => $lhpId,
            'title' => 'Quiz kiểm tra kiến thức cơ bản',
            'duration_minutes' => 10,
            'max_attempts' => 3,
            'pass_score' => 60,
            'status' => 'published',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $questions = [
            ['content' => 'HTML viết tắt của gì?', 'answers' => [
                ['content' => 'Hyper Text Markup Language', 'is_correct' => 1],
                ['content' => 'High Tech Multi Language', 'is_correct' => 0],
                ['content' => 'Hyper Transfer Markup Language', 'is_correct' => 0],
                ['content' => 'Home Tool Markup Language', 'is_correct' => 0],
            ]],
            ['content' => 'CSS dùng để làm gì?', 'answers' => [
                ['content' => 'Xử lý dữ liệu', 'is_correct' => 0],
                ['content' => 'Tạo giao diện và trình bày trang web', 'is_correct' => 1],
                ['content' => 'Quản lý database', 'is_correct' => 0],
                ['content' => 'Gửi email tự động', 'is_correct' => 0],
            ]],
            ['content' => 'JavaScript thuộc loại ngôn ngữ nào?', 'answers' => [
                ['content' => 'Compiled language', 'is_correct' => 0],
                ['content' => 'Interpreted language', 'is_correct' => 1],
                ['content' => 'Assembly language', 'is_correct' => 0],
                ['content' => 'Machine language', 'is_correct' => 0],
            ]],
            ['content' => 'PHP viết tắt của gì?', 'answers' => [
                ['content' => 'Personal Home Page', 'is_correct' => 0],
                ['content' => 'PHP: Hypertext Preprocessor', 'is_correct' => 1],
                ['content' => 'Private Home Protocol', 'is_correct' => 0],
                ['content' => 'Pre Hyper Processor', 'is_correct' => 0],
            ]],
            ['content' => 'SQL dùng để thao tác với?', 'answers' => [
                ['content' => 'Giao diện người dùng', 'is_correct' => 0],
                ['content' => 'Hệ thống file', 'is_correct' => 0],
                ['content' => 'Cơ sở dữ liệu', 'is_correct' => 1],
                ['content' => 'Mạng máy tính', 'is_correct' => 0],
            ]],
        ];

        foreach ($questions as $idx => $q) {
            $qId = DB::table('table_center_quiz_question')->insertGetId([
                'quiz_id' => $quizId,
                'type' => 'single',
                'content' => $q['content'],
                'points' => 1,
                'sort_order' => $idx + 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($q['answers'] as $aIdx => $a) {
                DB::table('table_center_quiz_answer')->insert([
                    'question_id' => $qId,
                    'content' => $a['content'],
                    'is_correct' => $a['is_correct'],
                    'sort_order' => $aIdx + 1,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }

        // ─── Demo Exam ───
        $examId = DB::table('table_center_exam')->insertGetId([
            'center_lhp_id' => $lhpId,
            'title' => 'Thi cuối kỳ — Lập trình Web',
            'description' => 'Bài thi cuối kỳ học phần Lập trình Web cơ bản',
            'duration_minutes' => 30,
            'max_attempts' => 1,
            'pass_score' => 50,
            'status' => 'published',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $examQs = [
            ['content' => 'Thẻ nào dùng để tạo liên kết trong HTML?', 'answers' => [
                ['content' => '<link>', 'is_correct' => 0],
                ['content' => '<a>', 'is_correct' => 1],
                ['content' => '<href>', 'is_correct' => 0],
                ['content' => '<url>', 'is_correct' => 0],
            ]],
            ['content' => 'Thuộc tính nào trong CSS dùng để thay đổi màu chữ?', 'answers' => [
                ['content' => 'text-color', 'is_correct' => 0],
                ['content' => 'font-color', 'is_correct' => 0],
                ['content' => 'color', 'is_correct' => 1],
                ['content' => 'text-style', 'is_correct' => 0],
            ]],
            ['content' => 'Hàm nào trong JavaScript dùng để in ra console?', 'answers' => [
                ['content' => 'print()', 'is_correct' => 0],
                ['content' => 'console.log()', 'is_correct' => 1],
                ['content' => 'echo()', 'is_correct' => 0],
                ['content' => 'write()', 'is_correct' => 0],
            ]],
        ];

        foreach ($examQs as $idx => $q) {
            $qId = DB::table('table_center_exam_question')->insertGetId([
                'exam_id' => $examId,
                'type' => 'single',
                'content' => $q['content'],
                'points' => 1,
                'sort_order' => $idx + 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($q['answers'] as $aIdx => $a) {
                DB::table('table_center_exam_answer')->insert([
                    'question_id' => $qId,
                    'content' => $a['content'],
                    'is_correct' => $a['is_correct'],
                    'sort_order' => $aIdx + 1,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }

        // ─── Demo Homework ───
        DB::table('table_center_baitap')->insert([
            [
                'center_lhp_id' => $lhpId,
                'tieu_de' => 'Bài tập 1: Thiết kế trang web đơn giản',
                'noi_dung' => "Thiết kế một trang web giới thiệu bản thân sử dụng HTML+CSS.\n\nYêu cầu:\n- Sử dụng ít nhất 5 thẻ HTML khác nhau\n- Có file CSS riêng biệt\n- Trang phải responsive\n- Nộp file .zip chứa toàn bộ source code",
                'han_nop' => now()->addDays(7),
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'center_lhp_id' => $lhpId,
                'tieu_de' => 'Bài tập 2: Xây dựng form đăng ký',
                'noi_dung' => "Tạo form đăng ký tài khoản với JavaScript validation.\n\nYêu cầu:\n- Các trường: Họ tên, Email, Mật khẩu, Xác nhận mật khẩu\n- Validate email đúng định dạng\n- Mật khẩu tối thiểu 8 ký tự\n- Hiện thông báo lỗi rõ ràng",
                'han_nop' => now()->addDays(14),
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        // Clean up seeded data — simplified
        DB::table('table_center_quiz')->where('title', 'Quiz kiểm tra kiến thức cơ bản')->delete();
        DB::table('table_center_exam')->where('title', 'Thi cuối kỳ — Lập trình Web')->delete();
        DB::table('table_center_baitap')->where('tieu_de', 'LIKE', 'Bài tập%')->delete();
    }
};
