<?php

namespace App\Validators\Request\Api;

use App\Constants\BbbConstants;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class BbbWebhookValidator
{
    /**
     * Validate and decode a BBB webhook request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validate(Request $request): array
    {
        $payload = Validator::make($request->all(), [
            BbbConstants::WEBHOOK_FIELD_DOMAIN => ['required', 'string', 'max:191'],
            BbbConstants::WEBHOOK_FIELD_TIMESTAMP => ['required'],
            BbbConstants::WEBHOOK_FIELD_EVENT => ['required', 'string', 'json', 'max:1048576'],
        ])->validate();
        $events = json_decode(
            $payload[BbbConstants::WEBHOOK_FIELD_EVENT],
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        Validator::make(['events' => $events], [
            'events' => ['required', 'array', 'min:1', 'max:100'],
            'events.*.data' => ['required', 'array'],
            'events.*.data.id' => [
                'required',
                'string',
                static function (string $attribute, mixed $value, Closure $fail): void {
                    if (!in_array($value, BbbConstants::WEBHOOK_EVENTS, true)
                        && !preg_match(BbbConstants::WEBHOOK_RAP_EVENT_PATTERN, (string)$value)) {
                        $fail('Unsupported BigBlueButton webhook event.');
                    }
                },
            ],
            'events.*.data.attributes' => ['required', 'array'],
            'events.*.data.attributes.meeting' => ['required', 'array'],
            'events.*.data.attributes.meeting.external-meeting-id' => ['required', 'string', 'max:191'],
            'events.*.data.attributes.user' => ['nullable', 'array'],
            'events.*.data.attributes.user.internal-user-id' => ['nullable', 'string', 'max:191'],
            'events.*.data.attributes.user.external-user-id' => ['nullable', 'string', 'max:191'],
            'events.*.data.attributes.user.name' => ['nullable', 'string', 'max:191'],
            'events.*.data.attributes.user.role' => ['nullable', 'string', 'max:50'],
            'events.*.data.event.ts' => ['nullable', 'numeric'],
        ])->validate();

        return [
            'domain' => $payload[BbbConstants::WEBHOOK_FIELD_DOMAIN],
            'timestamp' => $payload[BbbConstants::WEBHOOK_FIELD_TIMESTAMP],
            'events' => $events,
        ];
    }
}
