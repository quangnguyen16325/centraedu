<?php

namespace App\Constants;

class CenterMeetingAccessConstants
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_TEACHER = 'teacher';
    public const ROLE_STUDENT = 'student';
    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_TEACHER,
        self::ROLE_STUDENT,
    ];
    public const JOIN_MODE_EXTERNAL_URL = 'external_url';
    public const MANAGER_ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_TEACHER,
    ];
}
