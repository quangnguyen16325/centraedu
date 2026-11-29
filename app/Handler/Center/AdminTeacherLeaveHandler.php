<?php

namespace App\Handler\Center;

use App\Constants\CenterNotificationSettingConstants;
use App\Constants\CenterTeacherLeaveConstants;
use App\Constants\CommonConstants;
use App\Repository\Center\AdminTeacherLeaveRepository;
use App\Repository\Center\TeacherLeaveRepository;
use App\Services\Center\CenterAutoNotificationService;
use App\Services\Center\CenterTeacherLeaveApprovedEmailService;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use stdClass;
use Throwable;

class AdminTeacherLeaveHandler
{
    public function __construct(
        private readonly AdminTeacherLeaveRepository $repository,
        private readonly TeacherLeaveRepository $teacherLeaveRepository,
        private readonly CenterTeacherLeaveApprovedEmailService $leaveEmailService,
        private readonly CenterAutoNotificationService $autoNotificationService
    ) {
    }

    /**
     * Get paginated active leave requests.
     *
     * @return LengthAwarePaginator
     */
    public function getActiveLeavesPaginated(): LengthAwarePaginator
    {
        $paginator = $this->repository->getActiveLeavesQuery()
            ->paginate(CommonConstants::DEFAULT_PAGINATION_LIMIT)
            ->withQueryString();

        $paginator->getCollection()->transform(fn (stdClass $row) => $this->enrichLeaveRow($row));

        return $paginator;
    }

    /**
     * Get leave detail.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getLeaveDetail(int $id): ?object
    {
        $leave = $this->repository->getLeaveDetail($id);

        return $leave ? $this->enrichLeaveRow($leave) : null;
    }

    /**
     * Approve leave request.
     *
     * @param int $id
     *
     * @return bool
     */
    public function approveLeave(int $id): bool
    {
        if (!$this->teacherLeaveRepository->updateLeaveStatus($id, CenterTeacherLeaveConstants::STATUS_APPROVED)) {
            return false;
        }

        $this->dispatchLeaveNotifications($id, CenterTeacherLeaveConstants::STATUS_APPROVED, '');
        $this->leaveEmailService->queueApprovedEmails($id);

        return true;
    }

    /**
     * Reject leave request.
     *
     * @param int $id
     *
     * @return bool
     */
    public function rejectLeave(int $id): bool
    {
        if (!$this->teacherLeaveRepository->updateLeaveStatus($id, CenterTeacherLeaveConstants::STATUS_REJECTED)) {
            return false;
        }

        $this->dispatchLeaveNotifications($id, CenterTeacherLeaveConstants::STATUS_REJECTED, '');

        return true;
    }

    /**
     * Format leave fields for display.
     *
     * @param stdClass $row
     *
     * @return stdClass
     */
    private function enrichLeaveRow(stdClass $row): stdClass
    {
        $row->ngay_nghi_display = $this->formatLeaveDate($row->ngay_nghi ?? null);
        $row->created_at_display = $this->formatLeaveDatetime($row->created_at ?? null);
        $row->duyet_luc_display = $this->formatLeaveDatetime($row->duyet_luc ?? null);
        $row->so_tiet_nghi = $row->so_tiet_nghi ?? CenterTeacherLeaveConstants::EMPTY_DISPLAY;
        $row->status_label = CenterTeacherLeaveConstants::STATUS_LABELS[$row->trang_thai]
            ?? CenterTeacherLeaveConstants::STATUS_LABELS[CenterTeacherLeaveConstants::STATUS_PENDING];

        return $row;
    }

    /**
     * Format a leave date, hiding invalid values such as 0000-00-00.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function formatLeaveDate($value): string
    {
        $parsed = $this->parseValidLeaveDate($value);

        return $parsed
            ? $parsed->format(CenterTeacherLeaveConstants::DATE_DISPLAY_FORMAT)
            : CenterTeacherLeaveConstants::EMPTY_DISPLAY;
    }

    /**
     * Format a leave datetime for display.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function formatLeaveDatetime($value): string
    {
        $parsed = $this->parseValidLeaveDate($value);

        return $parsed
            ? $parsed->format(CenterTeacherLeaveConstants::DATETIME_FULL_FORMAT)
            : CenterTeacherLeaveConstants::EMPTY_DISPLAY;
    }

    /**
     * Parse a leave date when year is valid.
     *
     * @param mixed $value
     *
     * @return Carbon|null
     */
    private function parseValidLeaveDate($value): ?Carbon
    {
        $raw = trim((string)$value);

        if ('' === $raw || str_starts_with($raw, '0000')) {
            return null;
        }

        try {
            $parsed = Carbon::parse($raw);
        } catch (Throwable) {
            return null;
        }

        if ($parsed->year < CenterTeacherLeaveConstants::MIN_VALID_YEAR) {
            return null;
        }

        return $parsed;
    }

    private function dispatchLeaveNotifications(int $id, string $status, string $note): void
    {
        try {
            $leave = \Illuminate\Support\Facades\DB::table('table_center_gv_baonghi')->where('id', $id)->first();

            if (!$leave) {
                return;
            }

            $gv = \Illuminate\Support\Facades\DB::table('table_giangvien')->where('id', $leave->gv_id)->first();
            $tenGv = $gv ? trim(($gv->hodem ?? '') . ' ' . ($gv->ten ?? '')) : 'Giảng viên';
            $ngayNghiFormat = Carbon::parse($leave->ngay_nghi)->format('d/m/Y');

            $allGroupedLeaves = \Illuminate\Support\Facades\DB::table('table_center_gv_baonghi AS bn')
                ->join('table_center_lophocphan AS l', 'bn.center_lhp_id', '=', 'l.id')
                ->where('bn.gv_id', $leave->gv_id)
                ->where('bn.ngay_nghi', $leave->ngay_nghi)
                ->where('bn.ly_do', $leave->ly_do)
                ->where('bn.created_at', $leave->created_at)
                ->select('bn.center_lhp_id', 'l.ten_lop')
                ->get();

            $tenLopArr = $allGroupedLeaves->pluck('ten_lop')->filter()->toArray();
            $tenLopStr = !empty($tenLopArr) ? implode(', ', $tenLopArr) : 'lớp';

            $isApproved = CenterTeacherLeaveConstants::STATUS_APPROVED === $status;

            $this->autoNotificationService->notifyTeacher(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, (int)$leave->gv_id, [
                'title' => $isApproved ? 'Duyệt đơn báo nghỉ' : 'Từ chối đơn báo nghỉ',
                'content' => $isApproved
                    ? 'Yêu cầu báo nghỉ ngày ' . $ngayNghiFormat . ' cho các lớp (' . $tenLopStr . ') đã được Admin phê duyệt.'
                    : 'Yêu cầu báo nghỉ ngày ' . $ngayNghiFormat . ' cho các lớp (' . $tenLopStr . ') đã bị từ chối.' . ($note ? ' Lý do: ' . $note : ''),
                'loai' => $isApproved ? 'success' : 'urgent',
                'sent_by' => (string)session('emailtrungtam', 'admin'),
            ], ['ten_lop' => $tenLopStr]);

            if ($isApproved) {
                foreach ($allGroupedLeaves as $lItem) {
                    $this->autoNotificationService->notifyClassStudents(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, (int)$lItem->center_lhp_id, [
                        'title' => 'Thông báo hoãn học lớp ' . $lItem->ten_lop,
                        'content' => '📢 Thông báo hoãn học: Buổi học ngày ' . $ngayNghiFormat . ' của lớp ' . $lItem->ten_lop . ' tạm nghỉ theo đơn báo nghỉ đã duyệt của Giảng viên ' . $tenGv . '. Lịch học bù sẽ được Trung tâm thông báo sau.',
                        'loai' => 'warning',
                        'sent_by' => (string)session('emailtrungtam', 'admin'),
                    ], ['ten_lop' => (string)$lItem->ten_lop]);
                }
            }
        } catch (Throwable $e) {
            logger()->error('AdminTeacherLeaveHandler::dispatchLeaveNotifications error: ' . $e->getMessage());
        }
    }
}
