<?php

namespace App\Services\Center;

use App\Constants\CenterNotificationSettingConstants;
use App\Entity\Center\CenterExamSessionStudent;
use App\Entity\Exam\ExamSchema;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

class CenterExamSessionAndExportService
{
    public function __construct(
        private readonly ?CenterAutoNotificationService $autoNotificationService = null
    ) {
    }

    /**
     * Build aggregated results summary for one exam.
     *
     * @param object|null $exam
     * @param array $attempts
     *
     * @return array
     */
    public function getResultsSummary(?object $exam, array $attempts): array
    {
        $byStudent = [];

        foreach ($attempts as $a) {
            if (!isset($byStudent[$a->masv]) || $a->score > $byStudent[$a->masv]->score) {
                $byStudent[$a->masv] = $a;
            }
        }

        $passed = 0;

        foreach ($byStudent as $a) {
            if ($a->score >= ($exam->pass_score ?? 50)) {
                $passed++;
            }
        }

        return [
            'exam' => $exam,
            'total_students' => count($byStudent),
            'passed' => $passed,
            'failed' => count($byStudent) - $passed,
            'best_attempts' => array_values($byStudent),
        ];
    }

    /**
     * @param int $examId
     *
     * @return array
     */
    public function getSessions(int $examId): array
    {
        return DB::table('table_center_exam_session AS s')
            ->where('s.exam_id', $examId)
            ->select('s.*', DB::raw('(SELECT COUNT(*) FROM table_center_exam_session_sv WHERE session_id = s.id) as registered_count'))
            ->orderBy('s.ngay_thi')
            ->orderBy('s.gio_bat_dau')
            ->get()->toArray();
    }

    /**
     * @param int $examId
     * @param array $data
     *
     * @return int
     */
    public function createSession(int $examId, array $data): int
    {
        $sessionId = DB::table('table_center_exam_session')->insertGetId([
            'exam_id' => $examId,
            'ten' => $data['ten'] ?? null,
            'ngay_thi' => $data['ngay_thi'],
            'gio_bat_dau' => $data['gio_bat_dau'],
            'gio_ket_thuc' => $data['gio_ket_thuc'] ?? null,
            'phong' => $data['phong'] ?? null,
            'max_sv' => $data['max_sv'] ?? 50,
            'status' => $data['status'] ?? ExamSchema::DEFAULT_SESSION_STATUS,
            'created_by' => $data['created_by'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($this->autoNotificationService) {
            $this->notifyExamSessionCreated($examId, $data);
        }

        return $sessionId;
    }

    /**
     * @param int $sessionId
     *
     * @return bool
     */
    public function deleteSession(int $sessionId): bool
    {
        DB::table('table_center_exam_session_sv')->where('session_id', $sessionId)->delete();

        return DB::table('table_center_exam_session')->where('id', $sessionId)->delete() > 0;
    }

    /**
     * @param int $sessionId
     *
     * @return array
     */
    public function getSessionStudents(int $sessionId): array
    {
        return DB::table('table_center_exam_session_sv AS es')
            ->join('table_sinhvien AS sv', 'es.masv', '=', 'sv.masv')
            ->where('es.session_id', $sessionId)
            ->select('es.*', 'sv.hodem', 'sv.ten', 'sv.email')
            ->orderBy('sv.masv')
            ->get()->toArray();
    }

    /**
     * @param int $sessionId
     * @param string $masv
     *
     * @return bool
     */
    public function registerStudentSession(int $sessionId, string $masv): bool
    {
        $exists = DB::table('table_center_exam_session_sv')->where('session_id', $sessionId)->where('masv', $masv)->exists();

        if ($exists) {
            return false;
        }

        $session = DB::table('table_center_exam_session')->where('id', $sessionId)->first();
        $count = DB::table('table_center_exam_session_sv')->where('session_id', $sessionId)->count();

        if ($session && $count >= $session->max_sv) {
            return false;
        }

        DB::table('table_center_exam_session_sv')->insert([
            'session_id' => $sessionId,
            'masv' => $masv,
            'status' => CenterExamSessionStudent::DEFAULT_STATUS,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return true;
    }

    /**
     * @param int $sessionId
     * @param array $masvs
     *
     * @return void
     */
    public function syncSessionStudents(int $sessionId, array $masvs): void
    {
        DB::table('table_center_exam_session_sv')->where('session_id', $sessionId)->whereNotIn('masv', $masvs)->delete();

        foreach ($masvs as $masv) {
            $exists = DB::table('table_center_exam_session_sv')->where('session_id', $sessionId)->where('masv', $masv)->exists();

            if (!$exists) {
                DB::table('table_center_exam_session_sv')->insert([
                    'session_id' => $sessionId,
                    'masv' => $masv,
                    'status' => CenterExamSessionStudent::DEFAULT_STATUS,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Build CSV export rows for exam attempts.
     *
     * @param array $attempts
     *
     * @return array
     */
    public function exportResultsCsv(array $attempts): array
    {
        $header = ['MASV', 'Họ tên', 'Điểm', 'Số câu đúng', 'Ngày nộp'];
        $rows = [$header];

        foreach ($attempts as $a) {
            $rows[] = [
                $a->masv,
                $a->hodem . ' ' . $a->ten,
                $a->score,
                $a->correct_count,
                $a->submitted_at,
            ];
        }

        return $rows;
    }

    /**
     * Notify the class teachers and, for published exams, students about a new exam session.
     *
     * @param int $examId
     * @param array $data
     *
     * @return void
     */
    private function notifyExamSessionCreated(int $examId, array $data): void
    {
        $event = CenterNotificationSettingConstants::EVENT_EXAM;
        $notifyStudents = $this->autoNotificationService->isEventEnabled($event, CenterNotificationSettingConstants::RECIPIENT_STUDENT);
        $notifyTeachers = $this->autoNotificationService->isEventEnabled($event, CenterNotificationSettingConstants::RECIPIENT_TEACHER);

        if (!$notifyStudents && !$notifyTeachers) {
            return;
        }

        try {
            $exam = $this->autoNotificationService->getExamInfo($examId);

            if (!$exam || empty($exam->center_lhp_id)) {
                return;
            }

            $classId = (int)$exam->center_lhp_id;
            $class = $this->autoNotificationService->getClassInfo($classId);
            $className = (string)($class->ten_lop ?? ('#' . $classId));
            $examTitle = (string)$exam->title;
            $date = Carbon::parse($data['ngay_thi'])->format(CenterNotificationSettingConstants::DATE_FORMAT);
            $start = substr((string)$data['gio_bat_dau'], 0, 5);
            $room = trim((string)($data['phong'] ?? ''));
            $room = '' !== $room ? $room : CenterNotificationSettingConstants::ROOM_FALLBACK;
            $notification = [
                'title' => sprintf(CenterNotificationSettingConstants::EXAM_SESSION_TITLE, $examTitle),
                'content' => sprintf(CenterNotificationSettingConstants::EXAM_SESSION_CONTENT, $examTitle, $className, $date, $start, $room),
            ];
            $variables = [
                'ten_bai_thi' => $examTitle,
                'ten_lop' => $className,
                'ngay_thi' => $date,
                'gio_bat_dau' => $start,
                'phong_thi' => $room,
            ];

            if ($notifyStudents && CenterNotificationSettingConstants::EXAM_STATUS_PUBLISHED === (string)$exam->status) {
                $this->autoNotificationService->notifyClassStudents($event, $classId, $notification, $variables);
            }

            if ($notifyTeachers) {
                $this->autoNotificationService->notifyClassTeachers($event, $classId, $notification, $variables);
            }
        } catch (Throwable $e) {
            report($e);
        }
    }
}
