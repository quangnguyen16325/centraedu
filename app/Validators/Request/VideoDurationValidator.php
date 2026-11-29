<?php

namespace App\Validators\Request;

use Illuminate\Http\Request;

class VideoDurationValidator
{
    /**
     * Validate the cursor for a bounded metadata repair request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateRepair(Request $request): array
    {
        return $request->validate([
            'after_id' => ['required', 'integer', 'min:0'],
        ]);
    }

    /**
     * Validate duration metadata with its original video source.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validate(Request $request): array
    {
        return $request->validate([
            'duration_seconds' => ['required', 'integer', 'min:1', 'max:604800'],
            'source_url' => ['required', 'string', 'max:2000'],
        ]);
    }

    /**
     * Validate optional metadata supplied while editing a video.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateMetadata(Request $request): array
    {
        return $request->validate([
            'duration_seconds' => ['nullable', 'integer', 'min:0', 'max:604800'],
            'duration_source_url' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
