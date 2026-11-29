<?php

namespace App\Validators\Request;

use App\Constants\CenterExamResultConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class EntranceTestResultValidator
{
    /**
     * Validate entrance test result filters.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateIndex(Request $request): array
    {
        return Validator::make($request->all(), [
            'search' => ['nullable', 'string', 'max:' . CenterExamResultConstants::SEARCH_MAX_LENGTH],
            'test_id' => ['nullable', 'integer', 'min:1'],
            'exam_id' => ['nullable', 'integer', 'min:1'],
            'status' => ['nullable', 'string', 'in:passed,failed,student,guest,all'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'page' => ['nullable', 'integer', 'min:1'],
        ], [
            'date_from.date_format' => 'Từ ngày không hợp lệ.',
            'date_to.date_format' => 'Đến ngày không hợp lệ.',
        ])->validate();
    }
}
