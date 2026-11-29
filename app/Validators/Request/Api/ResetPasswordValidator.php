<?php

namespace App\Validators\Request\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ResetPasswordValidator
{
    /**
     * Validate reset password request payload.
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
            'email' => 'required|string|email|max:254',
            'otp' => ['required', 'string', 'regex:/^[0-9]{6}$/D'],
            'password' => 'required|string|min:6|confirmed',
        ])->validate();
    }
}
