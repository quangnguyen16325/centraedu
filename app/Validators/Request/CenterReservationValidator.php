<?php

namespace App\Validators\Request;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CenterReservationValidator
{
    /**
     * Validate store reservation request input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStore(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'masv' => 'required|string',
            'center_lhp_ids' => 'required|array|min:1',
            'center_lhp_ids.*' => 'integer|distinct',
            'ly_do' => 'required|string',
            'ngay_bat_dau' => 'required|date',
            'ngay_ket_thuc' => 'required|date|after_or_equal:ngay_bat_dau',
        ]);

        return $validator->validate();
    }

    /**
     * Validate re-admission request input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateReAdmit(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'new_center_lhp_id' => 'required|integer',
            'assessment_result_note' => 'nullable|string|max:500',
            'ghi_chu' => 'nullable|string|max:1000',
            'allow_conflict' => 'nullable|boolean',
        ]);

        return $validator->validate();
    }
}
