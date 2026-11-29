<?php

namespace App\DTO\Admin\Cache;

use App\DTO\BaseDTO;

class CacheConfigDTO extends BaseDTO
{
    public $namhoc;
    public $hocky;
    public $cacheAll;
    public $dangkytinchi;
    public $hocphi;

    public function __construct(
        $namhoc = null,
        $hocky = null,
        bool $cacheAll = false,
        bool $dangkytinchi = false,
        bool $hocphi = false
    ) {
        $this->namhoc = $namhoc;
        $this->hocky = $hocky;
        $this->cacheAll = $cacheAll;
        $this->dangkytinchi = $dangkytinchi;
        $this->hocphi = $hocphi;
    }

    /**
     * Validate DTO data
     */
    public function validate(): array
    {
        $errors = [];

        // At least one cache option must be selected
        if (!$this->cacheAll && !$this->dangkytinchi && !$this->hocphi) {
            $errors['cache_options'] = 'Phải chọn ít nhất một tùy chọn cache';
        }

        return $errors;
    }
}
