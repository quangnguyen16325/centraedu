<?php

namespace App\DTO\Admin\CourseRegistration;

use App\DTO\BaseDTO;

class ScheduleQueryDTO extends BaseDTO
{
    public string $studentId;
    public ?int $academicYearId;
    public ?int $semester;
    public ?bool $fullSchedule;

    public function __construct(
        string $studentId,
        ?int $academicYearId = null,
        ?int $semester = null,
        ?bool $fullSchedule = false
    ) {
        $this->studentId = $studentId;
        $this->academicYearId = $academicYearId;
        $this->semester = $semester;
        $this->fullSchedule = $fullSchedule;
    }

    /**
     * Validate DTO data
     */
    public function validate(): array
    {
        $errors = [];

        if (empty($this->studentId)) {
            $errors['studentId'] = 'Mã sinh viên không được để trống';
        }

        if (!empty($this->studentId) && !preg_match('/^[A-Za-z0-9]{3,12}$/', $this->studentId)) {
            $errors['studentId'] = 'Mã sinh viên không hợp lệ';
        }

        if (null !== $this->academicYearId && $this->academicYearId <= 0) {
            $errors['academicYearId'] = 'Năm học không hợp lệ';
        }

        if (null !== $this->semester && ($this->semester < 1 || $this->semester > 3)) {
            $errors['semester'] = 'Học kỳ phải từ 1 đến 3';
        }

        return $errors;
    }
}
