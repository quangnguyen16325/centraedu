<?php

namespace App\Constants;

class CenterProgramVersionConstants
{
    public const TAB_LABEL = 'Phiên bản';
    public const HISTORY_CURRENT = 'current';
    public const HISTORY_LATEST = 'latest';
    public const HISTORY_PREVIOUS = 'previous';
    public const HISTORY_DRAFT = 'draft';
    public const ACTION_SAVE_DRAFT = 'save_draft';
    public const ACTION_SAVE_CURRENT = 'save_current';
    public const ACTION_SAVE_PROGRAM = 'save_program';
    public const ACTION_NEW_VERSION = 'new_version';
    public const SYNC_MODE_PRESERVE = 'preserve_history';
    public const SYNC_MODE_RESTART = 'restart_learning';
    public const SYNC_STATUS_PROCESSING = 'processing';
    public const SYNC_STATUS_COMPLETED = 'completed';
    public const SYNC_STATUS_PARTIAL = 'partial';
    public const SYNC_STATUS_FAILED = 'failed';
    public const DATETIME_FORMAT = 'd/m/Y H:i';
}
