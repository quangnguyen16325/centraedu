<?php

namespace App\Validators\Request;

use App\Constants\CenterDonNghiConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CenterTeacherDashboardValidator
{
    /**
     * Validate student leave review action from teacher dashboard flow.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStudentLeaveReview(Request $request): array
    {
        return Validator::make($request->all(), [
            'ghi_chu_duyet' => ['nullable', 'string', 'max:1000'],
            'action' => [
                'nullable',
                'in:' . implode(',', [
                    CenterDonNghiConstants::ACTION_APPROVE,
                    CenterDonNghiConstants::ACTION_REJECT,
                ]),
            ],
        ])->validate();
    }
}
