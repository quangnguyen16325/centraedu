<?php

namespace App\Validators\Request;

use App\Constants\CenterNotificationSettingConstants;
use App\Constants\EmailTemplateConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\ValidationException;

class NotificationSettingValidator
{
    /**
     * Validate the settings matrix submitted from the settings page.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateUpdate(Request $request): array
    {
        $rules = ['settings' => ['nullable', 'array']];

        foreach (CenterNotificationSettingConstants::EVENTS as $event) {
            foreach (CenterNotificationSettingConstants::recipientsForEvent($event) as $recipient) {
                $prefix = "settings.{$event}.{$recipient}";
                $rules["{$prefix}.in_app"] = ['nullable', 'boolean'];
                $rules["{$prefix}.email"] = ['nullable', 'boolean'];
                $rules["{$prefix}.email_template_id"] = ['nullable', 'integer', $this->systemTemplateRule()];
            }
        }

        return Validator::make($request->all(), $rules, [
            'settings.*.*.email_template_id.integer' => CenterNotificationSettingConstants::MESSAGE_TEMPLATE_INVALID,
            'settings.*.*.email_template_id.exists' => CenterNotificationSettingConstants::MESSAGE_TEMPLATE_INVALID,
        ])->validate();
    }

    /**
     * Validate a test email request for one setting.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateTestRequest(Request $request): array
    {
        return Validator::make($request->all(), [
            'event' => ['required', Rule::in(CenterNotificationSettingConstants::EVENTS)],
            'recipient' => ['required', Rule::in(CenterNotificationSettingConstants::RECIPIENTS)],
            'email' => ['required', 'email', 'max:255'],
            'email_template_id' => ['nullable', 'integer', $this->systemTemplateRule()],
        ], [
            'email.required' => 'Vui lòng nhập email nhận thử.',
            'email.email' => 'Email nhận thử không đúng định dạng.',
            'email_template_id.exists' => CenterNotificationSettingConstants::MESSAGE_TEMPLATE_INVALID,
        ])->validate();
    }

    /**
     * Build the rule that accepts only active system templates.
     *
     * @return Exists
     */
    private function systemTemplateRule(): Exists
    {
        return Rule::exists(EmailTemplateConstants::TABLE, 'id')
            ->where('category', EmailTemplateConstants::CATEGORY_SYSTEM)
            ->where('status', EmailTemplateConstants::STATUS_ACTIVE);
    }
}
