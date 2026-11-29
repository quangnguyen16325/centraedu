<?php

namespace App\Validators\Request;

use App\Constants\CenterProgramVersionConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CenterProgramRevisionHistoryValidator
{
    /**
     * Validate history list filters.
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
            'keyword' => ['nullable', 'string', 'max:255'],
            'state' => [
                'nullable',
                Rule::in([
                    CenterProgramVersionConstants::HISTORY_CURRENT,
                    CenterProgramVersionConstants::HISTORY_LATEST,
                    CenterProgramVersionConstants::HISTORY_PREVIOUS,
                    CenterProgramVersionConstants::HISTORY_DRAFT,
                ]),
            ],
            'page' => ['nullable', 'integer', 'min:1'],
        ])->validate();
    }

    /**
     * Validate a revision restore request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateRestore(Request $request): array
    {
        return Validator::make($request->all(), [
            'expected_current_revision_id' => ['required', 'integer', 'min:1'],
        ])->validate();
    }

    /**
     * Validate class synchronization list filters.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateSyncIndex(Request $request): array
    {
        return Validator::make($request->all(), [
            'keyword' => ['nullable', 'string', 'max:255'],
        ])->validate();
    }

    /**
     * Validate class synchronization input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateSync(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'class_ids' => ['required', 'array', 'min:1', 'max:200'],
            'class_ids.*' => ['required', 'integer', 'distinct', 'min:1'],
            'mode' => [
                'required',
                Rule::in([
                    CenterProgramVersionConstants::SYNC_MODE_PRESERVE,
                    CenterProgramVersionConstants::SYNC_MODE_RESTART,
                ]),
            ],
            'overwrite_custom_confirmed' => ['sometimes', 'accepted'],
            'idempotency_key' => ['required', 'uuid'],
        ], [
            'class_ids.required' => 'Vui lòng chọn ít nhất một lớp để đồng bộ.',
            'class_ids.array' => 'Danh sách lớp được chọn không hợp lệ.',
            'class_ids.min' => 'Vui lòng chọn ít nhất một lớp để đồng bộ.',
            'class_ids.max' => 'Mỗi lần chỉ được đồng bộ tối đa 200 lớp.',
            'class_ids.*.required' => 'Thông tin lớp được chọn không hợp lệ.',
            'class_ids.*.integer' => 'Thông tin lớp được chọn không hợp lệ.',
            'class_ids.*.distinct' => 'Danh sách lớp không được chứa lớp trùng lặp.',
            'class_ids.*.min' => 'Thông tin lớp được chọn không hợp lệ.',
            'mode.required' => 'Vui lòng chọn chế độ đồng bộ.',
            'mode.in' => 'Chế độ đồng bộ không hợp lệ.',
            'restart_confirmed.required' => 'Vui lòng xác nhận trước khi chọn học lại từ đầu.',
            'restart_confirmed.accepted' => 'Vui lòng xác nhận trước khi chọn học lại từ đầu.',
            'overwrite_custom_confirmed.accepted' => 'Vui lòng xác nhận ghi đè cấu trúc tùy chỉnh của lớp.',
            'idempotency_key.required' => 'Phiên thao tác đã hết hạn. Vui lòng tải lại trang và thử lại.',
            'idempotency_key.uuid' => 'Phiên thao tác không hợp lệ. Vui lòng tải lại trang và thử lại.',
        ]);
        $validator->sometimes(
            'restart_confirmed',
            ['required', 'accepted'],
            fn (): bool => CenterProgramVersionConstants::SYNC_MODE_RESTART === $request->input('mode')
        );

        return $validator->validate();
    }
}
