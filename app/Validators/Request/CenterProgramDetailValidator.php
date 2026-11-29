<?php

namespace App\Validators\Request;

use App\Constants\CenterProgramConstants;
use App\Constants\CenterProgramRatingConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CenterProgramDetailValidator
{
    /**
     * Validate program detail page request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateShow(Request $request): array
    {
        return Validator::make($request->all(), [
            'page' => ['nullable', 'integer', 'min:1'],
            'revision' => ['nullable', 'integer', 'min:1'],
            'revision_page' => ['nullable', 'integer', 'min:1'],
            'tab' => [
                'nullable',
                'string',
                'max:' . CenterProgramRatingConstants::TAB_MAX_LENGTH,
                Rule::in(CenterProgramConstants::DETAIL_TABS),
            ],
        ])->validate();
    }
}
