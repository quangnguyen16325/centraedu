<?php

namespace App\Constants;

class CenterProgramRulesConstants
{
    public const TAB_LABEL = 'Quy định học tập';

    public const ITEM_OPEN_CLASS = 'open';

    public const DEFAULT_LIVE_ATTENDANCE_PERCENT = 95;
    public const DEFAULT_MIN_EXAM_SCORE = '6.0';
    public const DEFAULT_HOMEWORK_PASS_PERCENT = 100;
    public const DEFAULT_TUITION_COMPLETION_PERCENT = 100;

    public const MAX_ABSENT_LINE = 'Số buổi nghỉ tối đa được phép: %d buổi.';
    public const CERTIFICATE_OUTCOME_LINE = 'Chứng chỉ đạt được: %s.';
    public const CERTIFICATE_DEFAULT_NAME = 'Chứng chỉ hoàn thành chương trình';
    public const CERTIFICATE_PREVIEW_LABEL = 'Xem phôi chứng chỉ';
    public const CERTIFICATE_PREVIEW_EMPTY = 'Chưa gắn phôi chứng chỉ.';
    public const ATTENDANCE_REQUIREMENT_LINE = 'Yêu cầu học viên tham dự tối thiểu %d%% thời lượng các buổi học Live class và hoàn thành %d%% số bài tập về nhà được giao.';
    public const EXAM_SCORE_LINE = 'Đạt từ %s/10 điểm trở lên ở bài thi kết thúc khóa học/môn học.';
    public const HOMEWORK_COMPLETION_LINE = 'Đã nộp và được chấm đạt %d%% tổng số bài tập về nhà trong toàn bộ khóa học.';
    public const TUITION_ATTENDANCE_LINE = 'Hoàn tất %d%% nghĩa vụ học phí và đảm bảo tỷ lệ điểm danh theo quy định.';

    public const SECTION_REGISTRATION_KEY = 'registration';
    public const SECTION_REQUIREMENTS_KEY = 'requirements';
    public const SECTION_GRADUATION_KEY = 'graduation';

    public const SECTION_REGISTRATION_TITLE = 'QUY ĐỊNH ĐĂNG KÝ ĐỐI VỚI HỌC VIÊN';
    public const SECTION_REQUIREMENTS_TITLE = 'YÊU CẦU CHƯƠNG TRÌNH';
    public const SECTION_GRADUATION_TITLE = 'ĐIỀU KIỆN TỐT NGHIỆP';

    public const BLOCK_REGISTRATION_CONDITION_TITLE = 'Điều kiện đăng ký';
    public const BLOCK_REGISTRATION_DEADLINE_TITLE = 'Hạn đăng ký';
    public const BLOCK_REGISTRATION_GUIDE_TITLE = 'Hướng dẫn đăng ký';

    public const BLOCK_REQUIREMENTS_DEVICE_TITLE = 'Thiết bị học tập';
    public const BLOCK_REQUIREMENTS_BROWSER_TITLE = 'Trình duyệt web & Hệ điều hành';
    public const BLOCK_REQUIREMENTS_ATTENDANCE_TITLE = 'Quy định chuyên cần';

    public const BLOCK_GRADUATION_CERTIFICATE_TITLE = 'Chứng chỉ đạt được';
    public const BLOCK_GRADUATION_EXAM_SCORE_TITLE = 'Điều kiện điểm bài thi';
    public const BLOCK_GRADUATION_HOMEWORK_TITLE = 'Tỷ lệ hoàn thành bài tập';
    public const BLOCK_GRADUATION_TUITION_ATTENDANCE_TITLE = 'Học phí & Chuyên cần';

    public const EMPTY_MESSAGE = 'Chưa có quy định học tập.';

    public const DEFAULT_REGISTRATION_CONDITION_LINES = [
        'Học viên phải đăng ký và được phê duyệt trước khi tham gia lớp.',
        'Hoàn thành kiểm tra đầu vào hoặc đáp ứng chứng chỉ tối thiểu (nếu có yêu cầu).',
        'Đảm bảo thiết bị học tập đủ tiêu chuẩn trước khi khai giảng.',
    ];

    public const DEFAULT_REGISTRATION_DEADLINE_LINES = [
        'Trung tâm đóng đợt nhận hồ sơ theo lịch thông báo của từng khóa học liên kết.',
        'Hồ sơ nộp sau hạn sẽ được chuyển sang đợt tuyển sinh kế tiếp.',
    ];

    public const DEFAULT_REGISTRATION_GUIDE_LINES = [
        'Chọn chương trình phù hợp và nộp hồ sơ đăng ký trên hệ thống.',
        'Hoàn tất kiểm tra đầu vào (nếu được yêu cầu) và chờ phê duyệt.',
        'Thanh toán học phí theo hướng dẫn để kích hoạt quyền học.',
    ];

    public const DEFAULT_REQUIREMENTS_DEVICE_LINES = [
        'Yêu cầu máy tính / điện thoại có kết nối Internet tốc độ cao, trang bị tai nghe kèm micro hỗ trợ ghi âm bài tập nói và webcam dự thi.',
    ];

    public const DEFAULT_REQUIREMENTS_BROWSER_LINES = [
        'Khuyên dùng Chrome/Edge phiên bản mới nhất hỗ trợ chuẩn bài học SCORM và HTML5 audio/video.',
    ];
}
