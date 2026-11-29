<?php

namespace App\Handler\TrungTam;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterStudentTagConstants;
use App\Constants\CenterUserRoleConstants;
use App\Handler\Center\CenterStudentTagHandler;
use App\Repository\Center\CenterMentorAssignmentRepository;
use App\Repository\Center\CenterStudentRepository;
use App\Services\Center\CenterStudentImportService;
use App\Services\Center\CenterStudentService;
use App\Services\Center\StudentClassDetailService;
use App\Services\Center\StudentCurriculumService;
use App\Services\ZoomService;
use App\Traits\JsonApiTrait;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use RuntimeException;

class CenterStudentHandler
{
    use JsonApiTrait;

    /**
     * CenterStudentHandler constructor.
     *
     * @param ZoomService $zoomService
     * @param CenterMentorAssignmentRepository $mentorRepository
     * @param CenterStudentRepository $studentRepository
     * @param CenterStudentTagHandler $studentTagHandler
     * @param CenterStudentService $studentService
     * @param CenterStudentImportService $studentImportService
     * @param StudentClassDetailService $classDetailService
     * @param StudentCurriculumService $curriculumService
     */
    public function __construct(
        private readonly ZoomService $zoomService,
        private readonly CenterMentorAssignmentRepository $mentorRepository,
        private readonly CenterStudentRepository $studentRepository,
        private readonly CenterStudentTagHandler $studentTagHandler,
        private readonly CenterStudentService $studentService,
        private readonly CenterStudentImportService $studentImportService,
        private readonly StudentClassDetailService $classDetailService,
        private readonly StudentCurriculumService $curriculumService
    ) {
    }

    /**
     * Get the source path of the student import template.
     *
     * @return string
     */
    public function getImportTemplatePath(): string
    {
        return resource_path('assets/templates/mau-import-hoc-vien.xlsx');
    }

    /**
     * Get student list for center admin/staff with pagination (20 per page).
     *
     * @param int|null $lhpId
     * @param int|null $programId
     * @param int|null $courseId
     * @param string|null $search
     * @param string|null $accountStatus
     * @param string|null $scoreSort
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getList(?int $lhpId = null, ?int $programId = null, ?int $courseId = null, ?string $search = null, ?string $accountStatus = null, ?string $scoreSort = null, int $perPage = 20): LengthAwarePaginator
    {
        $assignedMasvs = $this->getAssignedMasvsForMentor();

        return $this->studentRepository->getPaginatedList($lhpId, $programId, $courseId, $search, $accountStatus, $scoreSort, $assignedMasvs, $perPage);
    }

    /**
     * Get unique student list with aggregated stats and pagination (20 per page).
     *
     * @param string|null $search
     * @param string|null $classStatus
     * @param string|null $accountStatus
     * @param string|null $scoreSort
     * @param int|null $programId
     * @param int|null $courseId
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPaginatedUniqueStudents(?string $search = null, ?string $classStatus = null, ?string $accountStatus = null, ?string $scoreSort = null, ?int $programId = null, ?int $courseId = null, int $perPage = 20): LengthAwarePaginator
    {
        $assignedMasvs = $this->getAssignedMasvsForMentor();

        return $this->studentRepository->getPaginatedUniqueStudents($search, $classStatus, $accountStatus, $scoreSort, $programId, $courseId, $assignedMasvs, $perPage);
    }

    /**
     * Get accurate student counts (total and activated).
     *
     * @param int|null $lhpId
     * @param int|null $programId
     * @param string|null $search
     *
     * @return array
     */
    public function getStudentCounts(?int $lhpId = null, ?int $programId = null, ?string $search = null): array
    {
        $assignedMasvs = $this->getAssignedMasvsForMentor();

        return $this->studentRepository->getStudentCounts($lhpId, $programId, $search, $assignedMasvs);
    }

    /**
     * Check if current user can access student record.
     *
     * @param string $masv
     *
     * @return bool
     */
    public function canAccessStudent(string $masv): bool
    {
        $role = session('center_user_role');

        if (CenterUserRoleConstants::ROLE_COVAN === $role) {
            $mentorEmail = session('email');

            return $this->mentorRepository->isStudentAssignedToMentor($masv, $mentorEmail);
        }

        return true;
    }

    /**
     * Get full student detail data package.
     *
     * @param string $masv
     *
     * @return array|null
     */
    public function getStudentDetail(string $masv): ?array
    {
        if (!$this->canAccessStudent($masv)) {
            $this->throwJsonForbidden('Cố vấn học tập chỉ có quyền xem chi tiết học viên được phân công.');
        }

        $detail = $this->studentRepository->getDetailRecords($masv);
        $sv = $detail['sv'];

        if (!$sv) {
            return null;
        }

        $enrollments = $detail['enrollments'];
        $registeredCourses = $this->prepareRegisteredCoursesForDetail(collect($detail['registeredCourses'] ?? []));
        $coursesCount = $registeredCourses->count();
        $progress = $detail['progress'];
        $quizAttempts = $detail['quizAttempts'];
        $examAttempts = $detail['examAttempts'];
        $hwSubmissions = $detail['hwSubmissions'];
        $attendance = $detail['attendance'];

        $progressStats = [
            'total_items' => count($progress),
            'completed' => collect($progress)->where('completed', true)->count(),
            'quiz_taken' => count($quizAttempts),
            'exam_taken' => count($examAttempts),
            'hw_submitted' => count($hwSubmissions),
        ];

        $mentors = $this->mentorRepository->getMentorsForStudent($masv);
        $availableMentors = CenterUserRoleConstants::ROLE_COVAN === session('center_user_role')
            ? collect()
            : $this->mentorRepository->getAvailableMentors();
        $primaryMentor = $mentors->first();
        $hasMentor = null !== $primaryMentor;
        $mentorName = $hasMentor ? $primaryMentor->ho_ten : '';
        $mentorEmail = $hasMentor ? $primaryMentor->mentor_email : '';

        $enrollments = $this->studentTagHandler->attachEnrollmentTags($enrollments, $masv);
        $enrollments = $this->classDetailService->attach($masv, $enrollments, $progress);
        $studentTagCatalog = $this->studentTagHandler->getTagCatalog();
        $studentTagToggleUrl = route(CenterStudentTagConstants::ROUTE_STUDENT_TOGGLE, ['masv' => $masv]);

        return compact(
            'sv',
            'enrollments',
            'registeredCourses',
            'coursesCount',
            'progress',
            'quizAttempts',
            'examAttempts',
            'hwSubmissions',
            'attendance',
            'progressStats',
            'mentors',
            'availableMentors',
            'hasMentor',
            'mentorName',
            'mentorEmail',
            'studentTagCatalog',
            'studentTagToggleUrl'
        );
    }

    /**
     * Get classes in which the student has participated.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getStudentClassHistory(string $masv): array
    {
        if (!$this->canAccessStudent($masv)) {
            $this->throwJsonForbidden('Cố vấn học tập chỉ có quyền xem học viên được phân công.');
        }

        $student = $this->studentRepository->findStudentSelectionByMasv($masv);

        if (!$student) {
            return ['student' => null, 'classes' => []];
        }

        $classRecords = $this->studentRepository->getStudentClassHistory($masv);
        $curricula = $this->curriculumService->getCurriculaByLhpIds(
            $classRecords->pluck('id')->map(static fn ($id) => (int)$id)->all()
        );
        $progressSummaries = $this->curriculumService->getProgressSummariesByCurricula($curricula, $masv);

        $classes = $classRecords
            ->map(function (object $class) use ($progressSummaries): array {
                $startDate = $class->ngay_bat_dau ? Carbon::parse($class->ngay_bat_dau)->format('d/m/Y') : 'Chưa cập nhật';
                $endDate = $class->ngay_ket_thuc ? Carbon::parse($class->ngay_ket_thuc)->format('d/m/Y') : 'Chưa cập nhật';
                $progress = $progressSummaries[(int)$class->id] ?? ['done' => 0, 'total' => 0, 'percent' => 0];

                return [
                    'id' => (int)$class->id,
                    'code' => $class->ma_lop ?: '—',
                    'name' => $class->ten_lop ?: 'Lớp học',
                    'course_name' => $class->course_name ?: 'Chưa gắn khóa học',
                    'program_name' => $class->program_name,
                    'opened_at' => $class->enrollment_created_at
                        ? Carbon::parse($class->enrollment_created_at)->format('d/m/Y H:i')
                        : ($class->ngay_dang_ky ? Carbon::parse($class->ngay_dang_ky)->format('d/m/Y') : 'Chưa cập nhật'),
                    'schedule' => $startDate . ' — ' . $endDate,
                    'status' => (int)$class->enrollment_status === CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE
                        ? 'Đang tham gia'
                        : 'Đã kết thúc / rời lớp',
                    'is_active' => (int)$class->enrollment_status === CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE,
                    'progress_done' => (int)$progress['done'],
                    'progress_total' => (int)$progress['total'],
                    'progress_percent' => (int)$progress['percent'],
                ];
            })
            ->values()
            ->all();

        return [
            'student' => [
                'masv' => $student->masv,
                'name' => trim(($student->hodem ?? '') . ' ' . ($student->ten ?? '')) ?: $student->masv,
                'email' => $student->email,
            ],
            'classes' => $classes,
        ];
    }

    /**
     * Prepare registered courses display view data for student detail.
     *
     * @param Collection $courses
     *
     * @return Collection
     */
    public function prepareRegisteredCoursesForDetail(Collection $courses): Collection
    {
        return $courses->map(function ($course) {
            $classes = collect($course->assigned_classes ?? []);
            $requests = collect($course->assignment_requests ?? []);

            $assignedCount = $classes->count();
            $classCodes = $classes->pluck('class_code')->filter()->values()->all();
            $classNames = $classes->pluck('class_name')->filter()->values()->all();

            $openRequest = $requests->first(function ($r) {
                return in_array($r->request_status, CenterClassAssignmentConstants::OPEN_REQUEST_STATUSES, true);
            });

            $grantedAtFormatted = !empty($course->granted_at) ? date('d/m/Y', strtotime($course->granted_at)) : '—';

            if ($assignedCount > 0) {
                $statusKey = 'assigned';
                $statusLabel = 'Đã xếp lớp';
                $statusBadgeTone = 'green';
                $statusDetail = 1 === $assignedCount
                    ? 'Đã xếp vào lớp ' . ($classes->first()->class_name ?? $classes->first()->class_code)
                    : 'Đã xếp vào ' . $assignedCount . ' lớp (' . implode(', ', $classCodes) . ')';
                $hasPendingRequest = false;
                $requestStatusLabel = null;
                $requestDate = null;
            } elseif (null !== $openRequest) {
                $isProcessing = CenterClassAssignmentConstants::REQUEST_STATUS_PROCESSING === $openRequest->request_status;
                $statusKey = $isProcessing ? 'processing' : 'pending';
                $statusLabel = $isProcessing ? 'Đang xử lý xếp lớp' : 'Chờ xếp lớp';
                $statusBadgeTone = 'amber';
                $requestStatusLabel = $isProcessing ? 'Đang xử lý' : 'Chờ xếp lớp';
                $requestDate = !empty($openRequest->requested_at) ? date('d/m/Y', strtotime($openRequest->requested_at)) : null;
                $statusDetail = 'Đang có yêu cầu chờ xếp lớp' . ($requestDate ? ' (tạo ngày ' . $requestDate . ')' : '');
                $hasPendingRequest = true;
            } else {
                $statusKey = 'registered';
                $statusLabel = 'Đã đăng ký / Chờ xếp lớp';
                $statusBadgeTone = 'blue';
                $statusDetail = 'Học viên đã có quyền khóa học, đang chờ xếp vào lớp phù hợp';
                $hasPendingRequest = false;
                $requestStatusLabel = null;
                $requestDate = null;
            }

            $thumbCandidate = !empty($course->course_thumbnail)
                ? $course->course_thumbnail
                : (!empty($course->course_thumbnail_url)
                    ? $course->course_thumbnail_url
                    : ($course->program_thumbnail ?? null));

            $course->thumbnail_url = $this->resolveMediaUrl($thumbCandidate);
            $course->status_key = $statusKey;
            $course->status_label = $statusLabel;
            $course->status_badge_tone = $statusBadgeTone;
            $course->status_detail = $statusDetail;
            $course->has_pending_request = $hasPendingRequest;
            $course->request_status_label = $requestStatusLabel;
            $course->request_date = $requestDate;
            $course->formatted_granted_at = $grantedAtFormatted;
            $course->assigned_classes_count = $assignedCount;
            $course->assigned_class_codes = $classCodes;
            $course->assigned_class_names = $classNames;

            return $course;
        });
    }

    /**
     * Get data context for create student form.
     *
     * @return array
     */
    public function getStudentCreateData(): array
    {
        $nextMasv = $this->studentRepository->generateNextMasv();
        $availableMentors = $this->mentorRepository->getAvailableMentors();

        return compact('nextMasv', 'availableMentors');
    }

    /**
     * Create student profile and optional mentor assignment.
     *
     * @param array $data
     *
     * @return string
     */
    public function createStudent(array $data): string
    {
        $masv = $this->studentService->createStudent($data);

        return $masv;
    }

    /**
     * Get student and course options for course registration.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getCourseRegistrationData(string $masv): array
    {
        if (!$this->canAccessStudent($masv)) {
            $this->throwJsonForbidden('Bạn không có quyền đăng ký khóa học cho học viên này.');
        }

        $student = $this->studentRepository->findStudentByMasv($masv);

        if (!$student) {
            return [];
        }

        $courses = $this->studentRepository->getAvailableRegistrationCourses();
        $registeredCourseIds = $this->studentRepository->getActiveCourseAccessIds($masv);
        $courseIds = $courses->pluck('id')->map(static fn ($id): int => (int)$id)->all();
        $classesByCourse = $this->studentRepository
            ->getClassesForRegistrationCourses($courseIds)
            ->groupBy('course_id');

        return compact('student', 'courses', 'registeredCourseIds', 'classesByCourse');
    }

    /**
     * Register courses and start class assignment for a student.
     *
     * @param string $masv
     * @param array $courseIds
     *
     * @return array
     */
    public function registerCourses(string $masv, array $courseIds): array
    {
        if (!$this->canAccessStudent($masv)) {
            $this->throwJsonForbidden('Bạn không có quyền đăng ký khóa học cho học viên này.');
        }

        return $this->studentService->registerCourses($masv, $courseIds);
    }

    /**
     * Get student edit form data with mentor assignment options.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getStudentEditData(string $masv): array
    {
        if (!$this->canAccessStudent($masv)) {
            $this->throwJsonForbidden('Cố vấn học tập không có quyền chỉnh sửa học viên ngoài phạm vi phân công.');
        }

        $sv = $this->studentRepository->findStudentByMasv($masv);

        if (!$sv) {
            return [];
        }

        $mentors = $this->mentorRepository->getMentorsForStudent($masv);
        $availableMentors = CenterUserRoleConstants::ROLE_COVAN === session('center_user_role')
            ? collect()
            : $this->mentorRepository->getAvailableMentors();
        $primaryMentor = $mentors->first();
        $currentMentorEmail = $primaryMentor ? $primaryMentor->mentor_email : '';
        $currentMentorName = $primaryMentor ? $primaryMentor->ho_ten : '';

        return compact('sv', 'mentors', 'availableMentors', 'currentMentorEmail', 'currentMentorName');
    }

    /**
     * Update student profile and mentor assignment.
     *
     * @param string $masv
     * @param array $data
     * @param string|null $mentorEmail
     *
     * @return bool
     */
    public function updateStudent(string $masv, array $data, ?string $mentorEmail = null): bool
    {
        if (!$this->canAccessStudent($masv)) {
            $this->throwJsonForbidden('Cố vấn học tập không có quyền chỉnh sửa học viên ngoài phạm vi phân công.');
        }

        $isMentor = CenterUserRoleConstants::ROLE_COVAN === session('center_user_role');

        if ($isMentor) {
            unset($data['mentor_email']);
            $mentorEmail = null;
        }

        $this->studentService->updateStudent($masv, $data);
        $effectiveMentor = $isMentor
            ? null
            : (null !== $mentorEmail ? $mentorEmail : ($data['mentor_email'] ?? null));

        if (null !== $effectiveMentor) {
            $cleanMentorEmail = trim($effectiveMentor);

            if (!empty($cleanMentorEmail)) {
                $assignedBy = session('email') ?: 'system';
                $this->mentorRepository->assignMentor($masv, $cleanMentorEmail, null, $assignedBy);
            } else {
                $this->mentorRepository->removeAllMentorAssignments($masv);
            }
        }

        return true;
    }

    /**
     * Toggle student status (active/disabled).
     *
     * @param string $masv
     *
     * @return bool
     */
    public function toggleStudentStatus(string $masv): bool
    {
        if (!$this->canAccessStudent($masv)) {
            $this->throwJsonForbidden('Cố vấn học tập không có quyền thao tác học viên ngoài phạm vi phân công.');
        }

        return $this->studentRepository->toggleStudentStatus($masv);
    }

    /**
     * Delete student record.
     *
     * @param string $masv
     *
     * @return bool
     */
    public function deleteStudent(string $masv): bool
    {
        if (!$this->canAccessStudent($masv)) {
            $this->throwJsonForbidden('Cố vấn học tập không có quyền thao tác học viên ngoài phạm vi phân công.');
        }

        return $this->studentRepository->deleteStudent($masv);
    }

    /**
     * Assign mentor to student.
     *
     * @param string $masv
     * @param string $mentorEmail
     *
     * @return bool
     */
    public function assignMentor(string $masv, string $mentorEmail): bool
    {
        $assignedBy = session('email') ?: 'system';

        return $this->mentorRepository->assignMentor($masv, $mentorEmail, null, $assignedBy);
    }

    /**
     * Unassign mentor from student.
     *
     * @param string $masv
     * @param string $mentorEmail
     *
     * @return bool
     */
    public function unassignMentor(string $masv, string $mentorEmail): bool
    {
        return $this->mentorRepository->unassignMentor($masv, $mentorEmail);
    }

    /**
     * Import students from an uploaded spreadsheet into a class.
     *
     * @param UploadedFile $file
     * @param int $lhpId
     *
     * @return array
     */
    public function importStudents(UploadedFile $file, int $lhpId): array
    {
        if ($lhpId <= 0 || !$this->studentRepository->classExists($lhpId)) {
            return [
                'imported' => 0,
                'skipped' => 0,
                'errors' => ['Vui lòng chọn lớp học phần hợp lệ trước khi import.'],
            ];
        }

        $rows = $this->studentImportService->readRows($file);

        if (empty($rows)) {
            return [
                'imported' => 0,
                'skipped' => 0,
                'errors' => ['File import không có dữ liệu học viên.'],
            ];
        }

        $masvs = array_values(array_filter(array_map(
            static fn (array $row): string => trim((string)($row['masv'] ?? '')),
            $rows
        )));
        $emails = array_values(array_filter(array_map(
            static fn (array $row): string => strtolower(trim((string)($row['email'] ?? ''))),
            $rows
        )));
        $phones = array_values(array_filter(array_map(
            static fn (array $row): string => trim((string)($row['sdt_zalo_line'] ?? $row['dienthoai'] ?? '')),
            $rows
        )));
        $validation = $this->studentImportService->validateRows(
            $rows,
            $this->studentRepository->getExistingEmails($emails),
            $this->studentRepository->getExistingPhones($phones),
            $this->studentRepository->getExistingMasvs($masvs)
        );

        if (!empty($validation['errors'])) {
            return [
                'imported' => 0,
                'skipped' => 0,
                'errors' => $validation['errors'],
            ];
        }

        $imported = $this->studentRepository->importStudentsIntoClass(
            $validation['validatedRows'],
            $lhpId
        );

        if ($imported > 0) {
            $this->zoomService->syncClassMeetingInvitees($lhpId);
        }

        return [
            'imported' => $imported,
            'skipped' => 0,
            'errors' => [],
        ];
    }

    /**
     * Import validated students batch into a class.
     *
     * @param array $rows
     * @param int $lhpId
     *
     * @return array
     */
    public function importStudentsBatch(array $rows, int $lhpId): array
    {
        if ($lhpId <= 0 || !$this->studentRepository->classExists($lhpId)) {
            return [
                'success' => false,
                'imported' => 0,
                'error' => 'Vui lòng chọn lớp học phần hợp lệ trước khi import.',
            ];
        }

        if (empty($rows)) {
            return [
                'success' => false,
                'imported' => 0,
                'error' => 'Danh sách học viên rỗng.',
            ];
        }

        $masvs = array_values(array_filter(array_map(
            static fn (array $row): string => trim((string)($row['masv'] ?? '')),
            $rows
        )));
        $emails = array_values(array_filter(array_map(
            static fn (array $row): string => strtolower(trim((string)($row['email'] ?? ''))),
            $rows
        )));
        $phones = array_values(array_filter(array_map(
            static fn (array $row): string => trim((string)($row['sdt_zalo_line'] ?? $row['dienthoai'] ?? '')),
            $rows
        )));

        $validation = $this->studentImportService->validateRows(
            $rows,
            $this->studentRepository->getExistingEmails($emails),
            $this->studentRepository->getExistingPhones($phones),
            $this->studentRepository->getExistingMasvs($masvs)
        );

        if (!empty($validation['errors'])) {
            return [
                'success' => false,
                'imported' => 0,
                'error' => implode('; ', array_slice($validation['errors'], 0, 5)),
            ];
        }

        if (empty($validation['validatedRows'])) {
            return [
                'success' => false,
                'imported' => 0,
                'error' => 'Không có học viên hợp lệ.',
            ];
        }
        $imported = $this->studentRepository->importStudentsIntoClass(
            $validation['validatedRows'],
            $lhpId
        );

        if ($imported > 0) {
            $this->zoomService->syncClassMeetingInvitees($lhpId);
        }

        return [
            'success' => true,
            'imported' => $imported,
            'total' => count($rows),
            'errors' => $validation['errors'] ?? [],
        ];
    }

    /**
     * Get overall learning progress percent for student.
     *
     * @param string $masv
     * @param int $programId
     *
     * @return float
     */
    public function getProgressPercent(string $masv, int $programId): float
    {
        return $this->studentRepository->getProgressPercent($masv, $programId);
    }

    /**
     * Get class options.
     *
     * @return Collection
     */
    public function getClasses(): Collection
    {
        return $this->studentRepository->getClassOptions();
    }

    /**
     * Get program options.
     *
     * @return Collection
     */
    public function getPrograms(): Collection
    {
        return $this->studentRepository->getProgramOptions();
    }

    /**
     * Get course options.
     *
     * @return Collection
     */
    public function getCourses(): Collection
    {
        return $this->studentRepository->getCourseOptions();
    }

    /**
     * Find which import candidates already exist on the system.
     *
     * @param array $masvs
     * @param array $emails
     * @param array $phones
     *
     * @return array
     */
    public function findExistingImportIdentifiers(array $masvs, array $emails, array $phones): array
    {
        $emails = array_map(static fn (string $email): string => strtolower(trim($email)), $emails);
        $phones = array_map('trim', $phones);

        return [
            'masvs' => array_map('strval', array_keys($this->studentRepository->getExistingMasvs($masvs))),
            'emails' => array_map('strval', array_keys($this->studentRepository->getExistingEmails($emails))),
            'phones' => array_map('strval', array_keys($this->studentRepository->getExistingPhones($phones))),
        ];
    }

    /**
     * Mark learning progress for a student.
     *
     * @param array $data
     *
     * @return void
     */
    public function markProgress(array $data): void
    {
        $this->studentRepository->markProgress($data);
    }

    /**
     * Create a student and prepare the class selection payload.
     *
     * @param array $data
     *
     * @throws RuntimeException
     *
     * @return array
     */
    public function quickCreateStudent(array $data): array
    {
        $masv = $this->studentService->createStudent($data);
        $student = $this->studentRepository->findStudentSelectionByMasv($masv);

        if (!$student) {
            throw new RuntimeException('The newly created student could not be loaded.');
        }

        return [
            'masv' => $student->masv,
            'hodem' => $student->hodem ?? '',
            'ten' => $student->ten ?? '',
            'email' => $student->email ?? '',
        ];
    }

    /**
     * Get students for the class setup browser.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getClassSetupStudents(array $filters): array
    {
        $result = $this->studentRepository->getClassSetupStudents(
            $filters['q'],
            $filters['scope'],
            $filters['period'],
            $filters['offset'],
            $filters['limit'],
            $this->getAssignedMasvsForMentor(),
            $filters['exclude_ids']
        );

        return [
            'results' => $result['students']->map(static fn (object $student): array => [
                'masv' => $student->masv,
                'hodem' => $student->hodem ?? '',
                'ten' => $student->ten ?? '',
                'email' => $student->email ?? '',
                'phone' => $student->sdt_zalo_line ?: ($student->dienthoai ?? ''),
                'registered_at' => !empty($student->created_at)
                    ? Carbon::parse($student->created_at)->format('d/m/Y H:i')
                    : '—',
            ])->values()->all(),
            'has_more' => $result['has_more'],
            'next_offset' => $filters['offset'] + $result['students']->count(),
        ];
    }

    /**
     * Get assigned student masvs if current user is a Cố vấn học tập.
     *
     * @return array|null
     */
    private function getAssignedMasvsForMentor(): ?array
    {
        $role = session('center_user_role');

        if (CenterUserRoleConstants::ROLE_COVAN === $role) {
            $mentorEmail = session('email');

            return $this->mentorRepository->getAssignedStudentIds($mentorEmail);
        }

        return null;
    }

    /**
     * Resolve media URL to absolute URL.
     *
     * @param string|null $path
     *
     * @return string|null
     */
    private function resolveMediaUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $target = trim($path);

        if (str_starts_with($target, 'http://') || str_starts_with($target, 'https://')) {
            return $target;
        }

        $normalized = ltrim($target, '/');
        $r2Url = config('filesystems.disks.r2.url') ?: env('CLOUDFLARE_R2_URL');

        if (!empty($r2Url)) {
            if (str_starts_with($normalized, 'storage/')) {
                $normalized = substr($normalized, 8);
            }

            return rtrim($r2Url, '/') . '/' . ltrim($normalized, '/');
        }

        if (str_starts_with($normalized, 'center_courses/') || str_starts_with($normalized, 'center_classes/') || str_starts_with($normalized, 'center_programs/') || str_starts_with($normalized, 'uploads/') || str_starts_with($normalized, 'avatars/')) {
            return asset('storage/' . $normalized);
        }

        return asset($normalized);
    }
}
