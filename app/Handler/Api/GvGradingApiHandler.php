<?php

namespace App\Handler\Api;

use App\Entity\AppTeacher;
use App\Handler\Center\BaiTapVeNha\GiangVienHomeWorkHandler;
use App\Handler\Center\Quiz\QuizHandler;
use App\Repository\Api\GiangVienApiRepository;
use Illuminate\Support\Facades\DB;
use Throwable;

class GvGradingApiHandler
{
    public function __construct(
        private readonly GiangVienHomeWorkHandler $hwHandler,
        private readonly QuizHandler $quizHandler,
        private readonly GiangVienApiRepository $teacherRepository
    ) {
    }

    /**
     * Get homework list for teacher grading.
     *
     * @param AppTeacher $teacher
     *
     * @return array
     */
    public function getHomeworkList(AppTeacher $teacher): array
    {
        $data = $this->hwHandler->getIndexData($teacher->email);

        return [
            'classes' => $data['classes']->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->ten_lop,
                'student_count' => $c->student_count ?? 0,
                'ungraded_total' => $c->ungraded_total ?? 0,
                'homework' => collect($c->homeworks ?? [])->map(fn ($hw) => [
                    'id' => $hw->id,
                    'title' => $hw->tieu_de ?? $hw->ten ?? null,
                    'type' => $hw->loai_bai_tap ?? 'file',
                    'deadline' => $hw->han_nop ?? null,
                    'submission_count' => $hw->submission_count ?? 0,
                    'ungraded_count' => $hw->ungraded_count ?? 0,
                ])->values(),
            ])->values(),
        ];
    }

    /**
     * Get submissions for a homework.
     *
     * @param int $hwId
     * @param AppTeacher $teacher
     * @param int|null $classId
     *
     * @return array|null
     */
    public function getSubmissions(int $hwId, AppTeacher $teacher, ?int $classId = null): ?array
    {
        try {
            $data = $this->hwHandler->getSubmissions($hwId, $teacher->email, $classId);
        } catch (Throwable $e) {
            return null;
        }

        $hw = $data['hw'];

        return [
            'homework' => [
                'id' => $hw->id,
                'title' => $hw->tieu_de ?? $hw->ten ?? null,
                'type' => $hw->loai_bai_tap ?? 'file',
                'total_score' => $hw->total_score ?? 0,
                'deadline' => $hw->han_nop ?? null,
            ],
            'students' => $data['students']->map(fn ($sv) => [
                'masv' => $sv->masv,
                'name' => trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? '')),
                'class_name' => $sv->ten_lop ?? null,
                'has_submitted' => !empty($sv->submission),
                'submission' => $sv->submission ? [
                    'id' => $sv->submission->id,
                    'score' => $sv->submission->final_score ?? $sv->submission->diem ?? null,
                    'status' => $sv->submission->grading_status ?? $sv->submission->submit_status ?? 'pending',
                    'submitted_at' => $sv->submission->ngay_nop ?? null,
                    'file' => $sv->submission->file_dinh_kem ?? null,
                ] : null,
            ])->values(),
        ];
    }

    /**
     * Grade a submission via API after verifying teacher ownership of the submission's class.
     *
     * @param AppTeacher $teacher
     * @param int $submitId
     * @param float $score
     * @param string|null $feedback
     * @param bool $publish
     *
     * @return string
     */
    public function gradeSubmission(
        AppTeacher $teacher,
        int $submitId,
        float $score,
        ?string $feedback,
        bool $publish
    ): string {
        $submission = DB::table('table_center_bai_tap_nop')->where('id', $submitId)->first();

        if (!$submission) {
            return 'not_found';
        }

        $homework = DB::table('table_center_bai_tap')->where('id', $submission->bai_tap_id)->first();

        if (!$homework) {
            return 'not_found';
        }

        if (!$this->canGradeSubmission($teacher, $submission, $homework)) {
            return 'forbidden';
        }

        $graderEmail = (string)$teacher->email;
        $status = $publish ? 'published' : 'fully_graded';

        DB::table('table_center_bai_tap_nop')->where('id', $submitId)->update([
            'diem' => $score,
            'manual_score' => $score,
            'final_score' => $score,
            'max_score' => $homework->total_score ?? 10,
            'nhan_xet' => $feedback,
            'grader_email' => $graderEmail,
            'grading_status' => $status,
            'submit_status' => $status,
            'is_result_published' => $publish ? 1 : 0,
            'published_scope' => $publish ? 'full' : null,
            'result_published_at' => $publish ? now() : null,
            'published_by' => $publish ? $graderEmail : null,
            'ngay_cham' => now(),
            'manual_graded_at' => now(),
            'updated_at' => now(),
        ]);

        return 'ok';
    }

    /**
     * Get quiz list for teacher marking.
     *
     * @param AppTeacher $teacher
     *
     * @return array
     */
    public function getQuizMarkingList(AppTeacher $teacher): array
    {
        $classIds = $this->teacherRepository->getVisibleTeacherClassIds((int)$teacher->id);

        $quizzes = $this->quizHandler->getMarkingQuizzes($classIds);

        return [
            'quizzes' => $quizzes->map(fn ($q) => [
                'id' => $q->id,
                'title' => $q->title ?? null,
                'class_name' => $q->ten_lop ?? null,
                'total_score' => $q->total_score ?? null,
                'attempt_count' => $q->attempt_count ?? 0,
                'pending_count' => $q->pending_count ?? 0,
            ])->values(),
        ];
    }

    /**
     * Get quiz attempts for marking.
     *
     * @param int $quizId
     * @param AppTeacher $teacher
     *
     * @return array
     */
    public function getQuizAttempts(int $quizId, AppTeacher $teacher): array
    {
        $classIds = $this->teacherRepository->getVisibleTeacherClassIds((int)$teacher->id);

        $attempts = $this->quizHandler->getAttemptsForQuiz($quizId, $classIds);

        return [
            'attempts' => $attempts->map(fn ($a) => [
                'id' => $a->id,
                'student_name' => trim(($a->hodem ?? '') . ' ' . ($a->ten ?? '')),
                'masv' => $a->masv,
                'score' => $a->score ?? null,
                'total_points' => $a->total_points ?? null,
                'status' => $a->status ?? 'completed',
                'started_at' => $a->started_at ?? $a->created_at ?? null,
                'finished_at' => $a->finished_at ?? null,
            ])->values(),
        ];
    }

    /**
     * Verify teacher is assigned to the class that owns the homework submission.
     *
     * @param AppTeacher $teacher
     * @param object $submission
     * @param object $homework
     *
     * @return bool
     */
    private function canGradeSubmission(AppTeacher $teacher, object $submission, object $homework): bool
    {
        $teacherClassIds = $this->teacherRepository->getVisibleTeacherClassIds((int)$teacher->id);

        if (empty($teacherClassIds)) {
            return false;
        }

        $submissionClassId = (int)($submission->center_lhp_id ?? 0);

        if ($submissionClassId > 0) {
            return in_array($submissionClassId, $teacherClassIds, true);
        }

        $homeworkClassId = (int)($homework->center_lhp_id ?? 0);

        if ($homeworkClassId > 0) {
            return in_array($homeworkClassId, $teacherClassIds, true);
        }

        $masv = trim((string)($submission->masv ?? ''));

        if ('' === $masv) {
            return false;
        }

        return DB::table('table_center_sv_lophocphan')
            ->whereIn('center_lhp_id', $teacherClassIds)
            ->where('masv', $masv)
            ->where('trang_thai', 0)
            ->exists();
    }
}
