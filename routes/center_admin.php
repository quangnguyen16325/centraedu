<?php

use App\Constants\CenterLearningModeConstants;
use App\Constants\CompanyPolicyConstants;
use App\Constants\WebsiteMetaConstants;
use App\Controller\Center\Admin\AdminAiController;
use App\Controller\Center\Admin\AdminCenterController;
use App\Controller\Center\Admin\BbbServerController;
use App\Controller\Center\Admin\AdminNhomCauHoiController;
use App\Constants\CenterLearningResultConstants;
use App\Controller\Center\Admin\AdminVanHanhController;
use App\Controller\Center\Admin\CenterLearningResultController;
use App\Controller\Center\Admin\EntranceTestResultController;
use App\Controller\Center\DanhMuc\DanhMucController;
use App\Controller\Center\BaiGiang\BaiGiangController;
use App\Controller\Center\BaiGiang\VideoStreamController;
use App\Controller\Center\Scorm\ScormPlayerController;
use App\Controller\Center\ChuongTrinh\ChuongTrinhController;
use App\Controller\Center\ChuongTrinh\ProgramVersionController;
use App\Controller\Center\KhaoSat\KhaoSatController;
use App\Controller\Center\Admin\AdminCenterConfigBaoNghiController;
use App\Controller\Center\MonHoc\MonHocController;
use App\Controller\Center\BaiTapVeNha\BaiTapVeNhaController;
use App\Controller\Center\BaiTapVeNha\SinhVienHomeWorkController;
use App\Controller\Center\NganHangCauHoi\NganHangCauHoiController;
use App\Controller\Center\PhongHocController;
use App\Controller\Center\WebRtcRoomController;
use App\Controller\Center\ClassroomWorkspaceController;
use App\Controller\Center\ClassroomModerationController;
use App\Controller\Center\Quiz\QuizController;
use App\Controller\Center\TaiLieu\TaiLieuController;
use App\Controller\Center\ThiCuoiHocPhan\ThiCuoiHocPhanController;
use App\Controller\Center\DeThi\CenterDeThiController;
use App\Controller\TrungTam\CenterProgramDetailController;
use App\Controller\TrungTam\CenterReservationController;
use App\Controller\Center\Notification\CenterHeaderNotificationController;
use App\Controller\Center\Notification\NotificationController;
use App\Controller\Center\Notification\NotificationSettingController;
use App\Controller\Center\Notification\NotificationTemplateController;
use App\Controller\Center\Admin\AdminKhoaHocController;
use App\Controller\Center\BaoCaoController;
use App\Controller\Center\OperationTicketController;
use App\Controller\Center\EmailTemplateController;
use App\Controller\Center\HomepageConfigController;
use App\Controller\Center\JlptCertificateLeaderboardController;
use App\Controller\Center\JlptExamLeaderboardController;
use App\Controller\Center\CompanyPolicyController;
use App\Controller\Center\CompanyInfoController;
use App\Controller\Center\WebsiteMetaController;
use App\Controller\Center\BuoiHocTrucTuyenController;
use App\Controller\Center\MeetController;
use App\Controller\Center\ClassAssignmentRequestController;
use App\Controller\TrungTam\CenterLopHocPhanController;
use App\Controller\TrungTam\CenterClassStudentImportController;
use App\Controller\TrungTam\CenterStudentController;
use App\Controller\Center\CenterProfileRequestController;
use App\Controller\Center\LopHoc\LessonChapterController;
use App\Controller\Center\SupportRequestController;
use App\Controller\Center\SessionEvaluationController;
use App\Controller\TrungTam\CenterCouponController;
use App\Controller\TrungTam\CenterLeadController;
use App\Controller\TrungTam\CenterOrderController;
use App\Controller\TrungTam\CenterPaymentConfigController;
use App\Controller\TrungTam\CenterReferralController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admincp/center', 'middleware' => ['center.auth']], function () {
    // ─── Dashboard (Đợt 5 Analytics) ───
    Route::get('/', [AdminCenterController::class, 'dashboard'])->name('ad.center.dashboard');

    Route::get('bbb/sessions/{sessionId}/public-access', [MeetController::class, 'publicSettings'])
        ->whereNumber('sessionId')->name('ad.center.bbb.public_settings');

    // ─── Class Assignment Requests ───
    Route::get('cho-xep-lop', [ClassAssignmentRequestController::class, 'index'])
        ->name('ad.center.class_assignment_requests.index');
    Route::post('cho-xep-lop/sync', [ClassAssignmentRequestController::class, 'syncMissing'])
        ->name('ad.center.class_assignment_requests.sync');
    Route::post('cho-xep-lop/{id}/xep-lop', [ClassAssignmentRequestController::class, 'assignExisting'])
        ->where('id', '[0-9]+')
        ->name('ad.center.class_assignment_requests.assign_existing');

    // ─── Export CSV ───
    Route::get('export', '\App\Controller\Center\CenterExportController@index')->name('ad.center.export');
    Route::get('export/students', '\App\Controller\Center\CenterExportController@students')->name('ad.center.export.students');
    Route::get('export/exam-results', '\App\Controller\Center\CenterExportController@examResults')->name('ad.center.export.exam_results');
    Route::get('export/leaderboard', '\App\Controller\Center\CenterExportController@leaderboard')->name('ad.center.export.leaderboard');
    Route::get('export/attendance', '\App\Controller\Center\CenterExportController@attendance')->name('ad.center.export.attendance');

    Route::post('chuong-trinh/cau-hinh-hoan-thanh', [ChuongTrinhController::class, 'createCompletionConfig'])
        ->name('ad.center.program.completion_config.store');

    // ─── Chương trình ───
    Route::get('chuong-trinh', [ChuongTrinhController::class, 'index'])->name('ad.center.program.index');
    Route::get('chuong-trinh/them', [ChuongTrinhController::class, 'create'])->name('ad.center.program.create');
    Route::post('chuong-trinh/check-ma', [ChuongTrinhController::class, 'checkMa'])->name('ad.center.program.check_ma');
    Route::post('chuong-trinh/them', [ChuongTrinhController::class, 'store'])->name('ad.center.program.store');
    Route::get('chuong-trinh/import', [ChuongTrinhController::class, 'importView'])->name('ad.center.program.import_view');
    Route::post('chuong-trinh/import', [ChuongTrinhController::class, 'import'])->name('ad.center.program.import');

    Route::get('chuong-trinh/phien-ban', [ProgramVersionController::class, 'index'])->name('ad.center.program_version.index');
    Route::get('chuong-trinh/{programId}/phien-ban/{revisionId}', [ProgramVersionController::class, 'showRevision'])
        ->whereNumber('programId')->whereNumber('revisionId')->name('ad.center.program_version.show_revision');
    Route::post('chuong-trinh/{programId}/phien-ban/{revisionId}/ap-dung', [ProgramVersionController::class, 'restoreRevision'])
        ->whereNumber('programId')->whereNumber('revisionId')->name('ad.center.program_version.restore');
    Route::get('chuong-trinh/{programId}/phien-ban/{revisionId}/dong-bo-lop', [ProgramVersionController::class, 'synchronize'])
        ->whereNumber('programId')->whereNumber('revisionId')->name('ad.center.program_version.synchronize');
    Route::post('chuong-trinh/{programId}/phien-ban/{revisionId}/dong-bo-lop', [ProgramVersionController::class, 'synchronizeClasses'])
        ->whereNumber('programId')->whereNumber('revisionId')->name('ad.center.program_version.synchronize_classes');
    Route::post('chuong-trinh/{id}/ban-nhap/ap-dung', [ChuongTrinhController::class, 'wizardPublishDraft'])
        ->whereNumber('id')->name('ad.center.program_draft.publish');

    Route::get('chuong-trinh/{id}', [ChuongTrinhController::class, 'show'])->name('ad.center.program.show');
    Route::get('chuong-trinh/{id}/chi-tiet', [CenterProgramDetailController::class, 'show'])->name('ad.center.program.detail');
    Route::get('chuong-trinh/{id}/detail-json', [ChuongTrinhController::class, 'detailJson'])->name('ad.center.program.detailJson');
    Route::get('chuong-trinh/{id}/hoc', [ChuongTrinhController::class, 'learn'])->name('ad.center.program.learn');
    Route::get('chuong-trinh/{id}/sua', [ChuongTrinhController::class, 'edit'])->name('ad.center.program.edit');
    Route::put('chuong-trinh/{id}/sua', [ChuongTrinhController::class, 'update'])->name('ad.center.program.update');
    Route::delete('chuong-trinh/{id}/xoa', [ChuongTrinhController::class, 'destroy'])->name('ad.center.program.destroy');

    // Program AJAX
    Route::post('chuong-trinh/{id}/status', [ChuongTrinhController::class, 'updateStatus']);
    Route::post('chuong-trinh/{id}/add-hocphan', [ChuongTrinhController::class, 'addHocPhan']);
    Route::post('chuong-trinh/{id}/remove-hocphan', [ChuongTrinhController::class, 'removeHocPhan']);
    Route::post('chuong-trinh/{id}/reorder-hocphan', [ChuongTrinhController::class, 'reorderHocPhan']);
    Route::post('chuong-trinh/{id}/add-cdr', [ChuongTrinhController::class, 'addCdr']);
    Route::post('cdr/{id}/update', [ChuongTrinhController::class, 'updateCdr']);
    Route::post('cdr/{id}/delete', [ChuongTrinhController::class, 'deleteCdr']);

    Route::get('api/hocphan-list', [AdminCenterController::class, 'apiHocPhanList']);
    Route::get('api/search-sv', [AdminCenterController::class, 'apiSearchSv'])->name('ad.center.api.search_sv');
    Route::get('api/content-preview/{type}/{id}', [AdminCenterController::class, 'apiContentPreview'])->name('ad.center.api.content_preview');

    Route::get('lop-hoc', [CenterLopHocPhanController::class, 'index'])->name('ad.center.lhp.index');
    Route::get('lop-hoc/them', [CenterLopHocPhanController::class, 'create'])->name('ad.center.lhp.create');
    Route::post('lop-hoc/check-ma-lop', [CenterLopHocPhanController::class, 'checkMaLop'])->name('ad.center.lhp.check_ma_lop');
    Route::post('lop-hoc/teachers/availability', [CenterLopHocPhanController::class, 'teacherAvailability'])
        ->name('ad.center.lhp.teachers.availability');
    Route::post('lop-hoc/students/schedule-conflicts', [CenterLopHocPhanController::class, 'studentScheduleConflicts'])
        ->name('ad.center.lhp.students.schedule_conflicts');
    Route::get('lop-hoc/students/import-template', [CenterLopHocPhanController::class, 'downloadStudentImportTemplate'])
        ->name('ad.center.lhp.students.import_template');
    Route::post('lop-hoc/students/import-preview', [CenterLopHocPhanController::class, 'previewStudentImport'])
        ->name('ad.center.lhp.students.import_preview');
    Route::post('lop-hoc/them', [CenterLopHocPhanController::class, 'store'])->name('ad.center.lhp.store');
    Route::get('lop-hoc/ket-qua/{token}', [CenterLopHocPhanController::class, 'setupResult'])
        ->where('token', '[0-9a-fA-F-]{36}')
        ->name('ad.center.lhp.setup_result');
    Route::get('lop-hoc/ket-qua/{token}/export', [CenterLopHocPhanController::class, 'exportSetupResult'])
        ->where('token', '[0-9a-fA-F-]{36}')
        ->name('ad.center.lhp.setup_result.export');
    Route::get('lop-hoc/{id}/sessions', [CenterLopHocPhanController::class, 'sessions'])
        ->where('id', '[0-9]+')
        ->name('ad.center.lhp.sessions');
    Route::get('lop-hoc/{id}/program-schedule', [CenterLopHocPhanController::class, 'programSchedule'])
        ->where('id', '[0-9]+')
        ->name('ad.center.lhp.program_schedule');
    Route::post('lop-hoc/{id}/sessions', [CenterLopHocPhanController::class, 'storeSession'])
        ->where('id', '[0-9]+')
        ->name('ad.center.lhp.sessions.store');
    Route::post('lop-hoc/{id}/sessions/check-teacher-conflict', [CenterLopHocPhanController::class, 'checkTeacherConflict'])
        ->where('id', '[0-9]+')
        ->name('ad.center.lhp.sessions.check_teacher_conflict');
    Route::put(
        'lop-hoc/{id}/sessions/{mode}/{sessionId}',
        [CenterLopHocPhanController::class, 'updateSession']
    )
        ->where('id', '[0-9]+')
        ->where('mode', implode('|', CenterLearningModeConstants::SESSION_MODES))
        ->where('sessionId', '[0-9]+')
        ->name('ad.center.lhp.sessions.update');
    Route::delete(
        'lop-hoc/{id}/sessions/{mode}/{sessionId}',
        [CenterLopHocPhanController::class, 'destroySession']
    )
        ->where('id', '[0-9]+')
        ->where('mode', implode('|', CenterLearningModeConstants::SESSION_MODES))
        ->where('sessionId', '[0-9]+')
        ->name('ad.center.lhp.sessions.destroy');
    // Exam leaderboard
    Route::get('lop-hoc/{id}/bang-xep-hang-bai-thi', [JlptExamLeaderboardController::class, 'json'])
        ->where('id', '[0-9]+')
        ->name('ad.center.lhp.exam_leaderboard');
    // Certificate leaderboard
    Route::get('lop-hoc/{id}/bang-xep-hang-chung-chi', [JlptCertificateLeaderboardController::class, 'json'])
        ->where('id', '[0-9]+')
        ->name('ad.center.lhp.certificate_leaderboard');
    Route::get('lop-hoc/{id}', [CenterLopHocPhanController::class, 'show'])->name('ad.center.lhp.show');
    Route::get('lop-hoc/{id}/sua', [CenterLopHocPhanController::class, 'edit'])->name('ad.center.lhp.edit');
    Route::put('lop-hoc/{id}/sua', [CenterLopHocPhanController::class, 'update'])->name('ad.center.lhp.update');
    Route::patch(
        'lop-hoc/{id}/participant-visibility',
        [CenterLopHocPhanController::class, 'updateParticipantVisibility']
    )
        ->where('id', '[0-9]+')
        ->name('ad.center.lhp.participant_visibility');
    Route::patch('lop-hoc/{id}/huy', [CenterLopHocPhanController::class, 'cancel'])
        ->where('id', '[0-9]+')
        ->name('ad.center.lhp.cancel');
    Route::delete('lop-hoc/{id}/xoa', [CenterLopHocPhanController::class, 'destroy'])->name('ad.center.lhp.destroy');
    // Class AJAX
    Route::post('lop-hoc/{id}/add-student', [CenterLopHocPhanController::class, 'addStudent']);
    Route::post('lop-hoc/{id}/remove-student', [CenterLopHocPhanController::class, 'removeStudent']);
    Route::post('lop-hoc/{id}/import-students', [CenterLopHocPhanController::class, 'importStudents']);
    Route::post('lop-hoc/{id}/students/tags', [CenterLopHocPhanController::class, 'toggleStudentTag'])
        ->name('ad.center.lhp.student_tag.toggle');

    // ─── Bài học & Chương/Buổi (Curriculum Manager) ───
    Route::get('lop-hoc/{lhpId}/curriculum', [LessonChapterController::class, 'curriculum'])->name('ad.center.chapter.curriculum');
    Route::post('lop-hoc/{lhpId}/curriculum', [LessonChapterController::class, 'updateCurriculum'])->name('ad.center.chapter.curriculum.update');
    Route::patch('lop-hoc/{lhpId}/curriculum/content', [LessonChapterController::class, 'editContent'])
        ->where('lhpId', '[0-9]+')->name('ad.center.chapter.content.edit');
    Route::post('lop-hoc/{lhpId}/bai-tap/{id}/sao-chep', [LessonChapterController::class, 'copyHomeworkForClass'])
        ->whereNumber('lhpId')->whereNumber('id');
    Route::post('lop-hoc/{lhpId}/de-thi/{id}/sao-chep', [LessonChapterController::class, 'copyExamForClass'])
        ->whereNumber('lhpId')->whereNumber('id');
    Route::post('lop-hoc/{lhpId}/program-subject/gan', [LessonChapterController::class, 'attachProgramSubject'])->name('ad.center.chapter.program_subject.attach');
    Route::post('lop-hoc/{lhpId}/program-subject/{subjectId}/xoa', [LessonChapterController::class, 'detachProgramSubject'])->name('ad.center.chapter.program_subject.detach');
    Route::post('lop-hoc/{lhpId}/program-survey/gan', [LessonChapterController::class, 'attachProgramSurvey'])->name('ad.center.chapter.program_survey.attach');
    Route::post('lop-hoc/{lhpId}/program-survey/{surveyId}/xoa', [LessonChapterController::class, 'detachProgramSurvey'])->name('ad.center.chapter.program_survey.detach');
    Route::post('lop-hoc/{lhpId}/chapter/them', [LessonChapterController::class, 'storeChapter'])->name('ad.center.chapter.store');
    Route::post('lop-hoc/chapter/{chapterId}/sua', [LessonChapterController::class, 'updateChapter'])->name('ad.center.chapter.update');
    Route::post('lop-hoc/chapter/{chapterId}/xoa', [LessonChapterController::class, 'deleteChapter'])->name('ad.center.chapter.delete');
    Route::post('lop-hoc/chapter/reorder', [LessonChapterController::class, 'reorderChapters'])->name('ad.center.chapter.reorder');
    Route::post('lop-hoc/{lhpId}/lesson/luu', [LessonChapterController::class, 'saveLesson'])->name('ad.center.lesson.save');
    Route::post('lop-hoc/lesson/{lessonId}/xoa', [LessonChapterController::class, 'deleteLesson'])->name('ad.center.lesson.delete');
    Route::post('lop-hoc/lesson/{lessonId}/assign', [LessonChapterController::class, 'assignLesson'])->name('ad.center.lesson.assign');
    Route::post('lop-hoc/lesson/reorder', [LessonChapterController::class, 'reorderLessons'])->name('ad.center.lesson.reorder');
    Route::get('lop-hoc/{lhpId}/library-search', [LessonChapterController::class, 'librarySearch'])->name('ad.center.lesson.library_search');

    // ─── TKB tổng hợp (Consolidated Timetable) ───
    Route::get('tkb', [AdminCenterController::class, 'tkbTongHop'])->name('ad.center.tkb');

    // Quick-create teacher (AJAX)
    Route::post('giang-vien/them-nhanh', [AdminCenterController::class, 'giangVienQuickCreate'])->name('ad.center.gv.quick_create_legacy');

    Route::get('sinh-vien/lua-chon-lop', [CenterStudentController::class, 'classSetupBrowser'])->name('ad.center.sv.class_setup_browser');
    Route::post('sinh-vien/them-nhanh', [CenterStudentController::class, 'quickCreate'])->name('ad.center.sv.quick_create');

    // ─── Buổi học / Trực tuyến ───
    Route::group(['prefix' => 'online', 'as' => 'ad.center.online.'], function () {
        Route::get('lich', [BuoiHocTrucTuyenController::class, 'schedule'])->name('schedule');
        Route::get('lich/buoi/{sessionId}/presence', [BuoiHocTrucTuyenController::class, 'presence'])
            ->where('sessionId', '[0-9]+')->middleware('throttle:120,1')->name('presence');
        Route::get('lich/lop/{classId}/buoi-hoc', [BuoiHocTrucTuyenController::class, 'classSessions'])
            ->where('classId', '[0-9]+')
            ->name('class_sessions');
        Route::get('lich/lop/{classId}/hoc-vien', [BuoiHocTrucTuyenController::class, 'classStudents'])
            ->where('classId', '[0-9]+')
            ->name('class_students');
        Route::get('calendar', [BuoiHocTrucTuyenController::class, 'calendar'])->name('calendar');
        Route::get('calendar/events', [BuoiHocTrucTuyenController::class, 'calendarEvents'])->name('calendar_events');
        Route::get('lop/{lhpId}', [BuoiHocTrucTuyenController::class, 'index'])->name('index');
        Route::post('them', [BuoiHocTrucTuyenController::class, 'store'])->name('store');
        Route::put('{id}/sua', [BuoiHocTrucTuyenController::class, 'update'])->name('update');
        Route::post('{id}/ket-thuc', [BuoiHocTrucTuyenController::class, 'finish'])
            ->where('id', '[0-9]+')
            ->name('finish');
        Route::delete('{id}/xoa', [BuoiHocTrucTuyenController::class, 'destroy'])->name('destroy');
        Route::post('{id}/tao-zoom', [BuoiHocTrucTuyenController::class, 'createZoomMeeting'])->name('zoom');
        Route::post('{id}/link-zoom-public', [BuoiHocTrucTuyenController::class, 'publicZoomLink'])
            ->where('id', '[0-9]+')
            ->name('zoom_public_link');
        Route::post('tao-zoom-ajax', [BuoiHocTrucTuyenController::class, 'createZoomMeetingAjax'])->name('zoom_ajax');
        Route::get('{id}/tao-google-meet', [BuoiHocTrucTuyenController::class, 'googleMeetLogin'])->name('meet');
        Route::get('google-callback', [BuoiHocTrucTuyenController::class, 'googleMeetCallback'])->name('meet_callback');
        Route::redirect('don-xin-nghi', '/admincp/center/don-nghi')->name('leave_requests');
        Route::post('don-xin-nghi/{id}/duyet', [BuoiHocTrucTuyenController::class, 'approveLeave'])->name('leave_approve');
        Route::post('don-xin-nghi/{id}/tu-choi', [BuoiHocTrucTuyenController::class, 'rejectLeave'])->name('leave_reject');
    });

    // ─── BBB servers (Scalelite) ───
    Route::get('may-chu-bbb', [BbbServerController::class, 'index'])->name('ad.center.bbb_servers.index');
    Route::match(['get', 'post'], 'may-chu-bbb/kiem-tra-ngay', [BbbServerController::class, 'refresh'])
        ->middleware('throttle:30,1')
        ->name('ad.center.bbb_servers.refresh');
    Route::post('may-chu-bbb/{serverId}/trang-thai', [BbbServerController::class, 'updateState'])
        ->where('serverId', '[A-Za-z0-9-]+')
        ->middleware('throttle:20,1')
        ->name('ad.center.bbb_servers.update_state');

    // ─── Zoom Accounts Pool ───
    Route::get('zoom-accounts', [AdminCenterController::class, 'zoomAccounts']);
    Route::post('zoom-accounts/store', [AdminCenterController::class, 'zoomAccountsStore']);
    Route::post('zoom-accounts/{id}/toggle', [AdminCenterController::class, 'zoomAccountToggle']);
    Route::post('zoom-accounts/{id}/delete', [AdminCenterController::class, 'zoomAccountDelete']);
    Route::post('zoom-accounts/{id}/test', [AdminCenterController::class, 'zoomAccountTest']);

    // ─── Session Content Update (GV nhập nội dung / điểm danh) ───
    Route::post('session/{id}/update-content', [AdminCenterController::class, 'sessionUpdateContent']);

    Route::get('hoc-vien', [CenterStudentController::class, 'index'])->name('ad.center.student.index');
    Route::get('hoc-vien/them-moi', [CenterStudentController::class, 'create'])->name('ad.center.student.create');
    Route::get('hoc-vien/tai-file-mau-import', [CenterStudentController::class, 'downloadImportTemplate'])
        ->name('ad.center.student.import.template');
    Route::post('hoc-vien/store', [CenterStudentController::class, 'store'])->name('ad.center.student.store');
    Route::get('hoc-vien/{masv}/dang-ky-khoa-hoc', [CenterStudentController::class, 'courseRegistration'])
        ->name('ad.center.student.course_registration');
    Route::post('hoc-vien/{masv}/dang-ky-khoa-hoc', [CenterStudentController::class, 'registerCourses'])
        ->name('ad.center.student.register_courses');
    Route::get('hoc-vien/{masv}/lop-hoc-da-tham-gia', [CenterStudentController::class, 'classHistory'])
        ->name('ad.center.student.class_history');
    Route::get('hoc-vien/{masv}', [CenterStudentController::class, 'show'])->name('ad.center.student.show');
    Route::post('hoc-vien/{masv}/tags', [CenterStudentController::class, 'toggleStudentTag'])
        ->name('ad.center.student.tag.toggle');

    // ─── Sửa/Xóa Học viên ───
    Route::get('hoc-vien/{masv}/sua', [CenterStudentController::class, 'edit'])->name('ad.center.student.edit');
    Route::post('hoc-vien/{masv}/sua', [CenterStudentController::class, 'update'])->name('ad.center.student.update');
    Route::post('hoc-vien/{masv}/toggle-status', [CenterStudentController::class, 'toggleStatus'])->name('ad.center.student.toggleStatus');
    Route::post('hoc-vien/{masv}/xoa', [CenterStudentController::class, 'destroy'])->name('ad.center.student.destroy');
    Route::get('hoc-vien/import', [CenterClassStudentImportController::class, 'import'])->name('ad.center.student.import.form');
    Route::post('hoc-vien/import', [CenterStudentController::class, 'import'])->name('ad.center.student.import');
    Route::post('hoc-vien/import/kiem-tra-trung', [CenterStudentController::class, 'checkImportDuplicates'])
        ->name('ad.center.student.import.check_duplicates');
    Route::post('hoc-vien/progress', [CenterStudentController::class, 'markProgress'])->name('ad.center.student.progress');

    // ─── Duyệt yêu cầu chỉnh sửa hồ sơ học viên ───
    Route::get('duyet-ho-so', [CenterProfileRequestController::class, 'index'])->name('ad.center.profile_request.index');
    Route::post('duyet-ho-so/{id}/duyet', [CenterProfileRequestController::class, 'approve'])->name('ad.center.profile_request.approve');
    Route::post('duyet-ho-so/{id}/tu-choi', [CenterProfileRequestController::class, 'reject'])->name('ad.center.profile_request.reject');

    // ─── Bảng xếp hạng (Admin) ───
    Route::get('leaderboard', 'TrungTam\CenterLeaderboardController@index');
    Route::get('leaderboard/api', 'TrungTam\CenterLeaderboardController@api');
    Route::get('leaderboard/rewards', 'TrungTam\CenterLeaderboardController@rewards');
    Route::post('leaderboard/rewards', 'TrungTam\CenterLeaderboardController@updateRewards');

    // ─── Exam Extensions ───
    Route::post('thi/{examId}/them-suat-thi', [ThiCuoiHocPhanController::class, 'addSession']);
    Route::post('thi/session/{sessionId}/xoa', [ThiCuoiHocPhanController::class, 'deleteSession']);
    Route::post('thi/session/{sessionId}/register', [ThiCuoiHocPhanController::class, 'registerStudent']);
    Route::get('thi/session/{sessionId}/students', [ThiCuoiHocPhanController::class, 'ajaxSessionStudents']);
    Route::get('thi/{examId}/class-students', [ThiCuoiHocPhanController::class, 'ajaxClassStudents']);
    Route::post('thi/session/{sessionId}/sync-students', [ThiCuoiHocPhanController::class, 'ajaxSyncSessionStudents']);
    Route::post('thi/{examId}/them-cau-hoi', [ThiCuoiHocPhanController::class, 'addQuestion']);
    Route::post('thi/cau-hoi/{questionId}/xoa', [ThiCuoiHocPhanController::class, 'deleteQuestion']);
    Route::post('thi/cau-hoi/{questionId}/sua', [ThiCuoiHocPhanController::class, 'updateQuestion']);
    Route::post('thi/{examId}/random', [ThiCuoiHocPhanController::class, 'generateRandom']);
    Route::get('thi/{examId}/export', [ThiCuoiHocPhanController::class, 'exportCsv']);
    Route::get('thi/review/{attemptId}', [ThiCuoiHocPhanController::class, 'reviewAttempt']);

    Route::get('import', 'TrungTam\CenterBulkImportController@index')->name('ad.center.import.index');
    Route::post('import/results', 'TrungTam\CenterBulkImportController@importResults')->name('ad.center.import.results');
    Route::get('import/template/{type}', 'TrungTam\CenterBulkImportController@downloadTemplate')->name('ad.center.import.template');

    // ─── Điểm danh ───
    Route::get('diem-danh/{lhpId}', ['as' => 'ad.center.attendance.index', 'uses' => 'TrungTam\CenterAttendanceController@index']);
    Route::get('diem-danh/{lhpId}/diem-danh', ['as' => 'ad.center.attendance.rollcall', 'uses' => 'TrungTam\CenterAttendanceController@rollCall']);
    Route::post('diem-danh/cap-nhat', 'TrungTam\CenterAttendanceController@updateStatus');
    Route::get('diem-danh/{lhpId}/tong-hop', ['as' => 'ad.center.attendance.summary', 'uses' => 'TrungTam\CenterAttendanceController@summary']);

    // ─── Nội dung buổi học ───
    Route::get('noi-dung/{lhpId}', ['as' => 'ad.center.lesson.index', 'uses' => 'TrungTam\CenterAttendanceController@lessonContent']);
    Route::post('noi-dung/{lhpId}/them', 'TrungTam\CenterAttendanceController@storeLessonContent');
    Route::post('noi-dung/{id}/xoa', 'TrungTam\CenterAttendanceController@deleteLessonContent');

    // ─── Phê duyệt đơn nghỉ HV (đơn xìn nghỉ học viên) ───
    Route::get('don-nghi', [AdminVanHanhController::class, 'donNghiIndex'])->name('ad.center.donnghi.index');
    Route::get('thong-bao-header', [CenterHeaderNotificationController::class, 'index'])->name('ad.center.header_notification.index');
    Route::post('thong-bao-header/doc', [CenterHeaderNotificationController::class, 'markRead'])->name('ad.center.header_notification.read');
    Route::post('thong-bao-header/doc-tat-ca', [CenterHeaderNotificationController::class, 'markAllRead'])->name('ad.center.header_notification.read_all');
    Route::get('don-nghi/lop-hoc', [AdminVanHanhController::class, 'donNghiClassesBySubject']);
    Route::post('don-nghi/tao-don', [AdminVanHanhController::class, 'donNghiStore'])->name('ad.center.donnghi.store');
    Route::get('cau-hinh-bao-nghi', [AdminCenterConfigBaoNghiController::class, 'index'])->name('ad.center.cauhinh_baonghi');
    Route::post('cau-hinh-bao-nghi/luu', [AdminCenterConfigBaoNghiController::class, 'store'])->name('ad.center.cauhinh_baonghi.store');
    Route::get('cau-hinh-bao-nghi/{id}/detail', [AdminCenterConfigBaoNghiController::class, 'show'])->name('ad.center.cauhinh_baonghi.show');
    Route::post('cau-hinh-bao-nghi/{id}/xoa', [AdminCenterConfigBaoNghiController::class, 'destroy'])->name('ad.center.cauhinh_baonghi.destroy');
    Route::post('don-nghi/{id}/duyet', [AdminVanHanhController::class, 'donNghiDuyet']);
    Route::post('don-nghi/{id}/tu-choi', [AdminVanHanhController::class, 'donNghiTuChoi']);

    // ─── Quản lý dạy bù ───
    Route::get('day-bu', [AdminVanHanhController::class, 'dayBuIndex'])->name('ad.center.daybu.index');
    Route::post('day-bu/tao', [AdminVanHanhController::class, 'dayBuStore'])->name('ad.center.daybu.store');
    Route::post('day-bu/{id}/xoa', [AdminVanHanhController::class, 'dayBuDestroy'])->name('ad.center.daybu.destroy');
    Route::get('day-bu/ajax-get-teachers-and-leaves', [AdminVanHanhController::class, 'dayBuGetTeachersAndLeaves']);

    Route::get('quiz', [QuizController::class, 'index']);
    Route::get('quiz/them', [QuizController::class, 'create']);
    Route::post('quiz/them', [QuizController::class, 'store']);
    Route::get('quiz/{id}/preview-student', [QuizController::class, 'previewStudentView']);
    Route::get('quiz/{id}', [QuizController::class, 'show'])->where('id', '[0-9]+');
    Route::put('quiz/{id}/sua', [QuizController::class, 'update']);
    Route::post('quiz/{id}/recalculate', [QuizController::class, 'recalculate']);
    Route::post('quiz/{id}/xoa', [QuizController::class, 'destroy']);
    Route::post('quiz/{quizId}/them-cau-hoi', [QuizController::class, 'addQuestion']);
    Route::post('quiz/cau-hoi/{questionId}/xoa', [QuizController::class, 'deleteQuestion']);
    Route::post('quiz/cau-hoi/{questionId}/sua', [QuizController::class, 'updateQuestion']);
    Route::post('quiz/{quizId}/random', [QuizController::class, 'generateRandom']);
    Route::post('quiz/{quizId}/shuffle', [QuizController::class, 'shuffle']);
    Route::post('quiz/{quizId}/import-manual', [QuizController::class, 'importManual']);
    Route::post('quiz/{quizId}/import-group', [QuizController::class, 'importGroup']);
    Route::post('quiz/{quizId}/import-from-exam', [QuizController::class, 'importFromExam']);
    Route::get('quiz/ajax/group/{groupId}/items', [QuizController::class, 'ajaxGroupItems']);
    Route::get('quiz/ajax/exams', [QuizController::class, 'ajaxExams']);
    Route::get('quiz/ajax/exam/{examId}/questions', [QuizController::class, 'ajaxExamQuestions']);
    Route::get('quiz/attempt/{id}', [QuizController::class, 'showAttempt']);
    Route::post('quiz/attempt/{id}/grade', [QuizController::class, 'gradeAttempt']);
    Route::post('quiz/{id}/publish-grades', [QuizController::class, 'publishGrades']);
    // === AI GRADING ADMIN (Phase 3) ===
    Route::get('quiz/ai-grade', [QuizController::class, 'aiGradeList'])->name('center.admin.ai_grade.list');
    Route::post('quiz/ai-grade/{attemptId}/override', [QuizController::class, 'aiGradeOverride'])->name('center.admin.ai_grade.override');
    Route::post('quiz/ai-grade/{attemptId}/retry', [QuizController::class, 'aiGradeRetry'])->name('center.admin.ai_grade.retry');
    // === PEER REVIEW ADMIN (Phase 4) ===
    Route::get('bai-tap/peer-review', [QuizController::class, 'peerReviewDashboard'])->name('center.admin.peer_review');
    Route::post('bai-tap/{baiTapId}/assign-reviewers', [QuizController::class, 'assignPeerReviewers'])->name('center.admin.peer_review.assign');
    Route::post('bai-tap/peer-review/{subId}/aggregate', [QuizController::class, 'aggregatePeerScore'])->name('center.admin.peer_review.aggregate');
    // ─── Thi cuối HP (PR3) ───

    Route::get('thi', [ThiCuoiHocPhanController::class, 'index'])->name('ad.center.exam.index');
    Route::get('thi/them', [ThiCuoiHocPhanController::class, 'create']);
    Route::post('thi/them', [ThiCuoiHocPhanController::class, 'store']);
    Route::post('chuong-trinh/{programId}/de-thi/{id}/sao-chep', [ThiCuoiHocPhanController::class, 'copyForProgram'])
        ->whereNumber('programId')->whereNumber('id');
    Route::get('thi/{id}/preview-student', [ThiCuoiHocPhanController::class, 'previewStudentView']);
    Route::get('thi/{id}', [ThiCuoiHocPhanController::class, 'show']);
    Route::get('thi/{id}/finish', [ThiCuoiHocPhanController::class, 'finish']);
    Route::post('thi/{id}/finish-time', [ThiCuoiHocPhanController::class, 'completePendingTime']);
    Route::get('thi/{id}/sua', [ThiCuoiHocPhanController::class, 'edit']);
    Route::put('thi/{id}/sua', [ThiCuoiHocPhanController::class, 'update']);
    Route::post('thi/{id}/xoa', [ThiCuoiHocPhanController::class, 'destroy']);
    Route::post('thi/{examId}/them-cau-hoi', [ThiCuoiHocPhanController::class, 'addQuestion']);
    Route::post('thi/cau-hoi/{questionId}/xoa', [ThiCuoiHocPhanController::class, 'deleteQuestion']);
    Route::post('thi/{id}/recalculate', [ThiCuoiHocPhanController::class, 'recalculate']);
    Route::post('thi/{examId}/random', [ThiCuoiHocPhanController::class, 'generateRandom']);
    Route::post('thi/{examId}/shuffle', [ThiCuoiHocPhanController::class, 'shuffle']);
    Route::post('thi/{examId}/import-by-category', [ThiCuoiHocPhanController::class, 'importByCategory']);
    Route::post('thi/{examId}/import-manual', [ThiCuoiHocPhanController::class, 'importManual']);
    Route::post('thi/{examId}/import-group', [ThiCuoiHocPhanController::class, 'importGroup']);
    Route::post('thi/{examId}/import-from-exam', [ThiCuoiHocPhanController::class, 'importFromExam']);
    Route::get('thi/{examId}/check-pool', [ThiCuoiHocPhanController::class, 'checkPool']);
    Route::get('thi/ajax/bank-category-stats', [ThiCuoiHocPhanController::class, 'ajaxBankCategoryStats']);
    Route::get('thi/ajax/bank-category/{categoryId}/questions', [ThiCuoiHocPhanController::class, 'ajaxBankCategoryQuestions']);
    Route::get('thi/ajax/group/{groupId}/items', [QuizController::class, 'ajaxGroupItems']);
    Route::get('thi/ajax/exams', [QuizController::class, 'ajaxExams']);
    Route::get('thi/ajax/exam/{examId}/questions', [QuizController::class, 'ajaxExamQuestions']);
    // ─── Kiểm tra đầu vào (PR4) ───
    Route::get('kiem-tra-dau-vao', [EntranceTestResultController::class, 'index'])
        ->name('ad.center.kqdauvao.index');
    Route::get('kiem-tra-dau-vao/xuat-tat-ca', [EntranceTestResultController::class, 'exportAll'])
        ->name('ad.center.kqdauvao.export_all');
    Route::get('kiem-tra-dau-vao/xuat-contact-moi', [EntranceTestResultController::class, 'exportNewContacts'])
        ->name('ad.center.kqdauvao.export_new_contacts');
    Route::get('kiem-tra-dau-vao/ket-qua/{attemptId}', [EntranceTestResultController::class, 'show'])
        ->where('attemptId', '[0-9]+')
        ->name('ad.center.kqdauvao.detail');
    Route::get('kiem-tra-dau-vao/quan-ly', 'TrungTam\\CenterEntranceTestController@index')
        ->name('ad.center.kiemtradauvao.manage');
    Route::get('kiem-tra-dau-vao/them', 'TrungTam\CenterEntranceTestController@create');
    Route::post('kiem-tra-dau-vao/them', 'TrungTam\CenterEntranceTestController@store');
    Route::get('kiem-tra-dau-vao/{id}', 'TrungTam\CenterEntranceTestController@show')
        ->whereNumber('id');
    Route::put('kiem-tra-dau-vao/{id}/sua', 'TrungTam\CenterEntranceTestController@update')
        ->whereNumber('id');
    Route::post('kiem-tra-dau-vao/{id}/toggle-status', 'TrungTam\CenterEntranceTestController@toggleStatus')
        ->whereNumber('id')
        ->name('ad.center.kiemtradauvao.toggle_status');
    Route::post('kiem-tra-dau-vao/{id}/xoa', 'TrungTam\CenterEntranceTestController@destroy')
        ->whereNumber('id');
    Route::post('kiem-tra-dau-vao/{testId}/them-cau-hoi', 'TrungTam\CenterEntranceTestController@addQuestion')
        ->whereNumber('testId');
    Route::post('kiem-tra-dau-vao/cau-hoi/{questionId}/xoa', 'TrungTam\CenterEntranceTestController@deleteQuestion')
        ->whereNumber('questionId');

    // ─── Bài tập về nhà (PR4) ───
    Route::get('bai-tap', ['as' => 'ad.center.homework.index', 'uses' => 'TrungTam\CenterHomeworkController@index']);
    Route::get('bai-tap/them', 'TrungTam\CenterHomeworkController@create');
    Route::post('bai-tap/them', 'TrungTam\CenterHomeworkController@store');
    Route::get('bai-tap/{id}', 'TrungTam\CenterHomeworkController@show');
    Route::put('bai-tap/{id}/sua', 'TrungTam\CenterHomeworkController@update');
    Route::post('bai-tap/{id}/xoa', 'TrungTam\CenterHomeworkController@destroy');
    Route::post('bai-tap/them-ajax', [BaiTapVeNhaController::class, 'storeAjax'])->name('ad.center.homework.store_ajax');
    Route::post('bai-tap/chuong-trinh/cau-hoi', [BaiTapVeNhaController::class, 'saveProgramQuestionOverride'])->name('ad.center.homework.question_override');
    Route::post('bai-tap/cham/{submissionId}', 'TrungTam\CenterHomeworkController@grade');

    // ─── Bảo lưu (PR4) ───
    Route::get('bao-luu', [CenterReservationController::class, 'index'])->name('ad.center.reservation.index');
    Route::get('bao-luu/hoc-vien/search', [CenterReservationController::class, 'searchStudent']);
    Route::get('bao-luu/hoc-vien/classes', [CenterReservationController::class, 'getStudentClasses']);
    Route::get('bao-luu/them', [CenterReservationController::class, 'create']);
    Route::post('bao-luu/them', [CenterReservationController::class, 'store']);
    Route::get('bao-luu/{id}/lop-da-xep', [CenterReservationController::class, 'getAssignedClass']);
    Route::get('bao-luu/{id}/target-classes', [CenterReservationController::class, 'getTargetClasses']);
    Route::post('bao-luu/{id}/tiep-nhan', [CenterReservationController::class, 'reAdmit'])->name('ad.center.reservation.readmit');

    // ─── Chứng chỉ ───
    Route::get('chung-chi', [AdminCenterController::class, 'chungChiIndex'])->name('ad.center.certificate.index');

    Route::post('chung-chi/cap', [AdminCenterController::class, 'chungChiCap'])->name('ad.center.certificate.issue');

    Route::get('chung-chi/{id}/in', [AdminCenterController::class, 'chungChiPrint'])->name('ad.center.certificate.print');

    Route::post('chung-chi/{id}/xoa', [AdminCenterController::class, 'chungChiDestroy'])->name('ad.center.certificate.delete');

    // ─── Phôi chứng chỉ ───
    Route::get('phoi-chung-chi', [AdminVanHanhController::class, 'phoiIndex'])->name('ad.center.certtemplate.index');
    Route::post('phoi-chung-chi/them', [AdminVanHanhController::class, 'phoiStore']);
    Route::post('phoi-chung-chi/{id}/mac-dinh', [AdminVanHanhController::class, 'phoiMacDinh']);
    Route::post('phoi-chung-chi/{id}/xoa', [AdminVanHanhController::class, 'phoiDestroy']);

    // ─── Thông báo ───
    Route::get('thong-bao', [NotificationController::class, 'index'])->name('ad.center.notification.index');
    Route::post('thong-bao/gui', [NotificationController::class, 'send'])->name('ad.center.notification.send');
    Route::post('thong-bao/{id}/xoa', [NotificationController::class, 'destroy'])->name('ad.center.notification.delete');
    Route::get('thong-bao/recipient-count', [NotificationController::class, 'recipientCount'])->name('ad.center.notification.count');
    Route::get('thong-bao/recipients/search', [NotificationController::class, 'recipientSearch'])->name('ad.center.notification.recipient_search');
    Route::post('thong-bao/mau', [NotificationTemplateController::class, 'store'])->name('ad.center.notification.template.store');
    Route::post('thong-bao/mau/{id}/sua', [NotificationTemplateController::class, 'update'])->whereNumber('id')->name('ad.center.notification.template.update');
    Route::post('thong-bao/mau/{id}/xoa', [NotificationTemplateController::class, 'destroy'])->whereNumber('id')->name('ad.center.notification.template.delete');

    // ─── Phụ huynh ───
    Route::get('phu-huynh', [NotificationController::class, 'parentIndex'])->name('ad.center.phuhuynh.index');
    Route::post('phu-huynh/them', [NotificationController::class, 'parentStore']);
    Route::post('phu-huynh/{id}/sua', [NotificationController::class, 'parentUpdate']);
    Route::post('phu-huynh/{id}/xoa', [NotificationController::class, 'parentDestroy']);
    Route::post('phu-huynh/import', [NotificationController::class, 'parentImport'])->name('ad.center.phuhuynh.import');

    // ═══ ĐỢT 1: NỘI DUNG + TÀI NGUYÊN + NGƯỜI DÙNG ═══
    // ─── Môn học ───
    Route::get('mon-hoc', [MonHocController::class, 'index'])->name('ad.center.monhoc.index');
    Route::post('mon-hoc/check-ma', [MonHocController::class, 'checkMa'])->name('ad.center.monhoc.check_ma');
    Route::post('mon-hoc/them', [MonHocController::class, 'store'])->name('ad.center.monhoc.store');
    Route::post('mon-hoc/{id}/sua', [MonHocController::class, 'update'])->name('ad.center.monhoc.update');
    Route::post('mon-hoc/{id}/xoa', [MonHocController::class, 'destroy'])->name('ad.center.monhoc.destroy');
    Route::post('mon-hoc/{id}/toggle-status', [MonHocController::class, 'toggleStatus'])->name('ad.center.monhoc.toggle_status');

    // ─── Danh mục ───
    Route::get('danh-muc', [DanhMucController::class, 'index'])->name('ad.center.category.index');
    Route::post('danh-muc/them', [DanhMucController::class, 'store'])->name('ad.center.category.store');
    Route::post('danh-muc/{id}/sua', [DanhMucController::class, 'update'])->name('ad.center.category.update');
    Route::post('danh-muc/{id}/toggle-status', [DanhMucController::class, 'toggleStatus'])->name('ad.center.category.toggle_status');
    Route::post('danh-muc/{id}/xoa', [DanhMucController::class, 'destroy'])->name('ad.center.category.destroy');

    // ─── Giáo trình & Tài liệu ───
    // ─── Tài liệu ───
    Route::post('de-thi/them-ajax', [CenterDeThiController::class, 'storeAjax'])->name('ad.center.exam.store_ajax');
    Route::get('tai-lieu', [TaiLieuController::class, 'index'])->name('ad.center.tailieu.index');
    Route::post('tai-lieu/upload', [TaiLieuController::class, 'upload'])->name('ad.center.tailieu.upload');
    Route::post('tai-lieu/upload-ajax', [TaiLieuController::class, 'uploadAjax'])->name('ad.center.tailieu.upload-ajax');
    Route::post('tai-lieu/curriculum-archive', [TaiLieuController::class, 'initiateCurriculumArchive'])->name('ad.center.tailieu.curriculum_archive.initiate');
    Route::post('tai-lieu/curriculum-archive/{id}/complete', [TaiLieuController::class, 'completeCurriculumArchive'])->name('ad.center.tailieu.curriculum_archive.complete')->whereUuid('id');
    Route::get('tai-lieu/curriculum-archive/{id}', [TaiLieuController::class, 'curriculumArchiveStatus'])->name('ad.center.tailieu.curriculum_archive.status')->whereUuid('id');
    Route::post('tai-lieu/{id}/sua', [TaiLieuController::class, 'update'])->name('ad.center.tailieu.update');
    Route::post('tai-lieu/{id}/xoa', [TaiLieuController::class, 'destroy'])->name('ad.center.tailieu.destroy');
    Route::get('tai-lieu/{id}/preview-pdf', [TaiLieuController::class, 'previewPdf'])->name('ad.center.tailieu.preview_pdf');
    Route::get('tai-lieu/{id}/preview-office', [TaiLieuController::class, 'previewOffice'])->name('ad.center.tailieu.preview_office');
    Route::get('tai-lieu/{id}/download', [TaiLieuController::class, 'download'])->name('ad.center.tailieu.download');

    // ─── Ngân hàng câu hỏi ───
    Route::get('ngan-hang-cau-hoi', [NganHangCauHoiController::class, 'index'])->name('ad.center.qbank.index');
    Route::get('ngan-hang-cau-hoi/{id}/details', [NganHangCauHoiController::class, 'details'])
        ->name('ad.center.qbank.details');
    Route::post('ngan-hang-cau-hoi/them', [NganHangCauHoiController::class, 'store']);
    Route::post('ngan-hang-cau-hoi/{id}/xoa', [NganHangCauHoiController::class, 'destroy']);
    Route::get('ngan-hang-cau-hoi/{id}/sua', [NganHangCauHoiController::class, 'edit'])->name('ad.center.qbank.edit');
    Route::post('ngan-hang-cau-hoi/{id}/sua', [NganHangCauHoiController::class, 'update']);
    Route::post('ngan-hang-cau-hoi/{id}/toggle-status', [NganHangCauHoiController::class, 'toggleStatus'])
        ->name('ad.center.qbank.toggle_status');
    Route::post('ngan-hang-cau-hoi/import/preview', [NganHangCauHoiController::class, 'previewImport'])->name('ad.center.qbank.import.preview');
    Route::post('ngan-hang-cau-hoi/import/review', [NganHangCauHoiController::class, 'reviewImportQuestions'])->name('ad.center.qbank.import.review');
    Route::post('ngan-hang-cau-hoi/import', [NganHangCauHoiController::class, 'import'])->name('ad.center.qbank.import');

    // ─── Nhóm câu hỏi (Group Questions) ───
    Route::get('nhom-cau-hoi', [AdminNhomCauHoiController::class, 'index'])->name('ad.center.qgroup.index');
    Route::get('nhom-cau-hoi/them', [AdminNhomCauHoiController::class, 'create'])->name('ad.center.qgroup.create');
    Route::get('nhom-cau-hoi/file-mau-import', [AdminNhomCauHoiController::class, 'downloadImportTemplate'])
        ->name('ad.center.qgroup.import_template');
    Route::get('nhom-cau-hoi/search-bank-questions', [AdminNhomCauHoiController::class, 'searchBankQuestions'])
        ->name('ad.center.qgroup.search_bank_questions');
    Route::post('nhom-cau-hoi/preview-bank-questions', [AdminNhomCauHoiController::class, 'previewBankQuestions'])
        ->name('ad.center.qgroup.preview_bank_questions');
    Route::get('nhom-cau-hoi/search-source-groups', [AdminNhomCauHoiController::class, 'searchSourceGroups'])
        ->name('ad.center.qgroup.search_source_groups');
    Route::get('nhom-cau-hoi/source-group/{groupId}/items', [AdminNhomCauHoiController::class, 'sourceGroupItems'])
        ->name('ad.center.qgroup.source_group_items');
    Route::post('nhom-cau-hoi/preview-group-items', [AdminNhomCauHoiController::class, 'previewGroupItems'])
        ->name('ad.center.qgroup.preview_group_items');
    Route::post('nhom-cau-hoi/them', [AdminNhomCauHoiController::class, 'store']);
    Route::get('nhom-cau-hoi/{id}', [AdminNhomCauHoiController::class, 'show'])->name('ad.center.qgroup.show');
    Route::get('nhom-cau-hoi/{id}/sua', [AdminNhomCauHoiController::class, 'edit'])->name('ad.center.qgroup.edit');
    Route::post('nhom-cau-hoi/{id}/sua', [AdminNhomCauHoiController::class, 'update']);
    Route::post('nhom-cau-hoi/{id}/xoa', [AdminNhomCauHoiController::class, 'destroy']);
    Route::post('nhom-cau-hoi/{id}/tron', [AdminNhomCauHoiController::class, 'tron']);
    Route::post('nhom-cau-hoi/import', [AdminNhomCauHoiController::class, 'import']);
    Route::get('nhom-cau-hoi/{id}/questions', [AdminNhomCauHoiController::class, 'questions']);

    // ─── QL Giảng viên ───
    Route::get('giang-vien', [AdminCenterController::class, 'giangVienIndex'])->name('ad.center.teacher.index');
    Route::get('giang-vien/check', [AdminCenterController::class, 'giangVienCheck'])->name('ad.center.gv.check');
    Route::get('giang-vien/tai-file-mau-import', [AdminCenterController::class, 'giangVienDownloadImportTemplate'])->name('ad.center.teacher.import.template');
    Route::post('giang-vien/them', [AdminCenterController::class, 'giangVienStore']);
    Route::post('giang-vien/them-ajax', [AdminCenterController::class, 'giangVienQuickCreate'])->name('ad.center.gv.quick_create');
    Route::post('giang-vien/import', [AdminCenterController::class, 'giangVienImport']);
    Route::post('giang-vien/{id}/sua', [AdminCenterController::class, 'giangVienUpdate']);
    Route::post('giang-vien/{id}/xoa', [AdminCenterController::class, 'giangVienDestroy']);
    Route::post('giang-vien/{id}/toggle', [AdminCenterController::class, 'giangVienToggle'])->name('ad.center.teacher.toggle');

    Route::post('mon-hoc/them-nhanh', [AdminCenterController::class, 'monHocQuickCreate'])->name('ad.center.monhoc.quick_create');

    // ═══ CHƯƠNG TRÌNH ĐÀO TẠO ═══
    Route::get('chuong-trinh', [ChuongTrinhController::class, 'wizardIndex'])->name('ad.center.program.index_v2');
    Route::get('chuong-trinh/them', [ChuongTrinhController::class, 'wizardCreate'])->name('ad.center.program.create_v2');
    Route::post('chuong-trinh/them', [ChuongTrinhController::class, 'wizardStore'])->name('ad.center.program.store_v2');
    Route::post('chuong-trinh/tao-de-thi-ajax', [ChuongTrinhController::class, 'ajaxStoreDeThi'])->name('ad.center.program.ajax_store_dethi');
    Route::post('chuong-trinh/{id}/sua', [ChuongTrinhController::class, 'wizardUpdate'])->name('ad.center.program.update_v2');
    Route::post('chuong-trinh/{id}/xoa', [ChuongTrinhController::class, 'wizardDestroy'])->name('ad.center.program.delete');
    Route::get('chuong-trinh/{id}', 'TrungTam\CenterProgramDetailController@show')
        ->name('ad.center.program.detail_page');

    // AJAX endpoints for stat modals
    Route::get('chuong-trinh/{id}/api/hocphan', 'TrungTam\CenterProgramDetailController@hocphanJson');
    Route::get('chuong-trinh/{id}/api/cdr', 'TrungTam\CenterProgramDetailController@cdrJson');
    Route::get('chuong-trinh/{id}/api/classes', 'TrungTam\CenterProgramDetailController@classesJson');
    Route::get('chuong-trinh/{id}/api/lessons', 'TrungTam\CenterProgramDetailController@lessonsJson');
    Route::get('chuong-trinh/{id}/api/students', 'TrungTam\CenterProgramDetailController@studentsJson');
    Route::get('chuong-trinh/{id}/api/exercises', 'TrungTam\CenterProgramDetailController@exercisesJson');
    Route::get('chuong-trinh/{id}/tai-lieu/{subjectId}/{fileIndex}', 'TrungTam\CenterProgramDetailController@downloadSubjectMaterial')
        ->name('ad.center.program.subject_material');

    // ─── Sửa chương trình (form 4 bước) ───
    Route::get('chuong-trinh/{id}/sua', [ChuongTrinhController::class, 'wizardEdit'])->name('ad.center.program.edit');

    // ─── VÀO HỌC — Study Interface ───
    Route::get('chuong-trinh/{id}/hoc', [ChuongTrinhController::class, 'learn'])->name('ad.center.program.study');

    // ─── Phòng học trực tuyến (WebRTC Classroom) ───
    Route::prefix('classroom')->controller(PhongHocController::class)->group(function () {
        Route::post('slide/upload', 'uploadSlide');
        Route::post('recording/upload', 'uploadRecording');
        Route::get('class/{lhpId}', 'joinByClass')
            ->where('lhpId', '[0-9]+')
            ->name('ad.center.classroom.join_class');
        Route::get('config/{lhpId}', 'configPage')
            ->where('lhpId', '[0-9]+')
            ->name('ad.center.classroom.config');
        Route::post('config/{lhpId}', 'saveConfig')
            ->where('lhpId', '[0-9]+');
        Route::get('recordings/{lhpId}', 'recordings')
            ->where('lhpId', '[0-9]+')
            ->name('ad.center.classroom.recordings');
        Route::post('recording/{id}/delete', 'deleteRecording')
            ->where('id', '[0-9]+');
    });

    Route::get('recordings', [PhongHocController::class, 'recordingsList'])->name('ad.center.recordings.index');
    Route::get('recordings/stream/zoom/{id}', [PhongHocController::class, 'streamZoomRecording'])
        ->where('id', '[0-9]+')
        ->name('ad.center.recordings.stream.zoom');
    Route::get('recordings/stream/{id}', [PhongHocController::class, 'streamRecording'])
        ->where('id', '[0-9]+')
        ->name('ad.center.recordings.stream');
    Route::get('recordings/download/{id}', [PhongHocController::class, 'downloadRecording'])
        ->where('id', '[0-9]+')
        ->name('ad.center.recordings.download');

    Route::get('classroom/{sessionId}', [PhongHocController::class, 'join'])
        ->where('sessionId', '[0-9]+')
        ->name('ad.center.classroom.join');
    Route::post('classroom/{sessionId}/token', [WebRtcRoomController::class, 'issueToken'])
        ->where('sessionId', '[0-9]+')
        ->name('ad.center.classroom.token');
    Route::post('classroom/{sessionId}/end', [WebRtcRoomController::class, 'endForAll'])
        ->where('sessionId', '[0-9]+')
        ->name('ad.center.classroom.end');

    Route::prefix('classroom/{sessionId}/workspace')
        ->where(['sessionId' => '[0-9]+', 'materialId' => '[0-9]+', 'page' => '[0-9]+'])
        ->controller(ClassroomWorkspaceController::class)
        ->group(function () {
            Route::get('/', 'show')->defaults('workspace_role', 'admin');
            Route::get('sources', 'sources')->defaults('workspace_role', 'admin');
            Route::post('whiteboard', 'whiteboard')->defaults('workspace_role', 'admin');
            Route::post('materials/upload', 'upload')->defaults('workspace_role', 'admin');
            Route::post('materials/link', 'externalLink')->defaults('workspace_role', 'admin');
            Route::post('materials/attach', 'attach')->defaults('workspace_role', 'admin');
            Route::delete('materials/{materialId}', 'destroy')->defaults('workspace_role', 'admin');
            Route::post('materials/primary', 'primary')->defaults('workspace_role', 'admin');
            Route::post('materials/reorder', 'reorder')->defaults('workspace_role', 'admin');
            Route::get('materials/{materialId}/download', 'download')->defaults('workspace_role', 'admin');
            Route::post('presentation', 'presentation')->defaults('workspace_role', 'admin');
            Route::get('annotations/{materialId}/{page}', 'annotation')->defaults('workspace_role', 'admin');
            Route::post('annotations', 'saveAnnotation')->defaults('workspace_role', 'admin');
            Route::post('notes', 'note')->defaults('workspace_role', 'admin');
            Route::post('permission', 'permission')->defaults('workspace_role', 'admin');
        });

    Route::prefix('classroom/{sessionId}/moderation')
        ->where(['sessionId' => '[0-9]+'])
        ->controller(ClassroomModerationController::class)
        ->group(function () {
            Route::get('/', 'show')->defaults('moderation_role', 'admin');
            Route::post('stop', 'stop')->defaults('moderation_role', 'admin');
            Route::post('restriction', 'restriction')->defaults('moderation_role', 'admin');
            Route::post('kick', 'kick')->defaults('moderation_role', 'admin');
            Route::post('screen-share/acquire', 'acquireScreenShare')->defaults('moderation_role', 'admin');
            Route::post('screen-share/renew', 'renewScreenShare')->defaults('moderation_role', 'admin');
            Route::post('screen-share/release', 'releaseScreenShare')->defaults('moderation_role', 'admin');
        });

    // ═══ ĐỢT 2: TÀI NGUYÊN MULTIMEDIA + VẬN HÀNH BỔ SUNG ═══
    // ─── Bài giảng ───
    Route::get('bai-giang', [BaiGiangController::class, 'index'])->name('ad.center.baigiang.index');
    Route::post('bai-giang/them', [BaiGiangController::class, 'store'])->name('ad.center.baigiang.store');
    Route::post('bai-giang/upload-ajax', [BaiGiangController::class, 'uploadAjax'])->name('ad.center.baigiang.upload_ajax');
    Route::get('bai-giang/{id}/sua', [BaiGiangController::class, 'edit'])->name('ad.center.baigiang.edit');
    Route::post('bai-giang/{id}/sua', [BaiGiangController::class, 'update'])->name('ad.center.baigiang.update');
    Route::post('bai-giang/{id}/xoa', [BaiGiangController::class, 'destroy'])->name('ad.center.baigiang.destroy');
    Route::post('bai-giang/{id}/toggle', [BaiGiangController::class, 'toggleActive'])->name('ad.center.baigiang.toggle');
    Route::get('bai-giang/{id}/json', [BaiGiangController::class, 'show'])->name('ad.center.baigiang.show')->where('id', '[0-9]+');
    Route::post('bai-giang/{id}/duration', [BaiGiangController::class, 'saveDetectedVideoDuration'])
        ->name('ad.center.baigiang.duration')
        ->where('id', '[0-9]+');
    Route::get('bai-giang/{id}/usage', [BaiGiangController::class, 'checkUsage'])->name('ad.center.baigiang.usage')->where('id', '[0-9]+');
    Route::get('bai-giang/{id}/versions', [BaiGiangController::class, 'versions'])->name('ad.center.baigiang.versions')->where('id', '[0-9]+');
    Route::post('bai-giang/{id}/version/upload', [BaiGiangController::class, 'uploadVersion'])->name('ad.center.baigiang.version.upload')->where('id', '[0-9]+');
    Route::post('bai-giang/{id}/version/set', [BaiGiangController::class, 'setVersion'])->name('ad.center.baigiang.version.set')->where('id', '[0-9]+');
    Route::post('drive-upload/init', [BaiGiangController::class, 'driveUploadInit'])->name('ad.center.drive.upload_init');
    Route::post('drive-upload/chunk', [BaiGiangController::class, 'driveUploadChunk'])->name('ad.center.drive.upload_chunk');
    Route::post('video-library/repair-durations', [BaiGiangController::class, 'repairVideoDurations'])
        ->middleware('throttle:30,1')->name('ad.center.video_library.repair_durations');
    Route::get('video-library', [BaiGiangController::class, 'videoLibrary'])->name('ad.center.video_library');
    Route::get('audio-library', [BaiGiangController::class, 'audioLibrary'])->name('ad.center.audio_library');
    Route::get('scorm-library', [BaiGiangController::class, 'scormLibrary'])->name('ad.center.scorm_library');
    Route::get('xapi-library', [BaiGiangController::class, 'xapiLibrary'])->name('ad.center.xapi_library');

    // ─── Video Streaming API (used by bai-giang admin view) ───
    Route::get('api/center/video-url/{id}', [VideoStreamController::class, 'getSignedUrl'])
        ->name('ad.center.video.url')
        ->where('id', '[0-9]+');
    Route::get('api/center/video-stream/{id}', [VideoStreamController::class, 'stream'])
        ->name('ad.center.video.stream')
        ->where('id', '[0-9]+');
    Route::get('api/center/admin-video-url/{id}', [VideoStreamController::class, 'adminPreview'])
        ->name('ad.center.video.admin_preview')
        ->where('id', '[0-9]+');

    // ─── HLS Adaptive Bitrate Streaming (Admin) ───
    Route::get('api/center/hls-info/{id}', [VideoStreamController::class, 'hlsStreamInfo'])
        ->where('id', '[0-9]+');
    Route::get('api/center/hls-key/{id}', [VideoStreamController::class, 'hlsKeyEndpoint'])
        ->where('id', '[0-9]+');
    Route::get('api/center/hls-manifest/{id}/{labelOrMaster}/{playlist?}', [VideoStreamController::class, 'hlsManifest'])
        ->where('id', '[0-9]+');
    Route::post('api/center/retranscode/{id}', [VideoStreamController::class, 'retranscode'])
        ->where('id', '[0-9]+');

    Route::get('scorm/player/{id}', [ScormPlayerController::class, 'player'])->name('scorm.player');
    Route::get('scorm/content/{id}/{path?}', [ScormPlayerController::class, 'content'])->where('path', '.*')->name('scorm.content');
    Route::post('scorm/{id}/get', [ScormPlayerController::class, 'getData'])->name('scorm.getData');
    Route::post('scorm/{id}/commit', [ScormPlayerController::class, 'commit'])->name('scorm.commit');
    Route::post('scorm/{id}/terminate', [ScormPlayerController::class, 'terminate'])->name('scorm.terminate');
    // ─── FAQ ───
    Route::get('faq', [AdminCenterController::class, 'faqIndex'])->name('ad.center.faq.index');
    Route::post('faq/them', [AdminCenterController::class, 'faqStore']);
    Route::post('faq/{id}/xoa', [AdminCenterController::class, 'faqDestroy']);
    Route::post('faq/{id}/sua', [AdminCenterController::class, 'faqUpdate']);

    // ─── Mẫu khảo sát (Center\KhaoSat\KhaoSatController) ───
    Route::get('khao-sat', [KhaoSatController::class, 'index'])->name('ad.center.survey.index');
    Route::get('khao-sat/them', [KhaoSatController::class, 'create'])->name('ad.center.survey.create');
    Route::post('khao-sat/them', [KhaoSatController::class, 'store'])->name('ad.center.survey.store');
    Route::get('khao-sat/{id}/chi-tiet', [KhaoSatController::class, 'show'])->name('ad.center.survey.show');
    Route::get('khao-sat/{id}/sua', [KhaoSatController::class, 'edit'])->name('ad.center.survey.edit');
    Route::post('khao-sat/{id}/sua', [KhaoSatController::class, 'update'])->name('ad.center.survey.update');
    Route::post('khao-sat/{id}/xoa', [KhaoSatController::class, 'destroy'])->name('ad.center.survey.destroy');
    Route::get('khao-sat-chi-tiet/{id}', [KhaoSatController::class, 'show'])->name('ad.center.survey.show_legacy');

    // ─── Ngày nghỉ ───
    Route::get('ngay-nghi', [AdminVanHanhController::class, 'ngayNghiIndex'])->name('ad.center.holiday.index');
    Route::post('ngay-nghi/them', [AdminVanHanhController::class, 'ngayNghiStore']);
    Route::post('ngay-nghi/{id}/xoa', [AdminVanHanhController::class, 'ngayNghiDestroy']);

    // ─── Phôi chứng chỉ ───
    Route::get('phoi-chung-chi', [AdminCenterController::class, 'certificateTemplateIndex'])->name('ad.center.cert_template.index');
    Route::post('phoi-chung-chi/them', [AdminCenterController::class, 'storeCertificateTemplate'])->name('ad.center.cert_template.store');
    Route::post('phoi-chung-chi/{id}/sua', [AdminCenterController::class, 'updateCertificateTemplate'])->name('ad.center.cert_template.update');
    Route::post('phoi-chung-chi/{id}/trang-thai', [AdminCenterController::class, 'updateCertificateTemplateStatus'])->name('ad.center.cert_template.status');
    Route::post('phoi-chung-chi/{id}/xoa', [AdminCenterController::class, 'destroyCertificateTemplate'])->name('ad.center.cert_template.delete');

    // ═══ ĐỢT 3: KHÓA HỌC + ĐỀ THI + ĐÁNH GIÁ + THIẾT BỊ ═══
    // ─── Khóa học ───
    Route::get('khoa-hoc', [AdminKhoaHocController::class, 'index'])->name('ad.center.khoahoc.index');
    Route::get('khoa-hoc/them', [AdminKhoaHocController::class, 'create'])->name('ad.center.khoahoc.create');
    Route::post('khoa-hoc/check-ma-khoa', [AdminKhoaHocController::class, 'checkMaKhoa'])->name('ad.center.khoahoc.check_ma');
    Route::post('khoa-hoc/them', [AdminKhoaHocController::class, 'store'])->name('ad.center.khoahoc.store');
    Route::get('khoa-hoc/{id}', [AdminKhoaHocController::class, 'show'])->name('ad.center.khoahoc.show');
    Route::get('khoa-hoc/{id}/sua', [AdminKhoaHocController::class, 'edit'])->name('ad.center.khoahoc.edit');
    Route::post('khoa-hoc/{id}/sua', [AdminKhoaHocController::class, 'update'])->name('ad.center.khoahoc.update');
    Route::post('khoa-hoc/{id}/xoa', [AdminKhoaHocController::class, 'destroy'])->name('ad.center.khoahoc.destroy');
    // ─── Udemy-style Course Detail (frontend preview) ───
    Route::get('khoa-hoc/{id}/preview', [AdminKhoaHocController::class, 'preview'])->name('ad.center.khoahoc.preview');

    // ─── Section CRUD ───
    Route::post('khoa-hoc/{id}/section/them', [AdminKhoaHocController::class, 'sectionStore']);
    Route::post('khoa-hoc/section/{sectionId}/xoa', [AdminKhoaHocController::class, 'sectionDestroy']);

    // ─── Lecture CRUD ───
    Route::post('khoa-hoc/section/{sectionId}/lecture/them', [AdminKhoaHocController::class, 'lectureStore']);
    Route::post('khoa-hoc/lecture/{lectureId}/xoa', [AdminKhoaHocController::class, 'lectureDestroy']);

    // ─── Ngân hàng câu hỏi đơn ───
    Route::get('ngan-hang-cau-hoi', [NganHangCauHoiController::class, 'index'])->name('ad.center.qbank.index');

    Route::post('ngan-hang-cau-hoi/them', [NganHangCauHoiController::class, 'store'])->name('ad.center.qbank.store');

    Route::post('ngan-hang-cau-hoi/import', [NganHangCauHoiController::class, 'import'])->name('ad.center.qbank.import');

    Route::post('ngan-hang-cau-hoi/{id}/xoa', [NganHangCauHoiController::class, 'destroy'])->name('ad.center.qbank.destroy');

    // Thêm danh mục (AJAX)
    Route::post('danh-muc/them-nhanh', [AdminCenterController::class, 'danhMucQuickCreate'])->name('ad.center.category.quick_create');

    // ─── Đề thi ───
    Route::get('de-thi', 'Center\DeThi\CenterDeThiController@index')->name('ad.center.dethi.index');
    Route::get('de-thi/{id}/sua', [ThiCuoiHocPhanController::class, 'edit'])->name('ad.center.dethi.edit');
    Route::post('de-thi/them', 'Center\DeThi\CenterDeThiController@store');
    Route::post('de-thi/them-ajax', 'Center\DeThi\CenterDeThiController@storeAjax');
    Route::post('de-thi/{id}/xoa', 'Center\DeThi\CenterDeThiController@destroy');

    // ─── Lịch dạy trực tuyến ───
    Route::get('lich-day', [BuoiHocTrucTuyenController::class, 'schedule'])->name('ad.center.lichday.index');
    Route::get('lich-day/danh-sach', [AdminVanHanhController::class, 'lichDayIndex'])->name('ad.center.lichday.list');
    Route::post('lich-day/them', [AdminVanHanhController::class, 'lichDayStore']);
    Route::post('lich-day/{id}/xoa', [AdminVanHanhController::class, 'lichDayDestroy']);

    // ─── Kết quả thi / kiểm tra ───
    Route::get('kq-thi', [AdminVanHanhController::class, 'kqThiIndex'])->name('ad.center.kqthi.index');
    Route::post('kq-thi/{attemptId}/gui-mail', [AdminVanHanhController::class, 'kqThiSendResultEmail'])
        ->where('attemptId', '[0-9]+')
        ->name('ad.center.kqthi.send_email');
    Route::get('kq-thi/{attemptId}/xuat-pdf', [AdminVanHanhController::class, 'kqThiExportPdf'])
        ->where('attemptId', '[0-9]+')
        ->name('ad.center.kqthi.export_pdf');
    Route::get('kq-thi/{id}/chi-tiet', [AdminVanHanhController::class, 'kqThiShowDetail'])
        ->where('id', '[0-9]+')
        ->name('ad.center.kqthi.detail');
    Route::delete('kq-thi/{attemptId}/xoa', [AdminVanHanhController::class, 'kqThiDestroy'])
        ->where('attemptId', '[0-9]+')
        ->name('ad.center.kqthi.destroy');
    Route::get('kq-thi-thu', [AdminVanHanhController::class, 'kqThiThuIndex'])->name('ad.center.kqthithu.index');
    Route::post('kq-thi-thu/{attemptId}/gui-mail', [AdminVanHanhController::class, 'kqThiThuSendResultEmail'])
        ->whereNumber('attemptId')->name('ad.center.kqthithu.send_email');
    Route::get('kq-thi-thu/{attemptId}/xuat-pdf', [AdminVanHanhController::class, 'kqThiThuExportPdf'])
        ->whereNumber('attemptId')->name('ad.center.kqthithu.export_pdf');
    Route::get('kq-thi-thu/{id}/chi-tiet', [AdminVanHanhController::class, 'kqThiThuShowDetail'])
        ->whereNumber('id')->name('ad.center.kqthithu.detail');
    Route::delete('kq-thi-thu/{attemptId}/xoa', [AdminVanHanhController::class, 'kqThiThuDestroy'])
        ->whereNumber('attemptId')->name('ad.center.kqthithu.destroy');
    Route::get('thi-thu/chua-submit', [AdminVanHanhController::class, 'thiThuChuaSubmitIndex'])
        ->name('ad.center.thithu.chua_submit.index');
    Route::post('thi-thu/chua-submit/cham', [AdminVanHanhController::class, 'thiThuChuaSubmitCham'])
        ->name('ad.center.thithu.chua_submit.grade');

    // ─── Kết quả bài tập về nhà ───
    Route::get('kq-bai-tap', [AdminVanHanhController::class, 'kqBaiTapIndex'])->name('ad.center.kqbaitap.index');
    Route::get('kq-bai-tap/bai-nop/{id}', [AdminVanHanhController::class, 'kqBaiTapDetail'])->name('ad.center.kqbaitap.detail');

    // ─── Kết quả học viên theo lớp (JLPT / Kaiwa) ───
    Route::redirect('kq-hoc-vien', '/admincp/center/kq-hoc-vien/jlpt');
    Route::get('kq-hoc-vien/{line}', [CenterLearningResultController::class, 'index'])->whereIn('line', CenterLearningResultConstants::LINES)->name('ad.center.kqhocvien.index');
    Route::get('kq-hoc-vien/lop/{id}/bai-thi', [CenterLearningResultController::class, 'exams'])->whereNumber('id')->name('ad.center.kqhocvien.exams');
    Route::get('kq-hoc-vien/lop/{id}/bai-tap', [CenterLearningResultController::class, 'homework'])->whereNumber('id')->name('ad.center.kqhocvien.homework');

    // ─── Đánh giá lớp trực tuyến ───
    Route::get('danh-gia', [AdminVanHanhController::class, 'danhGiaIndex'])->name('ad.center.danhgia.index');
    Route::get('danh-gia/lop-hoc', [AdminVanHanhController::class, 'classEvaluationsIndex'])->name('ad.center.danhgia.classes');
    Route::get('danh-gia/lop-hoc/{lhpId}', [AdminVanHanhController::class, 'classEvaluationsShow'])
        ->where('lhpId', '[0-9]+')
        ->name('ad.center.danhgia.class_detail');
    Route::post('danh-gia/kiem-duyet', [SessionEvaluationController::class, 'moderate'])
        ->middleware('throttle:30,1')->name('ad.center.evaluations.moderate');
    Route::get('danh-gia/{id}/lich-su', [SessionEvaluationController::class, 'history'])
        ->whereNumber('id')->name('ad.center.evaluations.history');
    Route::get('danh-gia/hoc-vien', [AdminVanHanhController::class, 'studentEvaluationsIndex'])
        ->name('ad.center.student_evaluations.index');
    Route::get('danh-gia/hoc-vien/{lhpId}', [AdminVanHanhController::class, 'studentEvaluationsShow'])
        ->where('lhpId', '[0-9]+')
        ->name('ad.center.student_evaluations.show');
    Route::get('danh-gia/giang-vien', [AdminVanHanhController::class, 'teacherEvaluationsIndex'])
        ->name('ad.center.teacher_evaluations.index');
    Route::get('danh-gia/giang-vien/{lhpId}', [AdminVanHanhController::class, 'teacherEvaluationsShow'])
        ->where('lhpId', '[0-9]+')
        ->name('ad.center.teacher_evaluations.show');

    // ─── Chất lượng thiết bị HV ───
    Route::get('thiet-bi', [AdminVanHanhController::class, 'thietBiIndex'])->name('ad.center.thietbi.index');

    Route::post('thiet-bi/{id}/xoa', [AdminVanHanhController::class, 'thietBiDestroy']);

    // ═══ ĐỢT 4: VÀO MUỘN + BÀI TẬP + ĐƠN NGHỈ ═══
    // ─── Vào muộn (HV + GV) ───
    Route::get('vao-muon', [AdminVanHanhController::class, 'vaoMuonIndex'])->name('ad.center.vaomuon.index');

    Route::post('vao-muon/them', [AdminVanHanhController::class, 'vaoMuonStore']);

    Route::get('vao-muon/sessions', [AdminVanHanhController::class, 'vaoMuonSessions'])
        ->name('ad.center.vaomuon.sessions');

    Route::post('vao-muon/{id}/xoa', [AdminVanHanhController::class, 'vaoMuonDestroy']);

    Route::get('vao-muon/export', [AdminVanHanhController::class, 'vaoMuonExport'])->name('ad.center.vaomuon.export');

    Route::post('vao-muon/{id}/sua', [\App\Controller\Center\Admin\AdminVanHanhController::class, 'vaoMuonUpdate'])->name('ad.center.vaomuon.update');

    // ─── Bài tập về nhà ───
    Route::get('ajax-search-questions', [NganHangCauHoiController::class, 'ajaxSearch']);

    Route::get('ajax-search-homework-questions', [NganHangCauHoiController::class, 'ajaxSearchHomework']);

    Route::get('ajax-homework-question-filter-options', [NganHangCauHoiController::class, 'homeworkFilterOptions']);

    Route::get('nhom-cau-hoi/{id}/details', [AdminNhomCauHoiController::class, 'show'])->name('ad.center.qgroup.details');

    Route::get('bai-tap', [BaiTapVeNhaController::class, 'index'])->name('ad.center.baitap.index');
    Route::get('bai-tap/them', [BaiTapVeNhaController::class, 'create'])->name('ad.center.baitap.create');
    Route::post('bai-tap/them', [BaiTapVeNhaController::class, 'store']);
    Route::post('bai-tap/them-ajax', [BaiTapVeNhaController::class, 'storeAjax']);
    Route::post('chuong-trinh/{programId}/bai-tap/{id}/sao-chep', [BaiTapVeNhaController::class, 'copyForProgram'])
        ->whereNumber('programId')->whereNumber('id');
    Route::get('bai-tap/{id}/lam-thu', [SinhVienHomeWorkController::class, 'adminPreview'])->name('ad.center.baitap.preview');
    Route::get('bai-tap/{id}/sua', [BaiTapVeNhaController::class, 'edit'])->name('ad.center.baitap.edit');
    Route::post('bai-tap/{id}/sua', [BaiTapVeNhaController::class, 'update']);
    Route::post('bai-tap/{id}/xoa', [BaiTapVeNhaController::class, 'destroy']);
    Route::get('bai-tap/{id}/json', [BaiTapVeNhaController::class, 'showAjax']);
    Route::get('bai-tap/{id}/chi-tiet', [BaiTapVeNhaController::class, 'detailAjax'])->name('ad.center.baitap.detail');
    Route::post('bai-tap/{id}/sua-ajax', [BaiTapVeNhaController::class, 'updateAjax']);

    // ─── Đơn nghỉ GV (Giảng viên báo nghỉ) ───
    Route::get('don-nghi-gv', [AdminCenterController::class, 'teacherLeaveIndex'])->name('ad.center.gvleave.index');
    Route::get('don-nghi-gv/{id}/duyet', [AdminCenterController::class, 'teacherLeaveDetail'])->name('ad.center.gvleave.detail');
    Route::post('don-nghi-gv/{id}/duyet', [AdminCenterController::class, 'approveTeacherLeave'])->name('ad.center.gvleave.duyet');
    Route::post('don-nghi-gv/{id}/tu-choi', [AdminCenterController::class, 'rejectTeacherLeave'])->name('ad.center.gvleave.tuchoi');

    // ═══ ĐỢT 6: BỔ SUNG CÒN THIẾU ═══

    // ─── KQ bài tập về nhà ───
    Route::get('kq-bai-tap', [AdminVanHanhController::class, 'kqBaiTapIndex'])->name('ad.center.kqbaitap.index');

    // ─── KQ khảo sát ───
    Route::get('kq-khao-sat', [BaoCaoController::class, 'surveyResults'])->name('ad.center.kqkhaosat.index');

    // ─── Quy định GV ───
    Route::get('quy-dinh-gv', [AdminVanHanhController::class, 'quyDinhGvIndex'])->name('ad.center.quydinghgv.index');
    Route::post('quy-dinh-gv/them', [AdminVanHanhController::class, 'quyDinhGvStore']);
    Route::post('quy-dinh-gv/{id}/sua', [AdminVanHanhController::class, 'quyDinhGvUpdate']);
    Route::post('quy-dinh-gv/{id}/xoa', [AdminVanHanhController::class, 'quyDinhGvDestroy']);

    // ─── ĐG chương trình ───
    Route::get('dg-chuong-trinh', [AdminVanHanhController::class, 'dgChuongTrinhIndex'])->name('ad.center.dgchuongtrinh.index');
    Route::get('dg-chuong-trinh/{id}', [AdminVanHanhController::class, 'dgChuongTrinhShow'])
        ->where('id', '[0-9]+')
        ->name('ad.center.dgchuongtrinh.show');
    Route::get('dg-khoa-hoc', [AdminVanHanhController::class, 'dgKhoaHocIndex'])->name('ad.center.dgkhoahoc.index');
    Route::get('dg-khoa-hoc/{id}', [AdminVanHanhController::class, 'dgKhoaHocShow'])
        ->where('id', '[0-9]+')
        ->name('ad.center.dgkhoahoc.show');

    Route::get('lms-config', [AdminVanHanhController::class, 'lmsConfigIndex'])->name('ad.center.lmsconfig.index');

    Route::post('lms-config/them', [AdminVanHanhController::class, 'lmsConfigStore']);
    Route::post('lms-config/{id}/sua', [AdminVanHanhController::class, 'lmsConfigUpdate'])
        ->where('id', '[0-9]+')->name('ad.center.lmsconfig.update');
    Route::post('lms-config/{id}/toggle', [AdminVanHanhController::class, 'lmsConfigToggle'])->where('id', '[0-9]+');
    Route::post('lms-config/{id}/xoa', [AdminVanHanhController::class, 'lmsConfigDestroy'])->where('id', '[0-9]+');

    // ─── Ngân hàng Câu hỏi (CRUD + Import) ───
    Route::get('ngan-hang-cau-hoi', [NganHangCauHoiController::class, 'index'])->name('ad.center.qbank.index');

    Route::post('ngan-hang-cau-hoi/them', [NganHangCauHoiController::class, 'store']);

    Route::post('ngan-hang-cau-hoi/{id}/sua', [NganHangCauHoiController::class, 'update']);

    Route::post('ngan-hang-cau-hoi/{id}/xoa', [NganHangCauHoiController::class, 'destroy']);

    // Category management moved to dedicated controller — see danh-muc-cau-hoi routes below
    Route::post('ngan-hang-cau-hoi/import', [NganHangCauHoiController::class, 'import'])->name('ad.center.qbank.import');

    // ─── Danh mục Ngân hàng câu hỏi (Clean Arch: Controller + Handler) ───
    Route::get('danh-muc-cau-hoi', 'TrungTam\CenterCategoryController@index')->name('ad.center.category');
    Route::post('danh-muc-cau-hoi/them', 'TrungTam\CenterCategoryController@store');
    Route::post('danh-muc-cau-hoi/{id}/sua', 'TrungTam\CenterCategoryController@update');
    Route::post('danh-muc-cau-hoi/{id}/toggle', 'TrungTam\CenterCategoryController@toggleActive');
    Route::post('danh-muc-cau-hoi/{id}/xoa', 'TrungTam\CenterCategoryController@destroy');

    // ─── Phòng đào tạo (Quản lý nhân sự nội bộ) ───
    Route::get('phong-dt', [AdminVanHanhController::class, 'phongDTIndex'])->name('ad.center.phongdt');
    Route::post('phong-dt/them', [AdminVanHanhController::class, 'phongDTStore'])->name('ad.center.phongdt.store');
    Route::post('phong-dt/{id}/sua', [AdminVanHanhController::class, 'phongDTUpdate'])->whereNumber('id')->name('ad.center.phongdt.update');
    Route::post('phong-dt/{id}/xoa', [AdminVanHanhController::class, 'phongDTDestroy'])->whereNumber('id')->name('ad.center.phongdt.destroy');

    // ─── Phân quyền trung tâm ───
    Route::get('phan-quyen', [AdminVanHanhController::class, 'phanQuyenIndex'])->name('ad.center.phanquyen');
    Route::post('phan-quyen/them', [AdminVanHanhController::class, 'phanQuyenStore'])->name('ad.center.phanquyen.store');
    Route::post('phan-quyen/{id}/toggle', [AdminVanHanhController::class, 'phanQuyenToggle'])->name('ad.center.phanquyen.toggle');
    Route::post('phan-quyen/{id}/xoa', [AdminVanHanhController::class, 'phanQuyenDestroy'])->name('ad.center.phanquyen.destroy');

    // ─── Doanh nghiệp ───
    Route::get('doanh-nghiep', [AdminVanHanhController::class, 'doanhNghiepIndex'])->name('ad.center.doanhnghiep');
    Route::post('doanh-nghiep/them', [AdminVanHanhController::class, 'doanhNghiepStore'])->name('ad.center.doanhnghiep.store');
    Route::post('doanh-nghiep/{id}/sua', [AdminVanHanhController::class, 'doanhNghiepUpdate'])->whereNumber('id')->name('ad.center.doanhnghiep.update');
    Route::post('doanh-nghiep/{id}/xoa', [AdminVanHanhController::class, 'doanhNghiepDestroy'])->whereNumber('id')->name('ad.center.doanhnghiep.destroy');

    // ─── Ticket vận hành ───
    Route::get('ticket-van-hanh', [OperationTicketController::class, 'index'])->name('ad.center.ticket.index');
    Route::post('ticket-van-hanh/them', [OperationTicketController::class, 'store'])->name('ad.center.ticket.store');
    Route::post('ticket-van-hanh/{id}/sua', [OperationTicketController::class, 'update'])->name('ad.center.ticket.update');
    Route::post('ticket-van-hanh/{id}/xoa', [OperationTicketController::class, 'destroy'])->name('ad.center.ticket.destroy');
    Route::post('ticket-van-hanh/{id}/toggle', [OperationTicketController::class, 'toggleStatus'])->name('ad.center.ticket.toggle');

    // ─── Yêu cầu hỗ trợ ───
    Route::get('ho-tro', [SupportRequestController::class, 'index'])->name('ad.center.support.index');
    Route::get('ho-tro/{id}/tep/{index}', [SupportRequestController::class, 'attachment'])
        ->whereNumber('id')
        ->whereNumber('index')
        ->name('ad.center.support.attachment');
    Route::post('ho-tro/cau-hinh-danh-muc', [SupportRequestController::class, 'updateCategories'])->name('ad.center.support.categories');
    Route::get('ho-tro/tao', [SupportRequestController::class, 'create'])->name('ad.center.support.create');
    Route::post('ho-tro/gui', [SupportRequestController::class, 'store'])->name('ad.center.support.store');
    Route::post('ho-tro/{id}/cap-nhat-trang-thai', [SupportRequestController::class, 'updateStatus'])->name('ad.center.support.update_status');
    Route::post('ho-tro/{id}/xoa', [SupportRequestController::class, 'destroy'])->name('ad.center.support.destroy');

    // ─── Cài đặt gửi mail & thông báo ───
    Route::get('cai-dat-thong-bao', [NotificationSettingController::class, 'index'])->name('ad.center.notification_setting.index');
    Route::post('cai-dat-thong-bao', [NotificationSettingController::class, 'update'])->name('ad.center.notification_setting.update');
    Route::post('cai-dat-thong-bao/gui-thu', [NotificationSettingController::class, 'sendTest'])->name('ad.center.notification_setting.test');

    // ─── Mẫu Email ───
    Route::get('mau-email', [EmailTemplateController::class, 'index'])->name('ad.center.email_template.index');
    Route::post('mau-email/tai-hinh-anh', [EmailTemplateController::class, 'uploadImage'])->name('ad.center.email_template.upload_image');
    Route::post('mau-email/{id}/gui-email', [EmailTemplateController::class, 'send'])->whereNumber('id')->name('ad.center.email_template.send');
    Route::get('mau-email/them', [EmailTemplateController::class, 'create'])->name('ad.center.email_template.create');
    Route::post('mau-email/them', [EmailTemplateController::class, 'store'])->name('ad.center.email_template.store');
    Route::get('mau-email/{id}', [EmailTemplateController::class, 'show'])->whereNumber('id')->name('ad.center.email_template.show');
    Route::get('mau-email/{id}/sua', [EmailTemplateController::class, 'edit'])->whereNumber('id')->name('ad.center.email_template.edit');
    Route::post('mau-email/{id}/sua', [EmailTemplateController::class, 'update'])->whereNumber('id')->name('ad.center.email_template.update');
    Route::post('mau-email/{id}/xoa', [EmailTemplateController::class, 'destroy'])->whereNumber('id')->name('ad.center.email_template.destroy');

    // ─── Điều khoản & Chính sách công ty ───
    Route::get(CompanyPolicyConstants::ROUTE_URI, [CompanyPolicyController::class, 'index'])
        ->name(CompanyPolicyConstants::ROUTE_INDEX);
    Route::get(CompanyPolicyConstants::ROUTE_URI_CREATE, [CompanyPolicyController::class, 'create'])
        ->name(CompanyPolicyConstants::ROUTE_CREATE);
    Route::post(CompanyPolicyConstants::ROUTE_URI_CREATE, [CompanyPolicyController::class, 'store'])
        ->name(CompanyPolicyConstants::ROUTE_STORE);
    Route::get(CompanyPolicyConstants::ROUTE_URI_EDIT, [CompanyPolicyController::class, 'edit'])
        ->name(CompanyPolicyConstants::ROUTE_EDIT);
    Route::post(CompanyPolicyConstants::ROUTE_URI_EDIT, [CompanyPolicyController::class, 'update'])
        ->name(CompanyPolicyConstants::ROUTE_UPDATE);
    Route::post(CompanyPolicyConstants::ROUTE_URI_DESTROY, [CompanyPolicyController::class, 'destroy'])
        ->whereNumber('id')
        ->name(CompanyPolicyConstants::ROUTE_DESTROY);

    // ─── Quản lý Thông tin công ty ───
    Route::get('thong-tin-cong-ty', [CompanyInfoController::class, 'edit'])->name('ad.center.company_info.edit');
    Route::post('thong-tin-cong-ty', [CompanyInfoController::class, 'update'])->name('ad.center.company_info.update');

    // ─── Cấu hình nội dung trang chủ ───
    Route::get('cau-hinh-trang-chu', [HomepageConfigController::class, 'edit'])->name('ad.center.homepage_config.edit');
    Route::post('cau-hinh-trang-chu', [HomepageConfigController::class, 'update'])->name('ad.center.homepage_config.update');

    // ─── Quản lý thông tin Meta website ───
    Route::get(WebsiteMetaConstants::ROUTE_URI, [WebsiteMetaController::class, 'edit'])
        ->name(WebsiteMetaConstants::ROUTE_EDIT);
    Route::post(WebsiteMetaConstants::ROUTE_URI, [WebsiteMetaController::class, 'update'])
        ->name(WebsiteMetaConstants::ROUTE_UPDATE);

    // ─── Báo cáo thống kê (16 separate pages) ───
    Route::prefix('bao-cao')->group(function () {
        Route::get('/', [BaoCaoController::class, 'dashboard'])->name('ad.center.report.dashboard');
        Route::get('/ls-hoc-truc-tuyen', [BaoCaoController::class, 'classHistory'])->name('ad.center.report.classHistory');
        Route::get('/tt-buoi-hoc', [BaoCaoController::class, 'sessionStatus'])->name('ad.center.report.sessionStatus');
        Route::get('/kq-danh-gia', [BaoCaoController::class, 'assessmentReport'])->name('ad.center.report.assessmentReport');
        Route::get('/kq-danh-gia/xuat', [BaoCaoController::class, 'exportAssessmentReport'])->name('ad.center.report.assessmentReport.export');
        Route::get('/ls-day-gv', [BaoCaoController::class, 'teacherHistory'])->name('ad.center.report.teacherHistory');
        Route::get('/tg-giang-day', [BaoCaoController::class, 'teacherWorkload'])->name('ad.center.report.teacherWorkload');
        Route::get('/tl-theo-lop', [BaoCaoController::class, 'teacherClassHours'])->name('ad.center.report.teacherClassHours');
        Route::get('/tt-hoc-vien', [BaoCaoController::class, 'studentStatus'])->name('ad.center.report.studentStatus');
        Route::get('/kq-hoc-tap', [BaoCaoController::class, 'studentResults'])->name('ad.center.report.studentResults');
        Route::get('/tien-do-hv', [BaoCaoController::class, 'studentProgress'])->name('ad.center.report.studentProgress');
        Route::get('/ls-hoc-tap', [BaoCaoController::class, 'studentHistory'])->name('ad.center.report.studentHistory');
        Route::get('/ls-hoc-tap/lop/{classId}', [BaoCaoController::class, 'studentHistoryClass'])
            ->whereNumber('classId')
            ->name('ad.center.report.studentHistory.class');
        Route::get('/ls-hoc-tap/hoc-vien', [BaoCaoController::class, 'searchStudentHistoryStudents'])->name('ad.center.report.studentHistory.students');
        Route::get('/ls-hoc-tap/lop-hoc', [BaoCaoController::class, 'searchStudentHistoryClasses'])->name('ad.center.report.studentHistory.classes');
        Route::get('/ls-hoc-tap/loai-noi-dung', [BaoCaoController::class, 'getStudentHistoryLessonTypes'])->name('ad.center.report.studentHistory.lessonTypes');
        Route::get('/kq-khao-sat', [BaoCaoController::class, 'surveyResults'])->name('ad.center.report.surveyResults');
        Route::get('/tai-khoan', [BaoCaoController::class, 'userAccounts'])->name('ad.center.report.userAccounts');
        Route::get('/kq-bai-tap', [BaoCaoController::class, 'homeworkResults'])->name('ad.center.report.homeworkResults');
        Route::get('/kq-bai-tap/chi-tiet', [BaoCaoController::class, 'homeworkResultsDetail'])->name('ad.center.report.homeworkResults.detail');
        Route::get('/cham-cong-gv', [BaoCaoController::class, 'teacherAttendance'])->name('ad.center.report.teacherAttendance');
        Route::get('/cham-cong-gv/sessions', [BaoCaoController::class, 'teacherAttendanceSessions'])->name('ad.center.report.teacherAttendance.sessions');
        Route::post('/cham-cong-gv/adjust', [BaoCaoController::class, 'adjustTeacherAttendance'])->name('ad.center.report.teacherAttendance.adjust');
        Route::get('/cham-cong-gv/global-rate', [BaoCaoController::class, 'getGlobalSalaryRates'])->name('ad.center.report.teacherAttendance.globalRate.get');
        Route::post('/cham-cong-gv/global-rate', [BaoCaoController::class, 'updateGlobalSalaryRates'])->name('ad.center.report.teacherAttendance.globalRate.post');

        Route::get('/dang-ky', [BaoCaoController::class, 'enrollmentReport'])->name('ad.center.report.enrollmentReport');
        Route::get('/tt-xep-lop', [BaoCaoController::class, 'classAssignmentStatus'])->name('ad.center.report.classAssignmentStatus');
        Route::get('/ai-insights', [BaoCaoController::class, 'aiAlerts'])->name('ad.center.report.aiAlerts');
        Route::post('/ai-insights/action', [BaoCaoController::class, 'updateAiAlertStatus'])->name('ad.center.report.aiAlerts.action');
        Route::get('/gio-giang-gv', [BaoCaoController::class, 'gioGiangGV'])->name('ad.center.report.gioGiangGV');
    });
    // ─── Leads Management ───
    Route::get('leads', [CenterLeadController::class, 'index'])->name('center.leads.index');
    Route::get('leads/test-cleanup', [CenterLeadController::class, 'previewTestLeadCleanup'])
        ->middleware('throttle:10,1,center-test-lead-preview:')->name('center.leads.test_cleanup.preview');
    Route::post('leads/test-cleanup', [CenterLeadController::class, 'cleanTestLeads'])
        ->middleware('throttle:3,1,center-test-lead-execute:')->name('center.leads.test_cleanup.execute');
    Route::get('leads/student/{masv}', [CenterLeadController::class, 'showStudent'])->name('center.leads.show_student');
    Route::get('leads/{id}', [CenterLeadController::class, 'show'])->where('id', '[0-9]+')->name('center.leads.show');
    Route::post('leads/{id}/status', [CenterLeadController::class, 'updateStatus'])->where('id', '[0-9]+')->name('center.leads.update_status');
    Route::post('leads/{id}/convert', [CenterLeadController::class, 'convertToStudent'])->where('id', '[0-9]+')->name('center.leads.convert');
    Route::delete('leads/{id}', [CenterLeadController::class, 'destroy'])->where('id', '[0-9]+')->name('center.leads.destroy');

    // ─── Orders Management ───
    Route::get('orders', [CenterOrderController::class, 'index'])->name('center.orders.index');
    Route::get('orders/{id}', [CenterOrderController::class, 'show'])->where('id', '[0-9]+')->name('center.orders.show');
    Route::post('orders/{id}/confirm', [CenterOrderController::class, 'confirmPayment'])->where('id', '[0-9]+')->name('center.orders.confirm');
    Route::post('orders/{id}/cancel', [CenterOrderController::class, 'cancel'])->where('id', '[0-9]+')->name('center.orders.cancel');

    // ─── Quản lý Khuyến mãi (Coupon) ───
    Route::get('coupons', [CenterCouponController::class, 'index'])->name('ad.center.coupons.index');
    Route::post('coupons', [CenterCouponController::class, 'store'])->name('ad.center.coupons.store');
    Route::get('coupons/{id}/edit', [CenterCouponController::class, 'edit'])->where('id', '[0-9]+')->name('ad.center.coupons.edit');
    Route::post('coupons/{id}', [CenterCouponController::class, 'update'])->where('id', '[0-9]+')->name('ad.center.coupons.update');
    Route::post('coupons/{id}/toggle', [CenterCouponController::class, 'toggle'])->where('id', '[0-9]+')->name('ad.center.coupons.toggle');
    Route::delete('coupons/{id}', [CenterCouponController::class, 'destroy'])->where('id', '[0-9]+')->name('ad.center.coupons.destroy');
    Route::get('coupons/search-courses', [CenterCouponController::class, 'searchCourses'])->name('ad.center.coupons.search_courses');
    Route::get('coupons/search-categories', [CenterCouponController::class, 'searchCategories'])->name('ad.center.coupons.search_categories');
    Route::get('coupons/search-students', [CenterCouponController::class, 'searchStudents'])->name('ad.center.coupons.search_students');

    Route::get('nguon-hoc-vien', [CenterReferralController::class, 'index'])->name('ad.center.referral.index');
    Route::get('nguon-hoc-vien/export', [CenterReferralController::class, 'export'])->name('ad.center.referral.export');
    Route::get('nguon-hoc-vien/report/export', [CenterReferralController::class, 'exportReport'])->name('ad.center.referral.report_export');
    Route::post('nguon-hoc-vien/links/import', [CenterReferralController::class, 'importLinks'])->middleware('throttle:20,1')->name('ad.center.referral.links_import');
    Route::post('nguon-hoc-vien/links/mutate', [CenterReferralController::class, 'mutateLink'])->middleware('throttle:20,1')->name('ad.center.referral.links_mutate');

    // ─── Cấu hình thanh toán ───
    Route::get('cau-hinh-thanh-toan', [CenterPaymentConfigController::class, 'show']);
    Route::post('cau-hinh-thanh-toan', [CenterPaymentConfigController::class, 'store']);

    // ─── Trợ lý AI & Kho tri thức RAG ───
    Route::get('ai-assistant', [AdminAiController::class, 'index'])->name('ad.center.ai.index');
    Route::post('ai-assistant/reindex', [AdminAiController::class, 'reindex'])->name('ad.center.ai.reindex');
    Route::post('ai-assistant/settings', [AdminAiController::class, 'saveSettings'])->name('ad.center.ai.settings');
    Route::post('ai-assistant/test', [AdminAiController::class, 'testConnection'])->name('ad.center.ai.test');

    // Keep old route for backward compat
    Route::get('bao-cao-thong-ke', function () {
        return redirect('/admincp/center/bao-cao');
    })->name('ad.center.baocao');
});

Route::post('admincp/center/classroom/webhook/livekit', [PhongHocController::class, 'livekitWebhook'])
    ->name('center.classroom.webhook.livekit');
