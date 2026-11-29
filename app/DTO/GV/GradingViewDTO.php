<?php

namespace App\DTO\GV;

use App\DTO\BaseDTO;

class GradingViewDTO extends BaseDTO
{
    public $nhap;

    public function __construct(string $nhap = null)
    {
        $this->nhap = $nhap;
    }

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            $request->input('nhap')
        );
    }

    /**
     * Validate DTO data
     */
    public function validate(): array
    {
        $errors = [];

        if (empty($this->nhap)) {
            $errors['nhap'] = 'Tham số nhập điểm không được để trống';
        }

        $validValues = ['tp', 'gk', 'ck', 'true'];

        if (!empty($this->nhap) && !in_array($this->nhap, $validValues)) {
            $errors['nhap'] = 'Tham số nhập điểm không hợp lệ';
        }

        return $errors;
    }
}
