<?php

namespace App\Validators\Request;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ZoomYouTubeLivestreamValidator
{
    /**
     * Validate Zoom YouTube livestream configuration input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validate(Request $request): array
    {
        return Validator::make($request->all(), [
            'youtube_session_id' => ['nullable', 'integer', 'min:1'],
            'youtube_page_url' => ['nullable', 'url', 'max:500'],
            'youtube_rtmp_url' => ['nullable', 'url', 'max:500'],
            'youtube_stream_key' => ['nullable', 'string', 'max:1000'],
        ])->validate();
    }
}
