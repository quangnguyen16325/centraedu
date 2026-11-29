<?php

namespace App\Validators\Request\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SocialLoginValidator
{
    /**
     * Validate social login request payload.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validate(Request $request): array
    {
        return Validator::make($request->all(), [
            'provider' => 'required|in:google,apple',
            'token' => 'required|string',
            'email' => 'nullable|email',
            'name' => 'nullable|string|max:255',
            'avatar' => 'nullable|string',
            'user_identifier' => 'nullable|string',
        ])->validate();
    }
}
