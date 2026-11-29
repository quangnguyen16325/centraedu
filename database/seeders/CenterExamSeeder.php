<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CenterExamSeeder extends Seeder
{
    public function run()
    {
        // Get question bank data
        $bankQuestions = DB::table('table_center_question_bank')
            ->where('loai', 'trac_nghiem')
            ->whereNotNull('dap_an_a')
            ->limit(10)
            ->get();

        if ($bankQuestions->isEmpty()) {
            $this->command->error('No questions in question bank!');
            return;
        }

        // Check if exam already exists for class 49
        $existingExam = DB::table('table_center_exam')
            ->where('center_lhp_id', 49)
            ->first();

        if ($existingExam) {
            $examId = $existingExam->id;
            $this->command->info("Using existing exam ID {$examId} for class 49");
        } else {
            $examId = DB::table('table_center_exam')->insertGetId([
                'center_lhp_id' => 49,
                'title' => 'Thi cuối kỳ — Zero to Pro',
                'description' => 'Bài thi kết thúc học phần lớp Zero to Pro.',
                'duration_minutes' => 45,
                'max_attempts' => 2,
                'pass_score' => 5.00,
                'start_time' => now()->subDay(),
                'end_time' => now()->addDays(30),
                'status' => 'published',
                'created_by' => 'admin@system',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info("Created exam ID {$examId} for class 49");
        }

        // Only add questions if none exist
        $existingCount = DB::table('table_center_exam_question')->where('exam_id', $examId)->count();
        if ($existingCount == 0) {
            foreach ($bankQuestions->take(5) as $i => $q) {
                $qId = DB::table('table_center_exam_question')->insertGetId([
                    'exam_id' => $examId,
                    'type' => 'multiple_choice',
                    'content' => $q->noi_dung,
                    'explanation' => $q->giai_thich ?? null,
                    'points' => 2.0,
                    'sort_order' => $i + 1,
                    'created_at' => now(),
                ]);

                // Insert answer options
                $correct = strtoupper(trim($q->dap_an_dung ?? 'A'));
                $answers = [
                    ['label' => 'A', 'text' => $q->dap_an_a],
                    ['label' => 'B', 'text' => $q->dap_an_b],
                    ['label' => 'C', 'text' => $q->dap_an_c],
                    ['label' => 'D', 'text' => $q->dap_an_d],
                ];
                foreach ($answers as $j => $a) {
                    if (empty($a['text'])) continue;
                    DB::table('table_center_exam_answer')->insert([
                        'question_id' => $qId,
                        'content' => $a['text'],
                        'is_correct' => str_contains($correct, $a['label']) ? 1 : 0,
                        'sort_order' => $j,
                        'created_at' => now(),
                    ]);
                }
            }
            $this->command->info("Added 5 questions with answers to exam {$examId}");
        }

        // Create exam for class 3 if not exists
        $existingExam2 = DB::table('table_center_exam')
            ->where('center_lhp_id', 3)
            ->first();

        if (!$existingExam2) {
            $examId2 = DB::table('table_center_exam')->insertGetId([
                'center_lhp_id' => 3,
                'title' => 'Thi giữa kỳ — Lớp Test',
                'description' => 'Bài thi giữa kỳ lớp Test.',
                'duration_minutes' => 30,
                'max_attempts' => 2,
                'pass_score' => 5.00,
                'start_time' => now()->subDay(),
                'end_time' => now()->addDays(30),
                'status' => 'published',
                'created_by' => 'admin@system',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($bankQuestions->skip(5)->take(5) as $i => $q) {
                $qId = DB::table('table_center_exam_question')->insertGetId([
                    'exam_id' => $examId2,
                    'type' => 'multiple_choice',
                    'content' => $q->noi_dung,
                    'explanation' => $q->giai_thich ?? null,
                    'points' => 2.0,
                    'sort_order' => $i + 1,
                    'created_at' => now(),
                ]);

                $correct = strtoupper(trim($q->dap_an_dung ?? 'A'));
                $answers = [
                    ['label' => 'A', 'text' => $q->dap_an_a],
                    ['label' => 'B', 'text' => $q->dap_an_b],
                    ['label' => 'C', 'text' => $q->dap_an_c],
                    ['label' => 'D', 'text' => $q->dap_an_d],
                ];
                foreach ($answers as $j => $a) {
                    if (empty($a['text'])) continue;
                    DB::table('table_center_exam_answer')->insert([
                        'question_id' => $qId,
                        'content' => $a['text'],
                        'is_correct' => str_contains($correct, $a['label']) ? 1 : 0,
                        'sort_order' => $j,
                        'created_at' => now(),
                    ]);
                }
            }
            $this->command->info("Created exam ID {$examId2} for class 3 with questions");
        }

        $this->command->info('Done!');
    }
}
