<?php

namespace App\Validators\Request;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminHomeworkResultValidator
{
    /**
     * Validate homework result filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateIndexFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'q' => ['nullable', 'string', 'max:255'],
            'lop_hoc_id' => ['nullable', 'integer', 'min:1'],
            'bai_tap_id' => ['nullable', 'string', 'max:30', 'regex:/^(?:(?:modern|legacy):)?[1-9][0-9]*$/'],
            'trang_thai' => ['nullable', 'in:cho_cham,da_cham'],
        ])->validate();
    }
}
