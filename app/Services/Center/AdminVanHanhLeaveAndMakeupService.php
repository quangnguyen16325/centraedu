<?php

namespace App\Services\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassScheduleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationSettingConstants;
use App\Constants\CenterTeacherLeaveConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\AdminVanHanhRepository;
use App\Repository\Center\TeacherLeaveRepository;
use App\Validators\Request\AdminVanHanhValidator;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;
use stdClass;

class AdminVanHanhLeaveAndMakeupService
{
    public function __construct(
        private readonly CenterAutoNotificationService $autoNotificationService,
        private readonly CenterLeaveEvidenceService $leaveEvidence,
        private readonly CenterStudentLeaveRequestEmailService $leaveRequestEmailService,
        private readonly AdminVanHanhRepository $repository,
        private readonly CenterStudentLeaveSessionCancellationService $sessionCancellationService,
        private readonly CenterTeacherLeaveApprovedEmailService $teacherLeaveEmailService,
        private readonly TeacherLeaveRepository $teacherLeaveRepository,
        private readonly AdminVanHanhValidator $validator
    ) {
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
        $filters = $this->resolveDonNghiFilters($request);
        $classes = $this->getDonNghiClasses();

        $classSelectOptions = $classes->map(function (object $c) {
            $label = (!empty($c->ma_lop) ? '[' . $c->ma_lop . '] ' : '') . $c->ten_lop;

            return [
                'value' => (string)$c->id,
                'label' => $label,
                'title' => $label,
                'attributes' => [],
            ];
        })->values()->toArray();

        $statusSelectOptions = [];

        foreach (CenterDonNghiConstants::STATUS_FILTER_OPTIONS as $val => $lbl) {
            $statusSelectOptions[] = [
                'value' => (string)$val,
                'label' => $lbl,
                'title' => $lbl,
                'attributes' => [],
            ];
        }

        $allStudents = $this->repository->getDonNghiStudents();
        $allTeachers = $this->repository->getDonNghiTeachers();

        $studentSelectOptions = $allStudents->map(function (object $st) {
            $code = $st->masv ?? 'SV';
            $name = $st->ho_ten ?? $code;
            $email = $st->email ?? '';
            $label = $code . ' — ' . $name;
            $keywords = mb_strtolower($code . ' ' . $name . ' ' . $email);

            return [
                'value' => (string)$st->masv,
                'label' => $label,
                'title' => $label . ($email ? " ({$email})" : ''),
                'keywords' => $keywords,
                'attributes' => [],
            ];
        })->values()->toArray();

        $teacherSelectOptions = $allTeachers->map(function (object $t) {
            $code = !empty($t->ma_gv) ? $t->ma_gv : ('GV' . $t->id);
            $name = $t->ho_ten ?? $code;
            $email = $t->email ?? '';
            $label = $code . ' — ' . $name;
            $keywords = mb_strtolower($code . ' ' . $name . ' ' . $email);

            return [
                'value' => (string)$t->id,
                'label' => $label,
                'title' => $label . ($email ? " ({$email})" : ''),
                'keywords' => $keywords,
                'attributes' => [],
            ];
        })->values()->toArray();

        return [
            'requests' => $this->getDonNghiRequests($request),
            'stats' => $this->getDonNghiStats(null),
            'classes' => $classes,
            'allStudents' => $allStudents,
            'allTeachers' => $allTeachers,
            'studentSelectOptions' => $studentSelectOptions,
            'teacherSelectOptions' => $teacherSelectOptions,
            'classSelectOptions' => $classSelectOptions,
            'statusSelectOptions' => $statusSelectOptions,
            'filters' => $filters,
            'status_labels' => CenterDonNghiConstants::STATUS_LABELS,
            'status_filter_options' => CenterDonNghiConstants::STATUS_FILTER_OPTIONS,
            'status_pending' => CenterDonNghiConstants::STATUS_PENDING,
            'status_approved' => CenterDonNghiConstants::STATUS_APPROVED,
            'status_rejected' => CenterDonNghiConstants::STATUS_REJECTED,
            'action_approve' => CenterDonNghiConstants::ACTION_APPROVE,
            'action_reject' => CenterDonNghiConstants::ACTION_REJECT,
            'reject_note_label' => CenterDonNghiConstants::REJECT_NOTE_LABEL,
            'reject_note_placeholder' => CenterDonNghiConstants::REJECT_NOTE_PLACEHOLDER,
            'confirm_approve_title' => CenterDonNghiConstants::CONFIRM_APPROVE_TITLE,
            'confirm_approve_message' => CenterDonNghiConstants::CONFIRM_APPROVE_MESSAGE,
            'confirm_reject_title' => CenterDonNghiConstants::CONFIRM_REJECT_TITLE,
            'confirm_reject_message' => CenterDonNghiConstants::CONFIRM_REJECT_MESSAGE,
            'confirm_cancel_label' => CenterDonNghiConstants::CONFIRM_CANCEL_LABEL,
            'detail_title' => CenterDonNghiConstants::DETAIL_TITLE,
            'detail_view_label' => CenterDonNghiConstants::DETAIL_VIEW_LABEL,
            'detail_close_label' => CenterDonNghiConstants::DETAIL_CLOSE_LABEL,
        ];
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
        $role = (string)$request->query('role', 'student');
        $id = trim((string)$request->query('id', ''));
        $date = trim((string)$request->query('date', ''));

        if (empty($id)) {
            return ['success' => true, 'classes' => []];
        }

        if (!empty($date) && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $date)) {
            $parts = explode('/', $date);
            $date = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
        }

        if ('teacher' === $role) {
            $classes = $this->repository->getDonNghiTeacherClasses((int)$id, $date ?: null);
        } else {
            $classes = $this->repository->getDonNghiStudentClasses($id, $date ?: null);
        }

        $formatted = $classes->map(function (object $c) {
            $label = (!empty($c->ma_lop) ? '[' . $c->ma_lop . '] ' : '') . $c->ten_lop;

            return [
                'id' => $c->id,
                'text' => $label,
            ];
        })->values()->all();

        return [
            'success' => true,
            'classes' => $formatted,
            'date' => $date,
        ];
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
        $role = (string)$request->input('role', 'student');
        $reviewer = session('emailtrungtam') ?? session('user') ?? 'Chuyên viên đào tạo';

        if ('teacher' === $role) {
            $gvId = (int)$request->input('create_gv_id');
            $lhpId = (int)$request->input('create_gv_lhp_id');
            $date = trim((string)$request->input('create_gv_date'));
            $periods = (int)$request->input('create_gv_periods', 2);
            $reason = trim((string)$request->input('create_gv_reason'));

            if (!$gvId || !$lhpId || !$date || !$reason) {
                return ['success' => false, 'message' => 'Vui lòng điền đầy đủ các thông tin bắt buộc.'];
            }

            $data = [
                'gv_id' => $gvId,
                'center_lhp_id' => $lhpId,
                'ngay_nghi' => $date,
                'so_tiet_nghi' => $periods > 0 ? $periods : 2,
                'ly_do' => $reason,
                'trang_thai' => CenterTeacherLeaveConstants::STATUS_APPROVED,
                'duyet_boi' => $reviewer,
                'duyet_luc' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $this->repository->createTeacherLeave($data);

            try {
                $class = DB::table('table_center_lophocphan')->where('id', $lhpId)->first();
                $tenLop = $class ? $class->ten_lop : 'lớp';
                $ngayNghiFormat = Carbon::parse($date)->format('d/m/Y');
                $gv = DB::table('table_giangvien')->where('id', $gvId)->first();
                $tenGv = $gv ? trim(($gv->hodem ?? '') . ' ' . ($gv->ten ?? '')) : 'Giảng viên';

                $this->autoNotificationService->notifyTeacher(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, (int)$gvId, [
                    'title' => 'Duyệt đơn báo nghỉ',
                    'content' => 'Chuyên viên đào tạo đã tạo và phê duyệt đơn báo nghỉ dạy ngày ' . $ngayNghiFormat . ' cho các lớp (' . $tenLop . ').',
                    'loai' => CenterNotificationConstants::TYPE_SUCCESS,
                    'sent_by' => (string)session('emailtrungtam'),
                ], ['ten_lop' => $tenLop]);

                $this->autoNotificationService->notifyClassStudents(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, (int)$lhpId, [
                    'title' => 'Thông báo hoãn học lớp ' . $tenLop,
                    'content' => '📢 Thông báo hoãn học: Buổi học ngày ' . $ngayNghiFormat . ' của lớp ' . $tenLop . ' tạm nghỉ theo đơn báo nghỉ đã duyệt của Giảng viên ' . $tenGv . '. Lịch học bù sẽ được Trung tâm thông báo sau.',
                    'loai' => CenterNotificationConstants::TYPE_WARNING,
                    'sent_by' => (string)session('emailtrungtam'),
                ], ['ten_lop' => $tenLop]);
            } catch (Throwable $e) {
                logger()->error('storeDonNghi teacher notification error: ' . $e->getMessage());
            }

            return ['success' => true, 'message' => 'Tạo đơn báo nghỉ cho Giảng viên thành công!'];
        } else {
            $masv = trim((string)$request->input('create_hv_id'));
            $lhpId = (int)$request->input('create_hv_lhp_id');
            $date = trim((string)$request->input('create_hv_date'));
            $reason = trim((string)$request->input('create_hv_reason'));

            if (!$masv || !$lhpId || !$date || !$reason) {
                return ['success' => false, 'message' => 'Vui lòng điền đầy đủ các thông tin bắt buộc.'];
            }

            $fileValidator = Validator::make($request->all(), [
                'create_hv_file' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:5120',
            ], [
                'create_hv_file.mimes' => 'Tệp minh chứng phải là ảnh JPG, PNG, GIF hoặc PDF.',
                'create_hv_file.max' => 'Dung lượng tệp minh chứng không được vượt quá 5MB.',
            ]);

            if ($fileValidator->fails()) {
                return ['success' => false, 'message' => $fileValidator->errors()->first()];
            }

            try {
                $filePath = $this->leaveEvidence->store($request->file('create_hv_file'));
            } catch (Throwable $exception) {
                report($exception);

                return ['success' => false, 'message' => 'Không thể lưu tệp minh chứng. Vui lòng thử lại sau.'];
            }

            $data = [
                'masv' => $masv,
                'center_lhp_id' => $lhpId,
                'ngay_nghi' => $date,
                'ly_do' => $reason,
                'file_minh_chung' => $filePath,
                'trang_thai' => CenterDonNghiConstants::STATUS_APPROVED,
                'duyet_boi' => $reviewer,
                'ngay_duyet' => now(),
                'ghi_chu_duyet' => 'Chuyên viên tạo và phê duyệt trực tiếp',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            try {
                $this->repository->createStudentLeave($data);
            } catch (Throwable $exception) {
                $this->leaveEvidence->delete($filePath);

                throw $exception;
            }

            try {
                $class = DB::table('table_center_lophocphan')->where('id', $lhpId)->first();
                $tenLop = $class ? $class->ten_lop : 'lớp';
                $ngayNghiFormat = Carbon::parse($date)->format('d/m/Y');

                $this->autoNotificationService->notifyStudent(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, (string)$masv, [
                    'title' => 'Duyệt đơn xin nghỉ học',
                    'content' => 'Chuyên viên đào tạo đã tạo và phê duyệt đơn xin nghỉ học ngày ' . $ngayNghiFormat . ' cho lớp ' . $tenLop . '.',
                    'loai' => CenterNotificationConstants::TYPE_SUCCESS,
                    'sent_by' => (string)session('emailtrungtam'),
                ], ['ten_lop' => $tenLop]);
            } catch (Throwable $e) {
                logger()->error('storeDonNghi student notification error: ' . $e->getMessage());
            }

            return ['success' => true, 'message' => 'Tạo đơn xin nghỉ cho Học viên thành công!'];
        }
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
        $filters = $this->resolveDonNghiFilters($request);
        $perPage = (int)$request->input('per_page', CenterDonNghiConstants::DEFAULT_PER_PAGE);

        if ($perPage <= 0) {
            $perPage = CenterDonNghiConstants::DEFAULT_PER_PAGE;
        }

        $paginator = $this->repository->getDonNghiRequests($filters, $perPage);
        $items = $paginator->getCollection();
        $groupedItems = collect();

        $teacherGroups = [];

        foreach ($items as $row) {
            if (($row->role ?? '') === 'teacher') {
                $createdGroupKey = Carbon::parse($row->created_at)->format('Y-m-d H:i:s');
                $groupKey = ($row->masv ?? '') . '_' . ($row->ngay_nghi ?? '') . '_' . $createdGroupKey . '_' . ($row->ly_do ?? '');

                if (!isset($teacherGroups[$groupKey])) {
                    $teacherGroups[$groupKey] = [
                        'main' => $row,
                        'class_names' => [$row->ten_lop],
                        'total_periods' => (int)($row->so_tiet_nghi ?? 2),
                    ];
                } else {
                    if (!in_array($row->ten_lop, $teacherGroups[$groupKey]['class_names'], true)) {
                        $teacherGroups[$groupKey]['class_names'][] = $row->ten_lop;
                    }

                    if ($row->session_id) {
                        $teacherGroups[$groupKey]['total_periods'] += (int)($row->so_tiet_nghi ?? 1);
                    } elseif (empty($row->so_tiet_nghi)) {
                        $teacherGroups[$groupKey]['total_periods'] += 2;
                    }
                }
            }
        }

        $processedTeacherKeys = [];

        foreach ($items as $row) {
            if (($row->role ?? '') === 'teacher') {
                $createdGroupKey = Carbon::parse($row->created_at)->format('Y-m-d H:i:s');
                $groupKey = ($row->masv ?? '') . '_' . ($row->ngay_nghi ?? '') . '_' . $createdGroupKey . '_' . ($row->ly_do ?? '');

                if (!isset($processedTeacherKeys[$groupKey])) {
                    $processedTeacherKeys[$groupKey] = true;
                    $grp = $teacherGroups[$groupKey];
                    $mainRow = $grp['main'];
                    $mainRow->ten_lop = implode("\n", array_unique($grp['class_names']));
                    $mainRow->so_tiet_nghi = $grp['total_periods'];
                    $groupedItems->push($this->enrichDonNghiRow($mainRow));
                }
            } else {
                $groupedItems->push($this->enrichDonNghiRow($row));
            }
        }

        $paginator->setCollection($groupedItems);

        return $paginator;
    }

    /**
     * Get overall leave request statistics.
     *
     * @return array
     */
    public function getDonNghiStats(string|null $role = null): array
    {
        $counts = $this->repository->getDonNghiStatusCounts($role);

        $choDuyet = (int)($counts[CenterDonNghiConstants::STATUS_PENDING] ?? 0);
        $dongY = (int)($counts[CenterDonNghiConstants::STATUS_APPROVED] ?? 0)
            + (int)($counts[CenterDonNghiConstants::STATUS_APPROVED_LEGACY] ?? 0);
        $tuChoi = (int)($counts[CenterDonNghiConstants::STATUS_REJECTED] ?? 0);

        return [
            'tong' => array_sum($counts),
            CenterDonNghiConstants::STATUS_PENDING => $choDuyet,
            CenterDonNghiConstants::STATUS_APPROVED => $dongY,
            CenterDonNghiConstants::STATUS_REJECTED => $tuChoi,
        ];
    }

    /**
     * Get active class list for leave request dropdown filter.
     *
     * @return Collection
     */
    public function getDonNghiClasses(): Collection
    {
        return $this->repository->getDonNghiClasses();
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
        $validated = $this->validator->validateDonNghiReview($request);
        $action = (string)$validated['action'];
        $isReject = CenterDonNghiConstants::ACTION_REJECT === $action;
        $trangThai = $isReject
            ? CenterDonNghiConstants::STATUS_REJECTED
            : CenterDonNghiConstants::STATUS_APPROVED;
        $note = trim((string)($validated['ghi_chu_duyet'] ?? ''));
        $role = (string)($validated['role'] ?? $request->input('role', 'student'));
        $reviewer = (string)(session('emailtrungtam') ?: (session('user') ?: 'Admin'));

        if ('teacher' === $role) {
            $teacherLeave = DB::table('table_center_gv_baonghi')->where('id', $id)->first();

            if (!$teacherLeave) {
                return [
                    'success' => false,
                    'trang_thai' => $trangThai,
                    'message' => 'Không tìm thấy đơn báo nghỉ của giảng viên.',
                ];
            }

            $teacherStatus = $isReject ? CenterTeacherLeaveConstants::STATUS_REJECTED : CenterTeacherLeaveConstants::STATUS_APPROVED;

            if (!$this->teacherLeaveRepository->updateLeaveStatus($id, $teacherStatus)) {
                return [
                    'success' => false,
                    'trang_thai' => $teacherLeave->trang_thai,
                    'message' => 'Đơn không còn ở trạng thái chờ duyệt.',
                ];
            }

            $this->createLeaveNotificationsForTeacherAndStudents($teacherLeave, $trangThai, $note);

            if (!$isReject) {
                $this->teacherLeaveEmailService->queueApprovedEmails($id);
            }
        } else {
            $donNghi = DB::table('table_center_don_nghi')->where('id', $id)->first();

            if (!$donNghi && empty($request->input('role'))) {
                $teacherLeave = DB::table('table_center_gv_baonghi')->where('id', $id)->first();

                if ($teacherLeave) {
                    $teacherStatus = $isReject ? CenterTeacherLeaveConstants::STATUS_REJECTED : CenterTeacherLeaveConstants::STATUS_APPROVED;

                    if (!$this->teacherLeaveRepository->updateLeaveStatus($id, $teacherStatus)) {
                        return [
                            'success' => false,
                            'trang_thai' => $teacherLeave->trang_thai,
                            'message' => 'Đơn không còn ở trạng thái chờ duyệt.',
                        ];
                    }

                    $this->createLeaveNotificationsForTeacherAndStudents($teacherLeave, $trangThai, $note);

                    if (!$isReject) {
                        $this->teacherLeaveEmailService->queueApprovedEmails($id);
                    }

                    return [
                        'success' => true,
                        'trang_thai' => $trangThai,
                        'message' => CenterDonNghiConstants::STATUS_APPROVED === $trangThai
                            ? CenterDonNghiConstants::FLASH_APPROVED
                            : CenterDonNghiConstants::FLASH_REJECTED,
                    ];
                }
            }

            if (!$donNghi) {
                return [
                    'success' => false,
                    'trang_thai' => $trangThai,
                    'message' => 'Không tìm thấy đơn xin nghỉ của học viên.',
                ];
            }

            if (CenterDonNghiConstants::STATUS_PENDING !== $donNghi->trang_thai) {
                return [
                    'success' => false,
                    'trang_thai' => $donNghi->trang_thai,
                    'message' => 'Đơn không còn ở trạng thái chờ duyệt.',
                ];
            }

            $updated = $this->repository->updateDonNghiStatus($id, [
                'trang_thai' => $trangThai,
                'duyet_boi' => $reviewer,
                'ngay_duyet' => now(),
                'ghi_chu_duyet' => $isReject ? $note : null,
                'updated_at' => now(),
            ]);

            if (!$updated) {
                return [
                    'success' => false,
                    'trang_thai' => (string)$donNghi->trang_thai,
                    'message' => 'Đơn không còn ở trạng thái chờ phê duyệt.',
                ];
            }

            if (!$isReject) {
                $sessionType = !empty($donNghi->online_session_id)
                    ? CenterClassSessionConstants::MODE_ONLINE
                    : CenterClassSessionConstants::MODE_OFFLINE;
                $sessionId = !empty($donNghi->online_session_id)
                    ? (int)$donNghi->online_session_id
                    : (int)($donNghi->lich_day_id ?? 0);

                if ($sessionId > 0) {
                    $this->leaveRequestEmailService->queueApprovedEmails(
                        (int)$donNghi->center_lhp_id,
                        (string)$donNghi->masv,
                        $sessionId,
                        $sessionType,
                        (string)$donNghi->ngay_nghi,
                        (string)$donNghi->ly_do,
                        false
                    );
                }

                $this->sessionCancellationService->cancelOneOnOneOnlineSession($id, $reviewer);
            }

            try {
                $class = DB::table('table_center_lophocphan')->where('id', $donNghi->center_lhp_id)->first();
                $tenLop = $class ? $class->ten_lop : 'lớp';
                $ngayNghiFormat = Carbon::parse($donNghi->ngay_nghi)->format('d/m/Y');

                if ($isReject) {
                    $title = 'Đơn xin nghỉ học bị từ chối';
                    $content = 'Đơn xin nghỉ học ngày ' . $ngayNghiFormat . ' lớp ' . $tenLop . ' của bạn đã bị từ chối.'
                        . ($note ? ' Lý do: ' . $note : '');
                    $loai = CenterNotificationConstants::TYPE_WARNING;
                } else {
                    $title = 'Đơn xin nghỉ học đã được duyệt';
                    $content = 'Đơn xin nghỉ học ngày ' . $ngayNghiFormat . ' lớp ' . $tenLop . ' của bạn đã được phê duyệt.';
                    $loai = CenterNotificationConstants::TYPE_SUCCESS;
                }

                $this->autoNotificationService->notifyStudent(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, (string)$donNghi->masv, [
                    'title' => $title,
                    'content' => $content,
                    'loai' => $loai,
                    'sent_by' => $reviewer,
                ], ['ten_lop' => $tenLop]);
            } catch (Throwable $e) {
                logger()->error('reviewDonNghi student notification error: ' . $e->getMessage());
            }
        }

        return [
            'success' => true,
            'trang_thai' => $trangThai,
            'message' => CenterDonNghiConstants::STATUS_APPROVED === $trangThai
                ? CenterDonNghiConstants::FLASH_APPROVED
                : CenterDonNghiConstants::FLASH_REJECTED,
        ];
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
        return $this->reviewDonNghi($id, new Request([
            'action' => CenterDonNghiConstants::ACTION_REJECT,
            'role' => $role,
        ]));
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
        $filters = [
            'center_lhp_id' => $request->input('center_lhp_id'),
            'gv_id' => $request->input('gv_id'),
            'tu_ngay' => $request->input('tu_ngay'),
            'den_ngay' => $request->input('den_ngay'),
            'search' => $request->input('search'),
            'focus' => $request->query('focus'),
        ];

        $sessions = $this->repository->getDayBuList($filters);
        $stats = $this->repository->getDayBuStats();
        $classes = $this->repository->getActiveClassesList();
        $modalClasses = $this->repository->getDayBuCreatableClasses();
        $teachers = $this->repository->getActiveTeachersList();

        return [
            'sessions' => $sessions,
            'stats' => $stats,
            'classes' => $classes,
            'modalClasses' => $modalClasses,
            'teachers' => $teachers,
            'filters' => $filters,
        ];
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
        $classId = (int)$request->input('center_lhp_id');

        if ($classId <= 0) {
            return ['success' => false, 'message' => 'Invalid class ID'];
        }

        $leaves = $this->repository->getApprovedLeavesForClass($classId);
        $teachers = $this->repository->getClassTeachers($classId)
            ->map(fn ($teacher) => [
                'id' => (int)$teacher->id,
                'label' => trim((string)$teacher->ho_ten) . ($teacher->email ? ' (' . $teacher->email . ')' : ''),
            ])
            ->values();

        return [
            'success' => true,
            'leaves' => $leaves,
            'teachers' => $teachers,
        ];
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
        $validator = Validator::make($request->all(), [
            'center_lhp_id' => 'required|integer',
            'gv_id' => 'required|integer',
            'ngay_bu' => 'required|date',
            'gio_bat_dau' => 'required|string',
            'gio_ket_thuc' => 'required|string',
            'hinh_thuc' => 'required|string|in:offline,zoom,bbb',
        ], [
            'center_lhp_id.required' => 'Vui lòng chọn lớp học phần.',
            'gv_id.required' => 'Vui lòng chọn giảng viên dạy bù.',
            'ngay_bu.required' => 'Vui lòng chọn ngày học bù.',
            'gio_bat_dau.required' => 'Vui lòng chọn giờ bắt đầu.',
            'gio_ket_thuc.required' => 'Vui lòng chọn giờ kết thúc.',
            'hinh_thuc.in' => 'Hình thức học không hợp lệ.',
        ]);

        if ($validator->fails()) {
            return [
                'success' => false,
                'message' => $validator->errors()->first(),
            ];
        }

        $classId = (int)$request->input('center_lhp_id');
        $gvId = (int)$request->input('gv_id');
        $date = (string)$request->input('ngay_bu');
        $startTime = (string)$request->input('gio_bat_dau');
        $endTime = (string)$request->input('gio_ket_thuc');
        $ignoreConflict = (bool)$request->input('ignore_conflict', false);

        $teacher = DB::table('table_giangvien')->where('id', $gvId)->first();

        if (!$teacher) {
            return ['success' => false, 'message' => 'Giảng viên không tồn tại.'];
        }
        $teacherName = trim(($teacher->hodem ?? '') . ' ' . ($teacher->ten ?? ''));

        $class = DB::table('table_center_lophocphan')->where('id', $classId)->first();

        if (!$class) {
            return ['success' => false, 'message' => 'Lớp học phần không tồn tại.'];
        }

        if (in_array((string)$class->trang_thai, CenterClassLifecycleConstants::CLOSED_STATUSES, true)) {
            $statusLabel = CenterClassLifecycleConstants::STATUS_LABELS[$class->trang_thai] ?? 'đã kết thúc';

            return [
                'success' => false,
                'message' => "Lớp {$class->ten_lop} đang ở trạng thái \"{$statusLabel}\" nên không thể tạo lịch dạy bù. Vui lòng chọn lớp đang diễn ra hoặc chưa diễn ra.",
            ];
        }

        $classTeacherIds = $this->repository->getClassTeachers($classId)->pluck('id')->map(fn ($id) => (int)$id)->all();

        if (empty($classTeacherIds)) {
            return [
                'success' => false,
                'message' => "Lớp {$class->ten_lop} chưa có giảng viên phụ trách nên chưa thể tạo lịch dạy bù.",
            ];
        }

        if (!in_array($gvId, $classTeacherIds, true)) {
            return [
                'success' => false,
                'message' => "Giảng viên {$teacherName} không thuộc lớp {$class->ten_lop}. Chỉ giảng viên được phân công dạy lớp này mới được dạy bù.",
            ];
        }

        if (!$ignoreConflict) {
            $teacherConflict = $this->repository->checkTeacherConflict($teacher->email, $date, $startTime, $endTime);

            if ($teacherConflict) {
                return [
                    'success' => false,
                    'conflict' => true,
                    'message' => "Giảng viên {$teacherName} bị trùng lịch dạy lớp {$teacherConflict->ten_lop} ({$teacherConflict->gio_bat_dau} - {$teacherConflict->gio_ket_thuc}) vào ngày " . Carbon::parse($date)->format('d/m/Y') . '.',
                ];
            }

            $classConflict = $this->repository->checkClassConflict($classId, $date, $startTime, $endTime);

            if ($classConflict) {
                return [
                    'success' => false,
                    'conflict' => true,
                    'message' => "Lớp {$class->ten_lop} bị trùng lịch học ({$classConflict->gio_bat_dau} - {$classConflict->gio_ket_thuc}) vào ngày " . Carbon::parse($date)->format('d/m/Y') . '.',
                ];
            }
        }

        $gvBaoNghiId = $request->filled('gv_baonghi_id') ? (int)$request->input('gv_baonghi_id') : null;
        $hinhThuc = (string)$request->input('hinh_thuc');

        $phongHoc = null;
        $linkMeeting = null;
        $locationStr = 'Tại lớp';

        if ('offline' === $hinhThuc) {
            $phongHoc = $request->input('phong_hoc');
            $locationStr = $phongHoc ? 'Phòng ' . $phongHoc : 'Tại lớp';
        } elseif ('zoom' === $hinhThuc) {
            $phongHoc = 'Zoom';
            $linkMeeting = $request->input('link_meeting') ?: null;
            $locationStr = 'Trực tuyến (Zoom)';
        } elseif ('bbb' === $hinhThuc) {
            $phongHoc = 'BigBlueButton';
            $linkMeeting = $request->input('link_meeting') ?: null;
            $locationStr = 'Trực tuyến (BigBlueButton)';
        } else {
            $phongHoc = 'Online';
            $linkMeeting = $request->input('link_meeting') ?: null;
            $locationStr = 'Trực tuyến';
        }

        $data = [
            'center_lhp_id' => $classId,
            'email_gv' => $teacher->email,
            'ngay' => $date,
            'gio_bat_dau' => 5 === strlen($startTime) ? $startTime . ':00' : $startTime,
            'gio_ket_thuc' => 5 === strlen($endTime) ? $endTime . ':00' : $endTime,
            'phong_hoc' => $phongHoc,
            'link_meeting' => $linkMeeting,
            'noi_dung' => $request->input('noi_dung'),
            'trang_thai' => 'scheduled',
            'is_bu' => true,
            'gv_baonghi_id' => $gvBaoNghiId,
            'schedule_source' => 'manual',
            'created_by' => (string)session('emailtrungtam'),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if ($this->isOnlineClassSchedule($class, $hinhThuc)) {
            $sessionId = $this->repository->insertOnlineDayBu([
                'center_lhp_id' => $classId,
                'meeting_platform' => 'bbb' === $hinhThuc ? MeetingPlatformConstants::BBB : MeetingPlatformConstants::ZOOM,
                'meeting_url' => $linkMeeting,
                'noi_dung_giang' => $request->input('noi_dung'),
                'ghi_chu' => '[is_bu][gv:' . $teacher->email . ']',
                'ngay_hoc' => $date,
                'gio_bat_dau' => $data['gio_bat_dau'],
                'gio_ket_thuc' => $data['gio_ket_thuc'],
                'trang_thai' => CenterClassSessionConstants::SESSION_STATUS_PENDING,
                'schedule_source' => CenterClassScheduleConstants::SOURCE_MANUAL,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $sessionId = $this->repository->insertDayBu($data);
        }

        $dateStr = Carbon::parse($date)->format('d/m/Y');
        $timeStr = substr($startTime, 0, 5) . ' - ' . substr($endTime, 0, 5);

        try {
            $this->autoNotificationService->notifyTeacher(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, (int)$gvId, [
                'title' => "Lịch dạy bù mới - {$class->ten_lop}",
                'content' => "📢 Bạn có 1 lịch dạy bù lớp {$class->ten_lop} ({$class->ma_lop}) vào ngày {$dateStr} từ {$timeStr} ({$locationStr}).",
                'loai' => 'info',
                'center_lhp_id' => $classId,
                'sent_by' => (string)session('emailtrungtam') ?: 'admin',
            ], ['ten_lop' => (string)$class->ten_lop]);

            $this->autoNotificationService->notifyClassStudents(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, (int)$classId, [
                'title' => "Thông báo lịch học bù - {$class->ten_lop}",
                'content' => "📢 Lớp {$class->ten_lop} ({$class->ma_lop}) có lịch học bù vào ngày {$dateStr} từ {$timeStr} ({$locationStr}). Giảng viên: {$teacherName}.",
                'loai' => 'info',
                'sent_by' => (string)session('emailtrungtam') ?: 'admin',
            ], ['ten_lop' => (string)$class->ten_lop]);
        } catch (Throwable $e) {
            logger()->error('storeDayBu notification error: ' . $e->getMessage());
        }

        return [
            'success' => true,
            'message' => 'Tạo lịch dạy bù thành công và đã gửi thông báo đến Giảng viên & Học viên!',
        ];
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
        $source = 'online' === $source ? 'online' : 'offline';
        $session = $this->repository->findDayBuForCancel($source, $id);

        if (!$session) {
            return ['success' => false, 'message' => 'Không tìm thấy buổi dạy bù hoặc đã bị hủy.'];
        }

        $deleted = $this->repository->cancelDayBu($source, $id);

        if (!$deleted) {
            return ['success' => false, 'message' => 'Không thể hủy buổi dạy bù này.'];
        }

        try {
            $dateStr = Carbon::parse($session->ngay)->format('d/m/Y');
            $timeStr = substr($session->gio_bat_dau, 0, 5) . ' - ' . substr($session->gio_ket_thuc, 0, 5);

            $teacherId = null;

            if (!empty($session->email_gv)) {
                $teacherId = DB::table('table_giangvien')->where('email', $session->email_gv)->value('id');
            }

            if (!$teacherId) {
                $teacherId = $session->id_gv ?: $session->id_gv2;
            }

            if ($teacherId) {
                $this->autoNotificationService->notifyTeacher(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, (int)$teacherId, [
                    'title' => "Lịch dạy bù đã bị hủy - {$session->ten_lop}",
                    'content' => "📢 Lịch dạy bù lớp {$session->ten_lop} ({$session->ma_lop}) vào ngày {$dateStr} từ {$timeStr} đã bị hủy.",
                    'loai' => CenterNotificationConstants::TYPE_WARNING,
                    'center_lhp_id' => $session->center_lhp_id,
                    'sent_by' => (string)session('emailtrungtam') ?: 'admin',
                ], ['ten_lop' => (string)$session->ten_lop]);
            }

            $this->autoNotificationService->notifyClassStudents(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, (int)$session->center_lhp_id, [
                'title' => "Lịch học bù đã bị hủy - {$session->ten_lop}",
                'content' => "📢 Lịch học bù lớp {$session->ten_lop} ({$session->ma_lop}) vào ngày {$dateStr} từ {$timeStr} đã bị hủy.",
                'loai' => CenterNotificationConstants::TYPE_WARNING,
                'sent_by' => (string)session('emailtrungtam') ?: 'admin',
            ], ['ten_lop' => (string)$session->ten_lop]);
        } catch (Throwable $e) {
            logger()->error('destroyDayBu notification error: ' . $e->getMessage());
        }

        return ['success' => true, 'message' => 'Hủy lịch dạy bù thành công và đã gửi thông báo đến Giảng viên & Học viên!'];
    }

    /**
     * Decide whether a make-up session belongs to the online schedule.
     *
     * @param object $class
     * @param string $hinhThuc
     *
     * @return bool
     */
    private function isOnlineClassSchedule(object $class, string $hinhThuc): bool
    {
        if ('offline' === $hinhThuc) {
            return false;
        }

        $modes = json_decode((string)($class->loai_hinh_hoc ?? '[]'), true);

        return is_array($modes) && in_array(CenterLearningModeConstants::ONLINE_MODE, $modes, true);
    }

    /**
     * Resolve leave request filters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    private function resolveDonNghiFilters(Request $request): array
    {
        $trangThai = $request->input(
            CenterDonNghiConstants::FILTER_PARAM_STATUS,
            $request->input(CenterDonNghiConstants::FILTER_PARAM_STATUS_ALIAS)
        );

        if (CenterDonNghiConstants::STATUS_APPROVED_LEGACY === $trangThai) {
            $trangThai = CenterDonNghiConstants::STATUS_APPROVED;
        }

        $allowedStatuses = array_merge(
            array_keys(CenterDonNghiConstants::STATUS_FILTER_OPTIONS),
            CenterDonNghiConstants::APPROVED_STATUSES
        );

        if ($trangThai && !in_array($trangThai, $allowedStatuses, true)) {
            $trangThai = null;
        }

        return [
            'trang_thai' => $trangThai ?: null,
            'center_lhp_id' => $request->input(
                CenterDonNghiConstants::FILTER_PARAM_CLASS,
                $request->input(CenterDonNghiConstants::FILTER_PARAM_CLASS_ALIAS)
            ),
            'tu_ngay' => $request->input('tu_ngay'),
            'den_ngay' => $request->input('den_ngay'),
            'role' => $request->input('role'),
            'just_approved' => is_string($request->query('just_approved')) ? $request->query('just_approved') : null,
            'focus' => is_string($request->query('focus')) ? $request->query('focus') : null,
        ];
    }

    private function createLeaveNotificationsForTeacherAndStudents(object $teacherLeave, string $trangThai, string $note): void
    {
        try {
            $gv = DB::table('table_giangvien')->where('id', $teacherLeave->gv_id)->first();
            $tenGv = $gv ? trim(($gv->hodem ?? '') . ' ' . ($gv->ten ?? '')) : 'Giảng viên';
            $ngayNghiFormat = Carbon::parse($teacherLeave->ngay_nghi)->format('d/m/Y');

            $allGroupedLeaves = DB::table('table_center_gv_baonghi AS bn')
                ->join('table_center_lophocphan AS l', 'bn.center_lhp_id', '=', 'l.id')
                ->where('bn.gv_id', $teacherLeave->gv_id)
                ->where('bn.ngay_nghi', $teacherLeave->ngay_nghi)
                ->where('bn.ly_do', $teacherLeave->ly_do)
                ->where('bn.created_at', $teacherLeave->created_at)
                ->select('bn.center_lhp_id', 'l.ten_lop')
                ->get();

            $tenLopArr = $allGroupedLeaves->pluck('ten_lop')->filter()->toArray();
            $tenLopStr = !empty($tenLopArr) ? implode(', ', $tenLopArr) : 'lớp';

            $isApproved = in_array($trangThai, CenterDonNghiConstants::APPROVED_STATUSES, true);

            $this->autoNotificationService->notifyTeacher(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, (int)$teacherLeave->gv_id, [
                'title' => $isApproved ? 'Duyệt đơn báo nghỉ' : 'Từ chối đơn báo nghỉ',
                'content' => $isApproved
                    ? 'Yêu cầu báo nghỉ ngày ' . $ngayNghiFormat . ' cho các lớp (' . $tenLopStr . ') đã được Admin phê duyệt.'
                    : 'Yêu cầu báo nghỉ ngày ' . $ngayNghiFormat . ' cho các lớp (' . $tenLopStr . ') đã bị từ chối.' . ($note ? ' Lý do: ' . $note : ''),
                'loai' => $isApproved ? 'success' : 'urgent',
                'sent_by' => (string)session('emailtrungtam'),
            ], ['ten_lop' => $tenLopStr]);

            if ($isApproved) {
                foreach ($allGroupedLeaves as $lItem) {
                    $this->autoNotificationService->notifyClassStudents(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, (int)$lItem->center_lhp_id, [
                        'title' => 'Thông báo hoãn học lớp ' . $lItem->ten_lop,
                        'content' => '📢 Thông báo hoãn học: Buổi học ngày ' . $ngayNghiFormat . ' của lớp ' . $lItem->ten_lop . ' tạm nghỉ theo đơn báo nghỉ đã duyệt của Giảng viên ' . $tenGv . '. Lịch học bù sẽ được Trung tâm thông báo sau.',
                        'loai' => 'warning',
                        'sent_by' => (string)session('emailtrungtam'),
                    ], ['ten_lop' => (string)$lItem->ten_lop]);
                }
            }
        } catch (Throwable $e) {
            logger()->error('createLeaveNotificationsForTeacherAndStudents error: ' . $e->getMessage());
        }
    }

    /**
     * Enrich leave request row with display fields and excused counts.
     *
     * @param stdClass $row
     *
     * @return stdClass
     */
    private function enrichDonNghiRow(stdClass $row): stdClass
    {
        $used = (int)($row->leave_used ?? 0);
        $quota = null !== $row->leave_quota ? (int)$row->leave_quota : null;
        $counts = $this->resolveExcusedUnexcusedCounts($used, $quota);
        $status = (string)($row->trang_thai ?? '');

        $row->so_buoi_co_phep = $counts['so_buoi_co_phep'] ?? 0;
        $row->so_buoi_khong_phep = $counts['so_buoi_khong_phep'] ?? 0;
        $row->dung_quy_dinh = $this->isLeaveRequestCompliant($row);

        $row->status_label = CenterDonNghiConstants::STATUS_LABELS[$status]
            ?? CenterDonNghiConstants::STATUS_LABELS[CenterDonNghiConstants::STATUS_PENDING];
        $row->is_pending = CenterDonNghiConstants::STATUS_PENDING === $status;
        $row->is_approved = in_array($status, CenterDonNghiConstants::APPROVED_STATUSES, true);
        $row->created_at_display = $this->formatDonNghiCreatedAt($row->created_at);
        $row->ho_ten_sv = trim((string)($row->ho_ten_sv ?? '')) ?: ($row->masv ?? '—');
        $row->ten_lop = $row->ten_lop ?: '—';
        $row->ly_do = $row->ly_do ?: '—';
        $row->is_rejected = CenterDonNghiConstants::STATUS_REJECTED === $status;
        $row->ghi_chu_duyet_display = $row->is_rejected
            ? trim((string)($row->ghi_chu_duyet ?? ''))
            : '';
        $row->review_note_display = trim((string)($row->ghi_chu_duyet ?? ''));

        if ('1' == $row->duyet_boi) {
            $row->reviewed_by_display = 'Admin';
        } else {
            $row->reviewed_by_display = trim((string)($row->duyet_boi ?? ''));
        }

        $row->reviewed_at_display = $row->ngay_duyet
            ? Carbon::parse($row->ngay_duyet)->format(CenterDonNghiConstants::CREATED_AT_FORMAT)
            : '';
        $row->leave_datetime_display = $this->formatDonNghiLeaveDatetime($row);
        $row->leave_session_count_display = $row->leave_datetime_display
            ? CenterDonNghiConstants::DETAIL_SESSION_COUNT_LABEL
            : '';
        $row->evidence_url = $this->resolveDonNghiEvidenceUrl($row->file_minh_chung ?? null);
        $row->evidence_label = $this->resolveDonNghiEvidenceLabel($row->file_minh_chung ?? null);

        return $row;
    }

    /**
     * Format created_at date and time.
     *
     * @param string|null $datetime
     *
     * @return string
     */
    private function formatDonNghiCreatedAt(?string $datetime): string
    {
        if (empty($datetime)) {
            return '—';
        }

        return Carbon::parse($datetime)->format('H:i d/m/Y');
    }

    /**
     * Format leave datetime from request date and optional class session time.
     *
     * @param stdClass $row
     *
     * @return string
     */
    private function formatDonNghiLeaveDatetime(stdClass $row): string
    {
        if (empty($row->ngay_nghi)) {
            return '';
        }

        $dateLabel = Carbon::parse($row->ngay_nghi)->format(CenterDonNghiConstants::LEAVE_DATE_FORMAT);
        $start = $this->formatDonNghiTime($row->lich_gio_bat_dau ?? null);
        $end = $this->formatDonNghiTime($row->lich_gio_ket_thuc ?? null);

        if ($start && $end) {
            return $start . ' – ' . $end . ' ' . $dateLabel;
        }

        if ($start) {
            return $start . ' ' . $dateLabel;
        }

        return $dateLabel;
    }

    /**
     * Format a time value for leave detail display.
     *
     * @param mixed $time
     *
     * @return string
     */
    private function formatDonNghiTime($time): string
    {
        $value = trim((string)$time);

        if ('' === $value) {
            return '';
        }

        return substr($value, 0, 5);
    }

    /**
     * Resolve evidence file URL when present.
     *
     * @param mixed $path
     *
     * @return string
     */
    private function resolveDonNghiEvidenceUrl($path): string
    {
        $value = trim((string)$path);

        if ('' === $value) {
            return '';
        }

        foreach (CenterDonNghiConstants::EVIDENCE_URL_PREFIXES as $prefix) {
            if (0 === strpos($value, $prefix)) {
                return $value;
            }
        }

        return '/' . ltrim($value, '/');
    }

    /**
     * Resolve evidence filename for display.
     *
     * @param mixed $path
     *
     * @return string
     */
    private function resolveDonNghiEvidenceLabel($path): string
    {
        $value = trim((string)$path);

        if ('' === $value) {
            return '';
        }

        return basename(parse_url($value, PHP_URL_PATH) ?: $value);
    }

    /**
     * Resolve excused and unexcused leave counts from quota and approved leaves.
     *
     * @param int $used
     * @param int|null $quota
     *
     * @return array
     */
    private function resolveExcusedUnexcusedCounts(int $used, ?int $quota): array
    {
        if (null === $quota || $quota <= 0) {
            return [
                'so_buoi_co_phep' => $used,
                'so_buoi_khong_phep' => 0,
            ];
        }

        return [
            'so_buoi_co_phep' => min($used, $quota),
            'so_buoi_khong_phep' => max(0, $used - $quota),
        ];
    }

    /**
     * Check if a student or teacher leave request complies with notice regulations.
     * Student: must be submitted at least 2 hours before the class starts.
     * Teacher: must be submitted at least 1 day before the class starts (date strictly before the session date).
     *
     * @param stdClass $row
     *
     * @return bool
     */
    private function isLeaveRequestCompliant(stdClass $row): bool
    {
        try {
            $createdAt = Carbon::parse($row->created_at);
            $ngayNghi = Carbon::parse($row->ngay_nghi);

            if (($row->role ?? 'student') === 'teacher') {
                return $createdAt->startOfDay()->isBefore($ngayNghi->startOfDay());
            }

            if (empty($row->lich_gio_bat_dau)) {
                return $createdAt->startOfDay()->isBefore($ngayNghi->startOfDay());
            }

            $sessionStart = Carbon::parse($row->ngay_nghi . ' ' . $row->lich_gio_bat_dau);
            $deadline = $sessionStart->copy()->subMinutes(CenterDonNghiConstants::STUDENT_MIN_ADVANCE_MINUTES);

            return $createdAt->lessThanOrEqualTo($deadline);
        } catch (Exception $e) {
            return false;
        }
    }
}
