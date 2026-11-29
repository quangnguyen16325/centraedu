<?php

namespace App\Validators\Request;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterLearningModeConstants;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassAssignmentRequestValidator
{
    /**
     * Validate assign student to existing class request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAssignExisting(Request $request): array
    {
        return $request->validate([
            'center_lhp_id' => 'required|integer|min:1',
        ]);
    }

    /**
     * Validate create class and assign request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateCreateClass(Request $request): array
    {
        return $request->validate([
            'ten_lop' => 'required|string|max:255',
            'ma_lop' => 'nullable|string|max:50|unique:table_center_lophocphan,ma_lop,NULL,id,deleted_at,NULL',
            'so_luong_toi_da' => 'required|integer|min:1',
            'loai_hinh_hoc' => 'required|array|min:1',
            'loai_hinh_hoc.*' => Rule::in(CenterLearningModeConstants::ALLOWED_MODES),
            'ngay_bat_dau' => 'nullable|date',
            'ngay_ket_thuc' => 'nullable|date',
        ]);
    }

    /**
     * Validate and normalize filter input parameters.
     *
     * @param array $rawFilters
     *
     * @return array{search: string, status: string}
     */
    public function validateFilters(array $rawFilters): array
    {
        $status = trim((string)($rawFilters['status'] ?? CenterClassAssignmentConstants::REQUEST_STATUS_PENDING));

        if (CenterClassAssignmentConstants::REQUEST_STATUS_ALL === $status) {
            $status = '';
        }

        if (!in_array($status, CenterClassAssignmentConstants::REQUEST_STATUS_FILTERS, true)) {
            $status = CenterClassAssignmentConstants::REQUEST_STATUS_PENDING;
        }

        return [
            'search' => trim((string)($rawFilters['search'] ?? '')),
            'status' => $status,
        ];
    }
}
