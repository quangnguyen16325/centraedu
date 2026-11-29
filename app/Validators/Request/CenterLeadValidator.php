<?php

namespace App\Validators\Request;

use App\Constants\CenterLeadConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CenterLeadValidator
{
    /**
     * Validate the selected test leads and their preview fingerprint.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateTestLeadCleanup(Request $request): array
    {
        return Validator::make($request->all(), [
            'preview_fingerprint' => ['required', 'string', 'size:64'],
            'lead_ids' => ['required', 'array', 'min:1', 'max:' . CenterLeadConstants::TEST_CLEANUP_MAX_LEADS],
            'lead_ids.*' => ['required', 'integer', 'min:1', 'distinct'],
        ], [
            'lead_ids.required' => 'Vui lòng chọn ít nhất một tài khoản test để xóa.',
        ])->validate();
    }

    /**
     * Validate the signed registration preview scope.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateRegistrationCleanupPreview(Request $request): array
    {
        return Validator::make($request->query(), [
            'registration_ids' => ['required', 'array', 'min:1', 'max:' . CenterLeadConstants::TEST_CLEANUP_MAX_LEADS],
            'registration_ids.*' => ['required', 'integer', 'min:1', 'distinct'],
        ])->validate();
    }

    /**
     * Validate input payload for lead index and export.
     *
     * @param array|Request $input
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateIndex(array|Request $input): array
    {
        $data = $input instanceof Request ? $input->all() : $input;

        $validator = Validator::make($data, [
            'export' => 'nullable|string|in:csv',
            'search' => 'nullable|string|max:255',
            'exam_id' => 'nullable|integer',
            'participant_type' => ['nullable', 'string', Rule::in([CenterLeadConstants::PARTICIPANT_TYPE_GUEST, CenterLeadConstants::PARTICIPANT_TYPE_STUDENT])],
            'attempt_status' => 'nullable|string|max:50',
            'lead_status' => ['nullable', 'string', Rule::in([CenterLeadConstants::STATUS_NEW, CenterLeadConstants::STATUS_CONTACTED, CenterLeadConstants::STATUS_CONVERTED, CenterLeadConstants::STATUS_REJECTED])],
            'source' => 'nullable|string|max:100',
            'result' => 'nullable|string|in:passed,failed,not_submitted',
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d',
            'score_min' => 'nullable|numeric|min:0',
            'score_max' => 'nullable|numeric|min:0',
            'filter_rules' => 'nullable|string',
            'filter_logical_operator' => ['nullable', 'string', Rule::in([CenterLeadConstants::OPERATOR_AND, CenterLeadConstants::OPERATOR_OR])],
            'per_page' => ['nullable', 'integer', Rule::in(CenterLeadConstants::ALLOWED_PER_PAGES)],
            'page' => 'nullable|integer|min:1',
        ]);

        return $validator->validate();
    }

    /**
     * Validate input payload for updating lead status.
     *
     * @param array|Request $input
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateUpdateStatus(array|Request $input): array
    {
        $data = $input instanceof Request ? $input->all() : $input;

        $validator = Validator::make($data, [
            'trang_thai' => [
                'required',
                'string',
                Rule::in([
                    CenterLeadConstants::STATUS_NEW,
                    CenterLeadConstants::STATUS_CONTACTED,
                    CenterLeadConstants::STATUS_CONVERTED,
                    CenterLeadConstants::STATUS_REJECTED,
                ]),
            ],
            'ghi_chu' => 'nullable|string|max:1000',
        ]);

        return $validator->validate();
    }
}
