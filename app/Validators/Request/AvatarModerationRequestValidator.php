<?php

namespace App\Validators\Request;

use Illuminate\Http\Request;

class AvatarModerationRequestValidator
{
    /**
     * Validate an avatar moderation action.
     *
     * @param Request $request
     * @param bool $requireReason
     *
     * @return array
     */
    public function validateAction(Request $request, bool $requireReason = false): array
    {
        $rules = [
            'type' => 'required|in:sv,gv',
            'id' => 'required|string',
        ];

        if ($requireReason) {
            $rules['reason'] = 'required|string|max:255';
        }

        return $request->validate($rules);
    }
}
