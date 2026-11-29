<?php

namespace App\Validators\Request;

use App\Constants\CompanyPolicyConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CenterCompanyPolicyValidator
{
    /**
     * Validate company policy list filter request payload.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'status' => [
                'nullable',
                'string',
                'in:' . implode(',', CompanyPolicyConstants::STATUSES),
            ],
            'type' => [
                'nullable',
                'string',
                'in:' . implode(',', CompanyPolicyConstants::TYPES),
            ],
            'search' => [
                'nullable',
                'string',
                'max:' . CompanyPolicyConstants::SEARCH_MAX_LENGTH,
            ],
        ])->validate();
    }

    /**
     * Validate company policy create/update request payload.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateSave(Request $request): array
    {
        return Validator::make($request->all(), [
            'title' => [
                'required',
                'string',
                'max:' . CompanyPolicyConstants::TITLE_MAX_LENGTH,
            ],
            'content' => ['required', 'string'],
            'type' => [
                'required',
                'string',
                'in:' . implode(',', CompanyPolicyConstants::TYPES),
            ],
            'status' => [
                'required',
                'string',
                'in:' . implode(',', CompanyPolicyConstants::STATUSES),
            ],
        ], [
            'title.required' => CompanyPolicyConstants::VALIDATION_TITLE_REQUIRED,
            'title.max' => CompanyPolicyConstants::VALIDATION_TITLE_MAX,
            'content.required' => CompanyPolicyConstants::VALIDATION_CONTENT_REQUIRED,
            'type.required' => CompanyPolicyConstants::VALIDATION_TYPE_REQUIRED,
            'type.in' => CompanyPolicyConstants::VALIDATION_TYPE_IN,
            'status.required' => CompanyPolicyConstants::VALIDATION_STATUS_REQUIRED,
            'status.in' => CompanyPolicyConstants::VALIDATION_STATUS_IN,
        ])->validate();
    }
}
