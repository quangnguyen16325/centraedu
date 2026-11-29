<?php

namespace App\Service\Admin;

use App\Repository\Contracts\Admin\LeaveRequestRepositoryInterface;
use App\DTO\Admin\Leave\CreateLeaveRequestDTO;

/**
 * Leave Request Service - Reusable business logic for leave request management
 */
class LeaveRequestService
{
    private $leaveRepository;

    public function __construct(LeaveRequestRepositoryInterface $leaveRepository)
    {
        $this->leaveRepository = $leaveRepository;
    }

    /**
     * Create leave request
     */
    public function createLeaveRequest(CreateLeaveRequestDTO $dto): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Check if leave request already exists
        if ($this->leaveRepository->existsForClassAndDate($dto->classId, $dto->leaveDate)) {
            throw new \Exception(sprintf(
                'Thầy cô đã thông báo nghỉ Lớp học phần %s vào ngày %s rồi. Vui lòng chọn ngày khác',
                $dto->courseName,
                $dto->leaveDate
            ));
        }

        // Create leave request
        $leaveId = $this->leaveRepository->createLeaveRequest(
            $dto->classId,
            $dto->leaveDate,
            $dto->reason
        );

        return [
            'success' => true,
            'leave_id' => $leaveId,
            'send_email' => $dto->sendEmail,
            'message' => 'Đã ghi nhận báo nghỉ của thầy cô Lớp học phần ' . $dto->courseName,
        ];
    }

    /**
     * Get leave requests by class
     */
    public function getLeaveRequestsByClass(int $classId): array
    {
        if ($classId <= 0) {
            throw new \InvalidArgumentException(json_encode(['classId' => 'ID lớp không hợp lệ']));
        }

        $leaveRequests = $this->leaveRepository->getByClassId($classId);

        return [
            'success' => true,
            'data' => $leaveRequests,
            'count' => $leaveRequests->count(),
        ];
    }

    /**
     * Get leave requests by date range
     */
    public function getLeaveRequestsByDateRange(string $startDate, string $endDate): array
    {
        $leaveRequests = $this->leaveRepository->getByDateRange($startDate, $endDate);

        return [
            'success' => true,
            'data' => $leaveRequests,
            'count' => $leaveRequests->count(),
        ];
    }

    /**
     * Delete leave request
     */
    public function deleteLeaveRequest(int $leaveId): array
    {
        if ($leaveId <= 0) {
            throw new \InvalidArgumentException(json_encode(['leaveId' => 'ID không hợp lệ']));
        }

        $result = $this->leaveRepository->delete($leaveId);

        return [
            'success' => $result,
            'message' => $result ? 'Xóa báo nghỉ thành công' : 'Không thể xóa báo nghỉ',
        ];
    }
}
