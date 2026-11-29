<?php

namespace App\Constants;

class CenterCompanyConstants
{
    public const ROUTE_INDEX = 'ad.center.doanhnghiep';
    public const ROUTE_STORE = 'ad.center.doanhnghiep.store';
    public const ROUTE_UPDATE = 'ad.center.doanhnghiep.update';
    public const ROUTE_DESTROY = 'ad.center.doanhnghiep.destroy';

    public const DEFAULT_PER_PAGE = 12;
    public const ALLOWED_PER_PAGES = [12, 24, 48];
    public const SEARCH_MAX_LENGTH = 255;

    public const FLASH_CREATED = 'Đã thêm doanh nghiệp thành công.';
    public const FLASH_UPDATED = 'Đã cập nhật thông tin doanh nghiệp.';
    public const FLASH_DELETED = 'Đã xóa doanh nghiệp.';
    public const EMPTY_MESSAGE = 'Chưa có doanh nghiệp phù hợp với bộ lọc.';
}
