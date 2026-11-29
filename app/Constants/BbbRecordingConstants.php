<?php

namespace App\Constants;

class BbbRecordingConstants
{
    public const CALLBACK_SIGNATURE_HEADER = 'X-BBB-Callback-Signature';
    public const SIGNATURE_ALGORITHM = 'sha256';
    public const SIGNATURE_PATTERN = '/\A[a-f0-9]{64}\z/';
    public const STATUS_READY = 'ready';
    public const STATUS_FAILED = 'failed';
    public const ALLOWED_CALLBACK_STATUSES = [
        self::STATUS_READY,
        self::STATUS_FAILED,
    ];
    public const FIELD_EVENT_ID = 'event_id';
    public const FIELD_MEETING_ID = 'meeting_id';
    public const FIELD_RECORDING_ID = 'recording_id';
    public const FIELD_FILE_ID = 'file_id';
    public const FIELD_FILE_URL = 'file_url';
    public const FIELD_PLAYBACK_URL = 'playback_url';
    public const FIELD_FILENAME = 'filename';
    public const FIELD_SIZE_BYTES = 'size_bytes';
    public const FIELD_DURATION_SECONDS = 'duration_seconds';
    public const FIELD_FORMAT = 'format';
    public const FIELD_STATUS = 'status';
    public const FIELD_ERROR_MESSAGE = 'error_message';
    public const MEETING_ID_PATTERN = '/\A' . BbbConstants::MEETING_ID_PREFIX . '(\d+)\z/';

    public const STAGE_BBB_PROCESSING = 'bbb_processing';
    public const STAGE_UPLOADING = 'uploading';
    public const STAGE_LABELS = [
        self::STAGE_BBB_PROCESSING => 'BBB đang xử lý bản ghi',
        self::STAGE_UPLOADING => 'Đang tải lên Google Drive',
    ];
    public const PENDING_EXPIRE_HOURS = 6;
    public const STUCK_GRACE_MINUTES = 60;
    public const FAILED_ALERT_HOURS = 24;
    public const EXPIRED_MESSAGE = 'Không nhận được bản ghi sau 6 giờ. Kiểm tra BBB và tiến trình đồng bộ recording.';
}
