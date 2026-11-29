<?php

namespace App\Validators\Center;

use App\Constants\CenterNotificationSettingConstants;
use App\Constants\EmailTemplateConstants;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;

class EmailTemplateValidator
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function validateFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'status' => ['nullable', 'in:' . implode(',', EmailTemplateConstants::STATUSES)],
            'category' => ['nullable', 'in:' . implode(',', EmailTemplateConstants::CATEGORIES)],
            'search' => ['nullable', 'string', 'max:' . EmailTemplateConstants::SEARCH_MAX_LENGTH],
        ])->validate();
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function validateCreate(Request $request): array
    {
        $data = $this->normalize($request);
        $data['category'] = $data['category'] ?? EmailTemplateConstants::CATEGORY_CAMPAIGN;
        $variableRule = EmailTemplateConstants::CATEGORY_SYSTEM === $data['category']
            ? $this->supportedVariablesRule()
            : 'not_regex:/\{\{.*\}\}/s';

        return Validator::make($data, [
            'language' => ['required', 'in:' . implode(',', EmailTemplateConstants::LANGUAGES)],
            'category' => ['required', 'in:' . implode(',', EmailTemplateConstants::CATEGORIES)],
            'name' => ['required', 'string', 'max:' . EmailTemplateConstants::NAME_MAX_LENGTH],
            'subject' => [
                'required',
                'string',
                'max:' . EmailTemplateConstants::SUBJECT_MAX_LENGTH,
                $variableRule,
            ],
            'body' => ['required', 'string', $variableRule],
            'status' => ['nullable', 'in:' . implode(',', EmailTemplateConstants::STATUSES)],
        ], $this->messages())->validate();
    }

    /**
     * @param Request $request
     *
     * @return UploadedFile
     */
    public function validateImageUpload(Request $request): UploadedFile
    {
        $validated = Validator::make($request->allFiles(), [
            'upload' => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ], [
            'upload.required' => 'Vui lòng chọn hình ảnh.',
            'upload.image' => 'File tải lên phải là hình ảnh.',
            'upload.mimes' => 'Hình ảnh phải có định dạng JPG, PNG, GIF hoặc WEBP.',
            'upload.max' => 'Hình ảnh không được lớn hơn 5 MB.',
        ])->validate();

        return $validated['upload'];
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function validateSend(Request $request): array
    {
        return Validator::make($this->normalize($request), [
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Vui lòng nhập Email người nhận.',
            'email.email' => 'Email người nhận không đúng định dạng.',
        ])->validate();
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    private function normalize(Request $request): array
    {
        $data = $request->all();

        foreach (['language', 'category', 'name', 'subject', 'body', 'status', 'email'] as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = trim($data[$field]);
            }
        }

        return $data;
    }

    /**
     * @return array
     */
    private function messages(): array
    {
        return [
            'language.required' => EmailTemplateConstants::VALIDATION_LANGUAGE_REQUIRED,
            'language.in' => EmailTemplateConstants::VALIDATION_LANGUAGE_IN,
            'name.required' => EmailTemplateConstants::VALIDATION_NAME_REQUIRED,
            'name.max' => EmailTemplateConstants::VALIDATION_NAME_MAX,
            'subject.required' => EmailTemplateConstants::VALIDATION_SUBJECT_REQUIRED,
            'subject.max' => EmailTemplateConstants::VALIDATION_SUBJECT_MAX,
            'body.required' => EmailTemplateConstants::VALIDATION_BODY_REQUIRED,
            'subject.not_regex' => EmailTemplateConstants::VALIDATION_DYNAMIC_FIELDS_NOT_ALLOWED,
            'body.not_regex' => EmailTemplateConstants::VALIDATION_DYNAMIC_FIELDS_NOT_ALLOWED,
            'status.in' => EmailTemplateConstants::VALIDATION_STATUS_IN,
            'category.required' => EmailTemplateConstants::VALIDATION_CATEGORY_IN,
            'category.in' => EmailTemplateConstants::VALIDATION_CATEGORY_IN,
        ];
    }

    /**
     * Build a rule that only accepts variables supported by automatic notifications.
     *
     * @return Closure
     */
    private function supportedVariablesRule(): Closure
    {
        return static function (string $attribute, mixed $value, Closure $fail): void {
            preg_match_all(EmailTemplateConstants::VARIABLE_PATTERN, (string)$value, $matches);
            $unknown = array_diff(
                array_unique($matches[1]),
                array_keys(CenterNotificationSettingConstants::allowedVariables())
            );

            if (!empty($unknown)) {
                $fail(sprintf(
                    EmailTemplateConstants::VALIDATION_UNKNOWN_VARIABLES,
                    implode(', ', array_map(static fn (string $name): string => '{{' . $name . '}}', $unknown))
                ));
            }
        };
    }
}
