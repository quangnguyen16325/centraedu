<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CenterExamResultSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing quizzes and exams
        $quizzes = DB::table('table_center_quiz')->get();
        $exams = DB::table('table_center_exam')->get();

        if ($quizzes->isEmpty() && $exams->isEmpty()) {
            $this->command->info('No quizzes or exams found. Skipping.');
            return;
        }

        // Get enrolled students (center students)
        $students = DB::table('table_sinhvien')
            ->where('is_center', 1)
            ->pluck('masv')->toArray();

        if (empty($students)) {
            // Fallback: just use any students
            $students = DB::table('table_sinhvien')
                ->limit(30)->pluck('masv')->toArray();
        }

        if (empty($students)) {
            $this->command->info('No students found. Skipping.');
            return;
        }

        $now = now();
        $batchQuiz = [];
        $batchExam = [];

        // Seed quiz attempts — 8-15 per quiz
        foreach ($quizzes as $quiz) {
            $numAttempts = rand(8, 15);
            $shuffled = $students;
            shuffle($shuffled);
            $selectedStudents = array_slice($shuffled, 0, min($numAttempts, count($shuffled)));

            foreach ($selectedStudents as $masv) {
                $totalQ = rand(5, 20);
                $correct = rand(1, $totalQ);
                $score = round(($correct / $totalQ) * 10, 2);
                $startedAt = $now->copy()->subDays(rand(1, 60))->subHours(rand(0, 23));
                $submittedAt = $startedAt->copy()->addMinutes(rand(5, $quiz->duration_minutes ?: 30));

                $batchQuiz[] = [
                    'quiz_id'         => $quiz->id,
                    'masv'            => $masv,
                    'answers'         => json_encode($this->generateAnswers($totalQ)),
                    'score'           => $score,
                    'correct_count'   => $correct,
                    'total_questions' => $totalQ,
                    'status'          => 'submitted',
                    'started_at'      => $startedAt,
                    'submitted_at'    => $submittedAt,
                    'created_at'      => $startedAt,
                    'updated_at'      => $submittedAt,
                ];
            }
        }

        // Seed exam attempts — 10-20 per exam
        foreach ($exams as $exam) {
            $numAttempts = rand(10, 20);
            $shuffled = $students;
            shuffle($shuffled);
            $selectedStudents = array_slice($shuffled, 0, min($numAttempts, count($shuffled)));

            foreach ($selectedStudents as $masv) {
                $totalQ = rand(10, 40);
                $correct = rand(2, $totalQ);
                $score = round(($correct / $totalQ) * 10, 2);
                $startedAt = $now->copy()->subDays(rand(1, 45))->subHours(rand(0, 23));
                $submittedAt = $startedAt->copy()->addMinutes(rand(15, $exam->duration_minutes ?: 60));

                $batchExam[] = [
                    'exam_id'         => $exam->id,
                    'masv'            => $masv,
                    'answers'         => json_encode($this->generateAnswers($totalQ)),
                    'score'           => $score,
                    'correct_count'   => $correct,
                    'total_questions' => $totalQ,
                    'status'          => 'submitted',
                    'started_at'      => $startedAt,
                    'submitted_at'    => $submittedAt,
                    'created_at'      => $startedAt,
                    'updated_at'      => $submittedAt,
                ];
            }
        }

        // Insert in chunks
        foreach (array_chunk($batchQuiz, 100) as $chunk) {
            DB::table('table_center_quiz_attempt')->insert($chunk);
        }
        foreach (array_chunk($batchExam, 100) as $chunk) {
            DB::table('table_center_exam_attempt')->insert($chunk);
        }

        $this->command->info('✅ Seeded ' . count($batchQuiz) . ' quiz attempts + ' . count($batchExam) . ' exam attempts.');
    }

    private function generateAnswers(int $totalQ): array
    {
        $answers = [];
        for ($i = 1; $i <= $totalQ; $i++) {
            $answers[(string)$i] = [(string)rand(1, 4)];
        }
        return $answers;
    }
}
