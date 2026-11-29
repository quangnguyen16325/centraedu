<?php

namespace App\Constants;

class CenterUserRoleConstants
{
    public const ROLE_ADMIN = 'trungtam_admin';
    public const ROLE_CTV = 'trungtam_ctv';
    public const ROLE_COVAN = 'trungtam_covan';

    public const CTV_DENIED_PATHS = [
        'admincp/center/bao-cao/tai-khoan',
        'admincp/center/bao-cao/ai-insights',
    ];

    public const CTV_ALLOWED_PATH_PREFIXES = [
        'admincp/center/hoc-vien',
        'admincp/center/duyet-ho-so',
        'admincp/center/lop-hoc',
        'admincp/center/tkb',
        'admincp/center/online',
        'admincp/center/lich-day',
        'admincp/center/classroom',
        'admincp/center/recordings',
        'admincp/center/diem-danh',
        'admincp/center/cho-xep-lop',
        'admincp/center/don-nghi',
        'admincp/center/don-nghi-gv',
        'admincp/center/vao-muon',
        'admincp/center/danh-gia',
        'admincp/center/bao-luu',
        'admincp/center/bao-cao',
        'admincp/center/export',
        'admincp/center/api/hocphan-list',
        'admincp/center/api/search-sv',
        'admincp/center/api/content-preview',
        'admincp/center/sinh-vien/them-nhanh',
        'admincp/center/giang-vien/check',
        'admincp/center/session',
    ];

    public const MENTOR_ALLOWED_PATH_PREFIXES = [
        'admincp/center/hoc-vien',
        'admincp/center/api/search-sv',
        'admincp/center/export/students',
        'admincp/center/bao-cao/tt-hoc-vien',
        'admincp/center/bao-cao/kq-hoc-tap',
        'admincp/center/bao-cao/tien-do-hv',
        'admincp/center/bao-cao/ls-hoc-tap',
    ];

    public const MENTOR_DENIED_PATHS = [
        'admincp/center/hoc-vien/them-moi',
        'admincp/center/hoc-vien/store',
        'admincp/center/hoc-vien/import',
    ];

    /**
     * Get available center roles with labels.
     *
     * @return array
     */
    public static function getRoles(): array
    {
        return [
            self::ROLE_ADMIN => 'Phòng Đào tạo (Admin)',
            self::ROLE_CTV => 'CTV Vận hành',
            self::ROLE_COVAN => 'Cố vấn học tập',
        ];
    }

    public static function getLabel(?string $role): string
    {
        return self::getRoles()[$role] ?? 'Admin hệ thống';
    }

    /**
     * Human-readable access summary shown in the Center account menu.
     *
     * @return array<int, string>
     */
    public static function getAccessSummary(?string $role): array
    {
        return match ($role) {
            self::ROLE_CTV => [
                'Quản lý học viên, lớp và buổi học trực tuyến',
                'Xem báo cáo nghiệp vụ trung tâm',
                'Không quản lý tài khoản, phân quyền hoặc cấu hình',
            ],
            self::ROLE_COVAN => [
                'Chỉ quản lý học viên được phân công',
                'Xem thông tin và báo cáo của học viên phụ trách',
                'Không truy cập các phân hệ quản trị khác',
            ],
            self::ROLE_ADMIN => [
                'Toàn quyền quản lý phân hệ trung tâm',
                'Quản lý nhân sự, phân quyền và cấu hình',
            ],
            default => [
                'Quyền truy cập được quản lý theo tài khoản Admin hệ thống',
            ],
        };
    }

    /**
     * Get default redirect route for center role.
     *
     * @param string $role
     *
     * @return string
     */
    public static function getDefaultRoute(string $role): string
    {
        return match ($role) {
            self::ROLE_COVAN => 'ad.center.student.index',
            self::ROLE_CTV => 'ad.center.dashboard',
            default => 'ad.center.program.index',
        };
    }

    /**
     * Get default session flags array for center role.
     *
     * @param string $role
     *
     * @return array
     */
    public static function getSessionFlags(string $role): array
    {
        return [
            'emailtrungtam' => 'admin',
            'emailgv' => 'email',
            'login_role' => $role,
        ];
    }
}
