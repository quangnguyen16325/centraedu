<?php

namespace App\Constants;

class CenterStudentTagConstants
{
    public const TABLE = 'table_center_sv_tags';

    public const TAG_WEAK = 'yeu';

    public const TAG_MANY_ABSENCES = 'nghi_nhieu';

    public const TAG_COURSE_ENDING = 'sap_ket_thuc';

    public const TAGS = [
        self::TAG_WEAK,
        self::TAG_MANY_ABSENCES,
        self::TAG_COURSE_ENDING,
    ];

    public const TAG_LABELS = [
        self::TAG_WEAK => 'Yếu',
        self::TAG_MANY_ABSENCES => 'Nghỉ nhiều',
        self::TAG_COURSE_ENDING => 'Sắp kết thúc khóa',
    ];

    public const TAG_COLORS = [
        self::TAG_WEAK => ['bg' => '#fef3c7', 'color' => '#b45309'],
        self::TAG_MANY_ABSENCES => ['bg' => '#fee2e2', 'color' => '#b91c1c'],
        self::TAG_COURSE_ENDING => ['bg' => '#dbeafe', 'color' => '#1d4ed8'],
    ];

    public const PANEL_TITLE = 'Học viên cần lưu ý';

    public const EMPTY_ATTENTION_LIST = 'Không có học viên cần lưu ý.';

    public const FLASH_UPDATED = 'Đã cập nhật tag học viên.';

    public const FLASH_NOT_ENROLLED = 'Học viên không thuộc lớp này.';

    public const VALIDATION_TAG_REQUIRED = 'Vui lòng chọn tag.';

    public const VALIDATION_TAG_IN = 'Tag không hợp lệ.';

    public const VALIDATION_MASV_REQUIRED = 'Vui lòng chọn học viên.';

    public const VALIDATION_CLASS_REQUIRED = 'Vui lòng chọn lớp.';

    public const ROUTE_CLASS_TOGGLE = 'ad.center.lhp.student_tag.toggle';

    public const ROUTE_STUDENT_TOGGLE = 'ad.center.student.tag.toggle';
}
