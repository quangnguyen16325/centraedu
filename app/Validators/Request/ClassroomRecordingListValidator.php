<?php

namespace App\Validators\Request;

use App\Constants\CenterClassroomRecordingConstants;
use App\Constants\MeetingPlatformConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ClassroomRecordingListValidator
{
    /**
     * Validate classroom recording list filters.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array<string, mixed>
     */
    public function validate(Request $request): array
    {
        return Validator::make($request->query(), [
            'class' => ['nullable', 'integer', 'min:1'],
            'platform' => [
                'nullable',
                Rule::in(MeetingPlatformConstants::SUPPORTED_ONLINE_PLATFORMS),
            ],
            'source' => [
                'nullable',
                Rule::in(CenterClassroomRecordingConstants::SOURCES),
            ],
            'provider' => [
                'nullable',
                Rule::in(CenterClassroomRecordingConstants::STORAGE_PROVIDERS),
            ],
            'status' => [
                'nullable',
                Rule::in(CenterClassroomRecordingConstants::STATUSES),
            ],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'keyword' => ['nullable', 'string', 'max:100'],
        ])->validate();
    }
}
