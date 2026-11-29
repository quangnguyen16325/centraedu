<?php

namespace App\Constants;

class CenterCertificateConstants
{
    public const TABLE = 'table_center_certificate';

    public const TYPE_COMPLETION = 'completion';
    public const TYPE_EXCELLENCE = 'excellence';
    public const TYPE_PARTICIPATION = 'participation';

    public const TYPES = [
        self::TYPE_EXCELLENCE,
        self::TYPE_COMPLETION,
        self::TYPE_PARTICIPATION,
    ];

    public const TYPE_LABELS = [
        self::TYPE_EXCELLENCE => 'Xuất sắc',
        self::TYPE_COMPLETION => 'Hoàn thành',
        self::TYPE_PARTICIPATION => 'Tham gia',
    ];

    public const TYPE_POINTS = [
        self::TYPE_EXCELLENCE => 100,
        self::TYPE_COMPLETION => 70,
        self::TYPE_PARTICIPATION => 40,
    ];
}
