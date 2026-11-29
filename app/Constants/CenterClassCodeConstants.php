<?php

namespace App\Constants;

class CenterClassCodeConstants
{
    public const MAX_LENGTH = 50;
    public const CREATE_SUFFIX_MAX_LENGTH = 42;
    public const CREATE_SUFFIX_PATTERN = '/^[A-Za-z0-9][A-Za-z0-9_-]*$/';
    public const ACTIVE_CODE_COLUMN = 'active_ma_lop';
    public const ACTIVE_CODE_UNIQUE_INDEX = 'uq_center_lhp_active_code';
    public const DUPLICATE_ENTRY_ERROR_CODE = 1062;
}
