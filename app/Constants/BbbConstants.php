<?php

namespace App\Constants;

class BbbConstants
{
    public const MEETING_ID_PREFIX = 'lms-session-';
    public const ROLE_MODERATOR = 'MODERATOR';
    public const ROLE_VIEWER = 'VIEWER';
    public const ROLES = [
        self::ROLE_MODERATOR,
        self::ROLE_VIEWER,
    ];
    public const PUBLIC_GUEST_ROLE = 'guest';
    public const PUBLIC_GUEST_ID_PREFIX = 'bbb-guest-';
    public const PUBLIC_NAME_MAX_LENGTH = 100;
    public const PUBLIC_SESSION_CACHE_KEY = 'bbb_public_prejoin.v2.';
    public const PUBLIC_GUEST_IP_CACHE_PREFIX = 'bbb_public_guest_ip.v1.';
    public const PUBLIC_GUEST_MAX_PER_IP = 5;
    public const PUBLIC_GUEST_IP_WINDOW_MINUTES = 60;
    public const MEETING_LOCK_PREFIX = 'bbb_meeting_access:';
    public const MEETING_LOCK_SECONDS = 120;
    public const MEETING_LOCK_WAIT_SECONDS = 3;
    public const PARAM_GUEST = 'guest';
    public const PARAM_GUEST_POLICY = 'guestPolicy';
    public const PARAM_ALLOW_PROMOTE_GUEST = 'allowPromoteGuestToModerator';
    public const GUEST_POLICY_ACCEPT = 'ALWAYS_ACCEPT';
    public const GUEST_POLICY_APPROVAL = 'ASK_MODERATOR';
    public const CONFIG_PUBLIC_ENABLED = 'bbb_public_enabled';
    public const CONFIG_GUEST_POLICY = 'bbb_guest_policy';
    public const CONFIG_GUEST_LIMIT = 'bbb_guest_limit';
    public const DEFAULT_GUEST_LIMIT = 50;
    public const MAX_GUEST_LIMIT = 1000;
    public const PUBLIC_LINK_CONTEXT = 'bbb-public:v1:';
    public const GUEST_POLICIES = [self::GUEST_POLICY_ACCEPT, self::GUEST_POLICY_APPROVAL];
    public const API_CREATE = 'create';
    public const API_JOIN = 'join';
    public const API_END = 'end';
    public const API_IS_MEETING_RUNNING = 'isMeetingRunning';
    public const API_GET_RECORDINGS = 'getRecordings';
    public const API_GET_MEETING_INFO = 'getMeetingInfo';
    public const API_GET_MEETINGS = 'getMeetings';
    public const PARAM_MEETING_ID = 'meetingID';
    public const PARAM_MEETING_NAME = 'name';
    public const PARAM_FULL_NAME = 'fullName';
    public const PARAM_ROLE = 'role';
    public const PARAM_USER_ID = 'userID';
    public const PARAM_CHECKSUM = 'checksum';
    public const PARAM_CREATE_TIME = 'createTime';
    public const PARAM_LOGOUT_URL = 'logoutURL';
    public const PARAM_MEETING_ENDED_URL = 'meetingEndedURL';
    public const PARAM_META_END_CALLBACK_URL = 'meta_endCallbackUrl';
    public const PARAM_RECORD = 'record';
    public const PARAM_AUTO_START_RECORDING = 'autoStartRecording';
    public const PARAM_ALLOW_START_STOP_RECORDING = 'allowStartStopRecording';
    public const CONFIG_TEACHER_CAN_STOP_RECORDING = 'gv_dung_ghi_hinh';
    public const PRESENTATION_DOCUMENT_TYPES = [
        'pdf',
        'ppt',
        'pptx',
        'doc',
        'docx',
        'xls',
        'xlsx',
        'odp',
        'odt',
        'ods',
    ];
    public const PARAM_REDIRECT = 'redirect';
    public const PARAM_STATE = 'state';
    public const RESPONSE_RETURN_CODE = 'returncode';
    public const RESPONSE_MESSAGE_KEY = 'messageKey';
    public const RESPONSE_CREATE_TIME = self::PARAM_CREATE_TIME;
    public const RESPONSE_RUNNING = 'running';
    public const RESPONSE_RECORDINGS = 'recordings';
    public const RESPONSE_RECORDING = 'recording';
    public const RESPONSE_MEETINGS = 'meetings';
    public const RESPONSE_MEETING = 'meeting';
    public const RESPONSE_TOTAL_ELEMENTS = 'totalElements';
    public const RESULT_TOTAL_ELEMENTS = 'total_elements';
    public const RETURN_CODE_SUCCESS = 'SUCCESS';
    public const MESSAGE_KEY_NOT_FOUND = 'notFound';
    public const MESSAGE_KEY_NO_MEETINGS = 'noMeetings';
    public const VALUE_TRUE = 'true';
    public const VALUE_FALSE = 'false';
    public const WEBHOOK_FIELD_DOMAIN = 'domain';
    public const WEBHOOK_FIELD_TIMESTAMP = 'timestamp';
    public const WEBHOOK_FIELD_EVENT = 'event';
    public const WEBHOOK_EVENT_MEETING_CREATED = 'meeting-created';
    public const WEBHOOK_EVENT_MEETING_ENDED = 'meeting-ended';
    public const WEBHOOK_EVENT_USER_JOINED = 'user-joined';
    public const WEBHOOK_EVENT_USER_LEFT = 'user-left';
    public const WEBHOOK_EVENT_RAP_PUBLISH_ENDED = 'rap-publish-ended';
    public const WEBHOOK_RAP_EVENT_PATTERN = '/\Arap-[a-z-]+\z/';
    public const WEBHOOK_EVENTS = [
        self::WEBHOOK_EVENT_MEETING_CREATED,
        self::WEBHOOK_EVENT_MEETING_ENDED,
        self::WEBHOOK_EVENT_USER_JOINED,
        self::WEBHOOK_EVENT_USER_LEFT,
    ];
    public const WEBHOOK_STATUS_PROCESSING = 'processing';
    public const WEBHOOK_STATUS_PROCESSED = 'processed';
    public const WEBHOOK_STATUS_FAILED = 'failed';
    public const WEBHOOK_CLAIM_TIMEOUT_MINUTES = 5;
    public const PREJOIN_DEFAULT_LOCALE = 'vi';
    public const PREJOIN_LOCALES = ['vi', 'en', 'ja'];
    public const PARAM_AUTO_JOIN_AUDIO = 'userdata-bbb_auto_join_audio';
    public const PARAM_LISTEN_ONLY_MODE = 'userdata-bbb_listen_only_mode';
    public const PARAM_SKIP_CHECK_AUDIO = 'userdata-bbb_skip_check_audio';
    public const PARAM_AUTO_SHARE_WEBCAM = 'userdata-bbb_auto_share_webcam';
    public const PARAM_SKIP_VIDEO_PREVIEW = 'userdata-bbb_skip_video_preview';
    public const PARAM_SKIP_VIDEO_PREVIEW_IF_PREVIOUS_DEVICE = 'userdata-bbb_skip_video_preview_if_previous_device';
    public const PARAM_USER_LOCALE = 'userdata-bbb_override_default_locale';
    public const PREJOIN_TOKEN_BYTES = 24;
    public const PREJOIN_TTL_MINUTES = 10;
    public const PREJOIN_RETENTION_HOURS = 24;
    public const PREJOIN_CLAIM_TIMEOUT_SECONDS = 30;
    public const PREJOIN_TOKEN_CACHE_PREFIX = 'bbb_prejoin_token:';
    public const PREJOIN_CLAIM_CACHE_PREFIX = 'bbb_prejoin_claim:';
    public const PREJOIN_STATUS_ISSUED = 'issued';
    public const PREJOIN_STATUS_JOINING = 'joining';
    public const PREJOIN_STATUS_JOINED = 'joined';
    public const DEFAULT_CHECKSUM_ALGORITHM = 'sha256';
    public const SUPPORTED_CHECKSUM_ALGORITHMS = [
        self::DEFAULT_CHECKSUM_ALGORITHM,
        'sha384',
        'sha512',
    ];
}
