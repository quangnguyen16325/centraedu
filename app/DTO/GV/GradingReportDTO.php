<?php

namespace App\DTO\GV;

use App\DTO\BaseDTO;

class GradingReportDTO extends BaseDTO
{
    public $checkLock;
    public $mergeSpecialCases;
    public $includeStatus;
    public $additionalSelects;
    public $specialCaseSelects;

    public function __construct(
        bool $checkLock = false,
        bool $mergeSpecialCases = false,
        bool $includeStatus = false,
        array $additionalSelects = [],
        array $specialCaseSelects = []
    ) {
        $this->checkLock = $checkLock;
        $this->mergeSpecialCases = $mergeSpecialCases;
        $this->includeStatus = $includeStatus;
        $this->additionalSelects = $additionalSelects;
        $this->specialCaseSelects = $specialCaseSelects;
    }

    /**
     * Convert to options array for handler.
     */
    public function toOptions(): array
    {
        return [
            'check_lock' => $this->checkLock,
            'merge_special_cases' => $this->mergeSpecialCases,
            'include_status' => $this->includeStatus,
            'additional_selects' => $this->additionalSelects,
            'special_case_selects' => $this->specialCaseSelects,
        ];
    }
}
