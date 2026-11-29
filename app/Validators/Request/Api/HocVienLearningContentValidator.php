<?php

namespace App\Validators\Request\Api;

use App\Constants\HocVienLearningContentConstants;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class HocVienLearningContentValidator
{
    /**
     * Validate a single-use document preview ticket.
     *
     * @param Request $request
     *
     * @throws HttpResponseException
     *
     * @return array
     */
    public function validatePreviewTicket(Request $request): array
    {
        $validator = Validator::make($request->request->all(), ['ticket' => 'required|string|size:64|regex:/^[A-Za-z0-9]+$/']);

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json([
                'success' => false, 'code' => 'PREVIEW_REQUEST_INVALID', 'message' => 'Yêu cầu mở tài liệu không hợp lệ. Vui lòng mở lại từ ứng dụng.',
            ], 422, ['Cache-Control' => 'private, no-store', 'Referrer-Policy' => 'no-referrer']));
        }

        return $validator->validated();
    }

    /**
     * Validate playback checkpoints without trusting client elapsed time.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validatePlayback(Request $request): array
    {
        return Validator::make($request->all(), [
            'position_seconds' => 'required|numeric|min:0|max:86400',
            'ended' => 'sometimes|boolean',
        ])->validate();
    }

    /**
     * Validate a manual completion request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateCompletion(Request $request): array
    {
        return Validator::make($request->all(), ['completed' => 'sometimes|required|boolean'])->validate();
    }

    /**
     * Validate a learning content list request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateList(Request $request): array
    {
        return Validator::make($request->query(), [
            'type' => 'nullable|string|max:50',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:' . HocVienLearningContentConstants::MAX_PER_PAGE,
        ])->validate();
    }
}
