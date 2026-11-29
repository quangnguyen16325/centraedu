<?php

namespace App\Validators\Request;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\GvCenterConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class GvCenterValidator
{
    /**
     * Validate teacher online class list filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateOnlineClassFilters(Request $request): array
    {
        return Validator::make($request->query(), [
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                'string',
                Rule::in([
                    GvCenterConstants::FILTER_STATUS_ALL,
                    ...CenterClassLifecycleConstants::ALLOWED_STATUSES,
                ]),
            ],
            'date_from' => ['nullable', 'date_format:m/d/Y,Y-m-d'],
            'date_to' => ['nullable', 'date_format:m/d/Y,Y-m-d'],
            'sort' => ['nullable', 'string', Rule::in(GvCenterConstants::ALLOWED_SORTS)],
        ])->validate();
    }
}
