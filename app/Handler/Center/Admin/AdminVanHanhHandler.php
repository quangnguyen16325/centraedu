<?php

namespace App\Handler\Center\Admin;

use Exception;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\CenterProgramRatingConstants;
use App\Constants\CenterTeachingRegulationConstants;
use App\Constants\MeetingPlatformConstants;
use App\Constants\CenterUserRoleConstants;
use App\Constants\CenterCompanyConstants;
use App\Repository\Center\AdminVanHanhRepository;
use App\Repository\Center\TeacherLeaveRepository;
use App\Repository\Center\SessionEvaluationRepository;
use App\Repository\Center\CenterPhongDTRepository;
use App\Services\Center\CenterAutoNotificationService;
use App\Services\Center\CenterLeaveEvidenceService;
use App\Services\Center\CenterStudentLeaveRequestEmailService;
use App\Services\Center\CenterStudentLeaveSessionCancellationService;
use App\Services\Center\CenterTeacherLeaveApprovedEmailService;
use App\Services\MeetingAccessService;
use App\Validators\Request\AdminVanHanhValidator;
use App\Validators\Request\PhongDTRequestValidator;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use stdClass;
use Symfony\Component\HttpFoundation\StreamedResponse;
/*
 * Handle admin operation data for center.
 */
use App\Services\Center\AdminVanHanhVaoMuonService;
use App\Services\Center\AdminVanHanhEvaluationService;
use App\Services\Center\AdminVanHanhLeaveAndMakeupService;

class AdminVanHanhHandler
{
    public function getCompaniesIndexData(Request $request): array
    {
        $filters = $this->validator->validateCompanyFilters($request);
        $filters['search'] = trim((string)($filters['search'] ?? ''));
        $filters['linh_vuc'] = trim((string)($filters['linh_vuc'] ?? ''));
        $filters['per_page'] = (int)($filters['per_page'] ?? CenterCompanyConstants::DEFAULT_PER_PAGE);

        $companies = $this->repository->getCompaniesPaginated($filters);
        $companyPayload = $companies->getCollection()->mapWithKeys(function (object $company): array {
            $payload = (array)$company;
            $payload['update_url'] = route(CenterCompanyConstants::ROUTE_UPDATE, $company->id);
            $payload['destroy_url'] = route(CenterCompanyConstants::ROUTE_DESTROY, $company->id);

            return [(string)$company->id => $payload];
        });
        $sectorOptions = $this->repository->getCompanySectors()
            ->map(fn (string $sector): array => [
                'value' => $sector,
                'label' => $sector,
                'title' => $sector,
                'attributes' => [],
            ])
            ->all();

        return [
            'companies' => $companies,
            'companyPayload' => $companyPayload,
            'filters' => $filters,
            'sectorOptions' => $sectorOptions,
            'totalCompanies' => $this->repository->countCompanies(),
            'emptyMessage' => CenterCompanyConstants::EMPTY_MESSAGE,
        ];
    }

    public function storeCompany(Request $request, ?string $createdBy): int
    {
        $data = $this->normalizeCompanyData($this->validator->validateCompany($request));

        return $this->repository->createCompany($data + [
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function updateCompany(Request $request, int $id): bool
    {
        abort_unless($this->repository->companyExists($id), 404, 'Không tìm thấy doanh nghiệp.');
        $data = $this->normalizeCompanyData($this->validator->validateCompany($request, $id));

        return $this->repository->updateCompany($id, $data + ['updated_at' => now()]);
    }

    public function deleteCompany(int $id): bool
    {
        abort_unless($this->repository->companyExists($id), 404, 'Không tìm thấy doanh nghiệp.');

        return $this->repository->deleteCompany($id);
    }

    /**
     * Get legacy certificate templates list.
     *
     * @return Collection
     */
    public function getLegacyCertificateTemplates(): Collection
    {
        return $this->repository->getCertificateTemplatesOrdered();
    }

    /**
     * Store a legacy certificate template.
     *
     * @param Request $request
     * @param string|null $createdBy
     *
     * @return void
     */
    public function storeLegacyCertificateTemplate(Request $request, ?string $createdBy): void
    {
        $this->repository->insertCertificateTemplate([
            'ten' => $request->input('ten'),
            'html_content' => $request->input('html_content'),
            'orientation' => $request->input('orientation') ?? 'landscape',
            'paper_size' => $request->input('paper_size') ?? 'A4',
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Set one legacy certificate template as default.
     *
     * @param int $id
     *
     * @return void
     */
    public function setDefaultLegacyCertificateTemplate(int $id): void
    {
        $this->repository->setDefaultCertificateTemplate($id);
    }

    /**
     * Delete a legacy certificate template.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteLegacyCertificateTemplate(int $id): void
    {
        $this->repository->deleteCertificateTemplate($id);
    }

    /**
     * Store a teaching schedule item.
     *
     * @param Request $request
     * @param string|null $createdBy
     *
     * @return void
     */
    public function storeTeachingSchedule(Request $request, ?string $createdBy): void
    {
        $this->repository->insertTeachingSchedule([
            'center_lhp_id' => $request->input('center_lhp_id'),
            'email_gv' => $request->input('email_gv'),
            'ngay' => $request->input('ngay'),
            'gio_bat_dau' => $request->input('gio_bat_dau'),
            'gio_ket_thuc' => $request->input('gio_ket_thuc'),
            'link_meeting' => $request->input('link_meeting'),
            'noi_dung' => $request->input('noi_dung'),
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Delete a teaching schedule item by ID.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteTeachingSchedule(int $id): void
    {
        $this->repository->deleteTeachingSchedule($id);
    }

    /**
     * Get filtered student device check index view data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getDeviceCheckIndexData(Request $request): array
    {
        $filters = [
            'lhp_id' => $request->input('lhp_id'),
            'chat_luong_mang' => $request->input('chat_luong_mang'),
            'co_camera' => $request->filled('co_camera') ? $request->input('co_camera') : null,
            'co_mic' => $request->filled('co_mic') ? $request->input('co_mic') : null,
            'date_from' => $request->filled('date_from') ? $request->input('date_from') : null,
            'date_to' => $request->filled('date_to') ? $request->input('date_to') : null,
            'q' => $request->input('q'),
        ];

        $query = $this->repository->buildDeviceCheckQuery($filters);
        $allRows = (clone $query)->get();

        $statMangTot = $allRows->where('chat_luong_mang', 'tot')->count();
        $statMangTb = $allRows->where('chat_luong_mang', 'trung_binh')->count();
        $statMangYeu = $allRows->where('chat_luong_mang', 'yeu')->count();
        $statCoCam = $allRows->where('co_camera', true)->count();
        $statCoMic = $allRows->where('co_mic', true)->count();
        $statTotal = $allRows->count();

        $devices = $query->orderBy('tb.created_at', 'desc')->paginate(20)->withQueryString();
        $classes = $this->repository->getDeviceFilterClasses();
        $classOptions = $classes->map(fn ($c) => ['value' => (string)$c->id, 'label' => $c->ten_lop])->toArray();

        $networkOptions = [
            ['value' => 'tot', 'label' => 'Tốt'],
            ['value' => 'trung_binh', 'label' => 'Trung bình'],
            ['value' => 'yeu', 'label' => 'Yếu'],
        ];

        $cameraOptions = [
            ['value' => '1', 'label' => 'Có Camera'],
            ['value' => '0', 'label' => 'Không Camera'],
        ];

        $micOptions = [
            ['value' => '1', 'label' => 'Có Mic'],
            ['value' => '0', 'label' => 'Không Mic'],
        ];

        return compact(
            'devices',
            'classes',
            'classOptions',
            'networkOptions',
            'cameraOptions',
            'micOptions',
            'statMangTot',
            'statMangTb',
            'statMangYeu',
            'statCoCam',
            'statCoMic',
            'statTotal'
        );
    }

    /**
     * Delete a device check record by ID.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteDeviceCheck(int $id): void
    {
        $this->repository->deleteDeviceCheck($id);
    }

    private function normalizeCompanyData(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $value = trim($value);
                $data[$key] = '' === $value ? null : $value;
            }
        }

        return $data;
    }

    public function __construct(
        private readonly AdminVanHanhRepository $repository,
        private readonly CenterPhongDTRepository $phongDTRepository,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly AdminVanHanhValidator $validator,
        private readonly PhongDTRequestValidator $phongDTValidator,
        private readonly SessionEvaluationRepository $sessionEvaluationRepository,
        private readonly CenterLeaveEvidenceService $leaveEvidence,
        private readonly TeacherLeaveRepository $teacherLeaveRepository,
        private readonly CenterStudentLeaveRequestEmailService $leaveRequestEmailService,
        private readonly CenterTeacherLeaveApprovedEmailService $teacherLeaveEmailService,
        private readonly CenterAutoNotificationService $autoNotificationService,
        private readonly CenterStudentLeaveSessionCancellationService $sessionCancellationService,
        private readonly AdminVanHanhVaoMuonService $vaoMuonService,
        private readonly AdminVanHanhEvaluationService $evaluationService,
        private readonly AdminVanHanhLeaveAndMakeupService $leaveAndMakeupService
    ) {
    }

    /**
     * Get staff list and available programs for Phong DT index page.
     *
     * @return array
     */
    public function getPhongDTIndexData(Request $request): array
    {
        $filters = $this->phongDTValidator->validateStaffFilters($request);
        $filters['search'] = trim((string)($filters['search'] ?? ''));
        $staff = $this->phongDTRepository->getStaffPaginated($filters);
        $staff->setCollection($staff->getCollection()->map(function (stdClass $s) {
            $s->program_count = count($s->programs ?? []);

            $role = $s->role ?? CenterUserRoleConstants::ROLE_ADMIN;

            $s->role_label = CenterUserRoleConstants::getRoles()[$role]
                ?? CenterUserRoleConstants::getRoles()[CenterUserRoleConstants::ROLE_ADMIN];

            $s->role_type = match ($role) {
                CenterUserRoleConstants::ROLE_COVAN => 'warning',
                CenterUserRoleConstants::ROLE_CTV => 'info',
                default => 'primary',
            };

            return $s;
        }));

        $programs = $this->phongDTRepository->getProgramOptions();

        $roleOptions = CenterUserRoleConstants::getRoles();

        $programFilterOptions = $programs->map(fn (object $program): array => [
            'value' => (string)$program->id, 'label' => $program->ten,
            'title' => $program->ten, 'attributes' => [],
        ])->all();
        $roleFilterOptions = collect($roleOptions)->map(fn (string $label, string $value): array => [
            'value' => $value, 'label' => $label, 'title' => $label, 'attributes' => [],
        ])->values()->all();
        $statusFilterOptions = [
            ['value' => '1', 'label' => 'Hoạt động', 'title' => 'Hoạt động', 'attributes' => []],
            ['value' => '0', 'label' => 'Đã khóa', 'title' => 'Đã khóa', 'attributes' => []],
        ];

        return compact('staff', 'programs', 'roleOptions', 'filters', 'programFilterOptions', 'roleFilterOptions', 'statusFilterOptions');
    }

    /**
     * Store new staff record and sync user permission.
     *
     * @param Request $request
     *
     * @return int
     */
    public function storePhongDTStaff(Request $request): int
    {
        $validated = $this->phongDTValidator->validateStaffSave($request);
        $data = [
            'ho_ten' => trim($validated['ho_ten']),
            'email' => strtolower(trim($validated['email'])),
            'sdt' => isset($validated['sdt']) ? trim($validated['sdt']) : null,
            'chuc_vu' => isset($validated['chuc_vu']) ? trim($validated['chuc_vu']) : null,
            'phong_ban' => !empty($validated['phong_ban']) ? trim($validated['phong_ban']) : 'Phòng Đào tạo',
            'role' => $validated['role'],
            'ghi_chu' => isset($validated['ghi_chu']) ? trim($validated['ghi_chu']) : null,
            'trang_thai' => $request->has('trang_thai') ? 1 : 0,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->storeStaffAvatar($request);
        }

        $programIds = $validated['program_ids'] ?? [];

        return $this->phongDTRepository->createStaff($data, $programIds, $validated['password']);
    }

    /**
     * Update existing staff record and sync user permission.
     *
     * @param int $id
     * @param Request $request
     *
     * @return bool
     */
    public function updatePhongDTStaff(int $id, Request $request): bool
    {
        $existingStaff = $this->phongDTRepository->findStaffById($id);
        abort_unless($existingStaff, 404);
        $validated = $this->phongDTValidator->validateStaffSave($request, $id, $existingStaff->email);
        $data = [
            'ho_ten' => trim($validated['ho_ten']),
            'email' => strtolower(trim($validated['email'])),
            'sdt' => isset($validated['sdt']) ? trim($validated['sdt']) : null,
            'chuc_vu' => isset($validated['chuc_vu']) ? trim($validated['chuc_vu']) : null,
            'phong_ban' => !empty($validated['phong_ban']) ? trim($validated['phong_ban']) : 'Phòng Đào tạo',
            'role' => $validated['role'],
            'ghi_chu' => isset($validated['ghi_chu']) ? trim($validated['ghi_chu']) : null,
            'trang_thai' => $request->has('trang_thai') ? 1 : 0,
            'updated_at' => now(),
        ];

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->storeStaffAvatar($request);
        }

        $programIds = $validated['program_ids'] ?? [];

        return $this->phongDTRepository->updateStaff(
            $id,
            $data,
            $programIds,
            $validated['password'] ?? null
        );
    }

    /**
     * Store a staff avatar on the project's persistent media disk.
     */
    private function storeStaffAvatar(Request $request): string
    {
        $file = $request->file('avatar');
        $extension = strtolower((string)$file->getClientOriginalExtension());
        $filename = (string)Str::uuid() . ('' !== $extension ? '.' . $extension : '');
        $path = $file->storeAs('center_staff/avatars', $filename, 'r2');

        return Storage::disk('r2')->url($path);
    }

    /**
     * Destroy staff record and remove user permission.
     *
     * @param int $id
     *
     * @return bool
     */
    public function destroyPhongDTStaff(int $id): bool
    {
        abort_unless($this->phongDTRepository->findStaffById($id), 404);

        return $this->phongDTRepository->deleteStaff($id);
    }

    /**
     * Get teaching schedule page data.
     *
     * @return array{schedules: Collection<int, object>, classes: Collection<int, object>}
     */
    public function getTeachingScheduleIndexData(): array
    {
        $schedules = $this->repository->getTeachingSchedules()
            ->map(function (stdClass $schedule) {
                $schedule->join_url = null;
                $schedule->platform_info = MeetingAccessService::getPlatformInfo($schedule->room_type);

                if ($schedule->online_session_id) {
                    $session = clone $schedule;
                    $session->id = $schedule->online_session_id;
                    $meetingView = $this->meetingAccessService->getSessionViewData(
                        $session,
                        CenterMeetingAccessConstants::ROLE_ADMIN,
                        null,
                        true,
                        'ad.center.classroom.join'
                    );
                    $schedule->join_url = $meetingView['join_url'];
                    $schedule->platform_info = $meetingView['platform_info'];
                } elseif ($schedule->link_meeting) {
                    $schedule->join_url = $schedule->link_meeting;
                } elseif (in_array($schedule->room_type, [
                    MeetingPlatformConstants::WEBRTC,
                    MeetingPlatformConstants::JITSI,
                ], true)) {
                    $schedule->join_url = route(
                        'ad.center.classroom.join_class',
                        ['lhpId' => $schedule->center_lhp_id]
                    );
                }

                return $schedule;
            });

        return [
            'schedules' => $schedules,
            'classes' => $this->repository->getTeachingScheduleClasses(),
        ];
    }

    /**
     * Get leave request index page data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getDonNghiIndexData(Request $request): array
    {
        return $this->leaveAndMakeupService->getDonNghiIndexData($request);
    }

    /**
     * Get classes filtered by student (masv) or teacher (id).
     *
     * @param Request $request
     *
     * @return array
     */
    public function getDonNghiClassesBySubject(Request $request): array
    {
        return $this->leaveAndMakeupService->getDonNghiClassesBySubject($request);
    }

    /**
     * Handle creation of a leave request by Chuyên viên (Admin).
     *
     * @param Request $request
     *
     * @return array
     */
    public function storeDonNghi(Request $request): array
    {
        return $this->leaveAndMakeupService->storeDonNghi($request);
    }

    /**
     * Get paginated leave requests with quota statistics and filters.
     *
     * @param Request $request
     *
     * @return LengthAwarePaginator
     */
    public function getDonNghiRequests(Request $request): LengthAwarePaginator
    {
        return $this->leaveAndMakeupService->getDonNghiRequests($request);
    }

    /**
     * Get overall leave request statistics.
     *
     * @return array
     */
    public function getDonNghiStats(string|null $role = null): array
    {
        return $this->leaveAndMakeupService->getDonNghiStats($role);
    }

    /**
     * Get active class list for leave request dropdown filter.
     *
     * @return Collection
     */
    public function getDonNghiClasses(): Collection
    {
        return $this->leaveAndMakeupService->getDonNghiClasses();
    }

    /**
     * Review a student leave request.
     *
     * @param int $id
     * @param Request $request
     *
     * @return array
     */
    public function reviewDonNghi(int $id, Request $request): array
    {
        return $this->leaveAndMakeupService->reviewDonNghi($id, $request);
    }

    /**
     * Reject a student leave request.
     *
     * @param int $id
     * @param string|null $role
     *
     * @return array
     */
    public function rejectDonNghi(int $id, ?string $role = 'student'): array
    {
        return $this->leaveAndMakeupService->rejectDonNghi($id, $role);
    }

    /**
     * Get paginated regulations with filters.
     *
     * @param Request $request
     *
     * @return LengthAwarePaginator
     */
    public function getQuyDinhGvList(Request $request): LengthAwarePaginator
    {
        return $this->repository->getQuyDinhGvList($request->all());
    }

    /**
     * Get teaching regulation page data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getQuyDinhGvViewData(Request $request): array
    {
        $rules = $this->getQuyDinhGvList($request);

        $rules->getCollection()->transform(function (object $rule): object {
            $rule->created_at_formatted = !empty($rule->created_at)
                ? Carbon::parse($rule->created_at)->format('d/m/Y H:i')
                : '';
            $rule->type_label = CenterTeachingRegulationConstants::TYPE_LABELS[$rule->loai ?? ''] ?? ($rule->loai ?? 'Chung');

            return $rule;
        });

        return [
            'rules' => $rules,
            'ruleTypeLabels' => CenterTeachingRegulationConstants::TYPE_LABELS,
            'ruleTypeOptions' => $this->buildSelectOptions(CenterTeachingRegulationConstants::TYPE_LABELS),
            'ruleSortOptions' => $this->buildSelectOptions(CenterTeachingRegulationConstants::SORT_OPTIONS),
        ];
    }

    /**
     * Build select options from a value-label map.
     *
     * @param array $labels
     *
     * @return array
     */
    private function buildSelectOptions(array $labels): array
    {
        $options = [];

        foreach ($labels as $value => $label) {
            $options[] = ['value' => $value, 'label' => $label];
        }

        return $options;
    }

    /**
     * Store a new teaching regulation.
     *
     * @param Request $request
     *
     * @return void
     */
    public function storeQuyDinhGv(Request $request): void
    {
        $validated = $this->validator->validateQuyDinhGv($request);

        $payload = [
            'tieu_de' => $validated['tieu_de'],
            'noi_dung' => $validated['noi_dung'],
            'loai' => $validated['loai'],
            'is_active' => $request->has('is_active') ? 1 : 0,
            'created_by' => session('emailtrungtam') ?: 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if ($request->hasFile('file_dinh_kem')) {
            $file = $request->file('file_dinh_kem');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/quydinh'), $filename);
            $payload['file_path'] = 'uploads/quydinh/' . $filename;
            $payload['file_name'] = $file->getClientOriginalName();
        }

        $this->repository->createQuyDinhGv($payload);
    }

    /**
     * Destroy the specified regulation.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroyQuyDinhGv(int $id): void
    {
        $this->repository->deleteQuyDinhGv($id);
    }

    /**
     * Get program rating list with average score and review count.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getDgChuongTrinhIndexData(array $filters): array
    {
        $filters = $this->resolveDgChuongTrinhFilters($filters);
        $perPage = (int)($filters['per_page'] ?? CenterProgramRatingConstants::DEFAULT_PER_PAGE);

        if (!in_array($perPage, CenterProgramRatingConstants::ALLOWED_PER_PAGES, true)) {
            $perPage = CenterProgramRatingConstants::DEFAULT_PER_PAGE;
        }

        $paginatedPrograms = $this->repository->getProgramsWithRatingStats($filters, $perPage);
        $paginatedPrograms->getCollection()->transform(
            fn (stdClass $program) => $this->enrichProgramRatingRow($program)
        );

        $stats = $this->repository->getDgChuongTrinhStats($filters);
        $rawAvgScore = null !== $stats['avg_score'] ? (float)$stats['avg_score'] : 0;
        $avgScore = $rawAvgScore > 5.0 ? $rawAvgScore / 2.0 : $rawAvgScore;
        $avgScore = round(min(5.0, max(0.0, $avgScore)), 1);

        $hasActiveFilters = !empty($filters['keyword']);

        return array_merge(
            [
                'programs' => $paginatedPrograms,
                'avg_score' => $avgScore,
                'avg_score_display' => $avgScore > 0 ? $avgScore . ' ' . CenterProgramRatingConstants::STAR_FILLED : '—',
                'total_programs' => $paginatedPrograms->total(),
                'total_reviews' => $stats['total_reviews'] ?? 0,
                'filters' => $filters,
                'perPage' => $perPage,
                'hasActiveFilters' => $hasActiveFilters,
                'emptyStateMessage' => $hasActiveFilters
                    ? CenterProgramRatingConstants::EMPTY_FILTER_MESSAGE
                    : CenterProgramRatingConstants::EMPTY_MESSAGE,
            ],
            $this->getDgChuongTrinhViewConfig()
        );
    }

    /**
     * Update the specified regulation.
     *
     * @param int $id
     * @param Request $request
     *
     * @return void
     */
    public function updateQuyDinhGv(int $id, Request $request): void
    {
        $validated = $this->validator->validateQuyDinhGv($request);

        $payload = [
            'tieu_de' => $validated['tieu_de'],
            'noi_dung' => $validated['noi_dung'],
            'loai' => $validated['loai'],
            'is_active' => $request->has('is_active') ? 1 : 0,
            'updated_at' => now(),
        ];

        if ($request->hasFile('file_dinh_kem')) {
            $file = $request->file('file_dinh_kem');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/quydinh'), $filename);
            $payload['file_path'] = 'uploads/quydinh/' . $filename;
            $payload['file_name'] = $file->getClientOriginalName();
        } elseif (1 == $request->input('remove_file')) {
            $payload['file_path'] = null;
            $payload['file_name'] = null;
        }

        $this->repository->updateQuyDinhGv($id, $payload);
    }

    /**
     * Get index data for holidays page.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getHolidaysIndexData(Request $request): array
    {
        $filters = [
            'center_lhp_id' => $request->input('center_lhp_id'),
            'tu_ngay' => $request->input('tu_ngay'),
            'den_ngay' => $request->input('den_ngay'),
            'keyword' => trim((string)$request->input('keyword')),
        ];

        $q = $this->repository->getHolidaysQuery($filters);
        $allRows = (clone $q)->get();

        $statTotal = $allRows->count();
        $statGeneral = $allRows->whereNull('center_lhp_id')->count();
        $statClassSpecific = $allRows->whereNotNull('center_lhp_id')->count();

        $holidays = $q->paginate(15)->withQueryString();

        $firstItem = (int)($holidays->firstItem() ?? 1);
        $holidays->getCollection()->transform(function (object $row, int $index) use ($firstItem): object {
            $row->row_number = $firstItem + $index;
            $row->start_date_display = $row->ngay_bat_dau ? Carbon::parse($row->ngay_bat_dau)->format('d/m/Y') : '—';
            $row->end_date_display = $row->ngay_ket_thuc ? Carbon::parse($row->ngay_ket_thuc)->format('d/m/Y') : '—';
            $row->ghi_chu_display = !empty($row->ghi_chu) ? Str::limit((string)$row->ghi_chu, 60) : '—';
            $row->ghi_chu_card_display = !empty($row->ghi_chu) ? Str::limit((string)$row->ghi_chu, 80) : '';

            return $row;
        });

        $classes = $this->repository->getHolidayClasses();
        $classCount = $classes->count();

        $hasFilters = !empty($filters['center_lhp_id']) || !empty($filters['tu_ngay']) || !empty($filters['den_ngay']) || !empty($filters['keyword']);

        return compact(
            'holidays',
            'classes',
            'statTotal',
            'statGeneral',
            'statClassSpecific',
            'classCount',
            'hasFilters',
            'filters'
        );
    }

    /**
     * Get paginated holiday settings.
     *
     * @param Request $request
     *
     * @return LengthAwarePaginator
     */
    public function getHolidays(Request $request): LengthAwarePaginator
    {
        $filters = [
            'center_lhp_id' => $request->input('center_lhp_id'),
            'tu_ngay' => $request->input('tu_ngay'),
            'den_ngay' => $request->input('den_ngay'),
            'keyword' => $request->input('keyword'),
        ];

        return $this->repository->getHolidaysQuery($filters)
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Get classes for holiday dropdown.
     *
     * @return Collection
     */
    public function getHolidayClasses(): Collection
    {
        return $this->repository->getHolidayClasses();
    }

    /**
     * Store new holiday.
     *
     * @param Request $request
     *
     * @return void
     */
    public function storeHoliday(Request $request): void
    {
        $validated = $this->validator->validateHoliday($request);

        $this->repository->createHoliday([
            'ten' => $validated['ten'],
            'ngay_bat_dau' => $validated['ngay_bat_dau'],
            'ngay_ket_thuc' => $validated['ngay_ket_thuc'],
            'center_lhp_id' => $validated['center_lhp_id'] ?? null,
            'ghi_chu' => $validated['ghi_chu'] ?? null,
            'created_by' => session('emailtrungtam') ?: 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Delete a holiday.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroyHoliday(int $id): void
    {
        $this->repository->deleteHoliday($id);
    }

    /**
     * Process online entry list page or CSV export (student/teacher).
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array|StreamedResponse
     */
    public function processVaoMuonIndex(Request $request): array|StreamedResponse
    {
        return $this->vaoMuonService->processVaoMuonIndex($request);
    }

    /**
     * Store a manual late-entry record.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function storeVaoMuon(Request $request): void
    {
        $this->vaoMuonService->storeVaoMuon($request);
    }

    /**
     * Update a manual late-entry record.
     *
     * @param Request $request
     * @param int $id
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function updateVaoMuon(Request $request, int $id): void
    {
        $this->vaoMuonService->updateVaoMuon($request, $id);
    }

    /**
     * Get online-session options for a manual late entry.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getVaoMuonSessionOptions(Request $request): array
    {
        return $this->vaoMuonService->getVaoMuonSessionOptions($request);
    }

    /**
     * Delete a manual late-entry record.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroyVaoMuon(int $id): void
    {
        $this->vaoMuonService->destroyVaoMuon($id);
    }

    /**
     * Get evaluations index data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getEvaluationsIndexData(array $filters): array
    {
        return $this->evaluationService->getEvaluationsIndexData($filters);
    }

    /**
     * Get classes that have student evaluations.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getStudentEvaluationClassIndexData(Request $request): array
    {
        return $this->evaluationService->getStudentEvaluationClassIndexData($request);
    }

    /**
     * Get student evaluations grouped by class session.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return array
     */
    public function getStudentEvaluationClassDetailData(Request $request, int $classId): array
    {
        return $this->evaluationService->getStudentEvaluationClassDetailData($request, $classId);
    }

    /**
     * Get classes assigned to teachers with their evaluation statistics.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getTeacherEvaluationClassIndexData(Request $request): array
    {
        return $this->evaluationService->getTeacherEvaluationClassIndexData($request);
    }

    /**
     * Get teacher evaluations grouped by class session.
     *
     * @param Request $request
     * @param int $classId
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getTeacherEvaluationClassDetailData(Request $request, int $classId): array
    {
        return $this->evaluationService->getTeacherEvaluationClassDetailData($request, $classId);
    }

    /**
     * Get unified classes evaluation index data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getClassEvaluationIndexData(Request $request): array
    {
        return $this->evaluationService->getClassEvaluationIndexData($request);
    }

    /**
     * Get unified class evaluations grouped by session.
     *
     * @param Request $request
     * @param int $classId
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getClassEvaluationDetailData(Request $request, int $classId): array
    {
        return $this->evaluationService->getClassEvaluationDetailData($request, $classId);
    }

    /**
     * Get view configuration for program rating index.
     *
     * @return array
     */
    private function getDgChuongTrinhViewConfig(): array
    {
        return [
            'pageTitle' => CenterProgramRatingConstants::PAGE_TITLE,
            'pageSubtitle' => CenterProgramRatingConstants::PAGE_SUBTITLE,
            'searchPlaceholder' => CenterProgramRatingConstants::SEARCH_PLACEHOLDER,
            'filterLabel' => CenterProgramRatingConstants::FILTER_LABEL,
            'clearFilterLabel' => CenterProgramRatingConstants::CLEAR_FILTER_LABEL,
            'avgScoreLabel' => CenterProgramRatingConstants::AVG_SCORE_LABEL,
            'totalProgramsLabel' => CenterProgramRatingConstants::TOTAL_PROGRAMS_LABEL,
            'indexRoute' => CenterProgramRatingConstants::ROUTE_INDEX,
            'maxRatingDisplay' => number_format(CenterProgramRatingConstants::MAX_RATING, 1),
            'detailButton' => CenterProgramRatingConstants::DETAIL_BUTTON,
        ];
    }

    /**
     * Normalize program rating filters for repository query.
     *
     * @param array $filters
     *
     * @return array
     */
    private function resolveDgChuongTrinhFilters(array $filters): array
    {
        $keyword = isset($filters['keyword']) ? trim((string)$filters['keyword']) : null;
        $perPage = isset($filters['per_page']) ? (int)$filters['per_page'] : CenterProgramRatingConstants::DEFAULT_PER_PAGE;

        return [
            'keyword' => '' !== $keyword ? $keyword : null,
            'per_page' => $perPage,
        ];
    }

    private function enrichProgramRatingRow(stdClass $program): stdClass
    {
        $rawAvg = null !== $program->avg_diem ? (float)$program->avg_diem : null;
        $soDg = (int)($program->so_dg ?? 0);

        $avgDiem = null !== $rawAvg ? ($rawAvg > 5.0 ? $rawAvg / 2.0 : $rawAvg) : null;

        if (null !== $avgDiem) {
            $avgDiem = min(5.0, max(0.0, $avgDiem));
        }

        $program->avg_diem = $avgDiem;
        $program->so_dg = $soDg;
        $program->avg_diem_display = null !== $avgDiem
            ? number_format($avgDiem, 1)
            : '—';
        $program->rating_count_display = $soDg > 0
            ? $soDg . ' ' . CenterProgramRatingConstants::RATING_COUNT_LABEL
            : CenterProgramRatingConstants::NO_RATING_LABEL;
        $program->stars_display = $this->buildStarsDisplay($avgDiem ?? 0.0);
        $program->class_count_display = ((int)($program->class_count ?? 0)) . ' ' . CenterProgramRatingConstants::CLASS_COUNT_LABEL;
        $program->latest_evaluation_display = !empty($program->latest_evaluation_at)
            ? Carbon::parse($program->latest_evaluation_at)->format(CenterProgramRatingConstants::STUDENT_REVIEWS_DATETIME_FORMAT)
            : CenterProgramRatingConstants::EMPTY_VALUE;
        $program->detail_url = route(CenterProgramRatingConstants::ROUTE_SHOW, $program->id);
        $program->code_display = $program->ma ?: CenterProgramRatingConstants::NO_CODE_LABEL;

        return $program;
    }

    private function buildStarsDisplay(float $ratingScore): string
    {
        $stars = '';

        for ($star = 1; $star <= CenterProgramRatingConstants::MAX_RATING; $star++) {
            $diff = $ratingScore - ($star - 1);

            if ($diff >= 0.75) {
                $stars .= '<i class="fa fa-star" style="color:#f59e0b"></i>';
            } elseif ($diff >= 0.25) {
                $stars .= '<i class="fa fa-star-half-o" style="color:#f59e0b"></i>';
            } else {
                $stars .= '<i class="fa fa-star-o" style="color:#cbd5e1"></i>';
            }
        }

        return $stars;
    }

    /**
     * Get data for Make-up Class index page.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getDayBuIndexData(Request $request): array
    {
        return $this->leaveAndMakeupService->getDayBuIndexData($request);
    }

    /**
     * Get approved leaves for class via AJAX.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getDayBuTeachersAndLeaves(Request $request): array
    {
        return $this->leaveAndMakeupService->getDayBuTeachersAndLeaves($request);
    }

    /**
     * Submit and store a new make-up session.
     *
     * @param Request $request
     *
     * @return array
     */
    public function storeDayBu(Request $request): array
    {
        return $this->leaveAndMakeupService->storeDayBu($request);
    }

    /**
     * Cancel a make-up session.
     *
     * @param int $id
     * @param string $source
     *
     * @return array
     */
    public function destroyDayBu(int $id, string $source = 'offline'): array
    {
        return $this->leaveAndMakeupService->destroyDayBu($id, $source);
    }

    /**
     * Get data for Center Permission index page.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getPhanQuyenIndexData(Request $request): array
    {
        $filters = $this->validator->validatePhanQuyenFilters($request);
        $permissions = $this->repository->getPaginatedPermissions($filters, 15);

        $pqRoles = [
            CenterUserRoleConstants::ROLE_ADMIN => 'Admin',
            CenterUserRoleConstants::ROLE_CTV => 'Manager',
            CenterUserRoleConstants::ROLE_COVAN => 'Viewer',
        ];

        $permissions->getCollection()->transform(function ($p) use ($pqRoles) {
            $normalizedRole = match ($p->vai_tro) {
                'admin' => CenterUserRoleConstants::ROLE_ADMIN,
                'manager' => CenterUserRoleConstants::ROLE_CTV,
                'viewer' => CenterUserRoleConstants::ROLE_COVAN,
                default => $p->vai_tro,
            };
            $p->role_type = match ($normalizedRole) {
                CenterUserRoleConstants::ROLE_COVAN => 'warning',
                CenterUserRoleConstants::ROLE_CTV => 'info',
                default => 'primary',
            };
            $p->role_label = $pqRoles[$normalizedRole] ?? 'Admin';
            $p->created_at_formatted = $p->created_at ? Carbon::parse($p->created_at)->format('d/m/Y') : '—';

            return $p;
        });

        $roleFilterOptions = collect($pqRoles)
            ->map(fn ($label, $value) => ['value' => (string)$value, 'label' => $label, 'title' => $label, 'attributes' => []])
            ->values()->all();

        $statusFilterOptions = [
            ['value' => '1', 'label' => 'Hoạt động', 'title' => 'Hoạt động', 'attributes' => []],
            ['value' => '0', 'label' => 'Đã khóa', 'title' => 'Đã khóa', 'attributes' => []],
        ];

        return [
            'permissions' => $permissions,
            'filters' => $filters,
            'roleFilterOptions' => $roleFilterOptions,
            'statusFilterOptions' => $statusFilterOptions,
        ];
    }

    /**
     * Store a new Center Permission.
     *
     * @param Request $request
     * @param string $adminEmail
     *
     * @throws Exception
     *
     * @return void
     */
    public function storePhanQuyen(Request $request, string $adminEmail): void
    {
        $validated = $this->validator->validatePhanQuyenStore($request);

        if ($this->repository->checkPermissionEmailExists($validated['email'])) {
            throw new Exception('Email này đã được phân quyền trước đó.');
        }

        $validated['trang_thai'] = 1;
        $validated['created_by'] = $adminEmail;
        $validated['created_at'] = now();
        $validated['updated_at'] = now();

        $this->repository->storePermission($validated);
    }

    /**
     * Toggle the status of a Center Permission.
     *
     * @param int $id
     * @param string $adminEmail
     *
     * @throws Exception
     *
     * @return void
     */
    public function togglePhanQuyen(int $id, string $adminEmail): void
    {
        $permission = $this->repository->findPermissionById($id);

        if (!$permission) {
            throw new Exception('Không tìm thấy tài khoản phân quyền.');
        }

        if ('admin@vku.udn.vn' === $permission->email) {
            throw new Exception('Không thể thay đổi trạng thái của tài khoản Super Admin.');
        }

        $newStatus = $permission->trang_thai ? 0 : 1;
        $this->repository->updatePermission($id, ['trang_thai' => $newStatus, 'updated_at' => now()]);
    }

    /**
     * Delete a Center Permission.
     *
     * @param int $id
     * @param string $adminEmail
     *
     * @throws Exception
     *
     * @return void
     */
    public function deletePhanQuyen(int $id, string $adminEmail): void
    {
        $permission = $this->repository->findPermissionById($id);

        if (!$permission) {
            throw new Exception('Không tìm thấy tài khoản phân quyền.');
        }

        if ('admin@vku.udn.vn' === $permission->email) {
            throw new Exception('Không thể xóa tài khoản Super Admin.');
        }

        if ($permission->email === $adminEmail) {
            throw new Exception('Không thể tự xóa chính mình.');
        }

        $this->repository->deletePermission($id);
    }
}
