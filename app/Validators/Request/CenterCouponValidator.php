<?php

namespace App\Validators\Request;

use App\Constants\CenterCouponConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator as BaseValidator;

class CenterCouponValidator
{
    /**
     * Validate store coupon request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStore(Request $request): array
    {
        $validator = Validator::make(
            $request->all(),
            $this->rules($request, true),
            $this->messages(),
            $this->attributes()
        );

        $this->attachCustomValidationRules($validator, $request, true);

        return $validator->validate();
    }

    /**
     * Validate update coupon request.
     *
     * @param Request $request
     * @param int $id
     *
     * @return array
     */
    public function validateUpdate(Request $request, int $id): array
    {
        $validator = Validator::make(
            $request->all(),
            $this->rules($request, false, $id),
            $this->messages(),
            $this->attributes()
        );

        $this->attachCustomValidationRules($validator, $request, false);

        return $validator->validate();
    }

    /**
     * Validate and normalize filter inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateFilters(Request $request): array
    {
        $tab = $request->query('tab', CenterCouponConstants::TAB_SYSTEM);
        
        if (!in_array($tab, [CenterCouponConstants::TAB_SYSTEM, CenterCouponConstants::TAB_PERSONAL], true)) {
            $tab = CenterCouponConstants::TAB_SYSTEM;
        }

        $status = $request->query('status', CenterCouponConstants::STATUS_ALL);
        $type = $request->query('type', '');
        $scope = $request->query('scope', '');
        $purpose = $request->query('purpose', '');
        $q = trim((string)$request->query('q', ''));

        return [
            'tab' => $tab,
            'status' => $status,
            'type' => $type,
            'scope' => $scope,
            'purpose' => $purpose,
            'q' => $q,
        ];
    }

    /**
     * Get coupon validation rules.
     *
     * @param Request $request
     * @param bool $isCreate
     * @param int|null $id
     *
     * @return array
     */
    private function rules(Request $request, bool $isCreate, ?int $id = null): array
    {
        $codeRule = [
            'required',
            'string',
            'max:50',
            'regex:/^[a-zA-Z0-9_\-]+$/',
        ];

        if ($isCreate) {
            $codeRule[] = 'unique:table_center_coupons,code';
        } else {
            $codeRule[] = Rule::unique('table_center_coupons', 'code')->ignore($id);
        }

        $isPercent = ($request->input('type') === CenterCouponConstants::TYPE_PERCENT);
        $isScopeCourses = ($request->input('apply_scope') === CenterCouponConstants::SCOPE_COURSES);
        $isScopeCategories = ($request->input('apply_scope') === CenterCouponConstants::SCOPE_CATEGORIES);
        $isPersonalReward = ($request->input('coupon_purpose') === CenterCouponConstants::PURPOSE_PERSONAL_REWARD);

        return [
            'code' => $codeRule,
            'coupon_purpose' => [
                'required',
                'string',
                Rule::in([
                    CenterCouponConstants::PURPOSE_PUBLIC,
                    CenterCouponConstants::PURPOSE_REWARD_TEMPLATE,
                    CenterCouponConstants::PURPOSE_PERSONAL_REWARD,
                ]),
            ],
            'type' => [
                'required',
                'string',
                Rule::in([
                    CenterCouponConstants::TYPE_PERCENT,
                    CenterCouponConstants::TYPE_FIXED,
                ]),
            ],
            'value' => [
                'required',
                'numeric',
                'min:0.01',
                $isPercent ? 'max:100' : 'min:1000',
            ],
            'min_order' => ['nullable', 'numeric', 'min:0'],
            'max_discount' => ['nullable', 'numeric', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:0'],
            'starts_at' => [
                'nullable',
                'date',
                $isCreate ? 'after_or_equal:today' : 'nullable',
            ],
            'expires_at' => [
                'nullable',
                'date',
                $isCreate ? 'after:now' : 'nullable',
                !empty($request->input('starts_at')) ? 'after_or_equal:starts_at' : 'nullable',
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'assigned_masv' => [
                $isPersonalReward ? 'required' : 'nullable',
                'string',
                'max:50',
                'exists:table_sinhvien,masv',
            ],
            'apply_scope' => [
                'required',
                'string',
                Rule::in([
                    CenterCouponConstants::SCOPE_ALL,
                    CenterCouponConstants::SCOPE_COURSES,
                    CenterCouponConstants::SCOPE_CATEGORIES,
                ]),
            ],
            'course_ids' => [
                $isScopeCourses ? 'required' : 'nullable',
                'array',
                $isScopeCourses ? 'min:1' : 'nullable',
            ],
            'course_ids.*' => ['integer', 'exists:table_center_khoa_hoc,id'],
            'category_ids' => [
                $isScopeCategories ? 'required' : 'nullable',
                'array',
                $isScopeCategories ? 'min:1' : 'nullable',
            ],
            'category_ids.*' => ['integer', 'exists:table_center_category,id'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Attach custom validation rules on the validator instance.
     *
     * @param BaseValidator $validator
     * @param Request $request
     * @param bool $isCreate
     *
     * @return void
     */
    private function attachCustomValidationRules(BaseValidator $validator, Request $request, bool $isCreate): void
    {
        $validator->after(function ($validator) use ($request, $isCreate): void {
            $startsAt = $request->input('starts_at');
            $expiresAt = $request->input('expires_at');
            $type = $request->input('type');
            $value = $request->input('value');
            $scope = $request->input('apply_scope');
            $purpose = $request->input('coupon_purpose');
            $assignedMasv = trim((string)$request->input('assigned_masv'));

            if ($type === CenterCouponConstants::TYPE_PERCENT && is_numeric($value) && $value > 100) {
                $validator->errors()->add('value', 'Giảm giá theo phần trăm không được vượt quá 100%.');
            }

            if ($scope === CenterCouponConstants::SCOPE_COURSES && empty($request->input('course_ids'))) {
                $validator->errors()->add('course_ids', 'Vui lòng chọn ít nhất một khóa học áp dụng khi chọn phạm vi Theo khóa học.');
            }

            if ($scope === CenterCouponConstants::SCOPE_CATEGORIES && empty($request->input('category_ids'))) {
                $validator->errors()->add('category_ids', 'Vui lòng chọn ít nhất một danh mục áp dụng khi chọn phạm vi Theo danh mục.');
            }

            if ($purpose === CenterCouponConstants::PURPOSE_PERSONAL_REWARD && '' === $assignedMasv) {
                $validator->errors()->add('assigned_masv', 'Vui lòng nhập Mã SV khi chọn mục đích Thưởng riêng học viên.');
            }

            if ($isCreate) {
                if (!empty($startsAt) && strtotime($startsAt) < strtotime('today')) {
                    $validator->errors()->add('starts_at', 'Ngày bắt đầu hiệu lực không được ở trong quá khứ.');
                }

                if (!empty($expiresAt) && strtotime($expiresAt) <= time()) {
                    $validator->errors()->add('expires_at', 'Ngày hết hạn phải sau thời điểm hiện tại.');
                }
            }

            if (!empty($startsAt) && !empty($expiresAt) && strtotime($expiresAt) <= strtotime($startsAt)) {
                $validator->errors()->add('expires_at', 'Ngày hết hạn phải sau ngày bắt đầu hiệu lực.');
            }
        });
    }

    /**
     * Get coupon validation messages.
     *
     * @return array
     */
    private function messages(): array
    {
        return [
            'required' => 'Vui lòng nhập :attribute.',
            'code.required' => 'Vui lòng nhập mã voucher.',
            'code.unique' => 'Mã voucher này đã tồn tại trên hệ thống.',
            'code.regex' => 'Mã voucher chỉ được chứa chữ cái, chữ số, dấu gạch ngang (-) và gạch dưới (_).',
            'value.required' => 'Vui lòng nhập giá trị giảm.',
            'value.min' => ':attribute phải lớn hơn hoặc bằng :min.',
            'value.max' => 'Giảm giá theo phần trăm không được vượt quá 100%.',
            'starts_at.after_or_equal' => 'Ngày bắt đầu hiệu lực không được ở trong quá khứ.',
            'expires_at.after' => 'Ngày hết hạn phải sau thời điểm hiện tại.',
            'expires_at.after_or_equal' => 'Ngày hết hạn phải sau hoặc bằng ngày bắt đầu hiệu lực.',
            'assigned_masv.required' => 'Vui lòng nhập Mã SV khi chọn mục đích Thưởng riêng học viên.',
            'assigned_masv.exists' => 'Mã sinh viên không tồn tại trong hệ thống.',
            'course_ids.required' => 'Vui lòng chọn ít nhất một khóa học áp dụng.',
            'course_ids.min' => 'Vui lòng chọn ít nhất một khóa học áp dụng.',
            'course_ids.*.exists' => 'Khóa học đã chọn không hợp lệ hoặc không tồn tại.',
            'category_ids.required' => 'Vui lòng chọn ít nhất một danh mục áp dụng.',
            'category_ids.min' => 'Vui lòng chọn ít nhất một danh mục áp dụng.',
            'category_ids.*.exists' => 'Danh mục đã chọn không hợp lệ hoặc không tồn tại.',
            'string' => ':attribute phải là chuỗi ký tự.',
            'numeric' => ':attribute phải là số.',
            'integer' => ':attribute phải là số nguyên.',
            'date' => ':attribute không đúng định dạng ngày giờ.',
            'max' => ':attribute không được vượt quá :max ký tự.',
            'in' => ':attribute không hợp lệ.',
        ];
    }

    /**
     * Get coupon validation attribute labels.
     *
     * @return array
     */
    private function attributes(): array
    {
        return [
            'code' => 'mã voucher',
            'coupon_purpose' => 'mục đích voucher',
            'type' => 'loại giảm giá',
            'value' => 'giá trị giảm',
            'min_order' => 'đơn tối thiểu',
            'max_discount' => 'giảm tối đa',
            'max_uses' => 'giới hạn lượt dùng',
            'starts_at' => 'ngày bắt đầu hiệu lực',
            'expires_at' => 'ngày hết hạn',
            'description' => 'mô tả chi tiết',
            'assigned_masv' => 'mã sinh viên',
            'apply_scope' => 'điều kiện áp dụng',
            'course_ids' => 'danh sách khóa học',
            'category_ids' => 'danh sách danh mục',
        ];
    }
}
