<?php

namespace App\Services\Center;

use App\Helpers\VietnameseNameHelper;

use App\Repository\Center\CenterMentorAssignmentRepository;
use App\Repository\Center\CenterStudentRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CenterStudentService
{
    /**
     * Create a center student service instance.
     *
     * @param CenterStudentRepository $studentRepository
     * @param CenterMentorAssignmentRepository $mentorRepository
     * @param CourseClassAssignmentService $classAssignmentService
     *
     * @return void
     */
    public function __construct(
        private readonly CenterStudentRepository $studentRepository,
        private readonly CenterMentorAssignmentRepository $mentorRepository,
        private readonly CourseClassAssignmentService $classAssignmentService
    ) {
    }

    /**
     * Parse full name into hodem and ten components.
     *
     * @param string $fullName
     *
     * @return array
     */
    public static function parseFullName(string $fullName): array
    {
        return VietnameseNameHelper::parseFullName($fullName);
    }

    /**
     * Normalize student payload with unified name and display name.
     *
     * @param array $data
     * @param string|null $masv
     *
     * @return array
     */
    public static function normalizeStudentPayload(array $data, ?string $masv = null): array
    {
        if (isset($data['masv'])) {
            $data['masv'] = preg_replace('/\s+/u', '', (string)$data['masv']);
        }

        $effectiveMasv = $masv ?: ($data['masv'] ?? '');

        if (!empty($data['ho_ten'])) {
            $data['ho_ten'] = preg_replace('/\s+/u', ' ', trim((string)$data['ho_ten']));
            $parsed = self::parseFullName($data['ho_ten']);
            $data['hodem'] = $parsed['hodem'];
            $data['ten'] = $parsed['ten'];
        } elseif (!empty($data['ten'])) {
            $hodem = !empty($data['hodem']) ? preg_replace('/\s+/u', ' ', trim((string)$data['hodem'])) : '';
            $ten = preg_replace('/\s+/u', ' ', trim((string)$data['ten']));
            $data['hodem'] = $hodem;
            $data['ten'] = $ten;
            $data['ho_ten'] = trim($hodem . ' ' . $ten);
        }

        if (isset($data['thong_tin_ban_giao'])) {
            $data['thong_tin_ban_giao'] = trim((string)$data['thong_tin_ban_giao']);
        }

        $fullName = !empty($data['ho_ten'])
            ? $data['ho_ten']
            : trim(($data['hodem'] ?? '') . ' ' . ($data['ten'] ?? ''));

        if (!empty($effectiveMasv) && !empty($fullName)) {
            $data['ten_hien_thi'] = trim($effectiveMasv . ' ' . $fullName);
        }

        return $data;
    }

    /**
     * Create a new student and handle lead conversion logic.
     *
     * @param array $data
     *
     * @return string
     */
    public function createStudent(array $data): string
    {
        $normalizedData = self::normalizeStudentPayload($data);

        return DB::transaction(function () use ($normalizedData) {
            $lead = null;

            if (!empty($normalizedData['email'])) {
                $lead = $this->studentRepository->findLeadByEmail(trim($normalizedData['email']));
            }

            if (!$lead && !empty($normalizedData['sdt_zalo_line'])) {
                $lead = $this->studentRepository->findLeadByPhone(trim($normalizedData['sdt_zalo_line']));
            }

            $masv = $this->studentRepository->createStudent($normalizedData);

            if ($lead) {
                $this->studentRepository->updateLeadConversion($lead->id, $masv);
            } else {
                $this->studentRepository->insertConvertedLead($normalizedData, $masv);
            }

            $mentorEmail = $normalizedData['mentor_email'] ?? null;

            if (!empty($mentorEmail)) {
                $assignedBy = session('email') ?: 'system';

                $this->mentorRepository->assignMentor($masv, trim($mentorEmail), null, $assignedBy);
            }

            return $masv;
        });
    }

    /**
     * Update an existing student record.
     *
     * @param string $masv
     * @param array $data
     *
     * @return bool
     */
    public function updateStudent(string $masv, array $data): bool
    {
        $normalizedData = self::normalizeStudentPayload($data, $masv);

        return $this->studentRepository->updateStudent($masv, $normalizedData);
    }

    /**
     * Grant course access and start class assignment for a student.
     *
     * @param string $masv
     * @param array $courseIds
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function registerCourses(string $masv, array $courseIds): array
    {
        $student = $this->studentRepository->findStudentByMasv($masv);

        if (!$student) {
            throw ValidationException::withMessages([
                'course_ids' => 'Không tìm thấy học viên cần đăng ký khóa học.',
            ]);
        }

        $validCourseIds = $this->studentRepository->getValidRegistrationCourseIds($courseIds);

        if (count($validCourseIds) !== count(array_unique(array_map('intval', $courseIds)))) {
            throw ValidationException::withMessages([
                'course_ids' => 'Danh sách có khóa học đã kết thúc, bị hủy hoặc không còn khả dụng.',
            ]);
        }

        $result = DB::transaction(function () use ($student, $masv, $validCourseIds): array {
            $leadId = $this->studentRepository->getOrCreateConvertedLeadId($student);
            $pendingCount = 0;
            $assignedCount = 0;

            foreach ($validCourseIds as $courseId) {
                $this->studentRepository->grantManualCourseAccess($leadId, $courseId);
                $assignment = $this->classAssignmentService->assignOrRequest(
                    $masv,
                    $leadId,
                    $courseId,
                    null,
                    true
                );

                if (!empty($assignment['assigned_class_id'])) {
                    $assignedCount++;
                }

                if (!empty($assignment['request_id'])) {
                    $pendingCount++;
                }
            }

            return compact('assignedCount', 'pendingCount');
        });
        $message = 'Đã đăng ký ' . count($validCourseIds) . ' khóa học cho học viên ' . $masv . '.';

        if ($result['assignedCount'] > 0) {
            $message .= ' Tự động xếp ' . $result['assignedCount'] . ' lớp video.';
        }

        if ($result['pendingCount'] > 0) {
            $message .= ' Đã tạo ' . $result['pendingCount'] . ' yêu cầu chờ xếp lớp.';
        }

        return $result + ['message' => $message];
    }
}
