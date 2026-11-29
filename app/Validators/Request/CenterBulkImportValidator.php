<?php

namespace App\Validators\Request;

use App\Constants\CenterExamResultConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CenterBulkImportValidator
{
    /**
     * Validate bulk result import request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateResultsImport(Request $request): array
    {
        return Validator::make($request->all(), [
            'file' => [
                'required',
                'file',
                'mimes:' . CenterExamResultConstants::IMPORT_ALLOWED_MIMES,
                'max:' . CenterExamResultConstants::IMPORT_MAX_FILE_SIZE_KB,
            ],
            'exam_id' => ['required', 'integer'],
        ], [
            'file.required' => 'Vui lòng tải file lên.',
            'file.file' => 'File tải lên không hợp lệ.',
            'file.mimes' => 'File phải có định dạng CSV.',
            'file.max' => 'File vượt quá dung lượng cho phép.',
            'exam_id.required' => 'Vui lòng chọn đề thi.',
            'exam_id.integer' => 'Đề thi không hợp lệ.',
        ])->validate();
    }
}
