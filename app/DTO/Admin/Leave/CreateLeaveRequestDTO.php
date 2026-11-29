<?php

namespace App\DTO\Admin\Leave;

use App\DTO\BaseDTO;

class CreateLeaveRequestDTO extends BaseDTO
{
    public $classId;
    public $leaveDate;
    public $reason;
    public $sendEmail;
    public $courseName;
    public $currentDate;

    public function __construct(
        $classId,
        $leaveDate,
        $reason,
        $sendEmail = false,
        $courseName = null,
        $currentDate = null
    ) {
        $this->classId = $classId;
        $this->leaveDate = $leaveDate;
        $this->reason = $reason;
        $this->sendEmail = $sendEmail;
        $this->courseName = $courseName;
        $this->currentDate = $currentDate;
    }

    public function toArray(): array
    {
        return [
            'class_id' => $this->classId,
            'leave_date' => $this->leaveDate,
            'reason' => $this->reason,
            'send_email' => $this->sendEmail,
            'course_name' => $this->courseName,
            'current_date' => $this->currentDate,
        ];
    }

    public function validate()
    {
        $errors = [];

        if (empty($this->classId)) {
            $errors[] = 'Class ID is required';
        }

        if (empty($this->leaveDate)) {
            $errors[] = 'Leave date is required';
        }

        if (empty($this->reason)) {
            $errors[] = 'Reason is required';
        }

        return $errors;
    }
}
