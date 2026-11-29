<?php

namespace App\Services\Center;

use App\Repository\Center\CenterCertificateRepository;

class CenterCertificateService
{
    public function __construct(
        private readonly StudentCurriculumService $studentCurriculumService,
        private readonly CenterCertificateRepository $certificateRepository,
        private readonly CenterAutoNotificationService $autoNotificationService
    ) {
    }

    /**
     * Issue a class completion certificate when all requirements are met.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return array
     */
    public function issueForClassIfEligible(string $masv, int $classId): array
    {
        $status = $this->getEligibilityStatus($masv, $classId);

        if (!$status['eligible'] || $status['certificate']) {
            return $status;
        }

        $class = $status['class'];
        $programId = $this->getCertificateProgramId($class);
        $certificateId = $this->certificateRepository->insertCertificate([
            'masv' => $masv,
            'program_id' => $programId,
            'center_lhp_id' => $classId,
            'certificate_no' => $this->makeCertificateNo(),
            'title' => $this->makeCertificateTitle($class),
            'issue_date' => now()->toDateString(),
            'issued_by' => 'system',
            'loai' => 'completion',
            'ghi_chu' => 'Chúc mừng bạn đã hoàn thành khóa học tại EDURA. Thành tích này là minh chứng cho sự kiên trì, chủ động và nỗ lực không ngừng trong quá trình học tập. Chúc bạn tiếp tục phát triển kỹ năng, mở rộng tri thức và đạt được những mục tiêu lớn hơn trên hành trình phía trước.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $status['certificate'] = $this->certificateRepository->findCertificateById($certificateId);
        $status['issued'] = true;

        $this->autoNotificationService->notifyCertificateIssued(
            $masv,
            (string)$status['certificate']->certificate_no,
            (string)$status['certificate']->title,
            $classId
        );

        return $status;
    }

    /**
     * Get certificate eligibility for one student and class.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return array
     */
    public function getEligibilityStatus(string $masv, int $classId): array
    {
        $class = $this->certificateRepository->findClassForEligibility($classId);

        if (!$class || !$this->certificateRepository->hasActiveEnrollment($masv, $classId)) {
            return $this->status(false, 'not_enrolled', null, null, $class);
        }

        $certificate = $this->getExistingCertificate($masv, $classId, $class);
        $learning = $this->getLearningProgress($masv, $classId);

        if ($learning['total'] <= 0 || $learning['done'] < $learning['total'] || $learning['has_unavailable_required_content']) {
            return $this->status(false, 'learning_incomplete', $certificate, $learning, $class);
        }

        $zoom = $this->getZoomProgress($masv, $class);

        if ($zoom['required'] && $zoom['percent'] < $zoom['threshold']) {
            return $this->status(false, 'zoom_incomplete', $certificate, $learning, $class, $zoom);
        }

        return $this->status(true, 'eligible', $certificate, $learning, $class, $zoom);
    }

    /**
     * Get the existing certificate for a class.
     *
     * @param string $masv
     * @param int $classId
     * @param object $class
     *
     * @return object|null
     */
    public function getExistingCertificate(string $masv, int $classId, object $class): ?object
    {
        return $this->certificateRepository->findExistingCertificate($masv, $classId, $class);
    }

    /**
     * Build a normalized response payload.
     *
     * @param bool $eligible
     * @param string $reason
     * @param object|null $certificate
     * @param array|null $learning
     * @param object|null $class
     * @param array|null $zoom
     *
     * @return array
     */
    private function status(
        bool $eligible,
        string $reason,
        ?object $certificate,
        ?array $learning,
        ?object $class,
        ?array $zoom = null
    ): array {
        return [
            'eligible' => $eligible,
            'issued' => false,
            'reason' => $reason,
            'certificate' => $certificate,
            'class' => $class,
            'learning' => $learning ?? ['done' => 0, 'total' => 0, 'percent' => 0],
            'zoom' => $zoom ?? ['required' => false, 'done' => 0, 'total' => 0, 'percent' => 0, 'threshold' => 0],
        ];
    }

    /**
     * Get VOD, homework and test completion progress.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return array
     */
    private function getLearningProgress(string $masv, int $classId): array
    {
        $curriculum = $this->studentCurriculumService->getCurriculum($classId);
        $summary = $this->studentCurriculumService->getProgressSummary(
            $this->studentCurriculumService->flattenLessons($curriculum),
            $masv,
            $classId
        );

        return [
            'done' => (int)$summary['done'],
            'total' => (int)$summary['total'],
            'percent' => (float)$summary['percent'],
            'has_unavailable_required_content' => $summary['lessons']->contains(fn (object $lesson): bool => !empty($lesson->missing_required_source)),
        ];
    }

    /**
     * Get Zoom attendance progress for the class.
     *
     * @param string $masv
     * @param object $class
     *
     * @return array
     */
    private function getZoomProgress(string $masv, object $class): array
    {
        $sessions = $this->certificateRepository->getZoomSessionDates((int)$class->id);

        $total = $sessions->count();
        $threshold = $this->getAttendanceThreshold($class);

        if ($total <= 0) {
            return ['required' => false, 'done' => 0, 'total' => 0, 'percent' => 0, 'threshold' => $threshold];
        }

        $dates = $sessions
            ->pluck('ngay_hoc')
            ->map(fn ($date) => substr((string)$date, 0, 10))
            ->unique()
            ->values()
            ->all();
        $done = $this->certificateRepository->countAttendanceDates((int)$class->id, $masv, $dates);

        return [
            'required' => true,
            'done' => (int)$done,
            'total' => $total,
            'percent' => $total > 0 ? round($done / $total * 100, 1) : 0,
            'threshold' => $threshold,
        ];
    }

    /**
     * Get attendance threshold from class configuration.
     *
     * @param object $class
     *
     * @return int
     */
    private function getAttendanceThreshold(object $class): int
    {
        $config = json_decode((string)($class->cau_hinh_truc_tuyen ?? ''), true) ?: [];
        $threshold = $config['attendance_threshold_percent']
            ?? $config['ti_le_diem_danh']
            ?? $config['phan_tram_co_mat']
            ?? $config['min_attendance_percent']
            ?? 70;

        return max(1, min(100, (int)$threshold));
    }

    /**
     * Get the program ID used on the certificate.
     *
     * @param object $class
     *
     * @return int|null
     */
    private function getCertificateProgramId(object $class): ?int
    {
        if (!empty($class->program_id)) {
            return (int)$class->program_id;
        }

        $programIds = $this->studentCurriculumService->getClassProgramIds($class);

        return $programIds[0] ?? null;
    }

    /**
     * Create a certificate title from class metadata.
     *
     * @param object $class
     *
     * @return string
     */
    private function makeCertificateTitle(object $class): string
    {
        $name = $class->ten_khoa_hoc
            ?? $class->ten_chuong_trinh
            ?? $class->ten_lop
            ?? 'Khóa học';

        return 'Chứng chỉ hoàn thành: ' . $name;
    }

    /**
     * Create a unique certificate number.
     *
     * @return string
     */
    private function makeCertificateNo(): string
    {
        do {
            $certNo = 'CC-' . now()->format('Ymd') . '-' . str_pad((string)random_int(1, 999999), 6, '0', STR_PAD_LEFT);
        } while ($this->certificateRepository->certificateNumberExists($certNo));

        return $certNo;
    }
}
