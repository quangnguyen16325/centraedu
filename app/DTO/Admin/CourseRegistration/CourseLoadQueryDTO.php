<?php

namespace App\DTO\Admin\CourseRegistration;

use App\DTO\BaseDTO;

class CourseLoadQueryDTO extends BaseDTO
{
    public ?int $academicYearId;
    public ?int $semester;
    public ?bool $cache;

    public function __construct(
        ?int $academicYearId = null,
        ?int $semester = null,
        ?bool $cache = false
    ) {
        $this->academicYearId = $academicYearId;
        $this->semester = $semester;
        $this->cache = $cache;
    }

    /**
     * Validate DTO data
     */
    public function validate(): array
    {
        $errors = [];

        // Academic year and semester are optional for query
        // If provided, they should be valid
        if (null !== $this->academicYearId && $this->academicYearId <= 0) {
            $errors['academicYearId'] = 'Năm học không hợp lệ';
        }

        if (null !== $this->semester && ($this->semester < 1 || $this->semester > 3)) {
            $errors['semester'] = 'Học kỳ phải từ 1 đến 3';
        }

        return $errors;
    }
}
