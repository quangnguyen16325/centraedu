<?php

namespace App\Validators\Request\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MobileDiscoveryValidator
{
    /**
     * Validate bounded mobile text search and optional program filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validate(Request $request): array
    {
        return Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'program_id' => ['nullable', 'integer', 'min:1'],
        ])->validate();
    }
}
