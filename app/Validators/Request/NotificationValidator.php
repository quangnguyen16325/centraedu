<?php

namespace App\Validators\Request;

use App\Constants\CenterNotificationConstants;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class NotificationValidator
{
    /**
     * Validate notification id from route/action.
     *
     * @param mixed $notificationId
     *
     * @throws ValidationException
     *
     * @return int
     */
    public function validateNotificationId(mixed $notificationId): int
    {
        $validated = Validator::make(
            ['id' => $notificationId],
            ['id' => ['required', 'integer', 'min:1']]
        )->validate();

        return (int) $validated['id'];
    }

    /**
     * Validate an admin notification send request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateSendRequest(Request $request): array
    {
        $validated = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'loai' => ['nullable', 'string', Rule::in(array_keys(CenterNotificationConstants::TYPE_LABELS))],
            'target' => ['required', 'string', Rule::in(CenterNotificationConstants::ADMIN_NOTIFICATION_TARGETS)],
            'center_lhp_id' => ['nullable', 'integer', 'min:1'],
            'masv' => ['nullable', 'string', 'max:100'],
            'gv_id' => ['nullable', 'integer', 'min:1'],
            'channel_web' => ['nullable', 'boolean'],
            'channel_email' => ['nullable', 'boolean'],
            'channel_app' => ['nullable', 'boolean'],
            'email_template_id' => ['nullable', 'required_if:channel_email,1', 'integer', 'min:1'],
            'show_as_popup' => ['nullable', 'boolean'],
            'popup_starts_at' => ['nullable', 'required_if:show_as_popup,1', 'date'],
            'popup_ends_at' => ['nullable', 'date', 'after:popup_starts_at'],
            'channel_zalo' => ['prohibited'],
            'dn_id' => ['prohibited'],
        ])->validate();

        $channels = [];

        if (!empty($validated['channel_web'])) {
            $channels[] = CenterNotificationConstants::CHANNEL_WEB;
        }

        if (!empty($validated['channel_email'])) {
            $channels[] = CenterNotificationConstants::CHANNEL_EMAIL;
        }

        if (!empty($validated['channel_app'])) {
            $channels[] = CenterNotificationConstants::CHANNEL_APP;
        }

        if (empty($channels)) {
            $channels[] = CenterNotificationConstants::CHANNEL_WEB;
        }

        if (!empty($validated['show_as_popup'])
            && !in_array(CenterNotificationConstants::CHANNEL_WEB, $channels, true)) {
            $channels[] = CenterNotificationConstants::CHANNEL_WEB;
        }

        $validated['hinh_thuc'] = implode(',', $channels);

        return $validated;
    }

    /**
     * Validate a recipient count request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateRecipientCountRequest(Request $request): array
    {
        return Validator::make($request->all(), [
            'target' => ['required', 'string', Rule::in(CenterNotificationConstants::ADMIN_NOTIFICATION_TARGETS)],
            'center_lhp_id' => ['nullable', 'integer', 'min:1'],
            'masv' => ['nullable', 'string', 'max:100'],
            'gv_id' => ['nullable', 'integer', 'min:1'],
            'dn_id' => ['prohibited'],
        ])->validate();
    }

    /**
     * Validate a recipient search request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateRecipientSearchRequest(Request $request): array
    {
        return Validator::make($request->all(), [
            'type' => ['required', 'string', Rule::in(CenterNotificationConstants::RECIPIENT_SEARCH_TYPES)],
            'search' => ['nullable', 'string', 'max:100'],
        ])->validate();
    }

    /**
     * Validate a parent create request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateParentStoreRequest(Request $request): array
    {
        return Validator::make($request->all(), [
            'masv' => ['required', 'string', 'max:20'],
            'ho_ten' => ['required', 'string', 'max:100'],
            'moi_quan_he' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'dien_thoai' => ['nullable', 'string', 'max:30'],
            'zalo_uid' => ['nullable', 'string', 'max:255'],
        ])->validate();
    }

    /**
     * Validate a parent update request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateParentUpdateRequest(Request $request): array
    {
        return Validator::make($request->all(), [
            'ho_ten' => ['nullable', 'string', 'max:100'],
            'moi_quan_he' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'dien_thoai' => ['nullable', 'string', 'max:30'],
            'zalo_uid' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ])->validate();
    }

    /**
     * Validate a parent import request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return UploadedFile
     */
    public function validateParentImportRequest(Request $request): UploadedFile
    {
        $validated = Validator::make($request->all(), [
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ])->validate();

        return $validated['file'];
    }
}
