<?php

namespace App\Validators\Request;

use App\Constants\CenterTeacherLeaveConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CenterTeacherLeaveRequestValidator
{
    /**
     * Validate teacher leave range request payload.
     *
     * @param Request $request
     * @param bool $isAdmin
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateLeaveRange(Request $request, bool $isAdmin): array
    {
        $messages = [
            'from_date.required' => CenterTeacherLeaveConstants::MSG_FROM_TO_REQUIRED,
            'to_date.required' => CenterTeacherLeaveConstants::MSG_FROM_TO_REQUIRED,
            'to_date.after_or_equal' => CenterTeacherLeaveConstants::MSG_FROM_TO_REQUIRED,
            'gv_id.required' => CenterTeacherLeaveConstants::MSG_TEACHER_REQUIRED,
            'selected_pairs.required' => CenterTeacherLeaveConstants::MSG_SESSION_REQUIRED,
            'selected_pairs.min' => CenterTeacherLeaveConstants::MSG_SESSION_REQUIRED,
            'ly_do.required' => CenterTeacherLeaveConstants::MSG_REASON_REQUIRED,
        ];

        $rules = [
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
        ];

        if ($isAdmin) {
            $rules['gv_id'] = ['required', 'integer', 'min:1'];
        }

        return Validator::make($request->all(), $rules, $messages)->validate();
    }

    /**
     * Validate create teacher leave request payload.
     *
     * @param Request $request
     * @param bool $isAdmin
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateCreate(Request $request, bool $isAdmin): array
    {
        $messages = [
            'from_date.required' => CenterTeacherLeaveConstants::MSG_FROM_TO_REQUIRED,
            'to_date.required' => CenterTeacherLeaveConstants::MSG_FROM_TO_REQUIRED,
            'to_date.after_or_equal' => CenterTeacherLeaveConstants::MSG_FROM_TO_REQUIRED,
            'gv_id.required' => CenterTeacherLeaveConstants::MSG_TEACHER_REQUIRED,
            'selected_pairs.required' => CenterTeacherLeaveConstants::MSG_SESSION_REQUIRED,
            'selected_pairs.min' => CenterTeacherLeaveConstants::MSG_SESSION_REQUIRED,
            'ly_do.required' => CenterTeacherLeaveConstants::MSG_REASON_REQUIRED,
        ];

        $rules = [
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
            'selected_pairs' => ['required', 'array', 'min:1'],
            'selected_pairs.*' => ['required', 'string'],
            'ly_do' => ['required', 'string'],
            'so_tiet_nghi' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ];

        if ($isAdmin) {
            $rules['gv_id'] = ['required', 'integer', 'min:1'];
        }

        return Validator::make($request->all(), $rules, $messages)->validate();
    }
}
