<?php

namespace App\Repository\Center;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PendingMockExamAttemptRepository
{
    public function __construct(
        private readonly ExamResultEmailRepository $resultRepository
    ) {
    }

    /**
     * Get in-progress mock test attempts with exam and participant data.
     *
     * @param string|null $participantType
     *
     * @return Collection
     */
    public function getInProgressMockAttempts(?string $participantType = null): Collection
    {
        $query = DB::table('table_center_exam_attempt AS attempt')
            ->join('table_center_exam AS exam', 'attempt.exam_id', '=', 'exam.id')
            ->leftJoin(
                'table_sinhvien AS student',
                DB::raw('attempt.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('student.masv COLLATE utf8mb4_unicode_ci')
            )
            ->leftJoin('table_center_leads AS lead', 'attempt.lead_id', '=', 'lead.id')
            ->leftJoin('table_center_lophocphan AS class', 'exam.center_lhp_id', '=', 'class.id')
            ->where('attempt.status', 'in_progress')
            ->where('exam.exam_kind', 'mock_test')
            ->select(
                'attempt.id',
                'attempt.exam_id',
                'attempt.masv',
                'attempt.lead_id',
                'attempt.participant_type',
                'attempt.answers',
                'attempt.started_at',
                'attempt.section_state_json',
                'exam.title AS exam_title',
                'exam.duration_minutes',
                'exam.end_time AS exam_end_time',
                'exam.level_code',
                'exam.framework_code',
                'exam.exam_kind',
                'class.ten_lop',
                'class.ma_lop',
                'student.hodem',
                'student.ten AS ten_sv',
                'student.email AS student_email',
                'lead.ho_ten AS lead_ho_ten',
                'lead.email AS lead_email',
                'lead.phone AS lead_phone'
            )
            ->orderByDesc('attempt.started_at')
            ->orderByDesc('attempt.id');

        if (null !== $participantType) {
            $query->whereIn('attempt.id', $this->resultRepository->participantScopeQuery($participantType));
        }

        return $query->get();
    }
}
