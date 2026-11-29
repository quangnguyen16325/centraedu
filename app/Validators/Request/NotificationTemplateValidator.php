<?php

namespace App\Validators\Request;

use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationTemplateConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class NotificationTemplateValidator
{
    /**
     * Validate a notification template create or update request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateSaveRequest(Request $request): array
    {
        return Validator::make($this->normalize($request), [
            'template_name' => ['required', 'string', 'max:' . CenterNotificationTemplateConstants::NAME_MAX_LENGTH],
            'template_title' => ['required', 'string', 'max:' . CenterNotificationTemplateConstants::TITLE_MAX_LENGTH],
            'template_content' => ['required', 'string', 'max:' . CenterNotificationTemplateConstants::CONTENT_MAX_LENGTH],
            'template_loai' => ['required', 'string', Rule::in(array_keys(CenterNotificationConstants::TYPE_LABELS))],
            'template_default_target' => [
                'nullable',
                'string',
                Rule::in(array_column(CenterNotificationConstants::TARGET_MODAL_OPTIONS, 'value')),
            ],
        ], CenterNotificationTemplateConstants::VALIDATION_MESSAGES)
            ->validateWithBag(CenterNotificationTemplateConstants::ERROR_BAG);
    }

    /**
     * Trim text inputs and turn empty optional values into null.
     *
     * @param Request $request
     *
     * @return array
     */
    private function normalize(Request $request): array
    {
        $data = $request->only([
            'template_name',
            'template_title',
            'template_content',
            'template_loai',
            'template_default_target',
        ]);

        foreach ($data as $field => $value) {
            if (is_string($value)) {
                $value = trim($value);
                $data[$field] = '' === $value ? null : $value;
            }
        }

        return $data;
    }
}
