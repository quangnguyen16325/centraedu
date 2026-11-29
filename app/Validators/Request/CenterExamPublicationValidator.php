<?php

namespace App\Validators\Request;

use App\Constants\CenterExamPublicationConstants;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class CenterExamPublicationValidator
{
    /**
     * Validate the optional publication site filter.
     *
     * @param Request $request
     *
     * @return string|null
     */
    public function siteFilter(Request $request): ?string
    {
        $data = Validator::make($request->only('publication_site'), [
            'publication_site' => ['nullable', 'string', Rule::in(array_keys(CenterExamPublicationConstants::SITES))],
        ])->validate();

        return $data['publication_site'] ?? null;
    }

    /**
     * Validate the category publication site selection.
     *
     * @param array $data
     *
     * @return array
     */
    public function validate(array $data): array
    {
        $validated = Validator::make($data, [
            'publication_sites' => ['present', 'array', 'max:2'],
            'publication_sites.*' => ['string', 'distinct', Rule::in(array_keys(CenterExamPublicationConstants::SITES))],
        ], [
            'publication_sites.present' => 'Vui lòng chọn nơi phát hành cho đợt thi.',
            'publication_sites.*.in' => 'Nơi phát hành chỉ gồm Kotora và Edura.',
        ])->validate();

        return $validated['publication_sites'];
    }
}
