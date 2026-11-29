<?php

namespace App\Validators\Request;

use App\Constants\WebRtcRoomConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class WebRtcRoomValidator
{
    /**
     * Validate token issuance request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateTokenRequest(Request $request): array
    {
        return Validator::make($request->all(), [
            'scope' => [
                'nullable',
                Rule::in([
                    WebRtcRoomConstants::TOKEN_SCOPE_PARTICIPANT,
                    WebRtcRoomConstants::TOKEN_SCOPE_RECORDER,
                ]),
            ],
        ])->validate();
    }
}
