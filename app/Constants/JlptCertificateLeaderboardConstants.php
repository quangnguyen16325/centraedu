<?php

namespace App\Constants;

class JlptCertificateLeaderboardConstants
{
    public const CERT_COUNT_BONUS = 10;
    public const DATE_FORMAT = 'd/m/Y';
    public const VARIANT = 'certificate';
    public const TAB_KEY = 'certificate-leaderboard';
    public const HAS_ROWS_KEY = 'has_certificates';

    public const MESSAGE_NOT_JLPT = 'Bảng xếp hạng chứng chỉ chỉ áp dụng cho lớp JLPT.';
    public const MESSAGE_NO_CERTIFICATES = 'Chưa có học viên đạt chứng chỉ.';
    public const MESSAGE_LOAD_ERROR = 'Không thể tải bảng xếp hạng chứng chỉ. Vui lòng thử lại.';
    public const MESSAGE_LOADING = 'Đang tải bảng xếp hạng chứng chỉ...';

    public const TITLE = 'Bảng xếp hạng chứng chỉ';
    public const COL_TYPE = 'Loại chứng chỉ';
    public const COL_TITLE = 'Chứng chỉ';
    public const COL_DATE = 'Ngày cấp';
}
