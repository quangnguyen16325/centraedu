<?php

namespace App\Handler\Admin\Leave;

use App\DTO\Admin\Leave\CreateLeaveRequestDTO;
use App\Handler\BaseHandler;
use App\Service\Admin\LeaveRequestService;
use App\Repository\Contracts\Admin\LeaveRequestRepositoryInterface;

class LeaveRequestHandler extends BaseHandler
{
    private $leaveService;
    private $leaveRepository;

    public function __construct(
        LeaveRequestService $leaveService,
        LeaveRequestRepositoryInterface $leaveRepository
    ) {
        $this->leaveService = $leaveService;
        $this->leaveRepository = $leaveRepository;
    }

    /**
     * Process leave request creation
     */
    public function createLeaveRequest(CreateLeaveRequestDTO $dto): array
    {
        try {
            $result = $this->leaveService->createLeaveRequest($dto);

            // Send email if requested
            if ($result['send_email']) {
                $emailResult = $this->sendLeaveNotificationEmail($dto);

                if ($emailResult['success']) {
                    $result['message'] = 'Đã ghi nhận báo nghỉ của thầy cô và thông báo email cho Lớp học phần ' . $dto->courseName;
                }
            }

            return $result;
        } catch (\InvalidArgumentException $e) {
            $errors = json_decode($e->getMessage(), true);

            return [
                'success' => false,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => '<span style="color:red">' . $e->getMessage() . '</span>',
                'redirect' => '/admincp/bao-nghi?today=' . ($dto->currentDate ?: ''),
            ];
        }
    }

    /**
     * Send email notification for leave request
     */
    private function sendLeaveNotificationEmail(CreateLeaveRequestDTO $dto): array
    {
        try {
            // Get class info
            $classInfo = $this->leaveRepository->getClassInfo($dto->classId);

            // Get teacher email
            $teacherInfo = $this->leaveRepository->getTeacherEmail($dto->classId);

            if (!$teacherInfo) {
                return ['success' => false, 'error' => 'Teacher not found'];
            }

            $teacherEmail = $teacherInfo->email;
            $teacherName = $teacherInfo->chucdanh . ' ' . $teacherInfo->hodem . ' ' . $teacherInfo->ten;

            // Get student emails
            $studentEmails = $this->leaveRepository->getStudentEmails($dto->classId);

            // Format date
            $temp = explode('-', $dto->leaveDate);
            $formattedDate = $temp[2] . '/' . $temp[1] . '/' . $temp[0];

            // Email content
            $text = 'Hệ thống quản lý đào tạo thông báo:<br/><br/>' .
                    'Hệ thống ghi nhận GV <b>' . $teacherName . '</b> báo nghỉ lớp học phần <b>' . $dto->courseName . '</b>.<br/>' .
                    'Thông tin cụ thể như sau:<br/><br/>' .
                    '- Thời gian nghỉ: ' . $formattedDate . '<br/>' .
                    '- Lý do: ' . $dto->reason . '<br/><br/>' .
                    'Đây là email tự động, vui lòng không phản hồi lại email này.';

            $subject = '[Hệ thống quản lý đào tạo] Báo nghỉ học phần ' . $dto->courseName . ' ngày ' . $formattedDate;

            $to = [];

            foreach ($studentEmails as $student) {
                if (!empty($student->email)) {
                    $to[] = $student->email;
                }
            }

            // Also send to teacher, Training Dept, and Inspection Dept
            $cc = [
                $teacherEmail,
                'daotao@vku.udn.vn',
                'thanhtraphapche@vku.udn.vn',
            ];

            // Send email using Helper
            \App\Helpers\EmailHelper::send($to, $subject, $text, $cc);

            return ['success' => true];
        } catch (\Exception $e) {
            // Send error notification
            try {
                \App\Helpers\EmailHelper::sendErrorNotification($e, 'LeaveRequestHandler::sendLeaveNotificationEmail');
            } catch (\Exception $inner) {
                \Illuminate\Support\Facades\Log::error('Failed to send error notification: ' . $inner->getMessage());
            }

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
