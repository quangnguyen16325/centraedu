<?php

namespace App\Constants;

class EntranceTestResultConstants
{
    public const ATTEMPT_STATUSES = [
        CenterLeadConstants::ATTEMPT_STATUS_SUBMITTED,
        CenterLeadConstants::ATTEMPT_STATUS_GRADED,
    ];

    public const ROUTE_INDEX = 'ad.center.kqdauvao.index';

    public const ROUTE_EXPORT_ALL = 'ad.center.kqdauvao.export_all';

    public const ROUTE_EXPORT_NEW_CONTACTS = 'ad.center.kqdauvao.export_new_contacts';

    public const ROUTE_DETAIL = 'ad.center.kqdauvao.detail';

    public const VIEW_INDEX = 'trungtam.kqdauvao.index';

    public const DETAIL_PAGE_TITLE = 'Chi tiết kết quả kiểm tra đầu vào';

    public const DETAIL_PAGE_SUBTITLE = 'Xem thông tin thí sinh và phản hồi theo từng câu hỏi.';

    public const EXPORT_ALL = 'all';

    public const EXPORT_NEW_CONTACTS = 'new_contacts';

    public const EXPORT_ALL_HEADINGS = [
        'STT',
        'Họ và tên',
        'Email',
        'Số điện thoại',
        'Đề thi',
        'Thời gian thi',
        'Thời điểm nộp',
        'Điểm thi',
    ];

    public const EXPORT_NEW_CONTACT_HEADINGS = [
        'STT',
        'Họ và tên',
        'Email',
        'Số điện thoại',
        'Đề thi gần nhất',
        'Thời điểm thi',
        'Điểm thi',
    ];
}
