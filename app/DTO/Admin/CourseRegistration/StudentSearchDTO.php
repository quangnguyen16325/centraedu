<?php

namespace App\DTO\Admin\CourseRegistration;

use App\DTO\BaseDTO;

class StudentSearchDTO extends BaseDTO
{
    public ?string $query;
    public ?int $limit;

    public function __construct(
        ?string $query = null,
        ?int $limit = 50
    ) {
        $this->query = $query;
        $this->limit = $limit;
    }

    /**
     * Validate DTO data
     */
    public function validate(): array
    {
        $errors = [];

        if (null !== $this->query && strlen($this->query) < 2) {
            $errors['query'] = 'Từ khóa tìm kiếm phải có ít nhất 2 ký tự';
        }

        if (null !== $this->limit && ($this->limit < 1 || $this->limit > 1000)) {
            $errors['limit'] = 'Giới hạn phải từ 1 đến 1000';
        }

        return $errors;
    }
}
