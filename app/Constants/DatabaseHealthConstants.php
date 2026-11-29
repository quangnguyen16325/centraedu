<?php

namespace App\Constants;

class DatabaseHealthConstants
{
    public const STATE_FILE = 'app/ops/database-health.json';

    public const ALERT_AFTER_FAILURES = 2;
    public const REMIND_EVERY_MINUTES = 10;
    public const SLOW_REMIND_AFTER_MINUTES = 30;
    public const SLOW_REMIND_EVERY_MINUTES = 30;

    public const EVENT_ALERT = 'alert';
    public const EVENT_RECOVERY = 'recovery';
}
