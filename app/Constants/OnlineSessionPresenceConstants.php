<?php

namespace App\Constants;

class OnlineSessionPresenceConstants
{
    public const CACHE_PREFIX = 'online_presence:v1:';
    public const CACHE_SECONDS = 30;
    public const LOCK_SECONDS = 8;
    public const REQUEST_SECONDS = 3;
    public const STATE_LIVE = 'live';
    public const STATE_EMPTY = 'empty';
    public const STATE_UNKNOWN = 'unknown';
}
