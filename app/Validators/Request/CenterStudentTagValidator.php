<?php

namespace App\Validators\Request;

use App\Constants\CenterStudentTagConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CenterStudentTagValidator
{
    /**
     * Validate student tag toggle payload.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateToggle(Request $request): array
    {
        return Validator::make(
            $request->all(),
            [
                'masv' => ['required', 'string', 'max:50'],
                'center_lhp_id' => ['nullable', 'integer', 'min:1'],
                'tag_key' => [
                    'required',
                    'string',
                    Rule::in(CenterStudentTagConstants::TAGS),
                ],
            ],
            [
                'masv.required' => CenterStudentTagConstants::VALIDATION_MASV_REQUIRED,
                'tag_key.required' => CenterStudentTagConstants::VALIDATION_TAG_REQUIRED,
                'tag_key.in' => CenterStudentTagConstants::VALIDATION_TAG_IN,
            ]
        )->validate();
    }

    /**
     * Validate student-detail tag toggle payload.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStudentToggle(Request $request): array
    {
        return Validator::make(
            $request->all(),
            [
                'masv' => ['required', 'string', 'max:50'],
                'center_lhp_id' => ['required', 'integer', 'min:1'],
                'tag_key' => [
                    'required',
                    'string',
                    Rule::in(CenterStudentTagConstants::TAGS),
                ],
            ],
            [
                'masv.required' => CenterStudentTagConstants::VALIDATION_MASV_REQUIRED,
                'center_lhp_id.required' => CenterStudentTagConstants::VALIDATION_CLASS_REQUIRED,
                'tag_key.required' => CenterStudentTagConstants::VALIDATION_TAG_REQUIRED,
                'tag_key.in' => CenterStudentTagConstants::VALIDATION_TAG_IN,
            ]
        )->validate();
    }
}
