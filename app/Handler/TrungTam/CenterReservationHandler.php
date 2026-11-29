<?php

namespace App\Handler\TrungTam;

use App\Repository\Center\CenterReservationRepository;
use App\Services\Center\CenterReservationEvidenceService;
use App\Validators\Request\CenterReservationValidator;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Throwable;

class CenterReservationHandler
{
    public function __construct(
        private readonly CenterReservationRepository $repository,
        private readonly CenterReservationValidator $validator,
        private readonly CenterReservationEvidenceService $evidenceService
    ) {
    }

    /**
     * Prepare the reservation management page data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getIndexData(Request $request): array
    {
        $activeTab = $request->input('tab', 'don-bao-luu');

        if (!in_array($activeTab, ['don-bao-luu', 'tiep-nhan'], true)) {
            $activeTab = 'don-bao-luu';
        }

        $timeFilter = $request->input('time_filter', 'all');

        if ('needs_test' === $timeFilter) {
            $timeFilter = 'needs_assessment';
        }
        $classId = $request->input('class_id') ? (int)$request->input('class_id') : null;
        $keyword = $request->input('keyword') ?? $request->input('search');
        $tuNgay = $request->input('tu_ngay');
        $denNgay = $request->input('den_ngay');
        $needsAssessment = $request->boolean('needs_assessment') || $request->boolean('needs_test');

        $reservations = null;
        $reAdmissions = null;

        $stats = [];
        $reAdmissionStats = [];
        $classes = $this->repository->getActiveClassesForFilter();

        $classSelectOptions = $classes->map(static fn (object $c): array => [
            'value' => (string)$c->id,
            'label' => ($c->ma_lop ? $c->ma_lop . ' — ' : '') . $c->ten_lop,
            'title' => ($c->ma_lop ? $c->ma_lop . ' — ' : '') . $c->ten_lop,
            'attributes' => [],
        ])->all();

        $selectedClassLabel = '-- Tất cả lớp học --';

        if ($classId) {
            foreach ($classes as $c) {
                if ((int)$c->id === $classId) {
                    $selectedClassLabel = ($c->ma_lop ? $c->ma_lop . ' — ' : '') . $c->ten_lop;
                    break;
                }
            }
        }

        $timeFilterOptions = [
            ['value' => 'all', 'label' => 'Tất cả học viên bảo lưu', 'title' => 'Tất cả học viên bảo lưu', 'attributes' => []],
            ['value' => 'due', 'label' => 'Đến hạn / Quá hạn cần tiếp nhận', 'title' => 'Đến hạn / Quá hạn cần tiếp nhận', 'attributes' => []],
            ['value' => 'due_soon', 'label' => 'Sắp đến hạn (< 7 ngày)', 'title' => 'Sắp đến hạn (< 7 ngày)', 'attributes' => []],
            ['value' => 'needs_assessment', 'label' => 'Cần kiểm tra trình độ', 'title' => 'Cần kiểm tra trình độ trước khi xếp lớp theo cấu hình bảo lưu', 'attributes' => []],
            ['value' => 'missing_dates', 'label' => 'Chưa có thời hạn', 'title' => 'Hồ sơ thiếu ngày bắt đầu hoặc ngày kết thúc bảo lưu', 'attributes' => []],
            ['value' => 'completed', 'label' => 'Đã hoàn tất xếp lớp', 'title' => 'Đã hoàn tất xếp lớp', 'attributes' => []],
        ];

        $selectedTimeFilterLabel = '-- Trạng thái đến hạn --';

        foreach ($timeFilterOptions as $opt) {
            if ($opt['value'] === $timeFilter) {
                $selectedTimeFilterLabel = $opt['label'];
                break;
            }
        }

        if ('tiep-nhan' === $activeTab) {
            $reAdmissionStats = $this->getReAdmissionStats();
            $reAdmissions = $this->getReAdmissionList($timeFilter, $classId, $keyword, null, $tuNgay, $denNgay);
            $reAdmissions->appends($request->query());

            $statCards = [
                [
                    'count' => $reAdmissionStats['due'] ?? 0,
                    'label' => 'Đến hạn / Quá hạn',
                    'icon' => 'fa-exclamation-triangle',
                    'type' => 'danger',
                    'url' => route('ad.center.reservation.index', array_filter([
                        'tab' => 'tiep-nhan',
                        'time_filter' => 'due',
                        'class_id' => $classId,
                        'keyword' => $keyword,
                    ])),
                ],
                [
                    'count' => $reAdmissionStats['due_soon'] ?? 0,
                    'label' => 'Sắp đến hạn (< 7 ngày)',
                    'icon' => 'fa-clock-o',
                    'type' => 'warning',
                    'url' => route('ad.center.reservation.index', array_filter([
                        'tab' => 'tiep-nhan',
                        'time_filter' => 'due_soon',
                        'class_id' => $classId,
                        'keyword' => $keyword,
                    ])),
                ],
                [
                    'count' => $reAdmissionStats['needs_assessment'] ?? 0,
                    'label' => 'Cần kiểm tra trình độ',
                    'icon' => 'fa-mortar-board',
                    'type' => 'primary',
                    'url' => route('ad.center.reservation.index', array_filter([
                        'tab' => 'tiep-nhan',
                        'time_filter' => 'needs_assessment',
                        'class_id' => $classId,
                        'keyword' => $keyword,
                    ])),
                ],
                [
                    'count' => $reAdmissionStats['completed'] ?? 0,
                    'label' => 'Đã xếp lớp',
                    'icon' => 'fa-check-circle',
                    'type' => 'success',
                    'url' => route('ad.center.reservation.index', array_filter([
                        'tab' => 'tiep-nhan',
                        'time_filter' => 'completed',
                        'class_id' => $classId,
                        'keyword' => $keyword,
                    ])),
                ],
            ];
        } else {
            $stats = $this->getStats();
            $reservations = $this->getList(null, $classId, $keyword, null, $needsAssessment, $tuNgay, $denNgay, true);
            $reservations->appends($request->query());

            $statCards = [
                [
                    'count' => $stats['total'] ?? 0,
                    'label' => 'Tổng đơn bảo lưu',
                    'icon' => 'fa-pause-circle',
                    'type' => 'primary',
                    'url' => route('ad.center.reservation.index', array_filter([
                        'tab' => 'don-bao-luu',
                        'class_id' => $classId,
                        'tu_ngay' => $tuNgay,
                        'den_ngay' => $denNgay,
                        'keyword' => $keyword,
                    ])),
                ],
                [
                    'count' => $stats['ongoing'] ?? 0,
                    'label' => 'Đang bảo lưu',
                    'icon' => 'fa-hourglass-half',
                    'type' => 'warning',
                    'url' => route('ad.center.reservation.index', array_filter([
                        'tab' => 'don-bao-luu',
                        'class_id' => $classId,
                        'tu_ngay' => $tuNgay,
                        'den_ngay' => $denNgay,
                        'keyword' => $keyword,
                    ])),
                ],
                [
                    'count' => $stats['due_soon'] ?? 0,
                    'label' => 'Sắp hết hạn (< 7 ngày)',
                    'icon' => 'fa-clock-o',
                    'type' => 'danger',
                    'url' => route('ad.center.reservation.index', array_filter([
                        'tab' => 'don-bao-luu',
                        'class_id' => $classId,
                        'tu_ngay' => $tuNgay,
                        'den_ngay' => $denNgay,
                        'keyword' => $keyword,
                    ])),
                ],
                [
                    'count' => $stats['expired'] ?? 0,
                    'label' => 'Đã hết hạn bảo lưu',
                    'icon' => 'fa-check-circle',
                    'type' => 'success',
                    'url' => route('ad.center.reservation.index', array_filter([
                        'tab' => 'don-bao-luu',
                        'class_id' => $classId,
                        'tu_ngay' => $tuNgay,
                        'den_ngay' => $denNgay,
                        'keyword' => $keyword,
                    ])),
                ],
            ];
        }

        return compact(
            'activeTab',
            'reservations',
            'reAdmissions',
            'stats',
            'reAdmissionStats',
            'statCards',
            'timeFilter',
            'classId',
            'keyword',
            'tuNgay',
            'denNgay',
            'needsAssessment',
            'classes',
            'classSelectOptions',
            'timeFilterOptions',
            'selectedClassLabel',
            'selectedTimeFilterLabel'
        );
    }

    /**
     * Get reservation list with pagination and filters.
     *
     * @param string|null $status
     * @param int|null $classId
     * @param string|null $keyword
     * @param string|null $masv
     * @param bool $needsAssessment
     * @param string|null $tuNgay
     * @param string|null $denNgay
     * @param bool $excludeCompleted
     *
     * @return LengthAwarePaginator
     */
    public function getList(
        ?string $status = null,
        ?int $classId = null,
        ?string $keyword = null,
        ?string $masv = null,
        bool $needsAssessment = false,
        ?string $tuNgay = null,
        ?string $denNgay = null,
        bool $excludeCompleted = false
    ): LengthAwarePaginator {
        return $this->repository->getList($status, $classId, $keyword, $masv, $needsAssessment, $tuNgay, $denNgay, $excludeCompleted);
    }

    /**
     * Get reservation by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getById(int $id): ?object
    {
        return $this->repository->getById($id);
    }

    /**
     * Create a single reservation.
     *
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        return $this->repository->create($data);
    }

    /**
     * Create reservation requests for multiple classes of a student by Admin (auto-approved).
     *
     * @param Request $request
     * @param string $adminEmail
     *
     * @throws ValidationException
     *
     * @return int
     */
    public function createMany(Request $request, string $adminEmail = 'Admin'): int
    {
        $validated = $this->validator->validateStore($request);

        $lhpIds = $validated['center_lhp_ids'] ?? [];

        if (empty($lhpIds)) {
            return 0;
        }

        $count = 0;
        $masv = (string)$validated['masv'];
        $lyDo = (string)$validated['ly_do'];
        $ngayBatDau = (string)$validated['ngay_bat_dau'];
        $ngayKetThuc = (string)$validated['ngay_ket_thuc'];
        $ghiChu = (string)$request->input('ghi_chu', '');

        $activeClasses = $this->repository->getStudentActiveClasses($masv)->keyBy('id');
        $durationDays = Carbon::parse($ngayBatDau)->diffInDays(Carbon::parse($ngayKetThuc)) + 1;

        foreach ($lhpIds as $lhpId) {
            $classInfo = $activeClasses->get((int)$lhpId);

            if (!$classInfo) {
                throw ValidationException::withMessages([
                    'center_lhp_ids' => 'Lớp được chọn không thuộc danh sách lớp đang học của học viên.',
                ]);
            }

            if ($classInfo->has_pending || $classInfo->so_lan_da_bao_luu >= $classInfo->so_lan_bao_luu_cho_phep) {
                throw ValidationException::withMessages([
                    'center_lhp_ids' => "Lớp {$classInfo->ten_lop} đang có đơn chờ duyệt hoặc đã đạt số lần bảo lưu cho phép.",
                ]);
            }

            if ($durationDays > $classInfo->so_ngay_bao_luu_cho_phep) {
                throw ValidationException::withMessages([
                    'ngay_ket_thuc' => "Thời gian bảo lưu vượt quá {$classInfo->so_ngay_bao_luu_cho_phep} ngày cho lớp {$classInfo->ten_lop}.",
                ]);
            }

            if ($classInfo->so_buoi_da_hoc < $classInfo->so_buoi_toi_thieu_de_bao_luu) {
                throw ValidationException::withMessages([
                    'center_lhp_ids' => "Học viên cần tham gia ít nhất {$classInfo->so_buoi_toi_thieu_de_bao_luu} buổi ở lớp {$classInfo->ten_lop} trước khi bảo lưu.",
                ]);
            }
        }

        foreach ($lhpIds as $lhpId) {
            $classId = (int)$lhpId;
            $classInfo = $activeClasses->get($classId);

            $soBuoiKeHoach = 0;

            if ($classInfo) {
                $soBuoiKeHoach = $this->repository->calculateScheduleSessionsBetween(
                    $ngayBatDau,
                    $ngayKetThuc,
                    $classInfo->lich_hoc
                );
            }

            $this->repository->create([
                'center_lhp_id' => $classId,
                'masv' => $masv,
                'ly_do' => $lyDo,
                'ghi_chu' => $ghiChu,
                'trang_thai' => 'approved',
                'xu_ly_boi' => $adminEmail,
                'ngay_xu_ly' => now(),
                'ngay_yeu_cau' => now(),
                'ngay_bat_dau' => $ngayBatDau,
                'ngay_ket_thuc' => $ngayKetThuc,
                'so_buoi_da_dien_ra' => $classInfo->so_buoi_da_dien_ra ?? 0,
                'so_buoi_da_hoc' => $classInfo->so_buoi_da_hoc ?? 0,
                'so_buoi_ke_hoach_bao_luu' => $soBuoiKeHoach,
                'so_buoi_con_lai_cua_khoa' => $classInfo->so_buoi_con_lai ?? 0,
            ]);

            $className = $classInfo ? $classInfo->ten_lop : 'lớp học';

            try {
                $nbdFmt = Carbon::parse($ngayBatDau)->format('d/m/Y');
                $nktFmt = Carbon::parse($ngayKetThuc)->format('d/m/Y');
                $noteText = $ghiChu ? " Ghi chú: {$ghiChu}" : '';

                $this->repository->createStudentNotification([
                    'title' => 'Đã xác nhận bảo lưu lớp học',
                    'content' => "Trung tâm đã tạo và duyệt yêu cầu bảo lưu lớp {$className} cho bạn (từ {$nbdFmt} đến {$nktFmt}).{$noteText}",
                    'target' => 'student',
                    'masv' => $masv,
                    'center_lhp_id' => $classId,
                    'loai' => 'success',
                    'is_read' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (Throwable $e) {
                report($e);
            }

            $count++;
        }

        return $count;
    }

    /**
     * Create reservation requests for a student.
     *
     * @param string $masv
     * @param array $lhpIds
     * @param string $lyDo
     * @param string $ngayBatDau
     * @param string $ngayKetThuc
     * @param string|null $ghiChu
     * @param string|null $fileMinhChung
     *
     * @return int
     */
    public function createStudentReservations(
        string $masv,
        array $lhpIds,
        string $lyDo,
        string $ngayBatDau,
        string $ngayKetThuc,
        ?string $ghiChu = null,
        ?string $fileMinhChung = null
    ): int {
        return $this->repository->createStudentReservations($masv, $lhpIds, $lyDo, $ngayBatDau, $ngayKetThuc, $ghiChu, $fileMinhChung);
    }

    /**
     * Submit reservation requests for a student from HTTP request.
     *
     * @param string $masv
     * @param Request $request
     *
     * @return array
     */
    public function submitStudentReservation(string $masv, Request $request): array
    {
        $rawClassIds = $request->input('center_lhp_id') ?: $request->input('center_lhp_ids');
        $lhpIds = is_array($rawClassIds) ? $rawClassIds : ($rawClassIds ? [$rawClassIds] : []);

        if (empty($lhpIds)) {
            return [
                'ok' => false,
                'message' => 'Vui lòng chọn lớp học để bảo lưu.',
            ];
        }

        try {
            $validated = $this->validator->validateStore(new Request([
                'masv' => $masv,
                'center_lhp_ids' => $lhpIds,
                'ly_do' => trim((string)$request->input('ly_do', '')),
                'ngay_bat_dau' => $request->input('ngay_bat_dau'),
                'ngay_ket_thuc' => $request->input('ngay_ket_thuc'),
            ]));
        } catch (ValidationException $exception) {
            return [
                'ok' => false,
                'message' => collect($exception->errors())->flatten()->first(),
            ];
        }

        $lhpIds = $validated['center_lhp_ids'];
        $lyDo = $validated['ly_do'];
        $ngayBatDau = Carbon::parse($validated['ngay_bat_dau'])->toDateString();
        $ngayKetThuc = Carbon::parse($validated['ngay_ket_thuc'])->toDateString();
        $ghiChu = trim((string)$request->input('ghi_chu', ''));

        $diffDays = Carbon::parse($ngayBatDau)->diffInDays(Carbon::parse($ngayKetThuc)) + 1;

        $activeClasses = $this->repository->getStudentActiveClasses($masv)->keyBy('id');

        foreach ($lhpIds as $idVal) {
            $classId = (int)$idVal;
            $classInfo = $activeClasses->get($classId);

            if (!$classInfo) {
                return [
                    'ok' => false,
                    'message' => 'Lớp học được chọn không hợp lệ hoặc đã kết thúc.',
                ];
            }

            if ($classInfo->has_pending) {
                return [
                    'ok' => false,
                    'message' => "Lớp '{$classInfo->ten_lop}' đang có một yêu cầu bảo lưu đang chờ duyệt.",
                ];
            }

            if ($classInfo->so_lan_da_bao_luu >= $classInfo->so_lan_bao_luu_cho_phep) {
                return [
                    'ok' => false,
                    'message' => "Lớp '{$classInfo->ten_lop}' đã đạt giới hạn bảo lưu tối đa ({$classInfo->so_lan_da_bao_luu}/{$classInfo->so_lan_bao_luu_cho_phep} lần).",
                ];
            }

            if ($diffDays > $classInfo->so_ngay_bao_luu_cho_phep) {
                return [
                    'ok' => false,
                    'message' => "Thời gian bảo lưu ({$diffDays} ngày) vượt quá số ngày tối đa cho phép ({$classInfo->so_ngay_bao_luu_cho_phep} ngày) của lớp '{$classInfo->ten_lop}'.",
                ];
            }

            if ($classInfo->so_buoi_da_hoc < $classInfo->so_buoi_toi_thieu_de_bao_luu) {
                return [
                    'ok' => false,
                    'message' => "Học viên cần tham gia ít nhất {$classInfo->so_buoi_toi_thieu_de_bao_luu} buổi ở lớp '{$classInfo->ten_lop}' trước khi bảo lưu.",
                ];
            }
        }

        try {
            $fileMinhChung = $this->handleFileUpload($request);
        } catch (Throwable $exception) {
            report($exception);

            return [
                'ok' => false,
                'message' => 'Không thể tải file minh chứng lên R2. Vui lòng kiểm tra file và thử lại.',
            ];
        }

        $count = $this->createStudentReservations($masv, $lhpIds, $lyDo, $ngayBatDau, $ngayKetThuc, $ghiChu, $fileMinhChung);

        if (0 === $count) {
            return [
                'ok' => false,
                'message' => 'Không thể gửi yêu cầu bảo lưu (lớp học không hợp lệ hoặc đã có yêu cầu bảo lưu trước đó).',
            ];
        }

        foreach ($lhpIds as $idVal) {
            $classId = (int)$idVal;
            $classInfo = $activeClasses->get($classId);
            $className = $classInfo ? $classInfo->ten_lop : 'lớp học';

            try {
                $nbdFmt = Carbon::parse($ngayBatDau)->format('d/m/Y');
                $nktFmt = Carbon::parse($ngayKetThuc)->format('d/m/Y');
                $this->repository->createStudentNotification([
                    'title' => 'Đã gửi yêu cầu bảo lưu lớp học',
                    'content' => "Yêu cầu bảo lưu lớp {$className} (từ {$nbdFmt} đến {$nktFmt}) của bạn đã được gửi thành công và đang chờ trung tâm phê duyệt.",
                    'target' => 'student',
                    'masv' => $masv,
                    'center_lhp_id' => $classId,
                    'loai' => 'info',
                    'is_read' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (Throwable $e) {
                report($e);
            }
        }

        return [
            'ok' => true,
            'message' => 1 === $count
                ? 'Đã gửi yêu cầu bảo lưu thành công, vui lòng chờ trung tâm phê duyệt.'
                : "Đã gửi yêu cầu bảo lưu thành công cho {$count} lớp học.",
        ];
    }

    /**
     * Get stats for dashboard.
     *
     * @return array
     */
    public function getStats(): array
    {
        return $this->repository->getStats();
    }

    /**
     * Search center students for autocomplete.
     *
     * @param string $keyword
     *
     * @return Collection
     */
    public function searchStudents(string $keyword): Collection
    {
        $keyword = trim($keyword);

        if ('' === $keyword) {
            return collect();
        }

        return $this->repository->searchStudents($keyword);
    }

    /**
     * Get active classes for a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getStudentClasses(string $masv): Collection
    {
        return $this->repository->getStudentActiveClasses(trim($masv));
    }

    /**
     * Get re-admission list with pagination and filters.
     *
     * @param string|null $timeFilter
     * @param int|null $classId
     * @param string|null $keyword
     * @param string|null $masv
     * @param string|null $tuNgay
     * @param string|null $denNgay
     *
     * @return LengthAwarePaginator
     */
    public function getReAdmissionList(
        ?string $timeFilter = null,
        ?int $classId = null,
        ?string $keyword = null,
        ?string $masv = null,
        ?string $tuNgay = null,
        ?string $denNgay = null
    ): LengthAwarePaginator {
        return $this->repository->getReAdmissionList($timeFilter, $classId, $keyword, $masv, $tuNgay, $denNgay);
    }

    /**
     * Get statistics for re-admission tab.
     *
     * @return array
     */
    public function getReAdmissionStats(): array
    {
        return $this->repository->getReAdmissionStats();
    }

    /**
     * Get available classes for re-admitting a reservation.
     *
     * @param int $reservationId
     *
     * @return array
     */
    public function getTargetClasses(int $reservationId): array
    {
        return $this->repository->getAvailableClassesForReAdmission($reservationId);
    }

    /**
     * Get the class assigned after a completed reservation.
     *
     * @param int $reservationId
     *
     * @return array|null
     */
    public function getAssignedClass(int $reservationId): ?array
    {
        return $this->repository->getAssignedClass($reservationId);
    }

    /**
     * Process re-admission and class enrollment.
     *
     * @param int $reservationId
     * @param Request $request
     * @param string $adminEmail
     *
     * @throws ValidationException
     *
     * @return bool
     */
    public function processReAdmission(int $reservationId, Request $request, string $adminEmail = 'Admin'): bool
    {
        $validated = $this->validator->validateReAdmit($request);
        $newClassId = (int)$validated['new_center_lhp_id'];
        $assessmentResultNote = $validated['assessment_result_note'] ?? null;
        $ghiChu = $validated['ghi_chu'] ?? null;

        $reservation = $this->repository->getById($reservationId);

        if (!$reservation) {
            throw new Exception("Không tìm thấy hồ sơ bảo lưu #{$reservationId}.");
        }

        if ((int)$reservation->hv_baoluu_nguong_ngay_kiem_tra_trinh_do > 0
            && (int)$reservation->so_ngay_bao_luu > (int)$reservation->hv_baoluu_nguong_ngay_kiem_tra_trinh_do
            && !$assessmentResultNote) {
            throw ValidationException::withMessages([
                'assessment_result_note' => 'Vui lòng ghi nhận kết quả kiểm tra trình độ trước khi xếp lớp.',
            ]);
        }

        $success = $this->repository->completeReAdmission(
            $reservationId,
            $newClassId,
            $adminEmail,
            $assessmentResultNote,
            $ghiChu,
            $request->boolean('allow_conflict')
        );

        if (!$success) {
            return false;
        }

        try {
            $targetClass = $this->repository->getClassById($newClassId);
            $className = $targetClass ? ($targetClass->ma_lop ? "[{$targetClass->ma_lop}] " : '') . $targetClass->ten_lop : 'lớp học phần mới';

            $this->repository->createStudentNotification([
                'title' => 'Tiếp nhận học lại & xếp lớp thành công',
                'content' => "Bạn đã hoàn tất thời gian bảo lưu và được xếp học lại tại {$className}. Vui lòng kiểm tra lịch học!",
                'target' => 'student',
                'masv' => $reservation->masv,
                'center_lhp_id' => $newClassId,
                'loai' => 'success',
                'is_read' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }

        return true;
    }

    /**
     * Handle file upload for proof document.
     *
     * @param Request $request
     *
     * @return string|null
     */
    private function handleFileUpload(Request $request): ?string
    {
        if ($request->hasFile('file_minh_chung')) {
            $file = $request->file('file_minh_chung');

            if ($file->isValid()) {
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
                $ext = strtolower($file->getClientOriginalExtension());

                if (!in_array($ext, $allowedExtensions, true)) {
                    throw new Exception('Định dạng file minh chứng không được hỗ trợ.');
                }

                if ($file->getSize() > 10 * 1024 * 1024) {
                    throw new Exception('File minh chứng vượt quá 10MB.');
                }

                return $this->evidenceService->store($file);
            }
        }

        return null;
    }
}
