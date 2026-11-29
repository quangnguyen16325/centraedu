<?php

namespace App\Handler\Center;

use App\Constants\BbbConstants;
use App\Constants\CenterClassCodeConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterClassScheduleConstants;
use App\Constants\CenterClassSetupConstants;
use App\Constants\CenterClassSetupResultConstants;
use App\Constants\CenterClassTypeConstants;
use App\Constants\CenterClassroomRecordingConstants;
use App\Constants\CenterClassroomWorkspaceConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterUserRoleConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\JitsiClassroomConstants;
use App\Constants\MeetingPlatformConstants;
use App\Constants\ZoomMeetingConstants;
use App\Repository\Center\CenterClassEnrollmentRepository;
use App\Repository\Center\CenterClassRepository;
use App\Repository\Center\CenterClassSessionRepository;
use App\Repository\Center\CenterClassSetupResultRepository;
use App\Repository\Center\CenterConfigBaoNghiRepository;
use App\Repository\Center\CenterClassroomWorkspaceRepository;
use App\Repository\Center\ClassroomConfigRepository;
use App\Repository\Center\ClassroomRecordingRepository;
use App\Services\Center\CenterClassLearningConfigService;
use App\Services\Center\CenterClassProgramScheduleService;
use App\Services\Center\CenterClassLifecycleService;
use App\Services\Center\CenterClassSessionSyncService;
use App\Services\Center\CenterClassSetupValidationService;
use App\Services\Center\CenterClassStudentAssignmentService;
use App\Services\Center\CenterClassStudentImportService;
use App\Services\Center\CenterClassTeacherAssignmentService;
use App\Services\Center\CenterClassSetupResultService;
use App\Services\Center\ClassAssignmentRequestService;
use App\Services\Center\CenterLopHocPhanFormService;
use App\Services\Center\JlptCertificateLeaderboardService;
use App\Services\Center\JlptExamLeaderboardService;
use App\Services\JitsiService;
use App\Services\MeetingAccessService;
use App\Services\ZoomService;
use App\Support\CenterClassScheduleCycle;
use App\Jobs\SyncClassZoomInvitees;
use App\Validators\Request\CenterLopHocPhanValidator;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use stdClass;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class LopHocPhanHandler
{
    public function __construct(
        private readonly ZoomService $zoomService,
        private readonly CenterClassLearningConfigService $learningConfigService,
        private readonly CenterClassProgramScheduleService $programScheduleService,
        private readonly CenterClassLifecycleService $classLifecycleService,
        private readonly CenterLopHocPhanValidator $formValidator,
        private readonly CenterClassSetupValidationService $setupValidationService,
        private readonly CenterLopHocPhanFormService $formService,
        private readonly ClassroomConfigRepository $classroomConfigRepository,
        private readonly CenterClassEnrollmentRepository $enrollmentRepository,
        private readonly CenterClassRepository $classRepository,
        private readonly CenterConfigBaoNghiRepository $leaveConfigRepository,
        private readonly CenterClassSessionRepository $classSessionRepository,
        private readonly CenterClassSessionSyncService $classSessionSyncService,
        private readonly CenterClassStudentAssignmentService $studentAssignmentService,
        private readonly CenterClassStudentImportService $studentImportService,
        private readonly CenterClassTeacherAssignmentService $teacherAssignmentService,
        private readonly CenterClassSetupResultRepository $setupResultRepository,
        private readonly ClassroomRecordingRepository $classroomRecordingRepository,
        private readonly CenterClassroomWorkspaceRepository $classroomWorkspaceRepository,
        private readonly CenterClassSetupResultService $setupResultService,
        private readonly ClassAssignmentRequestService $assignmentRequestService,
        private readonly JitsiService $jitsiService,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly JlptExamLeaderboardService $examLeaderboardService,
        private readonly JlptCertificateLeaderboardService $certificateLeaderboardService
    ) {
    }

    /**
     * Create a class from setup request data.
     *
     * @param Request $request
     *
     * @throws AuthorizationException|ValidationException
     *
     * @return array
     */
    public function createFromSetupRequest(Request $request): array
    {
        $validated = $this->formValidator->validateStore($request);
        $this->setupValidationService->validate(array_merge($request->all(), $validated));
        $learningConfig = $this->learningConfigService->buildFromRequest($request);
        $courseName = $this->classRepository->getCourseName((int)$validated['khoa_hoc_id']);

        if (null === $courseName) {
            throw ValidationException::withMessages([
                'khoa_hoc_id' => 'Khóa học đã chọn không tồn tại.',
            ]);
        }

        $formData = $this->formService->buildStoreData(
            $request,
            $validated,
            $learningConfig,
            $courseName
        );
        $studentIds = $this->studentAssignmentService->validateRoster(
            $formData['student_ids'],
            (int)$formData['class_data']['so_luong_toi_da']
        );
        $allowScheduleConflicts = (bool)($validated['allow_schedule_conflicts'] ?? false);
        $this->validateStudentSchedule($formData['class_data'], $studentIds, null, $allowScheduleConflicts);
        $this->teacherAssignmentService->validate($formData['class_data'], null, $allowScheduleConflicts);
        $requestToken = (string)$validated['setup_request_token'];
        $snapshot = $this->buildSetupResultSnapshot($formData);
        $claim = $this->setupResultService->claim($requestToken, $this->currentActor(), $snapshot);

        if (!$claim['should_process']) {
            return $this->buildDuplicateSetupResult($claim['result']);
        }

        $resultId = (int)$claim['result']['id'];

        try {
            $classId = $this->createClassSetup(
                $formData['class_data'],
                $formData['student_ids'],
                $formData['classroom_config'],
                $resultId,
                $allowScheduleConflicts
            );
            $this->assignmentRequestService->markAssignedAfterClassCreated(
                $formData['assignment_request_id'],
                $classId,
                $this->currentActor()
            );
            $sessionCount = 0;
            $sessionRows = [];
            $warning = null;

            try {
                $this->generateSessions($classId);
            } catch (Throwable) {
                $warning = 'Lớp đã tạo nhưng chưa hoàn tất việc sinh buổi học.';
            }

            try {
                $sessionRows = $this->buildSetupSessionSnapshot(
                    $this->classSessionRepository->getSetupResultSessions($classId)
                );
                $sessionCount = count($sessionRows);

                if (0 === $sessionCount && $this->hasConfiguredSessionSchedule($formData['class_data'])) {
                    $warning = 'Lớp đã tạo nhưng chưa sinh được buổi học theo lịch đã cấu hình.';
                }
            } catch (Throwable) {
                $warning = $warning ?: 'Lớp đã tạo nhưng chưa tải được danh sách buổi học.';
            }

            $snapshot['results'][0]['class_id'] = $classId;
            $snapshot['results'][0]['session_count'] = $sessionCount;
            $snapshot['results'][0]['sessions'] = $sessionRows;
            $snapshot['results'][0]['result_label'] = CenterClassSetupResultConstants::STATUS_LABELS[
                CenterClassSetupResultConstants::STATUS_SUCCESS
            ];
            $snapshot['results'][0]['warning'] = $warning;

            if (!$this->setupResultService->markSuccess(
                $resultId,
                $classId,
                $sessionCount,
                $snapshot,
                $warning
            )) {
                throw new RuntimeException('Unable to complete the class setup result.');
            }

            return [
                'result_token' => $requestToken,
                'class_id' => $classId,
                'session_count' => $sessionCount,
                'status' => CenterClassSetupResultConstants::STATUS_SUCCESS,
            ];
        } catch (ValidationException $exception) {
            $this->setupResultService->releasePending($resultId);

            throw $exception;
        } catch (Throwable) {
            $snapshot['results'][0]['result_label'] = CenterClassSetupResultConstants::STATUS_LABELS[
                CenterClassSetupResultConstants::STATUS_FAILED
            ];
            $snapshot['results'][0]['warning'] = 'Không thể hoàn tất việc tạo lớp. Vui lòng kiểm tra dữ liệu và thử lại.';
            $this->setupResultService->markFailed(
                $resultId,
                $snapshot,
                'Không thể hoàn tất việc tạo lớp. Vui lòng kiểm tra dữ liệu và thử lại.'
            );

            return [
                'result_token' => $requestToken,
                'class_id' => null,
                'session_count' => 0,
                'status' => CenterClassSetupResultConstants::STATUS_FAILED,
            ];
        }
    }

    /**
     * Update a class from setup request data.
     *
     * @param Request $request
     * @param int $classId
     *
     * @throws QueryException|ValidationException
     *
     * @return int
     */
    public function updateFromSetupRequest(Request $request, int $classId): int
    {
        $existingClass = $this->classRepository->findActiveById($classId);

        if ($existingClass) {
            if (empty($request->input('selected_programs'))) {
                $programSelections = $this->resolveStoredProgramSelections($existingClass);

                if (!empty($programSelections)) {
                    $pIds = array_column($programSelections, 'id');
                    $pPositions = collect($programSelections)->pluck('thu_tu', 'id')->all();
                    $request->merge([
                        'selected_programs' => $pIds,
                        'program_thu_tu' => $pPositions,
                    ]);
                }
            }

            if (empty($request->input('student_roster_version'))) {
                $studentIds = $this->enrollmentRepository->getStudentIds($classId);
                $request->merge([
                    'student_roster_version' => $this->studentAssignmentService->createRosterVersion($studentIds),
                    'student_assignment_submitted' => '1',
                ]);
            }
        }

        $validated = $this->formValidator->validateUpdate($request, $classId);
        $this->setupValidationService->validate(
            array_merge($request->all(), $validated),
            $classId
        );
        $learningConfig = $this->learningConfigService->buildFromRequest($request, $classId);
        $courseName = $this->classRepository->getCourseName((int)$validated['khoa_hoc_id']);

        if (null === $courseName) {
            throw ValidationException::withMessages([
                'khoa_hoc_id' => 'Khóa học đã chọn không tồn tại.',
            ]);
        }

        $formData = $this->formService->buildUpdateData(
            $request,
            $validated,
            $learningConfig,
            $courseName
        );
        $studentIds = $this->studentAssignmentService->validateRoster(
            $formData['student_ids'],
            (int)$formData['class_data']['so_luong_toi_da']
        );
        $allowScheduleConflicts = (bool)($validated['allow_schedule_conflicts'] ?? false);
        $this->validateStudentSchedule(
            $formData['class_data'],
            $studentIds,
            $classId,
            $allowScheduleConflicts
        );

        try {
            $this->classRepository->transaction(function () use (
                $classId,
                $formData,
                $studentIds,
                $validated,
                $allowScheduleConflicts
            ): void {
                $class = $this->classRepository->findEnrollmentSettingsForUpdate($classId);

                if (!$class) {
                    throw ValidationException::withMessages([
                        'masv_select' => 'Lớp học không tồn tại hoặc đã bị xóa.',
                    ]);
                }

                $formData['class_data'] = $this->formService->resolveExtendedClassData($formData['class_data'], $class);

                $this->teacherAssignmentService->validate(
                    $formData['class_data'],
                    $classId,
                    $allowScheduleConflicts
                );
                $this->studentAssignmentService->synchronizeLockedRoster(
                    $classId,
                    $studentIds,
                    $validated['student_roster_version'],
                    (int)$formData['class_data']['so_luong_toi_da']
                );
                $this->classRepository->update(
                    $classId,
                    $this->buildClassUpdateData($formData['class_data'])
                );
                $this->saveClassroomConfig($classId, $formData['classroom_config']);
            });
        } catch (QueryException $exception) {
            $this->throwClassCodeValidationException($exception);

            throw $exception;
        }

        $created = $this->synchronizeFutureSessions($classId);
        SyncClassZoomInvitees::dispatch($classId);

        return $created;
    }

    /**
     * Add a student from request data.
     *
     * @param Request $request
     * @param int $classId
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function addStudentFromRequest(Request $request, int $classId): void
    {
        $validated = $this->formValidator->validateStudent($request);
        $this->addStudent($classId, $validated['masv']);
    }

    /**
     * Remove a student from request data.
     *
     * @param Request $request
     * @param int $classId
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function removeStudentFromRequest(Request $request, int $classId): void
    {
        $validated = $this->formValidator->validateStudent($request);
        $this->removeStudent($classId, $validated['masv']);
    }

    /**
     * Import students from request data.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return int
     */
    public function importStudentsFromRequest(Request $request, int $classId): int
    {
        $validated = $this->formValidator->validateStudentBatch($request);

        return $this->importStudents($classId, $validated['student_ids']);
    }

    /**
     * Download the class student assignment import template.
     *
     * @return BinaryFileResponse
     */
    public function downloadStudentImportTemplate(): BinaryFileResponse
    {
        return response()->download(
            resource_path('assets/templates/mau-gan-hoc-vien-vao-lop.csv'),
            'mau-them-hoc-vien-vao-lop.csv',
            ['Content-Type' => 'text/csv; charset=UTF-8']
        );
    }

    /**
     * Preview a student import file.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function previewStudentImport(Request $request): array
    {
        $validated = $this->formValidator->validateStudentImportPreview($request);

        return $this->studentImportService->preview($validated['student_file']);
    }

    /**
     * Get list of classes.
     *
     * @param string|null $search
     * @param string|null $status
     * @param int|null $programId
     * @param string|null $loai
     * @param int|null $khoaHocId
     * @param int|null $giangVienId
     *
     * @return Collection
     */
    public function getList(
        ?string $search = null,
        ?string $status = null,
        ?int $programId = null,
        ?string $loai = null,
        ?int $khoaHocId = null,
        ?int $giangVienId = null
    ): Collection {
        return $this->classRepository->getLegacyList([
            'search' => $search,
            'status' => $status,
            'program_id' => $programId,
            'loai' => $loai,
            'khoa_hoc_id' => $khoaHocId,
            'giang_vien_id' => $giangVienId,
        ]);
    }

    /**
     * Get paginated list of classes.
     *
     * @param string|null $search
     * @param string|null $status
     * @param int|null $programId
     * @param string|null $loai
     * @param int $perPage
     * @param int|null $khoaHocId
     * @param int|null $giangVienId
     *
     * @return LengthAwarePaginator
     */
    public function getPaginatedList(
        ?string $search = null,
        ?string $status = null,
        ?int $programId = null,
        ?string $loai = null,
        int $perPage = 15,
        ?int $khoaHocId = null,
        ?int $giangVienId = null
    ): LengthAwarePaginator {
        return $this->classRepository->paginateLegacyList([
            'search' => $search,
            'status' => $status,
            'program_id' => $programId,
            'loai' => $loai,
            'khoa_hoc_id' => $khoaHocId,
            'giang_vien_id' => $giangVienId,
        ], $perPage);
    }

    /**
     * Get stats for classes matching filters.
     *
     * @param string|null $search
     * @param string|null $status
     * @param int|null $programId
     * @param string|null $loai
     * @param int|null $khoaHocId
     * @param int|null $giangVienId
     *
     * @return array
     */
    public function getStats(?string $search = null, ?string $status = null, ?int $programId = null, ?string $loai = null, ?int $khoaHocId = null, ?int $giangVienId = null): array
    {
        $query = DB::table('table_center_lophocphan AS clhp')
            ->leftJoin('table_center_monhoc AS mh', 'clhp.id_hocphan', '=', 'mh.id')
            ->whereNull('clhp.deleted_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('clhp.ten_lop', 'LIKE', "%{$search}%")
                  ->orWhere('clhp.ma_lop', 'LIKE', "%{$search}%")
                  ->orWhere('mh.ten_monhoc', 'LIKE', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('clhp.trang_thai', $status);
        }

        if ($programId) {
            $query->where('clhp.program_id', $programId);
        }

        if ($khoaHocId) {
            $query->where('clhp.khoa_hoc_id', $khoaHocId);
        }

        if ($giangVienId) {
            $query->where(function ($q) use ($giangVienId) {
                $q->where('clhp.id_gv', $giangVienId)
                  ->orWhere('clhp.id_gv2', $giangVienId)
                  ->orWhereJsonContains('clhp.gv_chinh_json', (int)$giangVienId)
                  ->orWhereJsonContains('clhp.gv_chinh_json', (string)$giangVienId)
                  ->orWhereJsonContains('clhp.gv_phu_json', (int)$giangVienId)
                  ->orWhereJsonContains('clhp.gv_phu_json', (string)$giangVienId);
            });
        }

        if (CenterClassTypeConstants::ONE_ON_ONE === $loai) {
            $query->where('clhp.so_luong_toi_da', 1);
        } elseif (CenterClassTypeConstants::GROUP === $loai) {
            $query->where('clhp.so_luong_toi_da', '>', 1);
        }

        $results = $query->select('clhp.trang_thai', DB::raw('COUNT(*) as total'))
            ->groupBy('clhp.trang_thai')
            ->get();

        $stats = [
            'total' => 0,
            'active' => 0,
            'draft' => 0,
            'completed' => 0,
            'cancelled' => 0,
        ];

        foreach ($results as $r) {
            $stats['total'] += $r->total;

            if (isset($stats[$r->trang_thai])) {
                $stats[$r->trang_thai] = $r->total;
            }
        }

        return $stats;
    }

    /**
     * Get class details.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getById(int $id): ?object
    {
        $lhp = $this->classRepository->getClassDetail($id);

        if (!$lhp) {
            return null;
        }

        $config = $this->classroomConfigRepository->findByClassId($id);
        $lhp->room_type = $config->room_type ?? 'other';
        $lhp->sv_count = $this->enrollmentRepository->countActiveStudents($id);
        $lhp->status_label = CenterClassLifecycleConstants::STATUS_LABELS[$lhp->trang_thai]
            ?? CenterClassLifecycleConstants::STATUS_LABELS[CenterClassLifecycleConstants::STATUS_DRAFT];
        $lhp->status_class = CenterClassLifecycleConstants::STATUS_BADGE_CLASSES[$lhp->trang_thai]
            ?? CenterClassLifecycleConstants::STATUS_BADGE_CLASSES[CenterClassLifecycleConstants::STATUS_DRAFT];

        if (!empty($lhp->center_config_baonghi_id)) {
            $leaveConfig = $this->leaveConfigRepository->findById((int)$lhp->center_config_baonghi_id);

            if (null !== $leaveConfig) {
                $lhp->applied_leave_config = $leaveConfig;
            }
        }

        $expectedSessionCount = 0;
        $expectedLectureList = [];
        $expectedMaterialList = [];
        $expectedTestList = [];
        $expectedHomeworkList = [];
        $progIds = [];

        if (!empty($lhp->programs_json)) {
            $progData = json_decode($lhp->programs_json, true) ?? [];

            if (!empty($progData)) {
                $progIds = is_array($progData) && isset($progData[0]['id'])
                            ? array_column($progData, 'id')
                            : (is_array($progData) ? $progData : [$progData]);
            }
        }

        if (empty($progIds) && !empty($lhp->program_id)) {
            $progIds = [(int)$lhp->program_id];
        }

        if (!empty($progIds)) {
            $sessionJsons = $this->classRepository->getProgramSessionDefinitions($progIds);
            [$centerExamDurations, $legacyExamDurations] = $this->getSessionItemDurations(
                $sessionJsons
            );

            $uniqueSubjects = [];

            foreach ($sessionJsons as $row) {
                $subjectKey = $row->program_id . ':' . $row->id_hocphan;

                if (!isset($uniqueSubjects[$subjectKey])) {
                    $arr = json_decode($row->sessions_json ?? '[]', true);

                    if (is_array($arr)) {
                        $expectedSessionCount += count($arr);

                        foreach ($arr as $session) {
                            $items = $session['comps'] ?? $session['items'] ?? null;

                            if (is_array($items)) {
                                foreach ($items as $item) {
                                    $type = strtolower((string)($item['type'] ?? ''));
                                    $name = $item['name'] ?? ($item['ten'] ?? 'Chưa có tên');
                                    $duration = $item['duration_minutes'] ?? ($item['thoi_gian'] ?? 0);
                                    $sourceId = $item['sourceId'] ?? $item['source_id'] ?? null;

                                    $duration = $this->resolveSessionItemDuration(
                                        $type,
                                        $sourceId,
                                        $duration,
                                        $centerExamDurations,
                                        $legacyExamDurations
                                    );

                                    $itemObj = (object)[
                                                    'ten' => $name,
                                                    'loai' => $type,
                                                    'ten_monhoc' => $row->ten_monhoc,
                                                    'duration_minutes' => $duration,
                                                ];

                                    if (in_array($type, ['video', 'audio', 'scorm', 'xapi'])) {
                                        $expectedLectureList[] = $itemObj;
                                    } elseif (in_array(
                                        $type,
                                        ['doc', 'document', 'pdf', 'ppt', 'word', 'excel', 'file'],
                                        true
                                    )) {
                                        $expectedMaterialList[] = $itemObj;
                                    } elseif ('center_exam' === $type) {
                                        $expectedTestList[] = $itemObj;
                                    } elseif (in_array($type, ['hw', 'homework', 'bai_tap', 'center_hw'])) {
                                        $expectedHomeworkList[] = $itemObj;
                                    }
                                }
                            }
                        }
                    }

                    $uniqueSubjects[$subjectKey] = true;
                }
            }

            $standaloneExams = $this->classRepository->getProgramExams($progIds);

            foreach ($standaloneExams as $st) {
                $expectedTestList[] = (object)[
                            'ten' => $st->title ?? 'Bài thi chung',
                            'loai' => 'exam (chung)',
                            'ten_monhoc' => 'Chương trình',
                            'duration_minutes' => $st->duration_minutes ?? 0,
                        ];
            }
        }

        if (empty($expectedMaterialList) && !empty($progIds)) {
            $expectedMaterialList = $this->classRepository
                ->getPublicMaterialsForPrograms($progIds)
                ->map(static function (stdClass $material): stdClass {
                    $material->ten_monhoc = CenterClassroomWorkspaceConstants::PROGRAM_LIBRARY_MATERIAL_LABEL;

                    return $material;
                })
                ->all();
        }

        $lhp->expected_session_count = $expectedSessionCount;
        $lhp->expected_lecture_count = isset($expectedLectureList) ? count($expectedLectureList) : 0;
        $lhp->expected_material_count = isset($expectedMaterialList) ? count($expectedMaterialList) : 0;
        $lhp->expected_test_count = isset($expectedTestList) ? count($expectedTestList) : 0;
        $lhp->expected_homework_count = isset($expectedHomeworkList) ? count($expectedHomeworkList) : 0;

        $lhp->expected_lecture_list = $expectedLectureList;
        $lhp->expected_material_list = $expectedMaterialList;
        $lhp->expected_test_list = $expectedTestList;
        $lhp->expected_homework_list = $expectedHomeworkList;

        return $lhp;
    }

    /**
     * Get full detail with students list.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getDetail(int $id): ?array
    {
        $lhp = $this->getById($id);

        if (!$lhp) {
            return null;
        }

        $students = $this->enrollmentRepository->getClassStudents($id)->toArray();

        return [
            'lhp' => $lhp,
            'students' => $students,
        ];
    }

    /**
     * Get the program schedule fragment for a class.
     *
     * @param int $id
     * @param Request|null $request
     *
     * @return array|null
     */
    public function getProgramScheduleData(int $id, ?Request $request = null): ?array
    {
        $lhp = $this->getById($id);

        if (!$lhp) {
            return null;
        }

        $previewParams = $request ? $request->only([
            'ngay_bat_dau',
            'ngay_ket_thuc',
            'tt_lich_thu',
            'tt_lich_thu_gio',
        ]) : [];

        return [
            'lhp' => $lhp,
            'programSchedule' => $this->programScheduleService->getDisplay(
                $id,
                $this->classSessionRepository->getCombinedSessionsForClass($id),
                $previewParams
            ),
        ];
    }

    /**
     * Get data for show view.
     *
     * @param int $id
     * @param bool $showAllSessions
     *
     * @return array|null
     */
    public function getShowData(int $id, bool $showAllSessions = false): ?array
    {
        $this->classLifecycleService->synchronizeStatuses();

        $detail = $this->getDetail($id);

        if (!$detail) {
            return null;
        }

        $allSessions = $this->classSessionRepository->getCombinedSessionsForClass($id);

        $todayDate = now();
        $today = $todayDate->format('Y-m-d');
        $sessions = ($showAllSessions
            ? $allSessions
            : $allSessions->where('ngay_hoc', $today))
            ->sortBy([
                ['ngay_hoc', 'asc'],
                ['gio_bat_dau', 'asc'],
                ['id', 'asc'],
            ])
            ->values();

        $lhp = $detail['lhp'];
        $company = $this->classRepository->getClassCompany($id);
        $leaves = $this->classRepository->getTeacherLeaves($id);

        $upcoming = $allSessions
            ->where('ngay_hoc', '>=', $today)
            ->reject(fn (stdClass $session): bool => in_array($session->trang_thai, [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            ], true))
            ->sortBy([
                ['ngay_hoc', 'asc'],
                ['gio_bat_dau', 'asc'],
            ])
            ->first();

        $allBaiGiang = $this->classRepository->getActiveLectureLibrary();
        $allTaiLieu = $this->classRepository->getMaterialLibrary();
        $allDeThi = $this->classRepository->getActiveLegacyExamLibrary();
        $allCenterExams = $this->classRepository->getPublishedCenterExamLibrary();
        $allBaiTap = $this->classRepository->getHomeworkLibrary();
        $allSubjects = $this->classRepository->getAllSubjects();
        $allSurveyTemplates = $this->classRepository->getActiveSurveyTemplates();

        $learningModes = $this->learningConfigService->resolveLearningModes($lhp);
        $canCreateManualSession = !in_array(
            $lhp->trang_thai,
            CenterClassLifecycleConstants::STATUSES_WITHOUT_FUTURE_SESSIONS,
            true
        ) && !empty($learningModes['enabled_modes']);
        $classroomConfig = $this->classroomConfigRepository->findByClassId($id);
        $classroomRoomType = $classroomConfig->room_type ?? MeetingPlatformConstants::EXTERNAL;
        $pastSessionCount = $allSessions
            ->filter(fn (stdClass $session): bool => in_array($session->trang_thai, [
                CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
                CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY,
                CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_COMPLETED,
            ], true))
            ->count();
        $activeSessionCount = $allSessions
            ->reject(fn (stdClass $session): bool => in_array($session->trang_thai, [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            ], true))
            ->count();
        $onlineSessions = $allSessions->where('learning_mode', CenterLearningModeConstants::ONLINE_MODE);
        $onlinePastSessionCount = $onlineSessions
            ->filter(fn (stdClass $session): bool => in_array($session->trang_thai, [
                CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
                CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY,
                CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
            ], true))
            ->count();
        $onlineActiveSessionCount = $onlineSessions
            ->reject(fn (stdClass $session): bool => in_array($session->trang_thai, [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
            ], true))
            ->count();
        $onlineFutureSessionCount = max(0, $onlineActiveSessionCount - $onlinePastSessionCount);
        $extraSessionCount = $allSessions
            ->filter(fn (stdClass $session): bool => !empty($session->is_bu) && !in_array($session->trang_thai, [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            ], true))
            ->count();
        $programSchedule = $this->programScheduleService->getDisplay($id, $allSessions);
        $lhp->expected_session_count = $programSchedule['program_session_count'];
        $futureSessionCount = max(0, $activeSessionCount - $pastSessionCount);
        $primaryTeacherIds = !empty($lhp->gv_chinh_json)
            ? json_decode($lhp->gv_chinh_json, true)
            : ($lhp->id_gv ? [$lhp->id_gv] : []);
        $secondaryTeacherIds = !empty($lhp->gv_phu_json)
            ? json_decode($lhp->gv_phu_json, true)
            : ($lhp->id_gv2 ? [$lhp->id_gv2] : []);
        $primaryTeacherIds = array_map('intval', is_array($primaryTeacherIds) ? $primaryTeacherIds : []);
        $secondaryTeacherIds = array_map('intval', is_array($secondaryTeacherIds) ? $secondaryTeacherIds : []);
        $teacherIds = array_values(array_unique(array_merge($primaryTeacherIds, $secondaryTeacherIds)));
        $dayNames = CenterLearningModeConstants::CARBON_WEEKDAY_LABELS;
        $canManagePublicMeeting = !session('is_trial_report_viewer')
            && (session('emailadmin') || CenterUserRoleConstants::ROLE_ADMIN === session('center_user_role'));
        $onlineConfig = $this->decodeJsonArray($lhp->cau_hinh_truc_tuyen ?? null);
        $zoomPublicEnabled = (bool)($onlineConfig[ZoomMeetingConstants::CONFIG_PUBLIC_ACCESS] ?? false);
        $allSessions->each(function (stdClass $session) use (
            $classroomConfig,
            $lhp,
            $today,
            $dayNames,
            $canManagePublicMeeting,
            $zoomPublicEnabled
        ) {
            $session->cau_hinh_truc_tuyen = $lhp->cau_hinh_truc_tuyen ?? null;
            $session->meeting_view = $this->meetingAccessService->getSessionViewData(
                $session,
                CenterMeetingAccessConstants::ROLE_ADMIN,
                $classroomConfig,
                true,
                'ad.center.classroom.join'
            );
            $platform = ($session->meeting_platform ?? null) ?: ($classroomConfig->room_type ?? null);
            $session->can_share_bbb = $canManagePublicMeeting && CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode
                && MeetingPlatformConstants::BBB === (($session->meeting_platform ?? null) ?: ($classroomConfig->room_type ?? null))
                && !$this->meetingAccessService->isClosed($session);
            $session->can_share_zoom = $canManagePublicMeeting && $zoomPublicEnabled
                && CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode
                && MeetingPlatformConstants::ZOOM === $platform
                && !$this->meetingAccessService->isClosed($session);
            $this->prepareSessionViewData($session, $today, $dayNames);
        });
        $leaves->each(
            fn (stdClass $leave) => $this->prepareLeaveViewData($leave, $dayNames)
        );
        $recordings = $this->classroomRecordingRepository->getByClass(
            $id,
            CenterClassroomRecordingConstants::CLASS_PREVIEW_LIMIT
        );
        $recordings->each(
            fn (stdClass $recording) => $this->prepareRecordingViewData($recording)
        );
        $recordingCount = (int)$this->classroomRecordingRepository
            ->getCompletedCountByClasses([$id])
            ->get($id, 0);
        $sessionMaterials = $this->classroomWorkspaceRepository->getMaterialsForClass($id);
        $sessionMaterials->each(
            fn (stdClass $material) => $this->prepareSessionMaterialViewData($material)
        );
        $teachersById = $this->classRepository->getTeachersByIds($teacherIds);
        $primaryTeachers = $this->resolveTeachers($primaryTeacherIds, $teachersById);
        $secondaryTeachers = $this->resolveTeachers($secondaryTeacherIds, $teachersById);
        $assignedTeachers = $this->resolveTeachers($teacherIds, $teachersById);
        $centerTeachers = $this->classRepository->getTeacherOptions();
        $teachersMap = collect($assignedTeachers)->keyBy('id');

        foreach ($centerTeachers as $centerTeacher) {
            if (!$teachersMap->has($centerTeacher->id)) {
                $teachersMap->put($centerTeacher->id, $centerTeacher);
            }
        }

        $allTeachers = $teachersMap->values()->all();
        $defaultTeacherEmail = '';

        if (!empty($primaryTeachers[0]->email)) {
            $defaultTeacherEmail = (string)$primaryTeachers[0]->email;
        } elseif (!empty($allTeachers[0]->email)) {
            $defaultTeacherEmail = (string)$allTeachers[0]->email;
        }

        return array_merge($detail, [
            'learningModes' => $learningModes,
            'programSchedule' => $programSchedule,
            'company' => $company,
            'canCreateManualSession' => $canCreateManualSession,
            'classSchedules' => json_decode($lhp->lich_hoc ?? '', true) ?? [],
            'classStartDate' => $this->formatDate($lhp->ngay_bat_dau ?? null),
            'classEndDate' => $this->formatDate($lhp->ngay_ket_thuc ?? null),
            'sessions' => $sessions,
            'allSessions' => $allSessions,
            'leaves' => $leaves,
            'upcoming' => $upcoming,
            'allBaiGiang' => $allBaiGiang,
            'allTaiLieu' => $allTaiLieu,
            'allDeThi' => $allDeThi,
            'allCenterExams' => $allCenterExams,
            'allBaiTap' => $allBaiTap,
            'subjectSelectOptions' => $this->buildSubjectSelectOptions($allSubjects),
            'examSelectOptions' => $this->buildExamSelectOptions($allDeThi),
            'surveySelectOptions' => $this->buildSurveySelectOptions($allSurveyTemplates),
            'classroomConfig' => $classroomConfig,
            'classroomRoomType' => $classroomRoomType,
            'isBBB' => MeetingPlatformConstants::BBB === $classroomRoomType,
            'classroomAutoRecord' => MeetingPlatformConstants::BBB === $classroomRoomType
                || (bool)($classroomConfig->auto_record ?? false),
            'classroomPlatformInfo' => $upcoming
                ? $upcoming->meeting_view['platform_info']
                : MeetingAccessService::getPlatformInfo($classroomRoomType),
            'todayDisplay' => $todayDate->format('d/m/Y'),
            'showAllSessions' => $showAllSessions,
            'pastSessionCount' => $pastSessionCount,
            'futureSessionCount' => $futureSessionCount,
            'onlinePastSessionCount' => $onlinePastSessionCount,
            'onlineFutureSessionCount' => $onlineFutureSessionCount,
            'onlineActiveSessionCount' => $onlineActiveSessionCount,
            'primaryTeachers' => $primaryTeachers,
            'secondaryTeachers' => $secondaryTeachers,
            'primaryTeacherIds' => $primaryTeacherIds,
            'secondaryTeacherIds' => $secondaryTeacherIds,
            'recordings' => $recordings,
            'sessionMaterials' => $sessionMaterials,
            'sessionMaterialCount' => $sessionMaterials->count(),
            'studentCapacity' => (int)($lhp->so_luong_toi_da ?? 0),
            'activeStudentCount' => count(array_filter(
                $detail['students'],
                static fn (object $student): bool => 0 === (int)$student->trang_thai
            )),
            'hasDetailedClassroomConfig' => MeetingPlatformConstants::JITSI === $classroomRoomType
                || MeetingPlatformConstants::BBB === $classroomRoomType,
            'recordingCount' => $recordingCount,
            'jitsiConfigured' => $this->jitsiService->isConfigured(),
            'jitsiRoomSlug' => MeetingPlatformConstants::JITSI === $classroomRoomType && $upcoming
                ? $this->jitsiService->buildRoomName($id, $upcoming->id ?? null)
                : null,
            'jitsiTeacherPermissions' => $this->resolveEnabledJitsiPermissions(
                $classroomConfig->jitsi_teacher_perms ?? null,
                JitsiClassroomConstants::TEACHER_PERMISSION_DEFAULTS
            ),
            'jitsiStudentPermissions' => $this->resolveEnabledJitsiPermissions(
                $classroomConfig->jitsi_student_perms ?? null,
                JitsiClassroomConstants::STUDENT_PERMISSION_DEFAULTS
            ),
            'jitsiRoomType' => MeetingPlatformConstants::JITSI,
            'zoomRoomType' => MeetingPlatformConstants::ZOOM,
            'bbbRoomType' => MeetingPlatformConstants::BBB,
            'zoomLabel' => MeetingPlatformConstants::LABEL_ZOOM,
            'bbbLabel' => MeetingPlatformConstants::LABEL_BBB,
            'defaultTeacherEmail' => $defaultTeacherEmail,
            'onlineMode' => CenterLearningModeConstants::ONLINE_MODE,
            'offlineMode' => CenterLearningModeConstants::OFFLINE_MODE,
            'extraSessionCount' => $extraSessionCount,
            'activeSessionCount' => $activeSessionCount,
            'teachers' => $allTeachers,
            'examLeaderboardCopy' => $this->examLeaderboardService->getViewCopy(),
            'certificateLeaderboardCopy' => $this->certificateLeaderboardService->getViewCopy(),
        ]);
    }

    /**
     * Get data for create form.
     *
     * @param Request $request
     * @param int|null $selectedCompanyId
     * @param int|null $currentCourseId
     *
     * @return array
     */
    public function getCreateFormData(Request $request, ?int $selectedCompanyId = null, ?int $currentCourseId = null): array
    {
        $oldInput = $request->old();
        $khoahocs = $this->classRepository->getCourseOptions($currentCourseId);

        $baonghiConfigs = collect();

        try {
            $centerId = session('trungtam_id');
            $baonghiConfigs = $this->leaveConfigRepository->getSelectableForCenter(
                $centerId ? (int)$centerId : null
            );
        } catch (Throwable $e) {
            $baonghiConfigs = collect();
        }

        $programs = $this->classRepository->getProgramOptions();
        $teachers = $this->classRepository->getTeacherOptions();

        return array_merge([
            'programs' => $programs,
            'giangvien' => $teachers,
            'monhocs' => $this->classRepository->getSubjectOptions(),
            'khoahocs' => $khoahocs,
            'baonghiConfigs' => $baonghiConfigs,
            'khoaHocPrograms' => $this->buildCourseProgramOptions($khoahocs, $programs),
            'companies' => $this->classRepository->getCompanyOptions($selectedCompanyId),
            'setupSteps' => CenterClassSetupConstants::STEPS,
            'setupStepKeys' => array_keys(CenterClassSetupConstants::STEPS),
            'setupFieldSteps' => CenterClassSetupConstants::FIELD_STEPS,
            'setupRequestToken' => (string)($oldInput['setup_request_token'] ?? Str::uuid()),
            'classCodePrefix' => now()->format('Y-m'),
            'classCodeSuffixMaxLength' => CenterClassCodeConstants::CREATE_SUFFIX_MAX_LENGTH,
            'classDescriptionMaxLength' => CenterClassSetupConstants::DESCRIPTION_MAX_LENGTH,
            'oneOnOneClassType' => CenterClassTypeConstants::ONE_ON_ONE,
            'selectedProgramIds' => [],
            'selectedProgramPositions' => [],
            'sinhvien' => collect(),
            'trainingFacilities' => $this->learningConfigService->getTrainingFacilities(),
            'attendanceRules' => $this->learningConfigService->getAttendanceRuleOptions(),
            'classStatuses' => CenterClassLifecycleConstants::STATUS_LABELS,
            'createClassStatuses' => array_intersect_key(
                CenterClassLifecycleConstants::STATUS_LABELS,
                array_flip([
                    CenterClassLifecycleConstants::STATUS_DRAFT,
                    CenterClassLifecycleConstants::STATUS_ACTIVE,
                ])
            ),
            'visibilityOptions' => CenterClassLifecycleConstants::VISIBILITY_LABELS,
            'defaultCreateClassStatus' => CenterClassLifecycleConstants::STATUS_ACTIVE,
            'defaultClassVisibility' => CenterClassLifecycleConstants::VISIBILITY_PRIVATE,
            'classNameModes' => [
                CenterClassScheduleConstants::CLASS_NAME_MANUAL => 'Nhập thủ công',
                CenterClassScheduleConstants::CLASS_NAME_AUTOMATIC => 'Tự động theo khóa học và mã lớp',
            ],
            'manualClassNameMode' => CenterClassScheduleConstants::CLASS_NAME_MANUAL,
            'scheduleModes' => [
                CenterClassScheduleConstants::MODE_AUTOMATIC => 'Tự động theo lịch cấu hình',
                CenterClassScheduleConstants::MODE_MANUAL => 'Thêm buổi thủ công',
            ],
            'automaticScheduleMode' => CenterClassScheduleConstants::MODE_AUTOMATIC,
            'recurringScheduleLayout' => CenterClassScheduleConstants::LAYOUT_RECURRING,
            'detailedScheduleLayout' => CenterClassScheduleConstants::LAYOUT_DETAILED,
            'cycleScheduleLayout' => CenterClassScheduleConstants::LAYOUT_CYCLE,
            'recurrenceOptions' => [
                1 => 'Chu kỳ 1 tuần',
                2 => 'Chu kỳ 2 tuần',
                3 => 'Chu kỳ 3 tuần',
                4 => 'Chu kỳ 4 tuần',
            ],
            'scheduleSessionMaximum' => CenterClassScheduleConstants::MAX_SESSIONS,
        ], $this->buildClassSetupViewData(null, [], $teachers, $oldInput));
    }

    /**
     * Get data for edit form.
     *
     * @param Request $request
     * @param int $id
     *
     * @return array|null
     */
    public function getEditFormData(Request $request, int $id): ?array
    {
        $oldInput = $request->old();
        $lhp = $this->getById($id);

        if (!$lhp) {
            return null;
        }

        $data = $this->getCreateFormData(
            $request,
            isset($lhp->doanh_nghiep_id) ? (int)$lhp->doanh_nghiep_id : null,
            isset($lhp->khoa_hoc_id) ? (int)$lhp->khoa_hoc_id : null
        );
        $data['lhp'] = $lhp;
        $data['programSchedule'] = $this->programScheduleService->getDisplay(
            $id,
            null,
            $request->only(['ngay_bat_dau', 'ngay_ket_thuc', 'tt_lich_thu', 'tt_lich_thu_gio'])
        );
        $data['lhp_students'] = $this->getStudentIds($id);
        $data['defaultClassVisibility'] = $lhp->visibility
            ?? CenterClassLifecycleConstants::VISIBILITY_PUBLIC;
        $programSelections = $this->resolveStoredProgramSelections($lhp);
        $data['selectedProgramIds'] = array_column($programSelections, 'id');
        $data['selectedProgramPositions'] = collect($programSelections)
            ->pluck('thu_tu', 'id')
            ->all();
        $data = array_merge(
            $data,
            $this->buildClassSetupViewData(
                $lhp,
                $data['lhp_students'],
                $data['giangvien'],
                $oldInput
            )
        );

        return $data;
    }

    /**
     * Check class code exists.
     *
     * @param string|null $maLop
     * @param int|null $excludeId
     *
     * @return bool
     */
    public function maLopExists(?string $maLop, ?int $excludeId = null): bool
    {
        $maLop = trim((string)$maLop);

        if ('' === $maLop) {
            return false;
        }

        return $this->classRepository->classCodeExists($maLop, $excludeId);
    }

    /**
     * Get teacher availability from a request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getTeacherAvailabilityFromRequest(Request $request): array
    {
        $validated = $this->formValidator->validateTeacherAvailability($request);
        $learningConfig = $this->learningConfigService->buildFromRequest($request);
        $classData = [
            'ngay_bat_dau' => $validated['start_date'],
            'ngay_ket_thuc' => $validated['end_date'],
            'loai_hinh_hoc' => $learningConfig['loai_hinh_hoc'],
            'cau_hinh_truc_tiep' => $learningConfig['cau_hinh_truc_tiep'],
            'cau_hinh_truc_tuyen' => $learningConfig['cau_hinh_truc_tuyen'],
            'lich_hoc' => $learningConfig['lich_hoc'],
        ];

        return $this->teacherAssignmentService->getAvailability(
            $validated['teacher_ids'],
            $validated['start_date'],
            $validated['end_date'],
            $validated['exclude_class_id'] ?? null,
            $classData
        );
    }

    /**
     * Validate selected students against the class schedule from the setup form.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStudentScheduleFromRequest(Request $request): array
    {
        $validated = $this->formValidator->validateStudentScheduleConflicts($request);
        $learningConfig = $this->learningConfigService->buildFromRequest(
            $request,
            $validated['exclude_class_id'] ?? null
        );
        $classData = [
            'ngay_bat_dau' => $validated['start_date'],
            'ngay_ket_thuc' => $validated['end_date'],
            'room_type' => $request->input('room_type'),
            'loai_hinh_hoc' => $learningConfig['loai_hinh_hoc'],
            'cau_hinh_truc_tiep' => $learningConfig['cau_hinh_truc_tiep'],
            'cau_hinh_truc_tuyen' => $learningConfig['cau_hinh_truc_tuyen'],
            'lich_hoc' => $learningConfig['lich_hoc'],
        ];

        $this->validateStudentSchedule(
            $classData,
            $this->studentAssignmentService->normalizeStudentIds($validated['student_ids']),
            $validated['exclude_class_id'] ?? null
        );

        return ['valid' => true];
    }

    /**
     * Create class.
     *
     * @param array $data
     *
     * @throws QueryException|ValidationException
     *
     * @return int
     */
    public function create(array $data): int
    {
        $allowScheduleConflicts = (bool)($data['allow_schedule_conflicts'] ?? false);
        $this->validateStudentSchedule($data, $data['student_ids'] ?? [], null, $allowScheduleConflicts);

        try {
            return $this->classRepository->transaction(function () use ($data, $allowScheduleConflicts): int {
                $this->teacherAssignmentService->validate($data, null, $allowScheduleConflicts);

                return $this->classRepository->create($this->buildClassCreateData($data));
            });
        } catch (QueryException $exception) {
            $this->throwClassCodeValidationException($exception);

            throw $exception;
        }
    }

    /**
     * Create a class with enrollments and classroom configuration.
     *
     * @param array $data
     * @param array $studentIds
     * @param array $classroomConfig
     * @param int|null $resultId
     * @param bool $allowScheduleConflicts
     *
     * @throws QueryException|RuntimeException|ValidationException
     *
     * @return int
     */
    public function createClassSetup(
        array $data,
        array $studentIds,
        array $classroomConfig,
        ?int $resultId = null,
        bool $allowScheduleConflicts = false
    ): int {
        $validStudentIds = $this->studentAssignmentService->validateRoster(
            $studentIds,
            (int)($data['so_luong_toi_da'] ?? 0)
        );
        $this->validateStudentSchedule($data, $validStudentIds, null, $allowScheduleConflicts);

        try {
            return $this->classRepository->transaction(function () use (
                $data,
                $validStudentIds,
                $classroomConfig,
                $resultId,
                $allowScheduleConflicts
            ): int {
                $this->teacherAssignmentService->validate($data, null, $allowScheduleConflicts);
                $classId = $this->classRepository->create($this->buildClassCreateData($data));
                $this->upsertStudents($classId, $validStudentIds);
                $this->classroomConfigRepository->create(array_merge([
                    'center_lhp_id' => $classId,
                    'room_name' => 'room_' . $classId . '_' . uniqid(),
                    'max_participants' => (int)($data['so_luong_toi_da'] ?? 50),
                    'auto_record' => MeetingPlatformConstants::ZOOM === ($classroomConfig['room_type'] ?? null),
                    'enable_chat' => true,
                    'enable_screen_share' => true,
                    'enable_whiteboard' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], array_intersect_key(
                    $classroomConfig,
                    array_flip(JitsiClassroomConstants::CONFIG_FIELDS)
                )));

                if (null !== $resultId
                    && !$this->setupResultRepository->attachClassId($resultId, $classId)
                ) {
                    throw new RuntimeException('Unable to attach the class setup result.');
                }

                return $classId;
            });
        } catch (QueryException $exception) {
            $this->throwClassCodeValidationException($exception);

            throw $exception;
        }
    }

    /**
     * Update class.
     *
     * @param int $id
     * @param array $data
     *
     * @throws ValidationException
     *
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $allowScheduleConflicts = (bool)($data['allow_schedule_conflicts'] ?? false);
        $this->validateStudentSchedule($data, $data['student_ids'] ?? [], $id, $allowScheduleConflicts);

        try {
            return $this->classRepository->transaction(function () use ($id, $data, $allowScheduleConflicts): bool {
                $this->teacherAssignmentService->validate($data, $id, $allowScheduleConflicts);

                return $this->classRepository->update($id, $this->buildClassUpdateData($data));
            });
        } catch (QueryException $exception) {
            $this->throwClassCodeValidationException($exception);

            throw $exception;
        }
    }

    /**
     * Delete class (soft).
     *
     * Because table_center_lophocphan uses soft-delete (deleted_at), the DB-level
     * FK onDelete('cascade') is NOT triggered. We must manually delete child rows
     * that do not support soft-delete before soft-deleting the parent.
     *
     * @param int $id
     *
     * @return bool
     */
    public function softDelete(int $id): bool
    {
        $sessions = DB::table('table_center_online_session')
            ->where('center_lhp_id', $id)
            ->whereNotNull('zoom_meeting_id')
            ->whereNotNull('zoom_account_id')
            ->get(['zoom_meeting_id', 'zoom_account_id']);

        foreach ($sessions as $session) {
            $account = DB::table('table_center_zoom_accounts')
                ->where('id', $session->zoom_account_id)
                ->where('is_active', true)
                ->first();

            if ($account) {
                $this->zoomService->deleteMeeting($account, (string)$session->zoom_meeting_id);
            }
        }

        DB::table('table_center_online_session')
            ->where('center_lhp_id', $id)
            ->delete();

        return DB::table('table_center_lophocphan')
            ->where('id', $id)
            ->update(['deleted_at' => now()]) > 0;
    }

    /**
     * Add a student and synchronize Zoom meeting invitees.
     *
     * @param int $lhpId
     * @param string $masv
     *
     * @return void
     */
    public function addStudent(int $lhpId, string $masv): void
    {
        $this->validateExistingOnlineClassStudentSchedule($lhpId, [$masv]);
        $this->studentAssignmentService->addStudents($lhpId, [$masv]);

        $this->zoomService->syncClassMeetingInvitees($lhpId);
    }

    /**
     * Remove a student and synchronize Zoom meeting invitees.
     *
     * @param int $lhpId
     * @param string $masv
     *
     * @return bool
     */
    public function removeStudent(int $lhpId, string $masv): bool
    {
        $removed = $this->studentAssignmentService->removeStudent($lhpId, $masv);

        if ($removed) {
            $this->zoomService->syncClassMeetingInvitees($lhpId);
        }

        return $removed;
    }

    /**
     * Import students and synchronize Zoom meeting invitees.
     *
     * @param int $lhpId
     * @param array $masvList
     *
     * @return int
     */
    public function importStudents(int $lhpId, array $masvList): int
    {
        if (empty($masvList)) {
            return 0;
        }

        $validMasvList = $this->studentAssignmentService->validateRoster($masvList, 0);
        $this->validateExistingOnlineClassStudentSchedule($lhpId, $validMasvList);
        $count = $this->studentAssignmentService->addStudents($lhpId, $validMasvList);

        $this->zoomService->syncClassMeetingInvitees($lhpId);

        return $count;
    }

    /**
     * Get student IDs in a class.
     *
     * @param int $lhpId
     *
     * @return array
     */
    public function getStudentIds(int $lhpId): array
    {
        return $this->enrollmentRepository->getStudentIds($lhpId);
    }

    /**
     * Get all subjects.
     *
     * @return Collection
     */
    public function getAllHocPhan(): Collection
    {
        return DB::table('table_hocphan')
            ->orderBy('tenhocphan')
            ->select('id', 'mahocphan', 'tenhocphan', 'soTC')
            ->get();
    }

    /**
     * Generate configured class sessions.
     *
     * @param int $lhpId
     *
     * @return int
     */
    public function generateSessions(int $lhpId): int
    {
        $result = $this->classSessionSyncService->generate($lhpId);
        $this->generateZoomLinksIfNeeded($lhpId, $result['platform'], $result['fixed_meeting_url']);

        return $result['created'];
    }

    /**
     * Synchronize future class sessions.
     *
     * @param int $lhpId
     *
     * @return int
     */
    public function synchronizeFutureSessions(int $lhpId): int
    {
        $result = $this->classSessionSyncService->synchronizeFuture($lhpId);
        $this->generateZoomLinksIfNeeded($lhpId, $result['platform'], $result['fixed_meeting_url']);

        return $result['created'];
    }

    /**
     * Get session dates for a class (for leave request dropdown).
     *
     * @param int $lhpId
     *
     * @return array
     */
    public function getSessionDates(int $lhpId): array
    {
        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $lhpId)
            ->orderBy('ngay_hoc')
            ->select('id', 'ngay_hoc', 'gio_bat_dau', 'gio_ket_thuc')
            ->get()
            ->toArray();
    }

    /**
     * Build subject select options for the class curriculum editor.
     *
     * @param iterable $subjects
     *
     * @return array
     */
    private function buildSubjectSelectOptions(iterable $subjects): array
    {
        return collect($subjects)->map(function (object $subject): array {
            $code = $subject->mahocphan ?? '';
            $name = $subject->tenhocphan ?? '';
            $label = ($code ? $code . ' — ' : '') . $name;

            return [
                'value' => (string)$subject->id,
                'label' => $label,
                'title' => $label,
                'attributes' => [
                    'data-name' => $name,
                    'data-ma' => $code,
                    'data-sessions' => $subject->sessions_json ?? '[]',
                    'data-giao_trinh' => $subject->giao_trinh_files ?? '',
                ],
            ];
        })->all();
    }

    /**
     * Build exam select options for the class curriculum editor's standalone-exam attach.
     *
     * @param iterable $exams
     *
     * @return array
     */
    private function buildExamSelectOptions(iterable $exams): array
    {
        return collect($exams)->map(function (object $exam): array {
            return [
                'value' => (string)$exam->id,
                'label' => $exam->ten,
                'title' => $exam->ten,
                'attributes' => ['data-name' => $exam->ten],
            ];
        })->all();
    }

    /**
     * Build survey select options for the class curriculum editor's survey attach.
     *
     * @param iterable $surveys
     *
     * @return array
     */
    private function buildSurveySelectOptions(iterable $surveys): array
    {
        return collect($surveys)->map(function (object $survey): array {
            return [
                'value' => (string)$survey->id,
                'label' => $survey->tenmau,
                'title' => $survey->tenmau,
                'attributes' => ['data-name' => $survey->tenmau],
            ];
        })->all();
    }

    /**
     * Generate missing Zoom links for automatically managed Zoom classes.
     *
     * @param int $lhpId
     * @param string $platform
     * @param string|null $fixedMeetingUrl
     *
     * @return void
     */
    private function generateZoomLinksIfNeeded(int $lhpId, string $platform, ?string $fixedMeetingUrl): void
    {
        if (MeetingPlatformConstants::ZOOM !== $platform || $fixedMeetingUrl) {
            return;
        }

        try {
            $this->zoomService->generateLinksForClass($lhpId);
        } catch (Throwable $exception) {
            Log::warning('Zoom: Failed to generate class links after session synchronization', [
                'class_id' => $lhpId,
                'message' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Build the snapshot shown after class setup.
     *
     * @param array $formData
     *
     * @return array
     */
    private function buildSetupResultSnapshot(array $formData): array
    {
        $classData = $formData['class_data'];
        $studentIds = $formData['student_ids'];
        $primaryTeacherIds = $this->decodeIdentifierList(
            $classData['gv_chinh_json'] ?? null,
            $classData['id_gv'] ?? null
        );
        $secondaryTeacherIds = $this->decodeIdentifierList(
            $classData['gv_phu_json'] ?? null,
            $classData['id_gv2'] ?? null
        );
        $students = $this->enrollmentRepository->getStudentsByIds($studentIds)->keyBy('masv');
        $teachers = $this->classRepository->getTeachersByIds(array_merge(
            $primaryTeacherIds,
            $secondaryTeacherIds
        ));
        $primaryTeachers = $this->buildTeacherSnapshot($primaryTeacherIds, $teachers);
        $secondaryTeachers = $this->buildTeacherSnapshot($secondaryTeacherIds, $teachers);

        return [
            'results' => [[
                'class_id' => null,
                'class_name' => (string)($classData['ten_lop'] ?? ''),
                'class_code' => (string)($classData['ma_lop'] ?? ''),
                'students' => collect($studentIds)
                    ->map(function (string $studentId) use ($students): array {
                        $student = $students->get($studentId);

                        return [
                            'masv' => $studentId,
                            'name' => $student
                                ? trim(($student->hodem ?? '') . ' ' . ($student->ten ?? ''))
                                : '',
                            'email' => $student->email ?? '',
                        ];
                    })
                    ->values()
                    ->all(),
                'teachers' => [
                    'primary' => $primaryTeachers,
                    'secondary' => $secondaryTeachers,
                ],
                'primary_teacher_label' => $this->buildTeacherLabel($primaryTeachers),
                'secondary_teacher_label' => $this->buildTeacherLabel($secondaryTeachers),
                'date_label' => trim(
                    (string)($classData['ngay_bat_dau'] ?? '')
                    . ' - '
                    . (string)($classData['ngay_ket_thuc'] ?? '')
                ),
                'schedule_label' => $this->buildSetupScheduleLabel($classData),
                'class_status' => (string)($classData['trang_thai'] ?? ''),
                'class_status_label' => CenterClassLifecycleConstants::STATUS_LABELS[
                    $classData['trang_thai'] ?? ''
                ] ?? (string)($classData['trang_thai'] ?? ''),
                'result_label' => CenterClassSetupResultConstants::STATUS_LABELS[
                    CenterClassSetupResultConstants::STATUS_PROCESSING
                ],
                'session_count' => 0,
                'sessions' => [],
                'warning' => null,
            ]],
        ];
    }

    /**
     * Build session rows for a class setup result.
     *
     * @param Collection $sessions
     *
     * @return array
     */
    private function buildSetupSessionSnapshot(Collection $sessions): array
    {
        return $sessions->values()->map(function (stdClass $session, int $index): array {
            [$statusLabel] = $this->resolveSessionStatusView($session->session_status ?? null);
            $platformInfo = MeetingAccessService::getPlatformInfo((string)$session->platform);
            $isOnline = CenterLearningModeConstants::ONLINE_MODE === $session->session_type;

            return [
                'number' => $index + 1,
                'session_id' => (int)$session->session_id,
                'date' => Carbon::parse($session->session_date)->format('d/m/Y'),
                'start_time' => $this->normalizeTime($session->start_time ?? null) ?: '—',
                'end_time' => $this->normalizeTime($session->end_time ?? null) ?: '—',
                'learning_mode' => $isOnline ? 'Trực tuyến' : 'Trực tiếp',
                'platform' => $isOnline
                    ? ($platformInfo['label'] ?? MeetingPlatformConstants::LABEL_DEFAULT)
                    : 'Trực tiếp',
                'room' => (string)($session->room ?? ''),
                'status' => $statusLabel,
            ];
        })->all();
    }

    /**
     * Build a teacher snapshot from loaded teacher records.
     *
     * @param array $teacherIds
     * @param Collection $teachers
     *
     * @return array
     */
    private function buildTeacherSnapshot(array $teacherIds, Collection $teachers): array
    {
        return collect($teacherIds)
            ->map(function (int $teacherId) use ($teachers): array {
                $teacher = $teachers->get($teacherId);

                if (!$teacher) {
                    return [
                        'id' => $teacherId,
                        'name' => (string)$teacherId,
                    ];
                }

                $code = trim((string)($teacher->ma_gv ?? ''));
                $fullName = trim(($teacher->hodem ?? '') . ' ' . ($teacher->ten ?? ''));
                $name = '' !== $code ? trim(preg_replace('/\s+/', ' ', $code . ' ' . $fullName)) : $fullName;

                return [
                    'id' => $teacherId,
                    'name' => '' !== $name ? $name : (string)$teacherId,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Build a display label from teacher snapshot rows.
     *
     * @param array $teachers
     *
     * @return string
     */
    private function buildTeacherLabel(array $teachers): string
    {
        return collect($teachers)
            ->pluck('name')
            ->filter()
            ->implode(', ');
    }

    /**
     * Build a readable schedule label from class setup data.
     *
     * @param array $classData
     *
     * @return string
     */
    private function buildSetupScheduleLabel(array $classData): string
    {
        $schedule = $this->decodeJsonArray($classData['lich_hoc'] ?? null);

        if (empty($schedule)) {
            return 'Chưa cấu hình lịch học';
        }

        return collect($schedule)
            ->map(function (array $slot): string {
                $day = CenterLearningModeConstants::WEEKDAY_LABELS[$slot['thu'] ?? '']
                    ?? (string)($slot['thu'] ?? '');
                $start = $slot['gio_bat_dau'] ?? $slot['bat_dau'] ?? '';
                $end = $slot['gio_ket_thuc'] ?? $slot['ket_thuc'] ?? '';

                return trim($day . ' ' . $start . ' - ' . $end);
            })
            ->filter()
            ->implode(', ');
    }

    /**
     * Normalize a duplicate setup response.
     *
     * @param array $result
     *
     * @return array
     */
    private function buildDuplicateSetupResult(array $result): array
    {
        return [
            'result_token' => $result['token'],
            'class_id' => $result['class_id'],
            'session_count' => $result['session_count'],
            'status' => $result['status'],
        ];
    }

    /**
     * Get the current center actor key.
     *
     * @return string
     */
    private function currentActor(): string
    {
        return (string)(session('emailtrungtam') ?: session('email'));
    }

    /**
     * Check whether the class data expects generated sessions.
     *
     * @param array $classData
     *
     * @return bool
     */
    private function hasConfiguredSessionSchedule(array $classData): bool
    {
        return !empty($classData['ngay_bat_dau'])
            && !empty($classData['ngay_ket_thuc'])
            && !empty($this->decodeJsonArray($classData['lich_hoc'] ?? null));
    }

    /**
     * Save classroom setup configuration.
     *
     * @param int $classId
     * @param array $config
     *
     * @return void
     */
    private function saveClassroomConfig(int $classId, array $config): void
    {
        $config = array_intersect_key($config, array_flip(JitsiClassroomConstants::CONFIG_FIELDS));
        $config['updated_at'] = now();
        $currentConfig = $this->classroomConfigRepository->findByClassId($classId);

        if ($currentConfig) {
            $this->classroomConfigRepository->updateByClassId($classId, $config);

            return;
        }

        $this->classroomConfigRepository->create(array_merge([
            'center_lhp_id' => $classId,
            'room_name' => 'room_' . $classId . '_' . uniqid(),
            'max_participants' => 50,
            'auto_record' => MeetingPlatformConstants::ZOOM === ($config['room_type'] ?? null),
            'enable_chat' => true,
            'enable_screen_share' => true,
            'enable_whiteboard' => true,
            'created_at' => now(),
        ], $config));
    }

    /**
     * Build class creation persistence data.
     *
     * @param array $data
     *
     * @return array
     */
    private function buildClassCreateData(array $data): array
    {
        return [
            'ten_lop' => $data['ten_lop'],
            'ma_lop' => $data['ma_lop'],
            'khoa_hoc_id' => $data['khoa_hoc_id'] ?? null,
            'doanh_nghiep_id' => $data['doanh_nghiep_id'] ?? null,
            'program_id' => $data['program_id'] ?? null,
            'programs_json' => $data['programs_json'] ?? null,
            'id_hocphan' => $data['id_hocphan'] ?? null,
            'id_gv' => $data['id_gv'] ?? null,
            'id_gv2' => $data['id_gv2'] ?? null,
            'gv_chinh_json' => $data['gv_chinh_json'] ?? null,
            'gv_phu_json' => $data['gv_phu_json'] ?? null,
            'ngay_bat_dau' => $data['ngay_bat_dau'] ?? null,
            'ngay_ket_thuc' => $data['ngay_ket_thuc'] ?? null,
            'lich_hoc' => $data['lich_hoc'] ?? null,
            'phong' => $data['phong'] ?? null,
            'so_luong_toi_da' => $data['so_luong_toi_da'] ?? 30,
            'so_sv_toi_thieu' => $data['so_sv_toi_thieu'] ?? 1,
            'so_gv_toi_thieu' => $data['so_gv_toi_thieu'] ?? 1,
            'so_gv_toi_da' => $data['so_gv_toi_da'] ?? 1,
            'center_config_baonghi_id' => $data['center_config_baonghi_id'] ?? null,
            'so_buoi_hv_nghi_toi_da' => $data['so_buoi_hv_nghi_toi_da'] ?? 0,
            'so_buoi_gv_nghi_toi_da' => $data['so_buoi_gv_nghi_toi_da'] ?? 0,
            'trang_thai' => $data['trang_thai'] ?? CenterClassLifecycleConstants::STATUS_ACTIVE,
            'loai_hinh_hoc' => $data['loai_hinh_hoc'] ?? null,
            'cau_hinh_truc_tiep' => $data['cau_hinh_truc_tiep'] ?? null,
            'cau_hinh_truc_tuyen' => $data['cau_hinh_truc_tuyen'] ?? null,
            'cau_hinh_video' => $data['cau_hinh_video'] ?? null,
            'thumbnail' => $this->resolveThumbnailValue($data['thumbnail'] ?? null),
            'ghi_chu' => $data['ghi_chu'] ?? null,
            'mo_ta' => $data['mo_ta'] ?? null,
            'created_by' => $data['created_by'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Build class update persistence data.
     *
     * @param array $data
     *
     * @return array
     */
    private function buildClassUpdateData(array $data): array
    {
        $fields = [
            'ten_lop',
            'ma_lop',
            'khoa_hoc_id',
            'doanh_nghiep_id',
            'program_id',
            'programs_json',
            'id_hocphan',
            'id_gv',
            'id_gv2',
            'gv_chinh_json',
            'gv_phu_json',
            'ngay_bat_dau',
            'ngay_ket_thuc',
            'lich_hoc',
            'phong',
            'so_luong_toi_da',
            'so_sv_toi_thieu',
            'so_gv_toi_thieu',
            'so_gv_toi_da',
            'center_config_baonghi_id',
            'so_buoi_hv_nghi_toi_da',
            'so_buoi_gv_nghi_toi_da',
            'trang_thai',
            'loai_hinh_hoc',
            'cau_hinh_truc_tiep',
            'cau_hinh_truc_tuyen',
            'cau_hinh_video',
            'thumbnail',
            'ghi_chu',
            'mo_ta',
        ];
        $updateData = array_intersect_key($data, array_flip($fields));

        if (array_key_exists('thumbnail', $data)) {
            $updateData['thumbnail'] = $this->resolveThumbnailValue($data['thumbnail']);
        }

        $updateData['updated_at'] = now();

        return $updateData;
    }

    private function resolveThumbnailValue(mixed $thumbnail): ?string
    {
        if ($thumbnail instanceof UploadedFile) {
            return $this->uploadThumbnailFile($thumbnail);
        }

        return is_string($thumbnail) && '' !== trim($thumbnail) ? trim($thumbnail) : null;
    }

    private function uploadThumbnailFile(UploadedFile $file): ?string
    {
        $r2Url = env('CLOUDFLARE_R2_URL') ?: config('filesystems.disks.r2.url');

        if (!empty($r2Url) && config('filesystems.disks.r2.key')) {
            try {
                $path = $file->store('center_classes/thumbnails', 'r2');

                if ($path) {
                    return rtrim($r2Url, '/') . '/' . ltrim($path, '/');
                }
            } catch (Throwable $e) {
            }
        }

        $path = $file->store('center_classes/thumbnails', 'public');

        return '/storage/' . $path;
    }

    /**
     * Prepare session display values.
     *
     * @param stdClass $session
     * @param string $today
     * @param array $dayNames
     *
     * @return void
     */
    private function prepareSessionViewData(stdClass $session, string $today, array $dayNames): void
    {
        $date = Carbon::parse($session->ngay_hoc);
        [$statusLabel, $statusClass] = $this->resolveSessionStatusView($session->trang_thai ?? null);

        $session->display_date = $date->format('d/m/Y');
        $session->display_day = $dayNames[$date->dayOfWeek];
        $session->display_start_time = $this->normalizeTime($session->gio_bat_dau ?? null);
        $session->display_end_time = $this->normalizeTime($session->gio_ket_thuc ?? null);
        $session->edit_start_time = $this->normalizeTime($session->gio_bat_dau ?? null);
        $session->edit_end_time = $this->normalizeTime($session->gio_ket_thuc ?? null);
        $session->is_today = $session->ngay_hoc === $today;
        $session->is_bu = (bool)($session->is_bu ?? false);
        $isManualOrExtra = $session->is_bu
            || CenterClassScheduleConstants::SOURCE_MANUAL === ($session->schedule_source ?? null);
        $session->is_phat_sinh = $isManualOrExtra;
        $sessionStart = Carbon::parse($session->ngay_hoc . ' ' . ($session->gio_bat_dau ?? '00:00:00'));
        $canAct = empty($session->actual_start_at)
            && $sessionStart->gt(Carbon::now())
            && !in_array($session->trang_thai, [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            ], true);
        $session->can_manage_manual = $isManualOrExtra && $canAct;
        $session->can_delete = $canAct;
        $session->can_edit_content = $session->ngay_hoc >= $today || empty($session->noi_dung_giang);
        $session->dot_class = $session->is_today
            ? 'st-dot-today'
            : ($session->ngay_hoc < $today ? 'st-dot-past' : 'st-dot-future');
        $session->status_label = $statusLabel;
        $session->status_class = $statusClass;
        $session->content_summary = Str::limit($session->noi_dung_giang ?? '', 120);
    }

    /**
     * Prepare display values for a session material.
     *
     * @param stdClass $material
     *
     * @return void
     */
    private function prepareSessionMaterialViewData(stdClass $material): void
    {
        $startTime = $this->normalizeTime($material->gio_bat_dau ?? null);
        $endTime = $this->normalizeTime($material->gio_ket_thuc ?? null);
        $material->session_context = trim(implode(' · ', array_filter([
            $material->ngay_hoc ?? null,
            $startTime && $endTime ? "{$startTime}–{$endTime}" : null,
        ])));
    }

    /**
     * Get duration maps for referenced session items.
     *
     * @param Collection $sessionDefinitions
     *
     * @return array
     */
    private function getSessionItemDurations(Collection $sessionDefinitions): array
    {
        $centerExamIds = [];
        $legacyExamIds = [];

        foreach ($sessionDefinitions as $definition) {
            $sessions = json_decode($definition->sessions_json ?? '[]', true);

            if (!is_array($sessions)) {
                continue;
            }

            foreach ($sessions as $session) {
                $items = $session['comps'] ?? $session['items'] ?? [];

                foreach (is_array($items) ? $items : [] as $item) {
                    if (!empty($item['duration_minutes'] ?? $item['thoi_gian'] ?? null)) {
                        continue;
                    }

                    $sourceId = (int)($item['sourceId'] ?? $item['source_id'] ?? 0);
                    $type = $item['type'] ?? '';

                    if (0 === $sourceId) {
                        continue;
                    }

                    if ('center_exam' === $type) {
                        $centerExamIds[] = $sourceId;
                    } elseif (in_array($type, ['quiz', 'exam'], true)) {
                        $legacyExamIds[] = $sourceId;
                    }
                }
            }
        }

        return [
            $this->classRepository->getCenterExamDurations(array_values(array_unique($centerExamIds))),
            $this->classRepository->getLegacyExamDurations(array_values(array_unique($legacyExamIds))),
        ];
    }

    /**
     * Resolve a session item duration from batch-loaded data.
     *
     * @param string $type
     * @param mixed $sourceId
     * @param mixed $duration
     * @param array $centerExamDurations
     * @param array $legacyExamDurations
     *
     * @return int
     */
    private function resolveSessionItemDuration(
        string $type,
        mixed $sourceId,
        mixed $duration,
        array $centerExamDurations,
        array $legacyExamDurations
    ): int {
        if (!empty($duration)) {
            return (int)$duration;
        }

        $sourceId = (int)$sourceId;

        if ('center_exam' === $type) {
            return $centerExamDurations[$sourceId] ?? 0;
        }

        if (in_array($type, ['quiz', 'exam'], true)) {
            return $legacyExamDurations[$sourceId] ?? 0;
        }

        return 0;
    }

    /**
     * Prepare leave request display values.
     *
     * @param stdClass $leave
     * @param array $dayNames
     *
     * @return void
     */
    private function prepareLeaveViewData(stdClass $leave, array $dayNames): void
    {
        $date = Carbon::parse($leave->ngay_nghi);

        $leave->display_date = $dayNames[$date->dayOfWeek] . ', ' . $date->format('d/m/Y');
        $leave->reason_summary = Str::limit($leave->ly_do ?? '', 60);
    }

    /**
     * Prepare recording display values.
     *
     * @param stdClass $recording
     *
     * @return void
     */
    private function prepareRecordingViewData(stdClass $recording): void
    {
        $recording->drive_url = $this->sanitizeExternalUrl($recording->drive_url ?? null);
        $recording->display_room_name = Str::limit($recording->room_name ?? '', 20);
        $recording->display_started_at = $this->formatDateTime(
            $recording->started_at ?? $recording->recorded_at ?? null
        );
        $recording->display_ended_at = $this->formatDateTime(
            $recording->ended_at ?? $recording->recorded_at ?? null
        );
        $recording->can_playback = CenterClassroomRecordingConstants::STATUS_DONE === ($recording->status ?? null)
            && !empty($recording->file_url);
        $recording->playback_route = $recording->can_playback
            ? (CenterClassroomRecordingConstants::RECORD_TYPE_ZOOM === ($recording->record_type ?? null)
                ? route('ad.center.recordings.stream.zoom', (int)$recording->record_id)
                : route('ad.center.recordings.stream', (int)$recording->record_id))
                : null;
    }

    /**
     * Sanitize an external URL.
     *
     * @param string|null $url
     *
     * @return string|null
     */
    private function sanitizeExternalUrl(?string $url): ?string
    {
        if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($url);

        if (false === $parts || 'https' !== strtolower((string)($parts['scheme'] ?? ''))
            || empty($parts['host']) || isset($parts['user'], $parts['pass'])) {
            return null;
        }

        return $url;
    }

    /**
     * Resolve teachers in their configured order.
     *
     * @param array $teacherIds
     * @param Collection $teachersById
     *
     * @return array
     */
    private function resolveTeachers(array $teacherIds, Collection $teachersById): array
    {
        return array_values(array_filter(array_map(
            fn (int $teacherId) => $teachersById->get($teacherId),
            $teacherIds
        )));
    }

    /**
     * Resolve enabled Jitsi permission labels.
     *
     * @param string|null $storedPermissions
     * @param array $defaults
     *
     * @return array
     */
    private function resolveEnabledJitsiPermissions(?string $storedPermissions, array $defaults): array
    {
        $permissions = json_decode($storedPermissions ?? '', true);
        $permissions = is_array($permissions) ? $permissions : $defaults;

        return array_map(
            fn (string $permission) => str_replace('can_', '', $permission),
            array_keys(array_filter($permissions))
        );
    }

    /**
     * Resolve session status display values.
     *
     * @param string|null $status
     *
     * @return array
     */
    private function resolveSessionStatusView(?string $status): array
    {
        return match ($status) {
            CenterClassSessionConstants::SESSION_STATUS_COMPLETED => ['✅ Đã học', 'cd-badge-green'],
            CenterClassSessionConstants::SESSION_STATUS_LIVE => ['🔴 Đang học', 'cd-badge-red'],
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED => ['✗ Hủy', 'cd-badge-gray'],
            default => ['⚪ Chưa học', 'cd-badge-gray'],
        };
    }

    /**
     * Format a date for display.
     *
     * @param string|null $date
     *
     * @return string
     */
    private function formatDate(?string $date): string
    {
        return $date ? Carbon::parse($date)->format('d/m/Y') : '—';
    }

    /**
     * Format a date and time for display.
     *
     * @param string|null $dateTime
     *
     * @return string
     */
    private function formatDateTime(?string $dateTime): string
    {
        return $dateTime ? Carbon::parse($dateTime)->format('d/m H:i') : '—';
    }

    /**
     * Build course to program options.
     *
     * @param Collection $khoahocs
     * @param Collection $programs
     *
     * @return array
     */
    private function buildCourseProgramOptions(Collection $khoahocs, Collection $programs): array
    {
        $allPrograms = $programs->pluck('ten', 'id');
        $khoaHocPrograms = [];

        foreach ($khoahocs as $kh) {
            $courseId = (int)data_get($kh, 'id');
            $programIds = data_get($kh, 'program_id');

            if (empty($programIds)) {
                continue;
            }

            $programData = json_decode((string)$programIds, true);

            if (!is_array($programData)) {
                $programData = [$programIds];
            }

            foreach ($programData as $item) {
                $pid = is_array($item) ? ($item['id'] ?? null) : $item;

                if ($pid && isset($allPrograms[$pid])) {
                    $khoaHocPrograms[$courseId][] = ['id' => $pid, 'ten' => $allPrograms[$pid]];
                }
            }
        }

        return $khoaHocPrograms;
    }

    /**
     * Resolve stored class program selections.
     *
     * @param object $class
     *
     * @return array
     */
    private function resolveStoredProgramSelections(object $class): array
    {
        $programs = json_decode((string)($class->programs_json ?? ''), true);

        if (!is_array($programs) || empty($programs)) {
            if (!empty($class->program_id)) {
                return [['id' => (int)$class->program_id, 'thu_tu' => 1]];
            }

            if (!empty($class->id)) {
                $curriculum = $this->classRepository->getClassCurriculumSnapshot((int)$class->id);

                if (!empty($curriculum['program_ids'])) {
                    return collect($curriculum['program_ids'])
                        ->map(fn ($pId, $idx): array => ['id' => (int)$pId, 'thu_tu' => $idx + 1])
                        ->values()
                        ->all();
                }
            }

            if (!empty($class->khoa_hoc_id)) {
                $courseProgramIds = $this->classRepository->getCourseProgramIds((int)$class->khoa_hoc_id);

                if (!empty($courseProgramIds)) {
                    return collect($courseProgramIds)
                        ->map(fn ($pId, $idx): array => ['id' => (int)$pId, 'thu_tu' => $idx + 1])
                        ->values()
                        ->all();
                }
            }

            return [];
        }

        return collect($programs)
            ->map(function (mixed $program, int $index): array {
                if (is_array($program)) {
                    return [
                        'id' => (int)($program['id'] ?? 0),
                        'thu_tu' => (int)($program['thu_tu'] ?? $index + 1),
                    ];
                }

                return [
                    'id' => (int)$program,
                    'thu_tu' => $index + 1,
                ];
            })
            ->filter(fn (array $program): bool => $program['id'] > 0)
            ->values()
            ->all();
    }

    /**
     * Build normalized setup data for class forms.
     *
     * @param object|null $class
     * @param array $studentIds
     * @param Collection $teachers
     * @param array $oldInput
     *
     * @return array
     */
    private function buildClassSetupViewData(
        ?object $class,
        array $studentIds,
        Collection $teachers,
        array $oldInput = []
    ): array {
        $legacySchedule = $this->decodeJsonArray($class->lich_hoc ?? null);
        $learningModes = $this->decodeJsonArray($class->loai_hinh_hoc ?? null);
        $onlineConfig = $this->decodeJsonArray($class->cau_hinh_truc_tuyen ?? null);
        $offlineConfig = $this->decodeJsonArray($class->cau_hinh_truc_tiep ?? null);
        $videoConfig = $this->decodeJsonArray($class->cau_hinh_video ?? null);
        $onlineAdditionalScheduleSlots = array_key_exists('tt_extra_slots', $oldInput)
            && is_array($oldInput['tt_extra_slots'])
            ? array_values($oldInput['tt_extra_slots'])
            : $this->getAdditionalScheduleSlots($onlineConfig);
        $offlineAdditionalScheduleSlots = array_key_exists('of_extra_slots', $oldInput)
            && is_array($oldInput['of_extra_slots'])
            ? array_values($oldInput['of_extra_slots'])
            : $this->getAdditionalScheduleSlots($offlineConfig);
        $storedOnlineScheduleLayout = $onlineConfig['schedule_layout']
            ?? (null === $class
                ? CenterClassScheduleConstants::LAYOUT_CYCLE
                : CenterClassScheduleConstants::LAYOUT_RECURRING);
        $requestedOnlineScheduleLayout = $oldInput['tt_schedule_layout'] ?? $storedOnlineScheduleLayout;
        $onlineScheduleLayout = in_array(
            $requestedOnlineScheduleLayout,
            CenterClassScheduleConstants::ALLOWED_LAYOUTS,
            true
        ) ? $requestedOnlineScheduleLayout : CenterClassScheduleConstants::LAYOUT_RECURRING;
        $onlineDetailedScheduleRows = array_key_exists('tt_detailed_sessions', $oldInput)
            && is_array($oldInput['tt_detailed_sessions'])
            ? array_values($oldInput['tt_detailed_sessions'])
            : (is_array($onlineConfig['detailed_sessions'] ?? null) ? $onlineConfig['detailed_sessions'] : []);
        $onlineSelectedScheduleDays = !empty($oldInput)
            ? (array)($oldInput['tt_lich_thu'] ?? [])
            : (array)($onlineConfig['lich_thu'] ?? []);
        $storedOfflineScheduleLayout = $offlineConfig['schedule_layout']
            ?? (null === $class
                ? CenterClassScheduleConstants::LAYOUT_CYCLE
                : CenterClassScheduleConstants::LAYOUT_RECURRING);
        $requestedOfflineScheduleLayout = $oldInput['of_schedule_layout'] ?? $storedOfflineScheduleLayout;
        $offlineScheduleLayout = in_array(
            $requestedOfflineScheduleLayout,
            CenterClassScheduleConstants::ALLOWED_LAYOUTS,
            true
        ) ? $requestedOfflineScheduleLayout : CenterClassScheduleConstants::LAYOUT_RECURRING;
        $offlineDetailedScheduleRows = array_key_exists('of_detailed_sessions', $oldInput)
            && is_array($oldInput['of_detailed_sessions'])
            ? array_values($oldInput['of_detailed_sessions'])
            : (is_array($offlineConfig['detailed_sessions'] ?? null) ? $offlineConfig['detailed_sessions'] : []);

        if (empty($onlineConfig['lich_thu']) && !empty($legacySchedule)) {
            $onlineConfig = $this->mergeLegacyOnlineSchedule($onlineConfig, $legacySchedule);
        }

        if (!empty($legacySchedule)
            && !in_array(CenterLearningModeConstants::ONLINE_MODE, $learningModes, true)
        ) {
            $learningModes[] = CenterLearningModeConstants::ONLINE_MODE;
        }

        $primaryTeacherIds = $this->decodeIdentifierList(
            $class->gv_chinh_json ?? null,
            $class->id_gv ?? null
        );
        $secondaryTeacherIds = $this->decodeIdentifierList(
            $class->gv_phu_json ?? null,
            $class->id_gv2 ?? null
        );

        if (array_key_exists('gv_chinh_select', $oldInput)) {
            $primaryTeacherIds = $this->decodeIdentifierList(
                $oldInput['gv_chinh_select'],
                null
            );
        }

        if (array_key_exists('gv_phu_select', $oldInput)) {
            $secondaryTeacherIds = $this->decodeIdentifierList(
                $oldInput['gv_phu_select'],
                null
            );
        }

        if (array_key_exists('masv_select', $oldInput)) {
            $studentIds = collect((array)$oldInput['masv_select'])
                ->map(fn (mixed $studentId): string => trim((string)$studentId))
                ->filter()
                ->unique()
                ->values()
                ->all();
        }
        $studentCount = count($studentIds);
        $teacherCount = count($primaryTeacherIds) + count($secondaryTeacherIds);
        $teacherOptionsById = $teachers->keyBy('id');
        $defaultTeacherEmail = '';

        foreach ($primaryTeacherIds as $teacherId) {
            $teacherEmail = trim((string)data_get($teacherOptionsById->get($teacherId), 'email'));

            if ('' !== $teacherEmail) {
                $defaultTeacherEmail = $teacherEmail;

                break;
            }
        }

        return [
            'offlineMode' => CenterLearningModeConstants::OFFLINE_MODE,
            'onlineMode' => CenterLearningModeConstants::ONLINE_MODE,
            'videoMode' => CenterLearningModeConstants::VIDEO_MODE,
            'zoomRoomType' => MeetingPlatformConstants::ZOOM,
            'bbbRoomType' => MeetingPlatformConstants::BBB,
            'zoomLabel' => MeetingPlatformConstants::LABEL_ZOOM,
            'bbbLabel' => MeetingPlatformConstants::LABEL_BBB,
            'weekdayLabels' => CenterLearningModeConstants::WEEKDAY_LABELS,
            'loaiHinhHocArr' => $learningModes,
            'cfgTrucTuyen' => $onlineConfig,
            'cfgOffline' => $offlineConfig,
            'cfgVideo' => $videoConfig,
            'onlineScheduleTimeMap' => $this->indexScheduleTimes($onlineConfig),
            'offlineScheduleTimeMap' => $this->indexScheduleTimes($offlineConfig),
            'onlineAdditionalScheduleSlots' => $onlineAdditionalScheduleSlots,
            'onlineAdditionalScheduleSlotsByDay' => collect($onlineAdditionalScheduleSlots)
                ->groupBy('thu')
                ->map(fn (Collection $slots): array => $slots->values()->all())
                ->all(),
            'onlineScheduleLayout' => $onlineScheduleLayout,
            'onlineDetailedScheduleRows' => $onlineDetailedScheduleRows,
            'onlineSelectedScheduleDays' => array_fill_keys($onlineSelectedScheduleDays, true),
            'offlineScheduleLayout' => $offlineScheduleLayout,
            'offlineDetailedScheduleRows' => $offlineDetailedScheduleRows,
            'onlineStudentJoinMinutes' => $oldInput['tt_sv_vao_truoc']
                ?? $onlineConfig['sv_vao_truoc']
                ?? 10,
            'onlineStudentCompletionMinutes' => $oldInput['tt_sv_hoan_thanh']
                ?? $onlineConfig['sv_hoan_thanh']
                ?? 30,
            'onlineTeacherJoinMinutes' => $oldInput['tt_gv_vao_truoc']
                ?? $onlineConfig['gv_vao_truoc']
                ?? 15,
            'onlineTeacherCompletionMinutes' => $oldInput['tt_gv_hoan_thanh']
                ?? $onlineConfig['gv_hoan_thanh']
                ?? 30,
            'onlineZoomPublic' => (bool)($oldInput['tt_zoom_public']
                ?? $onlineConfig[ZoomMeetingConstants::CONFIG_PUBLIC_ACCESS]
                ?? false),
            'onlineBbbPublic' => (bool)($oldInput['tt_bbb_public'] ?? $onlineConfig[BbbConstants::CONFIG_PUBLIC_ENABLED] ?? false),
            'onlineBbbGuestPolicy' => $oldInput['tt_bbb_guest_policy'] ?? $onlineConfig[BbbConstants::CONFIG_GUEST_POLICY] ?? BbbConstants::GUEST_POLICY_ACCEPT,
            'onlineBbbGuestLimit' => $oldInput['tt_bbb_guest_limit'] ?? $onlineConfig[BbbConstants::CONFIG_GUEST_LIMIT] ?? BbbConstants::DEFAULT_GUEST_LIMIT,
            'onlineBbbGuestLimitMax' => BbbConstants::MAX_GUEST_LIMIT,
            'onlineTeacherCanStopRecording' => (bool)($oldInput['tt_gv_dung_ghi_hinh']
                ?? $onlineConfig[BbbConstants::CONFIG_TEACHER_CAN_STOP_RECORDING]
                ?? false),
            'offlineAdditionalScheduleSlots' => $offlineAdditionalScheduleSlots,
            'primaryTeacherIds' => $primaryTeacherIds,
            'secondaryTeacherIds' => $secondaryTeacherIds,
            'teacherOptionsById' => $teacherOptionsById->all(),
            'defaultTeacherEmail' => $defaultTeacherEmail,
            'selectedStudentIds' => $studentIds,
            'selectedStudents' => $this->enrollmentRepository->getStudentsByIds($studentIds),
            'studentRosterVersion' => $this->studentAssignmentService->createRosterVersion($studentIds),
            'defaultStudentMaximum' => max((int)($class->so_luong_toi_da ?? 1), $studentCount, 1),
            'defaultTeacherMaximum' => max((int)($class->so_gv_toi_da ?? 1), $teacherCount, 1),
            'minimumStudentMaximum' => max($studentCount, 1),
            'minimumTeacherMaximum' => max($teacherCount, 1),
        ];
    }

    /**
     * Decode a JSON array safely.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function decodeJsonArray(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }

        $decoded = json_decode((string)$value, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Get additional schedule slots after the first slot of each weekday.
     *
     * @param array $config
     *
     * @return array
     */
    private function getAdditionalScheduleSlots(array $config): array
    {
        $seenDays = [];
        $additionalSlots = [];

        foreach ($config['lich_thu_gio'] ?? [] as $slot) {
            $day = $slot['thu'] ?? null;

            if (!$day || !isset($seenDays[$day])) {
                $seenDays[$day] = true;
                continue;
            }

            $additionalSlots[] = [
                'thu' => $day,
                'bat_dau' => $slot['bat_dau'] ?? $slot['gio_bat_dau'] ?? '',
                'ket_thuc' => $slot['ket_thuc'] ?? $slot['gio_ket_thuc'] ?? '',
            ];
        }

        return $additionalSlots;
    }

    /**
     * Decode stored identifiers with a legacy fallback.
     *
     * @param mixed $json
     * @param mixed $fallbackId
     *
     * @return array
     */
    private function decodeIdentifierList(mixed $json, mixed $fallbackId): array
    {
        $identifiers = $this->decodeJsonArray($json);

        if (empty($identifiers) && !empty($fallbackId)) {
            $identifiers = [$fallbackId];
        }

        return collect($identifiers)
            ->map(fn (mixed $identifier): int => (int)$identifier)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Merge a legacy schedule into the online configuration.
     *
     * @param array $onlineConfig
     * @param array $legacySchedule
     *
     * @return array
     */
    private function mergeLegacyOnlineSchedule(array $onlineConfig, array $legacySchedule): array
    {
        $onlineConfig['lich_thu'] = [];
        $onlineConfig['lich_thu_gio'] = [];

        foreach ($legacySchedule as $schedule) {
            if (empty($schedule['thu'])) {
                continue;
            }

            $onlineConfig['lich_thu'][] = $schedule['thu'];
            $onlineConfig['lich_thu_gio'][] = [
                'thu' => $schedule['thu'],
                'bat_dau' => $schedule['gio_bat_dau'] ?? '08:00',
                'ket_thuc' => $schedule['gio_ket_thuc'] ?? '10:00',
            ];
        }

        return $onlineConfig;
    }

    /**
     * Index configured schedule times by weekday.
     *
     * @param array $config
     *
     * @return array
     */
    private function indexScheduleTimes(array $config): array
    {
        $timeMap = [];

        foreach ($config['lich_thu_gio'] ?? [] as $schedule) {
            if (!empty($schedule['thu'])) {
                $timeMap[$schedule['thu']] = $schedule;
            }
        }

        return $timeMap;
    }

    /**
     * Validate student schedule conflicts for Zoom classes.
     *
     * @param array $data
     * @param array $studentIds
     * @param int|null $excludeClassId
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function validateStudentSchedule(
        array $data,
        array $studentIds,
        ?int $excludeClassId = null,
        bool $allowScheduleConflicts = false
    ): void {
        if (!in_array($data['room_type'] ?? null, [MeetingPlatformConstants::ZOOM, MeetingPlatformConstants::BBB], true)) {
            return;
        }

        $proposedSessions = $this->buildProposedOnlineSessions($data);
        $this->studentAssignmentService->validateProposedSchedule(
            $excludeClassId,
            $studentIds,
            $proposedSessions,
            $allowScheduleConflicts
        );
    }

    /**
     * Validate student conflicts when adding to an existing Zoom class.
     *
     * @param int $lhpId
     * @param array $studentIds
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function validateExistingOnlineClassStudentSchedule(int $lhpId, array $studentIds): void
    {
        $this->studentAssignmentService->validateExistingClassSchedule($lhpId, $studentIds);
    }

    /**
     * Build online sessions expected from class data.
     *
     * @param array $data
     *
     * @return array
     */
    private function buildProposedOnlineSessions(array $data): array
    {
        if (empty($data['ngay_bat_dau']) || empty($data['ngay_ket_thuc'])) {
            return [];
        }

        $onlineConfig = json_decode($data['cau_hinh_truc_tuyen'] ?? '', true) ?: [];

        if (CenterClassScheduleConstants::LAYOUT_CYCLE === ($onlineConfig['schedule_layout'] ?? null)) {
            return CenterClassScheduleCycle::expand(
                $onlineConfig,
                (string)$data['ngay_bat_dau'],
                (string)$data['ngay_ket_thuc']
            );
        }

        if (CenterClassScheduleConstants::LAYOUT_DETAILED === ($onlineConfig['schedule_layout'] ?? null)) {
            return collect($onlineConfig['detailed_sessions'] ?? [])
                ->filter(fn (mixed $session): bool => is_array($session)
                    && !empty($session['date'])
                    && $session['date'] >= $data['ngay_bat_dau']
                    && $session['date'] <= $data['ngay_ket_thuc'])
                ->map(fn (array $session): array => [
                    'date' => $session['date'],
                    'start' => $this->normalizeTime($session['bat_dau'] ?? null),
                    'end' => $this->normalizeTime($session['ket_thuc'] ?? null),
                ])
                ->filter(fn (array $session): bool => null !== $session['start'] && null !== $session['end'])
                ->values()
                ->all();
        }

        $schedule = $this->getOnlineScheduleFromClassData($data);

        if (empty($schedule)) {
            return [];
        }

        $dayMap = ['T2' => 1, 'T3' => 2, 'T4' => 3, 'T5' => 4, 'T6' => 5, 'T7' => 6, 'CN' => 7];
        $scheduleByDay = [];

        foreach ($schedule as $slot) {
            $dow = $dayMap[$slot['thu'] ?? null] ?? null;

            if ($dow) {
                $scheduleByDay[$dow][] = [
                    'start' => $this->normalizeTime($slot['gio_bat_dau'] ?? '08:00'),
                    'end' => $this->normalizeTime($slot['gio_ket_thuc'] ?? '10:00'),
                ];
            }
        }

        if (empty($scheduleByDay)) {
            return [];
        }

        $sessions = [];
        $current = Carbon::parse($data['ngay_bat_dau']);
        $end = Carbon::parse($data['ngay_ket_thuc']);

        while ($current->lte($end)) {
            foreach ($scheduleByDay[$current->dayOfWeekIso] ?? [] as $slot) {
                $sessions[] = [
                    'date' => $current->format('Y-m-d'),
                    'start' => $slot['start'],
                    'end' => $slot['end'],
                ];
            }

            $current->addDay();
        }

        return $sessions;
    }

    /**
     * Get the configured online schedule from class data.
     *
     * @param array $data
     *
     * @return array
     */
    private function getOnlineScheduleFromClassData(array $data): array
    {
        $onlineConfig = json_decode($data['cau_hinh_truc_tuyen'] ?? '', true) ?: [];
        $schedule = [];

        if (!empty($onlineConfig['lich_thu_gio']) && is_array($onlineConfig['lich_thu_gio'])) {
            foreach ($onlineConfig['lich_thu_gio'] as $slot) {
                $schedule[] = [
                    'thu' => $slot['thu'] ?? null,
                    'gio_bat_dau' => $slot['bat_dau'] ?? '08:00',
                    'gio_ket_thuc' => $slot['ket_thuc'] ?? '10:00',
                ];
            }
        }

        if (!empty($schedule)) {
            return $schedule;
        }

        $decoded = json_decode($data['lich_hoc'] ?? '', true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Upsert students into a class.
     *
     * @param int $lhpId
     * @param array $masvList
     *
     * @return int
     */
    private function upsertStudents(int $lhpId, array $masvList): int
    {
        return $this->enrollmentRepository->upsertMany($lhpId, $masvList);
    }

    /**
     * Normalize student IDs.
     *
     * @param array $studentIds
     *
     * @return array
     */
    private function normalizeStudentIds(array $studentIds): array
    {
        return array_values(array_unique(array_filter(array_map(function ($studentId) {
            return trim((string)$studentId);
        }, $studentIds))));
    }

    /**
     * Normalize a time value to HH:MM.
     *
     * @param string|null $time
     *
     * @return string|null
     */
    private function normalizeTime(?string $time): ?string
    {
        if (empty($time)) {
            return null;
        }

        return substr($time, 0, 5);
    }

    /**
     * Check whether two time ranges overlap.
     *
     * @param string|null $start
     * @param string|null $end
     * @param string|null $otherStart
     * @param string|null $otherEnd
     *
     * @return bool
     */
    private function isTimeOverlap(?string $start, ?string $end, ?string $otherStart, ?string $otherEnd): bool
    {
        if (!$start || !$end || !$otherStart || !$otherEnd) {
            return false;
        }

        return $start < $otherEnd && $end > $otherStart;
    }

    /**
     * Convert duplicate class code database errors into validation errors.
     *
     * @param QueryException $exception
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function throwClassCodeValidationException(QueryException $exception): void
    {
        $driverErrorCode = (int)($exception->errorInfo[1] ?? 0);
        $isClassCodeIndex = str_contains(
            $exception->getMessage(),
            CenterClassCodeConstants::ACTIVE_CODE_UNIQUE_INDEX
        );

        if (CenterClassCodeConstants::DUPLICATE_ENTRY_ERROR_CODE !== $driverErrorCode || !$isClassCodeIndex) {
            return;
        }

        throw ValidationException::withMessages([
            'ma_lop' => 'Mã lớp này đã tồn tại trong hệ thống.',
        ]);
    }
}
