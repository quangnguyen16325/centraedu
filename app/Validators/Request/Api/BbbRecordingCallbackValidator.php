<?php

namespace App\Validators\Request\Api;

use App\Constants\BbbRecordingConstants;
use App\Constants\CenterClassroomRecordingConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BbbRecordingCallbackValidator
{
    /**
     * Validate a BigBlueButton recording callback.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array<string, mixed>
     */
    public function validate(Request $request): array
    {
        return Validator::make($request->all(), [
            BbbRecordingConstants::FIELD_EVENT_ID => ['required', 'string', 'max:191'],
            BbbRecordingConstants::FIELD_MEETING_ID => [
                'required',
                'string',
                'max:191',
                'regex:' . BbbRecordingConstants::MEETING_ID_PATTERN,
            ],
            BbbRecordingConstants::FIELD_RECORDING_ID => ['required', 'string', 'max:191'],
            BbbRecordingConstants::FIELD_FILE_ID => [
                'nullable',
                'required_if:' . BbbRecordingConstants::FIELD_STATUS . ',' . BbbRecordingConstants::STATUS_READY,
                'string',
                'max:255',
            ],
            BbbRecordingConstants::FIELD_FILE_URL => [
                'nullable',
                'required_if:' . BbbRecordingConstants::FIELD_STATUS . ',' . BbbRecordingConstants::STATUS_READY,
                'url',
                'starts_with:https://',
                'max:2048',
            ],
            BbbRecordingConstants::FIELD_PLAYBACK_URL => [
                'nullable',
                'required_if:' . BbbRecordingConstants::FIELD_STATUS . ',' . BbbRecordingConstants::STATUS_READY,
                'url',
                'starts_with:https://',
                'max:2048',
            ],
            BbbRecordingConstants::FIELD_FILENAME => ['required', 'string', 'max:255'],
            BbbRecordingConstants::FIELD_SIZE_BYTES => ['required', 'integer', 'min:0'],
            BbbRecordingConstants::FIELD_DURATION_SECONDS => ['required', 'integer', 'min:0'],
            BbbRecordingConstants::FIELD_FORMAT => [
                'required',
                Rule::in([CenterClassroomRecordingConstants::FORMAT_PRESENTATION]),
            ],
            BbbRecordingConstants::FIELD_STATUS => [
                'required',
                Rule::in(BbbRecordingConstants::ALLOWED_CALLBACK_STATUSES),
            ],
            BbbRecordingConstants::FIELD_ERROR_MESSAGE => ['nullable', 'string', 'max:1000'],
        ])->validate();
    }
}
