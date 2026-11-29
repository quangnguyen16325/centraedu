<?php

namespace App\Constants;

class BbbOpsConstants
{
    public const TABLE = 'table_center_bbb_ops_check';

    public const CHECK_BBB_API = 'bbb_api';
    public const CHECK_SCALELITE_ADMIN = 'scalelite_admin';
    public const CHECK_SCALELITE_CAPACITY = 'scalelite_capacity';
    public const CHECK_RECORDING_PIPELINE = 'recording_pipeline';
    public const CHECK_SERVER_PREFIX = 'server:';

    public const STATUS_OK = 'ok';
    public const STATUS_FAIL = 'fail';
    public const STATUS_SKIPPED = 'skipped';

    public const EVENT_ALERT = 'alert';
    public const EVENT_RECOVERY = 'recovery';

    public const ALERT_AFTER_FAILURES = 2;

    public const SERVER_STATE_ENABLED = 'enabled';
    public const SERVER_STATE_CORDONED = 'cordoned';
    public const SERVER_STATE_DISABLED = 'disabled';
    public const SERVER_ONLINE = 'online';

    public const ACTION_ENABLE = 'enable';
    public const ACTION_CORDON = 'cordon';
    public const ACTION_DISABLE = 'disable';
    public const ACTIONS = [
        self::ACTION_ENABLE,
        self::ACTION_CORDON,
        self::ACTION_DISABLE,
    ];

    public const SCALELITE_GET_SERVERS = 'getServers';
    public const SCALELITE_GET_SERVER_INFO = 'getServerInfo';
    public const SCALELITE_UPDATE_SERVER = 'updateServer';
}
