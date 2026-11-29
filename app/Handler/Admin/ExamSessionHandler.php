<?php

namespace App\Handler\Admin;

use App\Entity\Exam\ExamSchema;
use Illuminate\Support\Facades\DB;

class ExamSessionHandler
{
    /**
     * Load exam, class section list, and proctor teacher list for creating a session.
     *
     * @param int $examId
     *
     * @return array|null
     */
    public function getCreateFormData(int $examId): ?array
    {
        $exam = DB::table('table_exam as e')
            ->leftJoin('table_hocphan as hp', 'e.hocphan_id', '=', 'hp.id')
            ->where('e.id', $examId)
            ->select('e.*', 'hp.tenhocphan', 'hp.mahocphan', 'hp.id as hp_id')
            ->first();

        if (!$exam) {
            return null;
        }

        $lhpList = DB::table('table_lophocphan')
            ->where('id_hocphan', $exam->hp_id)
            ->select('id', 'tenlop')
            ->orderBy('id', 'desc')
            ->get();

        $gvList = DB::table('table_giangvien')
            ->select('email', 'hodem', 'ten')
            ->orderBy('hodem')
            ->get();

        return compact('exam', 'lhpList', 'gvList');
    }

    /**
     * Create a new exam session with proctors and return its course ID.
     *
     * @param array $data
     * @param string|null $createdBy
     *
     * @return int|null
     */
    public function createSession(array $data, ?string $createdBy): ?int
    {
        $sessionId = DB::table('table_exam_session')->insertGetId([
            'exam_id' => $data['exam_id'],
            'lophocphan_id' => $data['lophocphan_id'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'location' => $data['location'] ?? null,
            'max_attempts' => $data['max_attempts'],
            'grading_policy' => $data['grading_policy'] ?? ExamSchema::DEFAULT_GRADING_POLICY,
            'status' => ExamSchema::DEFAULT_SESSION_STATUS,
            'created_by' => $createdBy,
            'notes' => $data['notes'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!empty($data['proctors']) && is_array($data['proctors'])) {
            $this->insertProctors($sessionId, $data['proctors']);
        }

        $exam = DB::table('table_exam')->where('id', $data['exam_id'])->first();

        return $exam && $exam->hocphan_id ? (int)$exam->hocphan_id : null;
    }

    /**
     * Load exam session, class list, teacher list, and current proctors for editing.
     *
     * @param int $sessionId
     *
     * @return array|null
     */
    public function getEditFormData(int $sessionId): ?array
    {
        $session = DB::table('table_exam_session as s')
            ->leftJoin('table_exam as e', 's.exam_id', '=', 'e.id')
            ->leftJoin('table_hocphan as hp', 'e.hocphan_id', '=', 'hp.id')
            ->leftJoin('table_lophocphan as lhp', 's.lophocphan_id', '=', 'lhp.id')
            ->where('s.id', $sessionId)
            ->select(
                's.*',
                'e.title as exam_title',
                'hp.tenhocphan',
                'hp.mahocphan',
                'hp.id as hp_id',
                'lhp.tenlop'
            )
            ->first();

        if (!$session) {
            return null;
        }

        $lhpList = DB::table('table_lophocphan')
            ->where('id_hocphan', $session->hp_id)
            ->select('id', 'tenlop')
            ->orderBy('id', 'desc')
            ->get();

        $gvList = DB::table('table_giangvien')
            ->select('email', 'hodem', 'ten')
            ->orderBy('hodem')
            ->get();

        $currentProctors = DB::table('table_exam_session_proctor')
            ->where('exam_session_id', $sessionId)
            ->pluck('email')
            ->toArray();

        return compact('session', 'lhpList', 'gvList', 'currentProctors');
    }

    /**
     * Update an exam session and replace its proctors, returning its course ID.
     *
     * @param int $sessionId
     * @param array $data
     *
     * @return int
     */
    public function updateSession(int $sessionId, array $data): int
    {
        DB::table('table_exam_session')->where('id', $sessionId)->update([
            'lophocphan_id' => $data['lophocphan_id'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'location' => $data['location'] ?? null,
            'max_attempts' => $data['max_attempts'],
            'grading_policy' => $data['grading_policy'] ?? ExamSchema::DEFAULT_GRADING_POLICY,
            'status' => $data['status'] ?? ExamSchema::DEFAULT_SESSION_STATUS,
            'notes' => $data['notes'] ?? null,
            'updated_at' => now(),
        ]);

        DB::table('table_exam_session_proctor')->where('exam_session_id', $sessionId)->delete();

        if (!empty($data['proctors']) && is_array($data['proctors'])) {
            $this->insertProctors($sessionId, $data['proctors']);
        }

        $session = DB::table('table_exam_session as s')
            ->leftJoin('table_exam as e', 's.exam_id', '=', 'e.id')
            ->where('s.id', $sessionId)
            ->select('e.hocphan_id')
            ->first();

        return (int)($session->hocphan_id ?? 0);
    }

    /**
     * Delete an exam session and return its parent course ID.
     *
     * @param int $sessionId
     *
     * @return int
     */
    public function deleteSession(int $sessionId): int
    {
        $session = DB::table('table_exam_session as s')
            ->leftJoin('table_exam as e', 's.exam_id', '=', 'e.id')
            ->where('s.id', $sessionId)
            ->select('e.hocphan_id')
            ->first();

        DB::table('table_exam_session')->where('id', $sessionId)->delete();

        return (int)($session->hocphan_id ?? 0);
    }

    /**
     * Cycle exam session status between scheduled, open, and closed.
     *
     * @param int $sessionId
     *
     * @return string|null
     */
    public function toggleSessionStatus(int $sessionId): ?string
    {
        $session = DB::table('table_exam_session')->where('id', $sessionId)->first();

        if (!$session) {
            return null;
        }

        $newStatus = match ($session->status) {
            ExamSchema::DEFAULT_SESSION_STATUS => 'open',
            'open' => 'closed',
            'closed' => ExamSchema::DEFAULT_SESSION_STATUS,
            default => ExamSchema::DEFAULT_SESSION_STATUS,
        };

        DB::table('table_exam_session')->where('id', $sessionId)->update([
            'status' => $newStatus,
            'updated_at' => now(),
        ]);

        return $newStatus;
    }

    /**
     * Load enrolled students, their attempts, and proctors for an exam session.
     *
     * @param int $sessionId
     *
     * @return array|null
     */
    public function getSessionStudentsData(int $sessionId): ?array
    {
        $session = DB::table('table_exam_session as s')
            ->leftJoin('table_exam as e', 's.exam_id', '=', 'e.id')
            ->leftJoin('table_hocphan as hp', 'e.hocphan_id', '=', 'hp.id')
            ->leftJoin('table_lophocphan as lhp', 's.lophocphan_id', '=', 'lhp.id')
            ->where('s.id', $sessionId)
            ->select(
                's.*',
                'e.title as exam_title',
                'e.id as exam_id',
                'hp.tenhocphan',
                'hp.mahocphan',
                'hp.id as hp_id',
                'lhp.tenlop'
            )
            ->first();

        if (!$session) {
            return null;
        }

        $students = DB::table('table_svlophocphan as svlhp')
            ->leftJoin('table_sinhvien as sv', 'svlhp.masv', '=', 'sv.masv')
            ->where('svlhp.idlop', $session->lophocphan_id)
            ->select('sv.masv', 'sv.hodem', 'sv.ten', 'sv.email')
            ->orderBy('sv.masv')
            ->get();

        $masvList = $students->pluck('masv')->toArray();
        $attempts = collect();

        if (!empty($masvList)) {
            $attempts = DB::table('table_exam_attempt')
                ->where('exam_id', $session->exam_id)
                ->whereIn('masv', $masvList)
                ->get()
                ->groupBy('masv');
        }

        $proctors = DB::table('table_exam_session_proctor')
            ->where('exam_session_id', $sessionId)
            ->get();

        return compact('session', 'students', 'attempts', 'proctors');
    }

    /**
     * Insert proctor records for an exam session.
     *
     * @param int $sessionId
     * @param array $emails
     *
     * @return void
     */
    private function insertProctors(int $sessionId, array $emails): void
    {
        foreach ($emails as $email) {
            if (empty(trim((string)$email))) {
                continue;
            }

            $gv = DB::table('table_giangvien')->where('email', $email)->first();
            DB::table('table_exam_session_proctor')->insert([
                'exam_session_id' => $sessionId,
                'email' => $email,
                'name' => $gv ? trim($gv->hodem . ' ' . $gv->ten) : $email,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
