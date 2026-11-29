<?php

use App\Controller\Auth\LoginController;
use App\Controller\Center\BaiTapVeNha\GiangVienHomeWorkController;
use App\Controller\Center\BaiTapVeNha\SinhVienHomeWorkController;
use App\Controller\Center\GiangVien\GvBaiGiangController;
use App\Controller\Center\GiangVien\GvCenterController;
use App\Controller\Center\GiangVien\TeacherProgramExamPreviewController;
use App\Controller\Center\GiangVien\TeacherProgramLegacyExamPreviewController;
use App\Controller\Center\JlptCertificateLeaderboardController;
use App\Controller\Center\JlptExamLeaderboardController;
use App\Controller\Center\Quiz\QuizController;
use App\Controller\GV\GvClassroomController;
use App\Controller\Center\ClassroomWorkspaceController;
use App\Controller\Center\ClassroomModerationController;
use App\Controller\Center\WebRtcRoomController;
use App\Controller\Center\SupportRequestController;
use App\Controller\Center\TeacherSessionEvaluationController;
use App\Constants\CenterLearningModeConstants;
use App\Http\Middleware\EnsureTeacherProgramPreviewAccess;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'gv/center'], function () {
    Route::get('dang-xuat', [LoginController::class, 'logout'])->name('center.gv.logout');

    Route::middleware('center.gv.auth')->group(function () {
        Route::get('/', [GvCenterController::class, 'dashboard'])->name('center.gv.dashboard');
    Route::get('lop-hoc', [GvCenterController::class, 'lopHoc'])->name('center.gv.lophoc');
    Route::get('lop-hoc-online', [GvCenterController::class, 'lopHocOnline'])->name('center.gv.lophoc_online');
    Route::match(['get', 'post'], 'lop-hoc-online/{sessionId}/vao-lop', [GvCenterController::class, 'vaoLopOnline'])
        ->whereNumber('sessionId')
        ->name('center.gv.lophoc_online.join');
    Route::post('lop-hoc-online/{sessionId}/select-material', [GvCenterController::class, 'selectSessionMaterial'])
        ->whereNumber('sessionId')
        ->name('center.gv.lophoc_online.select_material');
    Route::get('lop-hoc/{id}/bang-xep-hang-bai-thi', [JlptExamLeaderboardController::class, 'json'])
        ->whereNumber('id')
        ->name('center.gv.lophoc.exam_leaderboard');
    Route::get('lop-hoc/{id}/bang-xep-hang-chung-chi', [JlptCertificateLeaderboardController::class, 'json'])
        ->whereNumber('id')
        ->name('center.gv.lophoc.certificate_leaderboard');
    Route::get('lop-hoc/{id}', [GvCenterController::class, 'lopHocDetail'])->name('center.gv.lophoc.detail');
    Route::get('lop-hoc/{classId}/danh-gia', [TeacherSessionEvaluationController::class, 'show'])
        ->whereNumber('classId')->name('center.gv.session_evaluations');
    Route::post('lop-hoc/{classId}/danh-gia/{sessionId}/{mode}', [TeacherSessionEvaluationController::class, 'submit'])
        ->whereIn('mode', CenterLearningModeConstants::SESSION_MODES)
        ->whereNumber(['classId', 'sessionId'])->middleware('throttle:10,1')
        ->name('center.gv.session_evaluations.submit');
    Route::get('classroom/{sessionId}', [GvClassroomController::class, 'join'])->name('gv.center.classroom.join');
    Route::post('classroom/{sessionId}/joined', [GvClassroomController::class, 'markJoined'])->name('gv.center.classroom.joined');
    Route::post('classroom/{sessionId}/left', [GvClassroomController::class, 'markLeft'])->name('gv.center.classroom.left');
    Route::post('classroom/{sessionId}/recording', [GvClassroomController::class, 'uploadRecording'])->name('gv.center.classroom.recording');
    Route::post('classroom/{sessionId}/recording/start', [GvClassroomController::class, 'startRecording'])->name('gv.center.classroom.recording.start');
    Route::post('classroom/{sessionId}/recording/stop', [GvClassroomController::class, 'stopRecording'])->name('gv.center.classroom.recording.stop');
    Route::post('classroom/{sessionId}/recording/metadata', [GvClassroomController::class, 'setRecordingMetadata'])->name('gv.center.classroom.recording.metadata');
    Route::post('classroom/{sessionId}/token', [WebRtcRoomController::class, 'issueToken'])->name('gv.center.classroom.token');
    Route::post('classroom/{sessionId}/end', [WebRtcRoomController::class, 'endForAll'])->name('gv.center.classroom.end');
    Route::prefix('classroom/{sessionId}/workspace')
        ->where(['sessionId' => '[0-9]+', 'materialId' => '[0-9]+', 'page' => '[0-9]+'])
        ->controller(ClassroomWorkspaceController::class)
        ->group(function () {
            Route::get('/', 'show')->defaults('workspace_role', 'teacher');
            Route::get('sources', 'sources')->defaults('workspace_role', 'teacher');
            Route::post('whiteboard', 'whiteboard')->defaults('workspace_role', 'teacher');
            Route::post('materials/upload', 'upload')->defaults('workspace_role', 'teacher');
            Route::post('materials/link', 'externalLink')->defaults('workspace_role', 'teacher');
            Route::post('materials/attach', 'attach')->defaults('workspace_role', 'teacher');
            Route::delete('materials/{materialId}', 'destroy')->defaults('workspace_role', 'teacher');
            Route::post('materials/primary', 'primary')->defaults('workspace_role', 'teacher');
            Route::post('materials/reorder', 'reorder')->defaults('workspace_role', 'teacher');
            Route::get('materials/{materialId}/download', 'download')->defaults('workspace_role', 'teacher');
            Route::post('presentation', 'presentation')->defaults('workspace_role', 'teacher');
            Route::get('annotations/{materialId}/{page}', 'annotation')->defaults('workspace_role', 'teacher');
            Route::post('annotations', 'saveAnnotation')->defaults('workspace_role', 'teacher');
            Route::post('notes', 'note')->defaults('workspace_role', 'teacher');
            Route::post('permission', 'permission')->defaults('workspace_role', 'teacher');
        });
    Route::prefix('classroom/{sessionId}/moderation')
        ->where(['sessionId' => '[0-9]+'])
        ->controller(ClassroomModerationController::class)
        ->group(function () {
            Route::get('/', 'show')->defaults('moderation_role', 'teacher');
            Route::post('stop', 'stop')->defaults('moderation_role', 'teacher');
            Route::post('restriction', 'restriction')->defaults('moderation_role', 'teacher');
            Route::post('kick', 'kick')->defaults('moderation_role', 'teacher');
            Route::post('screen-share/acquire', 'acquireScreenShare')->defaults('moderation_role', 'teacher');
            Route::post('screen-share/renew', 'renewScreenShare')->defaults('moderation_role', 'teacher');
            Route::post('screen-share/release', 'releaseScreenShare')->defaults('moderation_role', 'teacher');
        });
    Route::get('xep-hang', [GvCenterController::class, 'xepHang'])->name('center.gv.leaderboard');
    Route::get('thoi-khoa-bieu', [GvCenterController::class, 'thoiKhoaBieu'])->name('center.gv.tkb');
    Route::get('tkb-tuan', [GvCenterController::class, 'weeklyTimetable'])->name('center.gv.tkb_tuan');
    Route::get('tkb-thang', [GvCenterController::class, 'monthlyTimetable'])->name('center.gv.tkb_thang');
    Route::get('thong-ke-gio', [GvCenterController::class, 'thongKeGio'])->name('center.gv.thongkegio');
    Route::get('chuong-trinh', [GvCenterController::class, 'chuongTrinh'])->name('center.gv.program');
    Route::get('chuong-trinh/{id}/hoc', [GvCenterController::class, 'chuongTrinhLearn'])
        ->whereNumber('id')->name('center.gv.program.learn');
    Route::get('chuong-trinh/{id}', [GvCenterController::class, 'chuongTrinhDetail'])
        ->whereNumber('id')->name('center.gv.program.detail');
    Route::get('chuong-trinh/tai-lieu/{id}/xem-pdf', [GvCenterController::class, 'chuongTrinhDocumentPreview'])
        ->whereNumber('id')->defaults('preview_type', 'document')
        ->middleware(EnsureTeacherProgramPreviewAccess::class)->name('center.gv.program.preview.document');
    Route::get('chuong-trinh/tai-lieu/{id}/xem-office', [GvCenterController::class, 'chuongTrinhOfficeDocumentPreview'])
        ->whereNumber('id')->defaults('preview_type', 'document')
        ->middleware(EnsureTeacherProgramPreviewAccess::class)->name('center.gv.program.preview.office');
    Route::get('chuong-trinh/de-thi/{id}/xem-thu', [TeacherProgramLegacyExamPreviewController::class, 'show'])
        ->whereNumber('id')->defaults('preview_type', 'legacy_exam')
        ->middleware(EnsureTeacherProgramPreviewAccess::class)->name('center.gv.program.preview.legacy_exam');
    Route::get('chuong-trinh/thi/{id}/xem-thu', [TeacherProgramExamPreviewController::class, 'show'])
        ->whereNumber('id')->defaults('preview_type', 'center_exam')
        ->middleware(EnsureTeacherProgramPreviewAccess::class)->name('center.gv.program.preview.exam');
    Route::post('chuong-trinh/thi/{id}/nop-thu', [TeacherProgramExamPreviewController::class, 'submit'])
        ->whereNumber('id')->defaults('preview_type', 'center_exam')
        ->middleware(EnsureTeacherProgramPreviewAccess::class)->name('center.gv.program.preview.exam_submit');
    Route::get('chuong-trinh/bai-tap/{id}/xem-thu', [SinhVienHomeWorkController::class, 'adminPreview'])
        ->whereNumber('id')->defaults('preview_type', 'homework')
        ->middleware(EnsureTeacherProgramPreviewAccess::class)->name('center.gv.program.preview.homework');
    Route::get('bai-giang', [GvBaiGiangController::class, 'index'])->name('center.gv.lectures.index');
    Route::post('bai-giang/them', [GvBaiGiangController::class, 'store'])->name('center.gv.lectures.store');
    Route::post('bai-giang/{source}/{id}/sua', [GvBaiGiangController::class, 'update'])->name('center.gv.lectures.update');
    Route::get('bai-giang/{source}/{id}/mo', [GvBaiGiangController::class, 'open'])->name('center.gv.lectures.open');
    Route::get('bai-giang/{source}/{id}/tai', [GvBaiGiangController::class, 'download'])->name('center.gv.lectures.download');
    Route::get('lich-su', [GvCenterController::class, 'lichSu'])->name('center.gv.history');
    Route::get('lich-su/export-excel', [GvCenterController::class, 'exportHistoryExcel'])->name('center.gv.history.export_excel');
    Route::get('lich-su/danh-gia-hoc-vien', [GvCenterController::class, 'getStudentEvaluation'])->name('center.gv.history.student_evaluation.get');
    Route::post('lich-su/danh-gia-hoc-vien', [GvCenterController::class, 'saveStudentEvaluation'])->name('center.gv.history.student_evaluation.save');
    Route::get('lich-su/xem-ban-ghi/{sessionId}', [GvCenterController::class, 'streamRecording'])
        ->where('sessionId', '[0-9]+')
        ->name('center.gv.history.recording');
    Route::get('lich-su/{lopId}', [GvCenterController::class, 'lichSuDetail'])
        ->where('lopId', '[0-9]+')
        ->name('center.gv.history.detail');
    Route::get('diem-danh', [GvCenterController::class, 'diemDanh'])->name('center.gv.attendance');
    Route::get('diem-danh-data', [GvCenterController::class, 'diemDanhData'])->name('center.gv.attendance.data');
    Route::get('diem-danh-export', [GvCenterController::class, 'downloadDiemDanh'])->name('center.gv.attendance.export');
    Route::post('save-diem-danh', [GvCenterController::class, 'saveDiemDanh'])->name('center.gv.attendance.save');
    Route::post('save-diem-danh-note', [GvCenterController::class, 'saveDiemDanhNote'])->name('center.gv.attendance.note');
    Route::post('save-noi-dung', [GvCenterController::class, 'saveNoiDung'])->name('center.gv.attendance.content');
    Route::post('save-zoom-link', [GvCenterController::class, 'saveZoomLink'])->name('center.gv.zoom.save');
    Route::post('sessions/{sessionId}/ket-thuc', [GvCenterController::class, 'finishSession'])
        ->where('sessionId', '[0-9]+')
        ->name('center.gv.session.finish');
    Route::get('api/session-dates/{lhpId}', [GvCenterController::class, 'sessionDates']);
    Route::get('api/leave-range-sessions', [GvCenterController::class, 'leaveRangeSessions']);
    Route::get('kiem-tra', [GvCenterController::class, 'kiemTra'])->name('center.gv.kiemtra');
    Route::get('bao-cao-ket-qua', [GvCenterController::class, 'assessmentReport'])->name('center.gv.assessment-report');
    Route::get('bao-cao-ket-qua/xuat', [GvCenterController::class, 'exportAssessmentReport'])->name('center.gv.assessment-report.export');
    Route::get('kiem-tra/lop/{classId}', [GvCenterController::class, 'kiemTraClass'])->where('classId', '[0-9]+')->name('center.gv.kiemtra.class');
    Route::post('kiem-tra/toggle-publish', [GvCenterController::class, 'kiemTraTogglePublish'])->name('center.gv.kiemtra.toggle');
    Route::get('kiem-tra/{type}/{id}/results', [GvCenterController::class, 'kiemTraResults'])->name('center.gv.kiemtra.results');
    Route::get('kiem-tra/exam/{examId}/attempts', [GvCenterController::class, 'examAttempts'])->name('center.gv.exam.attempts');
    Route::get('kiem-tra/exam/{examId}/attempt/{attemptId}', [GvCenterController::class, 'examAttempt'])->name('center.gv.exam.attempt');
    Route::post('kiem-tra/exam/{examId}/attempt/{attemptId}/grade', [GvCenterController::class, 'saveExamAttemptGrade'])->name('center.gv.exam.attempt.grade');
    Route::post('danh-muc/them-nhanh', [GvCenterController::class, 'danhMucThemNhanh'])->name('center.gv.category.quick_create');
    Route::get('ngan-hang-cauhoi', [GvCenterController::class, 'nganHangCauHoi'])->name('center.gv.questionbank');
    Route::get('ngan-hang-cauhoi/{id}/chi-tiet', [GvCenterController::class, 'nganHangCauHoiChiTiet'])->where('id', '[0-9]+')->name('center.gv.questionbank.detail');
    Route::post('ngan-hang-cauhoi/them', [GvCenterController::class, 'nganHangCauHoiThem'])->name('center.gv.questionbank.store');
    Route::post('ngan-hang-cauhoi/{id}/sua', [GvCenterController::class, 'nganHangCauHoiSua'])->where('id', '[0-9]+')->name('center.gv.questionbank.update');
    Route::post('ngan-hang-cauhoi/{id}/cap-nhat', [GvCenterController::class, 'nganHangCauHoiSua'])->where('id', '[0-9]+');
    Route::post('ngan-hang-cauhoi/{id}/xoa', [GvCenterController::class, 'nganHangCauHoiXoa'])->where('id', '[0-9]+')->name('center.gv.questionbank.destroy');
    Route::post('ngan-hang-cauhoi/import/preview', [GvCenterController::class, 'previewImportQuestions'])->name('center.gv.questionbank.import.preview');
    Route::post('ngan-hang-cauhoi/import/review', [GvCenterController::class, 'reviewImportQuestions'])->name('center.gv.questionbank.import.review');
    Route::post('ngan-hang-cauhoi/import', [GvCenterController::class, 'importQuestions'])->name('center.gv.questionbank.import');
    Route::get('ngan-hang-cauhoi/nhom/file-mau-import', [GvCenterController::class, 'nganHangCauHoiNhomFileMauImport'])->name('center.gv.questionbank.group.import_template');
    Route::post('ngan-hang-cauhoi/nhom/import', [GvCenterController::class, 'nganHangCauHoiNhomImport'])->name('center.gv.questionbank.group.import');
    Route::get('ngan-hang-cauhoi/nhom/them', [GvCenterController::class, 'nganHangCauHoiNhomThemForm'])->name('center.gv.questionbank.group.create');
    Route::get('ngan-hang-cauhoi/nhom/{id}/sua', [GvCenterController::class, 'nganHangCauHoiNhomSuaForm'])->where('id', '[0-9]+')->name('center.gv.questionbank.group.edit');
    Route::get('ngan-hang-cauhoi/nhom/search-bank-questions', [GvCenterController::class, 'searchBankQuestionsForGroup'])->name('center.gv.questionbank.group.search_bank_questions');
    Route::post('ngan-hang-cauhoi/nhom/preview-bank-questions', [GvCenterController::class, 'previewBankQuestionsForGroup'])->name('center.gv.questionbank.group.preview_bank_questions');
    Route::get('ngan-hang-cauhoi/nhom/search-source-groups', [GvCenterController::class, 'searchSourceGroupsForGroup'])->name('center.gv.questionbank.group.search_source_groups');
    Route::get('ngan-hang-cauhoi/nhom/source-group/{groupId}/items', [GvCenterController::class, 'sourceGroupItemsForGroup'])->where('groupId', '[0-9]+')->name('center.gv.questionbank.group.source_group_items');
    Route::post('ngan-hang-cauhoi/nhom/preview-group-items', [GvCenterController::class, 'previewGroupItemsForGroup'])->name('center.gv.questionbank.group.preview_group_items');
    Route::get('ngan-hang-cauhoi/nhom/{id}/chi-tiet', [GvCenterController::class, 'nganHangCauHoiNhomChiTiet'])->where('id', '[0-9]+')->name('center.gv.questionbank.group.detail');
    Route::post('ngan-hang-cauhoi/nhom/them', [GvCenterController::class, 'nganHangCauHoiNhomThem'])->name('center.gv.questionbank.group.store');
    Route::post('ngan-hang-cauhoi/nhom/{id}/sua', [GvCenterController::class, 'nganHangCauHoiNhomSua'])->where('id', '[0-9]+')->name('center.gv.questionbank.group.update');
    Route::post('ngan-hang-cauhoi/nhom/{id}/cap-nhat', [GvCenterController::class, 'nganHangCauHoiNhomSua'])->where('id', '[0-9]+');
    Route::post('ngan-hang-cauhoi/nhom/{id}/xoa', [GvCenterController::class, 'nganHangCauHoiNhomXoa'])->where('id', '[0-9]+')->name('center.gv.questionbank.group.destroy');
    Route::redirect('cham-thi', '/gv/center/kiem-tra')->name('center.gv.marking_list');
    Route::get('cham-quiz', [QuizController::class, 'markingList'])->name('center.gv.marking_quiz_list');
    Route::get('cham-bai-chapter', [QuizController::class, 'markingList'])->name('center.gv.marking_chapter_list');
    Route::get('cham-bai-chapter/quiz/{id}', [QuizController::class, 'markingDetail'])->name('center.gv.marking_chapter_detail');
    Route::post('cham-bai-chapter/quiz/{id}/remind-submission', [QuizController::class, 'sendSubmissionReminder'])->name('center.gv.marking_chapter_remind_submission');
    Route::get('cham-bai-chapter/quiz/{id}/preview', [QuizController::class, 'ajaxQuizPreview'])->name('center.gv.marking_chapter_preview');
    Route::post('cham-bai-chapter/quiz/{id}/toggle-publish', [QuizController::class, 'publishGrades'])->name('center.gv.marking_chapter_toggle_publish');
    Route::get('cham-bai-chapter/quiz/{id}/export-excel', [QuizController::class, 'exportMarkingExcel'])->name('center.gv.marking_chapter_export_excel');
    Route::get('cham-bai-chapter/attempt/{id}', [QuizController::class, 'showAttempt'])->name('center.gv.marking_chapter_attempt');
    Route::post('cham-bai-chapter/attempt/{id}/grade', [QuizController::class, 'gradeAttempt'])->name('center.gv.marking_chapter_save');
    Route::get('cham-thi/quiz/{id}', [QuizController::class, 'markingDetail'])->name('center.gv.marking_detail');
    Route::get('cham-thi/attempt/{id}', [QuizController::class, 'showAttempt'])->name('center.gv.marking_attempt');
    Route::post('cham-thi/attempt/{id}/grade', [QuizController::class, 'gradeAttempt'])->name('center.gv.marking_save');
    Route::get('bai-tap', [GiangVienHomeWorkController::class, 'index'])->name('center.gv.homework');
    Route::get('bai-tap/{id}/bai-nop', [GiangVienHomeWorkController::class, 'submissions'])->name('center.gv.homework.submissions');
    Route::get('bai-tap/bai-nop/{submitId}/tai-file', [GiangVienHomeWorkController::class, 'downloadAssignmentFile'])->name('center.gv.homework.download_assignment');
    Route::get('bai-tap/bai-nop/{submitId}/tai-file/{fileId}', [GiangVienHomeWorkController::class, 'downloadAssignmentFile'])->name('center.gv.homework.download_assignment_file');
    Route::get('bai-tap/bai-nop/{submitId}/cham', [GiangVienHomeWorkController::class, 'grading'])->name('center.gv.homework.grading');
    Route::post('bai-tap/bai-nop/{submitId}/cham', [GiangVienHomeWorkController::class, 'saveGrade'])->name('center.gv.homework.save_grade');
    Route::get('ho-so', [GvCenterController::class, 'hoSo'])->name('center.gv.profile');
    Route::post('ho-so/cap-nhat', [GvCenterController::class, 'capNhatHoSo'])->name('center.gv.profile.update');
    Route::get('bao-nghi', [GvCenterController::class, 'baoNghi'])->name('center.gv.leave');
    Route::post('bao-nghi/tao', [GvCenterController::class, 'baoNghiTao']);
    Route::post('bao-nghi/{id}/duyet', [GvCenterController::class, 'baoNghiDuyet']);
    Route::post('bao-nghi/{id}/tu-choi', [GvCenterController::class, 'baoNghiTuChoi']);
    Route::post('bao-nghi/{id}/huy', [GvCenterController::class, 'baoNghiHuy']);
    Route::get('don-nghi', [GvCenterController::class, 'studentLeave'])->name('center.gv.student_leave');
    Route::post('don-nghi/{id}/duyet', [GvCenterController::class, 'studentLeaveApprove'])->name('center.gv.student_leave.approve');
    Route::post('don-nghi/{id}/tu-choi', [GvCenterController::class, 'studentLeaveReject'])->name('center.gv.student_leave.reject');
    Route::get('thong-bao', [GvCenterController::class, 'thongBao'])->name('center.gv.notification');
    Route::get('thong-bao-preview', [GvCenterController::class, 'thongBaoPreview'])->name('center.gv.notification.preview');
    Route::post('thong-bao/doc-tat-ca', [GvCenterController::class, 'docTatCaThongBao'])->name('center.gv.notification.read_all');
    Route::post('thong-bao/{id}/doc', [GvCenterController::class, 'docThongBao'])->name('center.gv.notification.read');
    Route::get('ho-tro', [SupportRequestController::class, 'index'])->name('center.gv.support.index');
    Route::get('ho-tro/tao', [SupportRequestController::class, 'create'])->name('center.gv.support.create');
    Route::post('ho-tro/gui', [SupportRequestController::class, 'store'])->name('center.gv.support.store');
    Route::get('quy-dinh', [GvCenterController::class, 'quyDinh'])->name('center.gv.quydinh');
    });
});
