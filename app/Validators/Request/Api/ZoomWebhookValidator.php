<?php

namespace App\Validators\Request\Api;

use App\Constants\ZoomMeetingConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ZoomWebhookValidator
{
    /**
     * Validate a Zoom webhook payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validate(Request $request): array
    {
        $payload = $request->all();
        $event = $payload['event'] ?? null;

        if (ZoomMeetingConstants::WEBHOOK_EVENT_URL_VALIDATION === $event) {
            return Validator::make($payload, [
                'event' => ['required', Rule::in([ZoomMeetingConstants::WEBHOOK_EVENT_URL_VALIDATION])],
                'payload.plainToken' => ['required', 'string', 'max:191'],
            ])->validate();
        }

        $rules = [
            'event' => ['required', 'string', 'max:100'],
            'payload.account_id' => ['nullable', 'string', 'max:191'],
            'payload.object' => ['required', 'array'],
            'payload.object.id' => ['required'],
            'payload.object.uuid' => ['nullable', 'string', 'max:191'],
        ];

        if (ZoomMeetingConstants::WEBHOOK_EVENT_MEETING_STARTED === $event) {
            $rules['payload.object.start_time'] = ['nullable', 'date'];
        }

        if (ZoomMeetingConstants::WEBHOOK_EVENT_MEETING_ENDED === $event) {
            $rules['payload.object.start_time'] = ['nullable', 'date'];
            $rules['payload.object.end_time'] = ['nullable', 'date'];
        }

        if (in_array($event, [
            ZoomMeetingConstants::WEBHOOK_EVENT_PARTICIPANT_JOINED,
            ZoomMeetingConstants::WEBHOOK_EVENT_PARTICIPANT_LEFT,
        ], true)) {
            $rules['payload.object.participant'] = ['required', 'array'];
            $rules['payload.object.participant.id'] = ['nullable', 'string', 'max:191'];
            $rules['payload.object.participant.user_id'] = ['nullable', 'string', 'max:191'];
            $rules['payload.object.participant.participant_id'] = ['nullable', 'string', 'max:191'];
            $rules['payload.object.participant.participant_uuid'] = ['nullable', 'string', 'max:191'];
            $rules['payload.object.participant.participant_user_id'] = ['nullable', 'string', 'max:191'];
            $rules['payload.object.participant.registrant_id'] = ['nullable', 'string', 'max:191'];
            $rules['payload.object.participant.customer_key'] = ['nullable', 'string', 'max:191'];
            $rules['payload.object.participant.email'] = ['nullable', 'string', 'max:191'];
            $rules['payload.object.participant.user_email'] = ['nullable', 'string', 'max:191'];
            $rules['payload.object.participant.user_name'] = ['nullable', 'string', 'max:255'];
            $rules['payload.object.participant.participant_name'] = ['nullable', 'string', 'max:255'];
            $rules['payload.object.participant.name'] = ['nullable', 'string', 'max:255'];
            $rules['payload.object.participant.join_time'] = ['nullable', 'date'];
            $rules['payload.object.participant.leave_time'] = ['nullable', 'date'];
            $rules['payload.object.participant.date_time'] = ['nullable', 'date'];
        }

        if (ZoomMeetingConstants::WEBHOOK_EVENT_RECORDING_COMPLETED === $event) {
            $rules['payload.object.recording_files'] = ['required', 'array', 'max:100'];
            $rules['payload.object.recording_files.*.id'] = ['required', 'string', 'max:191'];
            $rules['payload.object.recording_files.*.file_type'] = ['required', 'string', 'max:20'];
            $rules['payload.object.recording_files.*.status'] = ['nullable', 'string', 'max:30'];
            $rules['payload.object.recording_files.*.play_url'] = ['nullable', 'url', 'max:2048'];
            $rules['payload.object.recording_files.*.file_size'] = ['nullable', 'integer', 'min:0'];
            $rules['payload.object.recording_files.*.recording_start'] = ['nullable', 'date'];
            $rules['payload.object.recording_files.*.recording_end'] = ['nullable', 'date'];
        }

        return Validator::make($payload, $rules)->validate();
    }
}
