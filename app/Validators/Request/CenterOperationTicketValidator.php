<?php

namespace App\Validators\Request;

use App\Constants\OperationTicketConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CenterOperationTicketValidator
{
    /**
     * Validate ticket creation request payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateCreate(Request $request): array
    {
        return Validator::make($request->all(), $this->ticketRules(), $this->ticketMessages())->validate();
    }

    /**
     * Validate ticket update request payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateUpdate(Request $request): array
    {
        return $this->validateCreate($request);
    }

    /**
     * Validate ticket list filter request payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'trang_thai' => ['nullable', 'in:' . implode(',', OperationTicketConstants::STATUSES)],
            'search' => ['nullable', 'string', 'max:' . OperationTicketConstants::SEARCH_MAX_LENGTH],
            'created_from' => ['nullable', 'date'],
            'created_to' => ['nullable', 'date', 'after_or_equal:created_from'],
            'resolved_from' => ['nullable', 'date'],
            'resolved_to' => ['nullable', 'date', 'after_or_equal:resolved_from'],
        ], [
            'created_to.after_or_equal' => 'Ngày tạo đến không được nhỏ hơn ngày tạo từ.',
            'resolved_to.after_or_equal' => 'Ngày xử lý đến không được nhỏ hơn ngày xử lý từ.',
        ])->validate();
    }

    /**
     * Ticket create/update validation rules.
     *
     * @return array
     */
    private function ticketRules(): array
    {
        return [
            'masv' => [
                'required',
                'string',
                'max:' . OperationTicketConstants::STUDENT_CODE_MAX_LENGTH,
                Rule::exists('table_sinhvien', 'masv'),
            ],
            'title' => ['required', 'string', 'max:' . OperationTicketConstants::TITLE_MAX_LENGTH],
            'description' => ['nullable', 'string'],
        ];
    }

    /**
     * Ticket create/update validation messages.
     *
     * @return array
     */
    private function ticketMessages(): array
    {
        return [
            'masv.required' => 'Vui lòng chọn học viên.',
            'masv.exists' => 'Mã học viên không tồn tại trong hệ thống.',
            'title.required' => 'Vui lòng nhập tiêu đề ticket.',
            'title.max' => 'Tiêu đề không được quá ' . OperationTicketConstants::TITLE_MAX_LENGTH . ' ký tự.',
        ];
    }
}
