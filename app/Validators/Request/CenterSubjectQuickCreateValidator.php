<?php

namespace App\Validators\Request;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CenterSubjectQuickCreateValidator
{
    /**
     * Validate quick subject creation request data.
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
            'ten_monhoc' => ['required', 'string', 'max:255'],
            'ma_monhoc' => ['nullable', 'string', 'max:20'],
            'so_tin_chi' => ['nullable', 'integer', 'min:0'],
        ])->validate();
    }
}
