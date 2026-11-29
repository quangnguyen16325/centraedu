<?php

namespace App\Validators\Request;

use App\Constants\ZoomRecordingModeConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CenterZoomAccountValidator
{
    /**
     * Validate Zoom account form input.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStore(Request $request): array
    {
        $secretRules = $request->filled('id')
            ? ['nullable', 'string', 'max:255']
            : ['required', 'string', 'max:255'];

        return Validator::make($request->all(), [
            'id' => ['nullable', 'integer', 'exists:table_center_zoom_accounts,id'],
            'ten' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'account_id' => ['required', 'string', 'max:100'],
            'client_id' => ['required', 'string', 'max:100'],
            'client_secret' => $secretRules,
            'recording_mode' => ['required', Rule::in(ZoomRecordingModeConstants::VALUES)],
            'is_active' => ['nullable', 'boolean'],
        ])->validate();
    }
}
