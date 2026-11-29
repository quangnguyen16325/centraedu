<?php

namespace App\Validators\Request;

use App\Constants\HomepageConfigConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class HomepageConfigValidator
{
    /**
     * Validate homepage configuration update request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateUpdate(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'banner_title' => [
                'required',
                'string',
                'max:' . HomepageConfigConstants::TITLE_MAX_LENGTH,
            ],
            'banner_description' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::DESCRIPTION_MAX_LENGTH,
            ],
            'banner_badge_text' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::LABEL_MAX_LENGTH,
            ],
            'banner_search_placeholder' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::LABEL_MAX_LENGTH,
            ],
            'banner_primary_cta' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::LABEL_MAX_LENGTH,
            ],
            'banner_secondary_cta' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::LABEL_MAX_LENGTH,
            ],
            'courses_title' => [
                'required',
                'string',
                'max:' . HomepageConfigConstants::TITLE_MAX_LENGTH,
            ],
            'courses_subtitle' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::DESCRIPTION_MAX_LENGTH,
            ],
            'courses_view_all_label' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::LABEL_MAX_LENGTH,
            ],
            'courses_limit' => [
                'required',
                'integer',
                'between:' . HomepageConfigConstants::COURSES_LIMIT_MIN . ',' . HomepageConfigConstants::COURSES_LIMIT_MAX,
            ],
            'courses_ids' => ['nullable', 'array'],
            'courses_ids.*' => [
                'integer',
                'min:1',
                Rule::exists('table_center_khoa_hoc', 'id')
                    ->whereNull('deleted_at')
                    ->whereIn('trang_thai', HomepageConfigConstants::COURSE_ACTIVE_STATUSES),
            ],
            'free_courses_title' => [
                'required',
                'string',
                'max:' . HomepageConfigConstants::TITLE_MAX_LENGTH,
            ],
            'free_courses_subtitle' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::DESCRIPTION_MAX_LENGTH,
            ],
            'free_courses_limit' => [
                'required',
                'integer',
                'between:' . HomepageConfigConstants::COURSES_LIMIT_MIN . ',' . HomepageConfigConstants::COURSES_LIMIT_MAX,
            ],
            'free_courses_ids' => ['nullable', 'array'],
            'free_courses_ids.*' => [
                'integer',
                'min:1',
                Rule::exists('table_center_khoa_hoc', 'id')
                    ->whereNull('deleted_at')
                    ->whereIn('trang_thai', HomepageConfigConstants::COURSE_ACTIVE_STATUSES),
            ],
            'free_register_title' => [
                'required',
                'string',
                'max:' . HomepageConfigConstants::TITLE_MAX_LENGTH,
            ],
            'free_register_description' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::DESCRIPTION_MAX_LENGTH,
            ],
            'free_register_button_label' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::LABEL_MAX_LENGTH,
            ],
            'free_register_enabled' => [
                'required',
                Rule::in(HomepageConfigConstants::ENABLED_VALUES),
            ],
            'partners_title' => [
                'required',
                'string',
                'max:' . HomepageConfigConstants::TITLE_MAX_LENGTH,
            ],
            'partners_subtitle' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::DESCRIPTION_MAX_LENGTH,
            ],
            'partners_enabled' => [
                'required',
                Rule::in(HomepageConfigConstants::ENABLED_VALUES),
            ],
            'partners' => [
                'nullable',
                'array',
                'max:' . HomepageConfigConstants::PARTNERS_MAX_ITEMS,
            ],
            'partners.*.name' => [
                'required',
                'string',
                'max:' . HomepageConfigConstants::PARTNER_NAME_MAX_LENGTH,
            ],
            'partners.*.url' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::URL_MAX_LENGTH,
                'url',
            ],
            'partners.*.description' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::PARTNER_DESCRIPTION_MAX_LENGTH,
            ],
            'partners.*.logo' => [
                'nullable',
                'image',
                'mimes:' . HomepageConfigConstants::IMAGE_MIMES,
                'max:' . HomepageConfigConstants::IMAGE_MAX_KB,
            ],
            'partners.*.existing_logo' => [
                'nullable',
                'string',
                'max:' . HomepageConfigConstants::URL_MAX_LENGTH,
            ],
        ], [
            'banner_title.required' => HomepageConfigConstants::VALIDATION_BANNER_TITLE_REQUIRED,
            'banner_title.max' => HomepageConfigConstants::VALIDATION_BANNER_TITLE_MAX,
            'banner_description.max' => HomepageConfigConstants::VALIDATION_BANNER_DESCRIPTION_MAX,
            'banner_badge_text.max' => HomepageConfigConstants::VALIDATION_BANNER_BADGE_MAX,
            'banner_search_placeholder.max' => HomepageConfigConstants::VALIDATION_BANNER_SEARCH_MAX,
            'banner_primary_cta.max' => HomepageConfigConstants::VALIDATION_BANNER_PRIMARY_CTA_MAX,
            'banner_secondary_cta.max' => HomepageConfigConstants::VALIDATION_BANNER_SECONDARY_CTA_MAX,
            'courses_title.required' => HomepageConfigConstants::VALIDATION_COURSES_TITLE_REQUIRED,
            'courses_title.max' => HomepageConfigConstants::VALIDATION_COURSES_TITLE_MAX,
            'courses_subtitle.max' => HomepageConfigConstants::VALIDATION_COURSES_SUBTITLE_MAX,
            'courses_view_all_label.max' => HomepageConfigConstants::VALIDATION_COURSES_VIEW_ALL_MAX,
            'courses_limit.required' => HomepageConfigConstants::VALIDATION_COURSES_LIMIT_REQUIRED,
            'courses_limit.integer' => HomepageConfigConstants::VALIDATION_COURSES_LIMIT_INTEGER,
            'courses_limit.between' => HomepageConfigConstants::VALIDATION_COURSES_LIMIT_BETWEEN,
            'courses_ids.array' => HomepageConfigConstants::VALIDATION_COURSES_IDS_ARRAY,
            'courses_ids.*.exists' => HomepageConfigConstants::VALIDATION_COURSES_IDS_EXISTS,
            'free_courses_title.required' => HomepageConfigConstants::VALIDATION_FREE_COURSES_TITLE_REQUIRED,
            'free_courses_title.max' => HomepageConfigConstants::VALIDATION_FREE_COURSES_TITLE_MAX,
            'free_courses_subtitle.max' => HomepageConfigConstants::VALIDATION_FREE_COURSES_SUBTITLE_MAX,
            'free_courses_limit.required' => HomepageConfigConstants::VALIDATION_FREE_COURSES_LIMIT_REQUIRED,
            'free_courses_limit.integer' => HomepageConfigConstants::VALIDATION_FREE_COURSES_LIMIT_INTEGER,
            'free_courses_limit.between' => HomepageConfigConstants::VALIDATION_FREE_COURSES_LIMIT_BETWEEN,
            'free_courses_ids.array' => HomepageConfigConstants::VALIDATION_FREE_COURSES_IDS_ARRAY,
            'free_courses_ids.*.exists' => HomepageConfigConstants::VALIDATION_FREE_COURSES_IDS_EXISTS,
            'free_register_title.required' => HomepageConfigConstants::VALIDATION_FREE_REGISTER_TITLE_REQUIRED,
            'free_register_title.max' => HomepageConfigConstants::VALIDATION_FREE_REGISTER_TITLE_MAX,
            'free_register_description.max' => HomepageConfigConstants::VALIDATION_FREE_REGISTER_DESCRIPTION_MAX,
            'free_register_button_label.max' => HomepageConfigConstants::VALIDATION_FREE_REGISTER_BUTTON_MAX,
            'free_register_enabled.in' => HomepageConfigConstants::VALIDATION_FREE_REGISTER_ENABLED_IN,
            'partners_title.required' => HomepageConfigConstants::VALIDATION_PARTNERS_TITLE_REQUIRED,
            'partners_title.max' => HomepageConfigConstants::VALIDATION_PARTNERS_TITLE_MAX,
            'partners_subtitle.max' => HomepageConfigConstants::VALIDATION_PARTNERS_SUBTITLE_MAX,
            'partners_enabled.in' => HomepageConfigConstants::VALIDATION_PARTNERS_ENABLED_IN,
            'partners.max' => HomepageConfigConstants::VALIDATION_PARTNERS_MAX,
            'partners.*.name.required' => HomepageConfigConstants::VALIDATION_PARTNER_NAME_REQUIRED,
            'partners.*.name.max' => HomepageConfigConstants::VALIDATION_PARTNER_NAME_MAX,
            'partners.*.url.max' => HomepageConfigConstants::VALIDATION_PARTNER_URL_MAX,
            'partners.*.url.url' => HomepageConfigConstants::VALIDATION_PARTNER_URL_FORMAT,
            'partners.*.description.max' => HomepageConfigConstants::VALIDATION_PARTNER_DESCRIPTION_MAX,
            'partners.*.logo.image' => HomepageConfigConstants::VALIDATION_PARTNER_LOGO_IMAGE,
            'partners.*.logo.mimes' => HomepageConfigConstants::VALIDATION_PARTNER_LOGO_MIMES,
            'partners.*.logo.max' => HomepageConfigConstants::VALIDATION_PARTNER_LOGO_MAX,
        ]);

        $validator->after(function ($validator) use ($request): void {
            foreach ((array) $request->input('partners', []) as $index => $partner) {
                $hasNewLogo = $request->hasFile('partners.' . $index . '.logo');
                $hasExistingLogo = filled($partner['existing_logo'] ?? null);

                if (!$hasNewLogo && !$hasExistingLogo) {
                    $validator->errors()->add(
                        'partners.' . $index . '.logo',
                        HomepageConfigConstants::VALIDATION_PARTNER_LOGO_REQUIRED
                    );
                }
            }
        });

        return $validator->validate();
    }
}
