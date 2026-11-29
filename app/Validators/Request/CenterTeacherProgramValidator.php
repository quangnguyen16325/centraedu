<?php

namespace App\Validators\Request;

use App\Constants\CenterTeacherProgramConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CenterTeacherProgramValidator
{
    /**
     * Validate teacher program list filters.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateListFilters(Request $request): array
    {
        $validated = Validator::make($request->all(), [
            'search' => ['nullable', 'string', 'max:' . CenterTeacherProgramConstants::SEARCH_MAX_LENGTH],
            'category_id' => ['nullable', 'integer', 'min:1'],
            'sort' => ['nullable', 'in:' . implode(',', CenterTeacherProgramConstants::SORT_OPTIONS)],
        ])->validate();

        return [
            'search' => trim((string) ($validated['search'] ?? '')),
            'category_id' => isset($validated['category_id']) ? (int) $validated['category_id'] : null,
            'sort' => $validated['sort'] ?? CenterTeacherProgramConstants::DEFAULT_SORT,
        ];
    }
}
