<?php

namespace App\Validators\Request;

use App\Constants\CenterClassroomModerationConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CenterClassroomModerationValidator
{
    /**
     * Validate a stop-media request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStop(Request $request): array
    {
        return Validator::make($request->all(), [
            'identity' => $this->identityRules(),
            'source' => [
                'required',
                Rule::in(CenterClassroomModerationConstants::MEDIA_SOURCES),
            ],
            'track_sids' => ['nullable', 'array', 'max:2'],
            'track_sids.*' => ['string', 'max:64', 'distinct'],
        ])->validate();
    }

    /**
     * Validate a media restriction request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateRestriction(Request $request): array
    {
        return Validator::make($request->all(), [
            'identity' => $this->identityRules(),
            'source' => [
                'required',
                Rule::in(CenterClassroomModerationConstants::RESTRICTION_SOURCES),
            ],
            'blocked' => ['required', 'boolean'],
        ])->validate();
    }

    /**
     * Validate a participant removal request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateKick(Request $request): array
    {
        return Validator::make($request->all(), [
            'identity' => $this->identityRules(),
        ])->validate();
    }

    /**
     * Validate a screen-share lease request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateLease(Request $request): array
    {
        return Validator::make($request->all(), [
            'lease_token' => ['required', 'string', 'size:64'],
        ])->validate();
    }

    /**
     * Get participant identity validation rules.
     *
     * @return array
     */
    private function identityRules(): array
    {
        return [
            'required',
            'string',
            'max:' . CenterClassroomModerationConstants::MAX_IDENTITY_LENGTH,
        ];
    }
}
