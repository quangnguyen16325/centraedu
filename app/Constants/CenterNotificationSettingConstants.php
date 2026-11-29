<?php

namespace App\Constants;

class CenterNotificationSettingConstants
{
    public const TABLE = 'table_center_notification_settings';
    public const SEED_CREATED_BY = 'system:a3125';

    public const EVENT_ONLINE_CLASS = 'online_class';
    public const EVENT_ACCOUNT = 'account';
    public const EVENT_COURSE_CLASS = 'course_class';
    public const EVENT_EXAM = 'exam';
    public const EVENT_CERTIFICATE = 'certificate';
    public const EVENT_CLASS_REMINDER = 'class_reminder';
    public const EVENT_CLASS_EXPIRING = 'class_expiring';
    public const EVENT_EXAM_REMINDER = 'exam_reminder';
    public const EVENT_EXAM_COMPLETED = 'exam_completed';

    public const EVENTS = [
        self::EVENT_ONLINE_CLASS,
        self::EVENT_ACCOUNT,
        self::EVENT_COURSE_CLASS,
        self::EVENT_EXAM,
        self::EVENT_CERTIFICATE,
        self::EVENT_CLASS_REMINDER,
        self::EVENT_CLASS_EXPIRING,
        self::EVENT_EXAM_REMINDER,
        self::EVENT_EXAM_COMPLETED,
    ];

    public const EVENT_LABELS = [
        self::EVENT_ONLINE_CLASS => 'Gửi thông báo về Lớp trực tuyến',
        self::EVENT_ACCOUNT => 'Gửi thông báo về Tài khoản',
        self::EVENT_COURSE_CLASS => 'Gửi thông báo về Khóa học, lớp học',
        self::EVENT_EXAM => 'Gửi thông báo về Bài thi',
        self::EVENT_CERTIFICATE => 'Gửi thông báo về Chứng chỉ',
        self::EVENT_CLASS_REMINDER => 'Nhắc lịch học',
        self::EVENT_CLASS_EXPIRING => 'Lớp sắp hết hạn',
        self::EVENT_EXAM_REMINDER => 'Học viên chưa làm bài thi',
        self::EVENT_EXAM_COMPLETED => 'Học viên hoàn thành bài thi',
    ];

    public const EVENT_ICONS = [
        self::EVENT_ONLINE_CLASS => 'fa-video-camera',
        self::EVENT_ACCOUNT => 'fa-user-circle-o',
        self::EVENT_COURSE_CLASS => 'fa-graduation-cap',
        self::EVENT_EXAM => 'fa-pencil-square-o',
        self::EVENT_CERTIFICATE => 'fa-certificate',
        self::EVENT_CLASS_REMINDER => 'fa-clock-o',
        self::EVENT_CLASS_EXPIRING => 'fa-hourglass-half',
        self::EVENT_EXAM_REMINDER => 'fa-exclamation-circle',
        self::EVENT_EXAM_COMPLETED => 'fa-check-circle',
    ];

    public const RECIPIENT_STUDENT = 'student';
    public const RECIPIENT_TEACHER = 'teacher';

    public const RECIPIENTS = [
        self::RECIPIENT_STUDENT,
        self::RECIPIENT_TEACHER,
    ];

    public const STUDENT_ONLY_EVENTS = [
        self::EVENT_CLASS_REMINDER,
        self::EVENT_CLASS_EXPIRING,
        self::EVENT_EXAM_REMINDER,
        self::EVENT_EXAM_COMPLETED,
    ];

    public const RECIPIENT_LABELS = [
        self::RECIPIENT_STUDENT => 'Học viên',
        self::RECIPIENT_TEACHER => 'Giáo viên',
    ];

    public const RECIPIENT_FALLBACK_NAMES = [
        self::RECIPIENT_STUDENT => 'Quý học viên',
        self::RECIPIENT_TEACHER => 'Quý Thầy/Cô',
    ];

    public const TRIGGER_DESCRIPTIONS = [
        self::EVENT_ONLINE_CLASS => [
            self::RECIPIENT_STUDENT => 'Khi Trung tâm tạo buổi học trực tuyến mới cho lớp của học viên.',
            self::RECIPIENT_TEACHER => 'Khi giáo viên được xếp buổi dạy trực tuyến mới.',
        ],
        self::EVENT_ACCOUNT => [
            self::RECIPIENT_STUDENT => 'Khi tạo tài khoản học viên: gửi thông tin đăng nhập.',
            self::RECIPIENT_TEACHER => 'Khi tạo tài khoản giáo viên mới: gửi thông tin đăng nhập.',
        ],
        self::EVENT_COURSE_CLASS => [
            self::RECIPIENT_STUDENT => 'Duyệt đơn xin nghỉ học, thông báo hoãn học và lịch học bù của lớp.',
            self::RECIPIENT_TEACHER => 'Duyệt / từ chối đơn báo nghỉ và lịch dạy bù.',
        ],
        self::EVENT_EXAM => [
            self::RECIPIENT_STUDENT => 'Khi lớp của học viên có suất thi cuối học phần mới (bài thi đã xuất bản).',
            self::RECIPIENT_TEACHER => 'Khi lớp của giáo viên có suất thi cuối học phần mới.',
        ],
        self::EVENT_CERTIFICATE => [
            self::RECIPIENT_STUDENT => 'Khi học viên được cấp chứng chỉ.',
            self::RECIPIENT_TEACHER => 'Khi học viên trong lớp của giáo viên được cấp chứng chỉ.',
        ],
        self::EVENT_CLASS_REMINDER => [
            self::RECIPIENT_STUDENT => 'Trước giờ bắt đầu buổi học 1 tiếng (buổi trực tuyến và trực tiếp).',
        ],
        self::EVENT_CLASS_EXPIRING => [
            self::RECIPIENT_STUDENT => 'Khi lớp còn 7 ngày và còn 1 ngày là đến ngày kết thúc.',
        ],
        self::EVENT_EXAM_REMINDER => [
            self::RECIPIENT_STUDENT => 'Khi bài thi của lớp còn 1 ngày là đóng mà học viên chưa làm bài.',
        ],
        self::EVENT_EXAM_COMPLETED => [
            self::RECIPIENT_STUDENT => 'Ngay khi học viên nộp bài thi.',
        ],
    ];

    public const DEFAULT_SETTINGS = [
        [
            'event_key' => self::EVENT_ONLINE_CLASS,
            'recipient' => self::RECIPIENT_STUDENT,
            'in_app_enabled' => false,
            'email_enabled' => false,
            'template_code' => 'notify_online_class_student_vi',
        ],
        [
            'event_key' => self::EVENT_ONLINE_CLASS,
            'recipient' => self::RECIPIENT_TEACHER,
            'in_app_enabled' => false,
            'email_enabled' => false,
            'template_code' => 'notify_online_class_teacher_vi',
        ],
        [
            'event_key' => self::EVENT_ACCOUNT,
            'recipient' => self::RECIPIENT_STUDENT,
            'in_app_enabled' => false,
            'email_enabled' => true,
            'template_code' => null,
        ],
        [
            'event_key' => self::EVENT_ACCOUNT,
            'recipient' => self::RECIPIENT_TEACHER,
            'in_app_enabled' => false,
            'email_enabled' => false,
            'template_code' => 'notify_account_teacher_vi',
        ],
        [
            'event_key' => self::EVENT_COURSE_CLASS,
            'recipient' => self::RECIPIENT_STUDENT,
            'in_app_enabled' => true,
            'email_enabled' => false,
            'template_code' => 'notify_course_class_student_vi',
        ],
        [
            'event_key' => self::EVENT_COURSE_CLASS,
            'recipient' => self::RECIPIENT_TEACHER,
            'in_app_enabled' => true,
            'email_enabled' => false,
            'template_code' => 'notify_course_class_teacher_vi',
        ],
        [
            'event_key' => self::EVENT_EXAM,
            'recipient' => self::RECIPIENT_STUDENT,
            'in_app_enabled' => false,
            'email_enabled' => false,
            'template_code' => 'notify_exam_student_vi',
        ],
        [
            'event_key' => self::EVENT_EXAM,
            'recipient' => self::RECIPIENT_TEACHER,
            'in_app_enabled' => false,
            'email_enabled' => false,
            'template_code' => 'notify_exam_teacher_vi',
        ],
        [
            'event_key' => self::EVENT_CERTIFICATE,
            'recipient' => self::RECIPIENT_STUDENT,
            'in_app_enabled' => true,
            'email_enabled' => false,
            'template_code' => 'notify_certificate_student_vi',
        ],
        [
            'event_key' => self::EVENT_CERTIFICATE,
            'recipient' => self::RECIPIENT_TEACHER,
            'in_app_enabled' => false,
            'email_enabled' => false,
            'template_code' => 'notify_certificate_teacher_vi',
        ],
        [
            'event_key' => self::EVENT_CLASS_REMINDER,
            'recipient' => self::RECIPIENT_STUDENT,
            'in_app_enabled' => true,
            'email_enabled' => false,
            'template_code' => null,
        ],
        [
            'event_key' => self::EVENT_CLASS_EXPIRING,
            'recipient' => self::RECIPIENT_STUDENT,
            'in_app_enabled' => true,
            'email_enabled' => false,
            'template_code' => null,
        ],
        [
            'event_key' => self::EVENT_EXAM_REMINDER,
            'recipient' => self::RECIPIENT_STUDENT,
            'in_app_enabled' => true,
            'email_enabled' => false,
            'template_code' => null,
        ],
        [
            'event_key' => self::EVENT_EXAM_COMPLETED,
            'recipient' => self::RECIPIENT_STUDENT,
            'in_app_enabled' => true,
            'email_enabled' => false,
            'template_code' => null,
        ],
    ];

    public const COMMON_VARIABLES = [
        'ten_nguoi_nhan' => 'Tên người nhận',
        'tieu_de' => 'Tiêu đề thông báo',
        'noi_dung' => 'Nội dung thông báo',
        'ten_trung_tam' => 'Tên trung tâm',
        'duong_dan' => 'Đường dẫn vào hệ thống',
        'ngay_gui' => 'Ngày gửi',
    ];

    public const EVENT_VARIABLES = [
        self::EVENT_ONLINE_CLASS => [
            'ten_lop' => 'Tên lớp',
            'ma_lop' => 'Mã lớp',
            'ngay_hoc' => 'Ngày học',
            'gio_bat_dau' => 'Giờ bắt đầu',
            'gio_ket_thuc' => 'Giờ kết thúc',
            'link_hoc' => 'Link vào lớp',
        ],
        self::EVENT_ACCOUNT => [
            'tai_khoan' => 'Tài khoản đăng nhập',
            'mat_khau' => 'Mật khẩu',
        ],
        self::EVENT_COURSE_CLASS => [
            'ten_lop' => 'Tên lớp',
        ],
        self::EVENT_EXAM => [
            'ten_bai_thi' => 'Tên bài thi',
            'ten_lop' => 'Tên lớp',
            'ngay_thi' => 'Ngày thi',
            'gio_bat_dau' => 'Giờ bắt đầu',
            'phong_thi' => 'Phòng thi',
        ],
        self::EVENT_CERTIFICATE => [
            'ten_chung_chi' => 'Tên chứng chỉ',
            'so_chung_chi' => 'Số chứng chỉ',
            'ten_hoc_vien' => 'Tên học viên',
            'ten_lop' => 'Tên lớp',
        ],
        self::EVENT_CLASS_REMINDER => [
            'ten_lop' => 'Tên lớp',
            'ngay_hoc' => 'Ngày học',
            'gio_bat_dau' => 'Giờ bắt đầu',
            'gio_ket_thuc' => 'Giờ kết thúc',
        ],
        self::EVENT_CLASS_EXPIRING => [
            'ten_lop' => 'Tên lớp',
            'ngay_ket_thuc' => 'Ngày kết thúc lớp',
        ],
        self::EVENT_EXAM_REMINDER => [
            'ten_bai_thi' => 'Tên bài thi',
            'ten_lop' => 'Tên lớp',
            'han_lam_bai' => 'Hạn làm bài',
        ],
        self::EVENT_EXAM_COMPLETED => [
            'ten_bai_thi' => 'Tên bài thi',
        ],
    ];

    public const SAMPLE_VARIABLES = [
        'ten_nguoi_nhan' => 'Nguyễn Văn A',
        'tieu_de' => 'Thông báo mẫu từ Trung tâm',
        'noi_dung' => 'Đây là nội dung gửi thử để kiểm tra mẫu email.',
        'ten_lop' => 'Tiếng Nhật N4 - K12',
        'ma_lop' => 'N4-K12',
        'ngay_hoc' => '20/11/2026',
        'gio_bat_dau' => '19:00',
        'gio_ket_thuc' => '21:00',
        'link_hoc' => 'https://meet.example.com/n4-k12',
        'tai_khoan' => 'nguoidung@example.com',
        'mat_khau' => 'MatKhau@123',
        'ten_bai_thi' => 'Thi cuối học phần N4',
        'ngay_thi' => '25/11/2026',
        'phong_thi' => 'Phòng 301',
        'ten_chung_chi' => 'Chứng nhận hoàn thành khóa Tiếng Nhật N4',
        'so_chung_chi' => 'CC-2026-0001',
        'ten_hoc_vien' => 'Nguyễn Văn A',
        'ngay_ket_thuc' => '30/11/2026',
        'han_lam_bai' => '21/11/2026 23:59',
    ];

    public const LINK_FALLBACK = 'Xem trong mục Lớp học trực tuyến trên hệ thống';
    public const ROOM_FALLBACK = 'Xem trên hệ thống';
    public const EXAM_STATUS_PUBLISHED = 'published';

    public const ONLINE_CLASS_STUDENT_TITLE = 'Lịch học trực tuyến mới - %s';
    public const ONLINE_CLASS_STUDENT_CONTENT = 'Lớp %s có buổi học trực tuyến ngày %s từ %s đến %s.';
    public const ONLINE_CLASS_TEACHER_TITLE = 'Lịch dạy trực tuyến mới - %s';
    public const ONLINE_CLASS_TEACHER_CONTENT = 'Bạn được xếp buổi dạy trực tuyến lớp %s ngày %s từ %s đến %s.';
    public const ACCOUNT_STUDENT_TITLE = 'Tài khoản học tập đã được tạo';
    public const ACCOUNT_STUDENT_CONTENT = 'Chào mừng bạn đến với Trung tâm. Tài khoản đăng nhập của bạn là %s.';
    public const ACCOUNT_TEACHER_TITLE = 'Tài khoản giảng dạy đã được tạo';
    public const ACCOUNT_TEACHER_CONTENT = 'Chào mừng Thầy/Cô đến với Trung tâm. Tài khoản đăng nhập là %s.';
    public const EXAM_SESSION_TITLE = 'Lịch thi mới - %s';
    public const EXAM_SESSION_CONTENT = 'Bài thi "%s" của lớp %s có suất thi ngày %s lúc %s (%s).';
    public const CERTIFICATE_TEACHER_TITLE = 'Học viên lớp %s được cấp chứng chỉ';
    public const CERTIFICATE_TEACHER_CONTENT = 'Học viên %s đã được cấp chứng chỉ "%s" (số %s).';
    public const CLASS_REMINDER_TITLE = 'Nhắc lịch học - %s';
    public const CLASS_REMINDER_CONTENT = 'Lớp %s có buổi học lúc %s ngày %s. Bạn nhớ tham gia đúng giờ nhé!';
    public const CLASS_EXPIRING_TITLE = 'Lớp %s sắp hết hạn';
    public const CLASS_EXPIRING_CONTENT = 'Học viên %s ơi, lớp %s sắp hết hạn rồi! Bạn vui lòng thu xếp thời gian tham gia lớp học ngay nhé!';
    public const EXAM_REMINDER_TITLE = 'Bài thi %s chưa tham gia';
    public const EXAM_REMINDER_CONTENT = 'Bạn có bài thi %s của lớp %s chưa tham gia! Vui lòng thu xếp thời gian tham gia bài thi ngay bạn nhé!';
    public const EXAM_COMPLETED_TITLE = 'Hoàn thành bài thi %s';
    public const EXAM_COMPLETED_CONTENT = 'Bạn vừa hoàn thành bài thi %s. Click để xem kết quả thi.';
    public const CLASS_REMINDER_LEAD_MINUTES = 60;
    public const CLASS_EXPIRING_DAYS_BEFORE = [7, 1];
    public const EXAM_REMINDER_LEAD_HOURS = 24;
    public const RECIPIENT_NAME_FALLBACK = 'bạn';
    public const BRAND_FALLBACK = 'Trung tâm Đào tạo';
    public const DATE_FORMAT = 'd/m/Y';
    public const TIME_FORMAT = 'H:i';

    public const DEFAULT_EMAIL_TEMPLATES = [
        [
            'code' => 'notify_online_class_student_vi',
            'name' => 'Lớp trực tuyến – Học viên',
            'subject' => '[{{ten_trung_tam}}] Lịch học trực tuyến lớp {{ten_lop}}',
            'body' => '<p>Xin chào {{ten_nguoi_nhan}},</p><p>Lớp <strong>{{ten_lop}}</strong> ({{ma_lop}}) có buổi học trực tuyến mới:</p><ul><li>Ngày học: <strong>{{ngay_hoc}}</strong></li><li>Thời gian: <strong>{{gio_bat_dau}} – {{gio_ket_thuc}}</strong></li><li>Link vào lớp: {{link_hoc}}</li></ul><p>Vui lòng vào lớp đúng giờ và chuẩn bị tài liệu học tập.</p><p>Trân trọng,<br><strong>{{ten_trung_tam}}</strong></p>',
        ],
        [
            'code' => 'notify_online_class_teacher_vi',
            'name' => 'Lớp trực tuyến – Giáo viên',
            'subject' => '[{{ten_trung_tam}}] Lịch dạy trực tuyến lớp {{ten_lop}}',
            'body' => '<p>Kính gửi {{ten_nguoi_nhan}},</p><p>Thầy/Cô được xếp buổi dạy trực tuyến cho lớp <strong>{{ten_lop}}</strong> ({{ma_lop}}):</p><ul><li>Ngày dạy: <strong>{{ngay_hoc}}</strong></li><li>Thời gian: <strong>{{gio_bat_dau}} – {{gio_ket_thuc}}</strong></li><li>Link phòng học: {{link_hoc}}</li></ul><p>Vui lòng kiểm tra lịch dạy trên hệ thống và vào phòng học trước giờ bắt đầu.</p><p>Trân trọng,<br><strong>{{ten_trung_tam}}</strong></p>',
        ],
        [
            'code' => 'notify_account_student_vi',
            'name' => 'Tài khoản – Học viên',
            'subject' => '[{{ten_trung_tam}}] Thông tin tài khoản học tập',
            'body' => '<p>Xin chào {{ten_nguoi_nhan}},</p><p>Tài khoản học tập của bạn tại <strong>{{ten_trung_tam}}</strong> đã được tạo:</p><ul><li>Tài khoản: <strong>{{tai_khoan}}</strong></li><li>Mật khẩu: <strong>{{mat_khau}}</strong></li></ul><p>Đăng nhập tại: {{duong_dan}}</p><p>Vui lòng đổi mật khẩu sau lần đăng nhập đầu tiên và không chia sẻ thông tin tài khoản cho người khác.</p><p>Trân trọng,<br><strong>{{ten_trung_tam}}</strong></p>',
        ],
        [
            'code' => 'notify_account_teacher_vi',
            'name' => 'Tài khoản – Giáo viên',
            'subject' => '[{{ten_trung_tam}}] Thông tin tài khoản giảng dạy',
            'body' => '<p>Kính gửi {{ten_nguoi_nhan}},</p><p>Tài khoản giảng dạy của Thầy/Cô tại <strong>{{ten_trung_tam}}</strong> đã được tạo:</p><ul><li>Tài khoản: <strong>{{tai_khoan}}</strong></li><li>Mật khẩu: <strong>{{mat_khau}}</strong></li></ul><p>Đăng nhập tại: {{duong_dan}}</p><p>Vui lòng đổi mật khẩu sau lần đăng nhập đầu tiên.</p><p>Trân trọng,<br><strong>{{ten_trung_tam}}</strong></p>',
        ],
        [
            'code' => 'notify_course_class_student_vi',
            'name' => 'Khóa học, lớp học – Học viên',
            'subject' => '[{{ten_trung_tam}}] {{tieu_de}}',
            'body' => '<p>Xin chào {{ten_nguoi_nhan}},</p><p><strong>{{tieu_de}}</strong></p><p>{{noi_dung}}</p><p>Vui lòng đăng nhập hệ thống để xem lịch học mới nhất: {{duong_dan}}</p><p>Trân trọng,<br><strong>{{ten_trung_tam}}</strong></p>',
        ],
        [
            'code' => 'notify_course_class_teacher_vi',
            'name' => 'Khóa học, lớp học – Giáo viên',
            'subject' => '[{{ten_trung_tam}}] {{tieu_de}}',
            'body' => '<p>Kính gửi {{ten_nguoi_nhan}},</p><p><strong>{{tieu_de}}</strong></p><p>{{noi_dung}}</p><p>Vui lòng đăng nhập hệ thống để xem lịch dạy mới nhất: {{duong_dan}}</p><p>Trân trọng,<br><strong>{{ten_trung_tam}}</strong></p>',
        ],
        [
            'code' => 'notify_exam_student_vi',
            'name' => 'Bài thi – Học viên',
            'subject' => '[{{ten_trung_tam}}] Lịch thi {{ten_bai_thi}} – lớp {{ten_lop}}',
            'body' => '<p>Xin chào {{ten_nguoi_nhan}},</p><p>Lớp <strong>{{ten_lop}}</strong> có suất thi mới cho bài thi <strong>{{ten_bai_thi}}</strong>:</p><ul><li>Ngày thi: <strong>{{ngay_thi}}</strong></li><li>Giờ bắt đầu: <strong>{{gio_bat_dau}}</strong></li><li>Phòng thi: {{phong_thi}}</li></ul><p>Vui lòng đăng nhập hệ thống để xem chi tiết và chuẩn bị đầy đủ trước giờ thi: {{duong_dan}}</p><p>Trân trọng,<br><strong>{{ten_trung_tam}}</strong></p>',
        ],
        [
            'code' => 'notify_exam_teacher_vi',
            'name' => 'Bài thi – Giáo viên',
            'subject' => '[{{ten_trung_tam}}] Lịch thi {{ten_bai_thi}} – lớp {{ten_lop}}',
            'body' => '<p>Kính gửi {{ten_nguoi_nhan}},</p><p>Lớp <strong>{{ten_lop}}</strong> có suất thi mới cho bài thi <strong>{{ten_bai_thi}}</strong>:</p><ul><li>Ngày thi: <strong>{{ngay_thi}}</strong></li><li>Giờ bắt đầu: <strong>{{gio_bat_dau}}</strong></li><li>Phòng thi: {{phong_thi}}</li></ul><p>Vui lòng kiểm tra chi tiết trên hệ thống: {{duong_dan}}</p><p>Trân trọng,<br><strong>{{ten_trung_tam}}</strong></p>',
        ],
        [
            'code' => 'notify_certificate_student_vi',
            'name' => 'Chứng chỉ – Học viên',
            'subject' => '[{{ten_trung_tam}}] Chúc mừng bạn nhận chứng chỉ {{ten_chung_chi}}',
            'body' => '<p>Xin chào {{ten_nguoi_nhan}},</p><p>Chúc mừng bạn đã được cấp chứng chỉ <strong>{{ten_chung_chi}}</strong> (số <strong>{{so_chung_chi}}</strong>).</p><p>Bạn có thể xem và tải chứng chỉ trong mục Chứng chỉ trên hệ thống: {{duong_dan}}</p><p>Trân trọng,<br><strong>{{ten_trung_tam}}</strong></p>',
        ],
        [
            'code' => 'notify_certificate_teacher_vi',
            'name' => 'Chứng chỉ – Giáo viên',
            'subject' => '[{{ten_trung_tam}}] Học viên lớp {{ten_lop}} được cấp chứng chỉ',
            'body' => '<p>Kính gửi {{ten_nguoi_nhan}},</p><p>Học viên <strong>{{ten_hoc_vien}}</strong> của lớp <strong>{{ten_lop}}</strong> đã được cấp chứng chỉ <strong>{{ten_chung_chi}}</strong> (số {{so_chung_chi}}).</p><p>Trân trọng,<br><strong>{{ten_trung_tam}}</strong></p>',
        ],
    ];

    public const PAGE_TITLE = 'Cài đặt gửi mail & thông báo';
    public const PAGE_SUBTITLE = 'Thiết lập thông báo trong hệ thống và email tự động cho từng mục tiêu, theo đối tượng nhận.';
    public const DEFAULT_TEMPLATE_LABEL = 'Mẫu mặc định của hệ thống';
    public const MESSAGE_SAVED = 'Đã lưu cài đặt gửi mail & thông báo.';
    public const MESSAGE_TEST_SENT = 'Đã gửi email thử tới %s.';
    public const MESSAGE_TEST_FAILED = 'Không thể gửi email thử. Vui lòng kiểm tra cấu hình mail.';
    public const MESSAGE_TEMPLATE_INVALID = 'Mẫu email không hợp lệ hoặc đã ngừng dùng.';

    public const ROUTE_INDEX = 'ad.center.notification_setting.index';
    public const ROUTE_UPDATE = 'ad.center.notification_setting.update';
    public const ROUTE_TEST = 'ad.center.notification_setting.test';
    public const VIEW_INDEX = 'trungtam.notification_settings.index';

    /**
     * Get every variable a system email template may use.
     *
     * @return array
     */
    public static function allowedVariables(): array
    {
        $variables = self::COMMON_VARIABLES;

        foreach (self::EVENT_VARIABLES as $eventVariables) {
            $variables = array_merge($variables, $eventVariables);
        }

        return $variables;
    }

    /**
     * Get variables available for one event.
     *
     * @param string $event
     *
     * @return array
     */
    public static function variablesForEvent(string $event): array
    {
        return array_merge(self::COMMON_VARIABLES, self::EVENT_VARIABLES[$event] ?? []);
    }

    /**
     * Get the recipient types configurable for one event.
     *
     * @param string $event
     *
     * @return array
     */
    public static function recipientsForEvent(string $event): array
    {
        return in_array($event, self::STUDENT_ONLY_EVENTS, true)
            ? [self::RECIPIENT_STUDENT]
            : self::RECIPIENTS;
    }
}
