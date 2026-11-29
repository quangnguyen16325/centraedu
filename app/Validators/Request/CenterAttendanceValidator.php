<?php

namespace App\Validators\Request;

use App\Constants\CenterAttendanceConstants;
use Illuminate\Http\Request;

class CenterAttendanceValidator
{
    /**
     * Validate the roll-call date query.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateRollCallQuery(Request $request): array
    {
        return $request->validate([
            'ngay' => ['nullable', 'date_format:Y-m-d'],
        ]);
    }

    /**
     * Validate attendance list query parameters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateListQuery(Request $request): array
    {
        return $request->validate([
            'lhp_id' => ['required', 'integer', 'min:1'],
            'ngay' => ['nullable', 'string', 'max:50'],
            'session_id' => ['nullable', 'integer', 'min:1'],
        ]);
    }

    /**
     * Validate one attendance status update request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStatusUpdate(Request $request): array
    {
        return $request->validate([
            'center_lhp_id' => ['required', 'integer', 'min:1'],
            'session_id' => ['nullable', 'integer', 'min:1'],
            'masv' => ['required', 'string', 'max:20'],
            'ngay' => ['required', 'string', 'max:50'],
            'trang_thai' => ['required', 'in:' . implode(',', CenterAttendanceConstants::STATUSES)],
            'ghi_chu' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    /**
     * Validate attendance note update request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateNoteUpdate(Request $request): array
    {
        return $request->validate([
            'center_lhp_id' => ['required', 'integer', 'min:1'],
            'session_id' => ['nullable', 'integer', 'min:1'],
            'masv' => ['required', 'string', 'max:20'],
            'ngay' => ['required', 'string', 'max:50'],
            'ghichu' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
