<?php

namespace App\Constants;

class CenterClassSetupConstants
{
    public const STEP_BASIC_INFORMATION = 'basic_information';
    public const STEP_CONFIGURATION = 'configuration';
    public const STEP_TEACHERS = 'teachers';
    public const STEP_STUDENTS = 'students';
    public const STEP_REVIEW = 'review';

    public const STEPS = [
        self::STEP_BASIC_INFORMATION => 'Thông tin cơ bản',
        self::STEP_CONFIGURATION => 'Cấu hình',
        self::STEP_TEACHERS => 'Giáo viên',
        self::STEP_STUDENTS => 'Học viên',
        self::STEP_REVIEW => 'Kết quả xếp lớp',
    ];

    public const FIELD_STEPS = [
        'ten_lop' => self::STEP_BASIC_INFORMATION,
        'ma_lop' => self::STEP_BASIC_INFORMATION,
        'ma_lop_suffix' => self::STEP_BASIC_INFORMATION,
        'setup_request_token' => self::STEP_REVIEW,
        'schedule_conflict' => self::STEP_REVIEW,
        'allow_schedule_conflicts' => self::STEP_REVIEW,
        'khoa_hoc_id' => self::STEP_BASIC_INFORMATION,
        'selected_programs' => self::STEP_BASIC_INFORMATION,
        'program_thu_tu' => self::STEP_BASIC_INFORMATION,
        'doanh_nghiep_id' => self::STEP_BASIC_INFORMATION,
        'mo_ta' => self::STEP_BASIC_INFORMATION,
        'thumbnail' => self::STEP_BASIC_INFORMATION,
        'ngay_bat_dau' => self::STEP_BASIC_INFORMATION,
        'ngay_ket_thuc' => self::STEP_BASIC_INFORMATION,
        'class_name_mode' => self::STEP_BASIC_INFORMATION,
        'class_type' => self::STEP_CONFIGURATION,
        'so_sv_toi_thieu' => self::STEP_CONFIGURATION,
        'so_luong_toi_da' => self::STEP_CONFIGURATION,
        'so_gv_toi_thieu' => self::STEP_CONFIGURATION,
        'so_gv_toi_da' => self::STEP_CONFIGURATION,
        'center_config_baonghi_id' => self::STEP_CONFIGURATION,
        'so_buoi_hv_nghi_toi_da' => self::STEP_CONFIGURATION,
        'so_buoi_gv_nghi_toi_da' => self::STEP_CONFIGURATION,
        'masv' => self::STEP_STUDENTS,
        'masv_list' => self::STEP_STUDENTS,
        'masv_select' => self::STEP_STUDENTS,
        'student_assignment_submitted' => self::STEP_STUDENTS,
        'student_roster_version' => self::STEP_STUDENTS,
        'trang_thai' => self::STEP_CONFIGURATION,
        'visibility' => self::STEP_CONFIGURATION,
        'loai_hinh_hoc' => self::STEP_CONFIGURATION,
        'room_type' => self::STEP_CONFIGURATION,
        'of_lich_thu' => self::STEP_CONFIGURATION,
        'of_lich_thu_gio' => self::STEP_CONFIGURATION,
        'tt_lich_thu' => self::STEP_CONFIGURATION,
        'tt_lich_thu_gio' => self::STEP_CONFIGURATION,
        'jitsi_teacher_perms' => self::STEP_CONFIGURATION,
        'jitsi_student_perms' => self::STEP_CONFIGURATION,
        'of_schedule_mode' => self::STEP_CONFIGURATION,
        'of_effective_date' => self::STEP_CONFIGURATION,
        'of_recurrence_weeks' => self::STEP_CONFIGURATION,
        'of_max_sessions' => self::STEP_CONFIGURATION,
        'of_extra_slots' => self::STEP_CONFIGURATION,
        'of_schedule_layout' => self::STEP_CONFIGURATION,
        'of_detailed_sessions' => self::STEP_CONFIGURATION,
        'tt_schedule_mode' => self::STEP_CONFIGURATION,
        'tt_effective_date' => self::STEP_CONFIGURATION,
        'tt_recurrence_weeks' => self::STEP_CONFIGURATION,
        'tt_max_sessions' => self::STEP_CONFIGURATION,
        'tt_extra_slots' => self::STEP_CONFIGURATION,
        'tt_schedule_layout' => self::STEP_CONFIGURATION,
        'tt_detailed_sessions' => self::STEP_CONFIGURATION,
        'vd_thoi_gian_hoc' => self::STEP_CONFIGURATION,
        'vd_phan_tram_hoan_thanh' => self::STEP_CONFIGURATION,
        'vd_lich_mo' => self::STEP_CONFIGURATION,
        'vd_learning_flow' => self::STEP_CONFIGURATION,
        'vd_video_completion_mode' => self::STEP_CONFIGURATION,
        'vd_hoc_ngay_le' => self::STEP_CONFIGURATION,
        'lich_hoc' => self::STEP_CONFIGURATION,
        'gv_chinh_select' => self::STEP_TEACHERS,
        'gv_phu_select' => self::STEP_TEACHERS,
    ];

    public const DESCRIPTION_MAX_LENGTH = 5000;
}
