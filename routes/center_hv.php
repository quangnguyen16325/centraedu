<?php

use App\Constants\CenterLearningModeConstants;
use App\Constants\HocVienAssessmentConstants;
use App\Controller\Api\V1\HomeworkWebviewController;
use App\Controller\Api\V1\HocVienLearningContentController;
use App\Constants\HocVienLearningContentConstants;
use App\Controller\Center\CenterAuthController;
use App\Controller\Center\HocVien\HocVienAiTutorController;
use App\Controller\Center\HocVien\HocVienDashboardController;
use App\Controller\Center\HocVien\HocVienBaoCaoController;
use App\Controller\Center\HocVien\HocVienKhoaHocController;
use App\Controller\Center\BaiGiang\VideoStreamController;
use App\Controller\Center\HocVien\HocVienKhaoSatController;
use App\Controller\Center\HocVien\HocVienQuizController;
use App\Controller\Center\HocVien\HocVienThiController;
use App\Controller\Center\HocVien\HocVienUtilController;
use App\Controller\Center\HocVien\HocVienDonNghiController;
use App\Controller\Center\JlptCertificateLeaderboardController;
use App\Controller\Center\JlptExamLeaderboardController;
use App\Controller\Center\LopHoc\SinhVienLopHocController;
use App\Controller\Center\BaiTapVeNha\SinhVienHomeWorkController;
use App\Controller\SV\SvPeerReviewController;
use App\Controller\SV\SvClassroomController;
use App\Controller\Center\ClassroomWorkspaceController;
use App\Controller\Center\ClassroomModerationController;
use App\Controller\Center\WebRtcRoomController;
use App\Controller\Center\SupportRequestController;
use App\Controller\Center\SessionEvaluationController;
use Illuminate\Support\Facades\Route;

// TRUNG TÂM ĐÀO TẠO — CỔNG HỌC VIÊN
// ═══════════════════════════════════════════════════
// Shared routes registered under both /sv/center and /hoc-vien
Route::get('mobile/homework/webview/bootstrap', [HomeworkWebviewController::class, 'bootstrap'])
    ->name(HocVienAssessmentConstants::HOMEWORK_WEBVIEW_BOOTSTRAP_ROUTE);

Route::post('mobile/homework/webview', [HomeworkWebviewController::class, 'consume'])
    ->middleware('throttle:120,1')
    ->name(HocVienAssessmentConstants::HOMEWORK_WEBVIEW_ROUTE);

Route::get('mobile/content/preview/bootstrap', [HocVienLearningContentController::class, 'previewBootstrap'])
    ->name(HocVienLearningContentConstants::DOCX_PREVIEW_BOOTSTRAP_ROUTE);
Route::post('mobile/content/preview', [HocVienLearningContentController::class, 'previewConsume'])
    ->middleware('throttle:120,1')
    ->name(HocVienLearningContentConstants::DOCX_PREVIEW_CONSUME_ROUTE);
Route::get('mobile/content/preview/view', [HocVienLearningContentController::class, 'previewView'])
    ->middleware('throttle:30,1')->name(HocVienLearningContentConstants::DOCX_PREVIEW_VIEW_ROUTE);

$centerHvRoutes = function () {
    $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';
    Route::get('xac-thuc-otp', [CenterAuthController::class, 'otpForm'])->name('center.hv.otp');
    Route::post('xac-thuc-otp', [CenterAuthController::class, 'verifyOtp'])->name('center.hv.otp.verify')->middleware('throttle:5,1');
    Route::get('doi-mat-khau-bat-buoc', [CenterAuthController::class, 'forcePasswordForm'])->name('center.hv.force_password');
    Route::post('doi-mat-khau-bat-buoc', [CenterAuthController::class, 'updateForcedPassword'])->name('center.hv.force_password.update');

    Route::get('/', [HocVienDashboardController::class, 'index'])->name('center.hv.dashboard');
    Route::get('bao-cao', [HocVienBaoCaoController::class, 'index'])->name('center.hv.report');

    Route::get('tat-ca-khoa-hoc', [HocVienKhoaHocController::class, 'tatCaKhoaHoc'])->name('center.hv.catalog');
    Route::post('dang-ky-khoa-hoc/{id}', [HocVienKhoaHocController::class, 'dangKy'])->name('center.hv.register');

    Route::get('khoa-hoc', [HocVienKhoaHocController::class, 'danhSach'])->name('center.hv.courses');
    Route::get('khoa-hoc/{id}', [HocVienKhoaHocController::class, 'chiTiet'])->name('center.hv.course.detail');

    Route::get('lop-hoc', [HocVienKhoaHocController::class, 'lopHoc'])->name('center.hv.classes');
    // Exam leaderboard
    Route::get('lop-hoc/{id}/bang-xep-hang-bai-thi', [JlptExamLeaderboardController::class, 'json'])
        ->whereNumber('id')
        ->name('center.hv.class.exam_leaderboard');
    // Certificate leaderboard
    Route::get('lop-hoc/{id}/bang-xep-hang-chung-chi', [JlptCertificateLeaderboardController::class, 'json'])
        ->whereNumber('id')
        ->name('center.hv.class.certificate_leaderboard');
    Route::get('lop-hoc/{id}', [SinhVienLopHocController::class, 'show'])->name('center.hv.class.detail');
    Route::get('lop-hoc/{classId}/danh-gia', [SessionEvaluationController::class, 'show'])
        ->whereNumber('classId')->name('center.hv.session_evaluations');
    Route::post('lop-hoc/{classId}/danh-gia/{sessionId}/{mode}', [SessionEvaluationController::class, 'submit'])
        ->whereIn('mode', [CenterLearningModeConstants::ONLINE_MODE, CenterLearningModeConstants::OFFLINE_MODE])
        ->whereNumber(['classId', 'sessionId'])->middleware('throttle:10,1')
        ->name('center.hv.session_evaluations.submit');
    Route::get('lop-hoc/{id}/hoc', [HocVienKhoaHocController::class, 'vaoHoc'])->name('center.hv.class.learn');
    Route::get('lop-hoc/{classId}/tu-vung/{materialId}/preview-pdf', [HocVienKhoaHocController::class, 'previewVocabularyPdf'])
        ->whereNumber(['classId', 'materialId'])
        ->name('center.hv.class.vocabulary_preview_pdf');
    Route::get('lop-hoc/{classId}/tai-lieu/{materialId}/preview-pdf', [HocVienKhoaHocController::class, 'previewMaterialPdf'])
        ->whereNumber(['classId', 'materialId'])
        ->name('center.hv.class.material_preview_pdf');
    Route::get('lop-hoc/{classId}/tai-lieu/{materialId}/preview-office', [HocVienKhoaHocController::class, 'previewMaterialOffice'])
        ->whereNumber(['classId', 'materialId'])
        ->name('center.hv.class.material_preview_office');

    Route::get('tkb-thang', [HocVienKhoaHocController::class, 'monthlyTimetable'])->name('center.hv.tkb_thang');

    Route::get('lop-truc-tuyen', [HocVienKhoaHocController::class, 'phongHocOnline'])->name('center.hv.online_class');

    Route::get('bai-hoc', [HocVienKhoaHocController::class, 'danhSachBaiHoc'])->name('center.hv.lessons');

    Route::post('progress', [HocVienKhoaHocController::class, 'updateProgress'])->name('center.hv.progress');

    // Phase 5: hoc-tap closures → HocVienHocTapController (TODO - to be created)
    // For now keeping as-is; hoc-tap routes below:
    // Route::get('hoc-tap', [HocVienHocTapController::class, 'index'])->name('center.hv.hoctap');
    // Route::get('hoc-tap/{id}', [HocVienHocTapController::class, 'player'])->name('center.hv.hoctap.player');
    // Route::post('hoc-tap/progress', [HocVienHocTapController::class, 'updateProgress']);

    // ─── Video Streaming (protected R2 videos) ───
    Route::get('api/center/video-token/{id}', [VideoStreamController::class, 'getStreamToken'])
        ->name('center.video.token_hv')
        ->where('id', '[0-9]+');
    Route::get('api/center/video-stream/{id}', [VideoStreamController::class, 'stream'])
        ->name('center.video.stream')
        ->where('id', '[0-9]+');
    Route::get('api/center/video-url/{id}', [VideoStreamController::class, 'getSignedUrl'])
        ->name('center.video.url')
        ->where('id', '[0-9]+');
    Route::get('api/center/admin-video-url/{id}', [VideoStreamController::class, 'adminPreview'])
        ->name('center.video.admin_preview')
        ->where('id', '[0-9]+');

    // ─── HLS Adaptive Bitrate Streaming ───
    Route::get('api/center/hls-info/{id}', [VideoStreamController::class, 'hlsStreamInfo'])
        ->name('center.video.hls_info')
        ->where('id', '[0-9]+');
    Route::get('api/center/hls-key/{id}', [VideoStreamController::class, 'hlsKeyEndpoint'])
        ->name('center.video.hls_key')
        ->where('id', '[0-9]+');
    Route::get('api/center/hls-manifest/{id}/{labelOrMaster}/{playlist?}', [VideoStreamController::class, 'hlsManifest'])
        ->name('center.video.hls_manifest')
        ->where('id', '[0-9]+');

    // === Quiz ===
    Route::get('quiz', [HocVienQuizController::class, 'index'])->name('center.hv.quiz');
    Route::get('quiz/{id}', [HocVienQuizController::class, 'detail'])->name('center.hv.quiz.details');
    Route::get('quiz/{id}/bat-dau', [HocVienQuizController::class, 'batDau'])->name('center.hv.quiz.take');
    Route::post('quiz/{id}/nop', [HocVienQuizController::class, 'nop'])->name('center.hv.quiz.submit');
    Route::get('quiz/attempt/{id}/review', [HocVienQuizController::class, 'review'])->name('center.hv.quiz.review');
    Route::post('quiz/attempt/{id}/ai-analyze', [HocVienAiTutorController::class, 'analyzeQuizAttempt'])
        ->whereNumber('id')
        ->middleware('throttle:20,1')
        ->name('center.hv.quiz.ai_analyze');

    // === Trợ lý AI Học tập (RAG) ===
    Route::get('ai-tutor', [HocVienAiTutorController::class, 'index'])->name('center.hv.ai_tutor');
    Route::post('ai-tutor/chat', [HocVienAiTutorController::class, 'chat'])
        ->middleware('throttle:30,1')
        ->name('center.hv.ai_tutor.chat');
    Route::post('ai-tutor/conversations', [HocVienAiTutorController::class, 'createConversation'])
        ->name('center.hv.ai_tutor.conversation.create');
    Route::get('ai-tutor/conversations/{id}', [HocVienAiTutorController::class, 'showConversation'])
        ->whereNumber('id')
        ->name('center.hv.ai_tutor.conversation.show');
    Route::delete('ai-tutor/conversations/{id}', [HocVienAiTutorController::class, 'deleteConversation'])
        ->whereNumber('id')
        ->name('center.hv.ai_tutor.conversation.delete');

    // === Bài tập về nhà ===
    Route::get('bai-tap', [SinhVienHomeWorkController::class, 'index'])->name('center.hv.homework');
    Route::get('bai-tap/{id}/tai-lieu/{fileId}/pdf', [SinhVienHomeWorkController::class, 'assignmentPdf'])->whereNumber(['id', 'fileId'])->middleware('throttle:' . HocVienAssessmentConstants::HOMEWORK_PDF_RATE_LIMITER)->name('center.hv.homework.pdf');
    Route::get('bai-tap/{id}/tai-lieu/{fileId}/xem', [SinhVienHomeWorkController::class, 'assignmentPreview'])->whereNumber(['id', 'fileId'])->middleware('throttle:' . HocVienAssessmentConstants::HOMEWORK_PREVIEW_RATE_LIMITER)->name('center.hv.homework.assignment_preview');
    Route::get('bai-tap/{id}', [SinhVienHomeWorkController::class, 'detail'])->name('center.hv.homework.detail');
    Route::get('bai-tap/{id}/tai-file-da-nop', [SinhVienHomeWorkController::class, 'downloadSubmittedFile'])->name('center.hv.homework.download_submitted_file');
    Route::post('bai-tap/{id}/nop', [SinhVienHomeWorkController::class, 'submit'])->name('center.hv.homework.submit');

    // === Thi kết thúc ===
    Route::get('thi', [HocVienThiController::class, 'index'])->name('center.hv.exam');
    Route::get('thi/{id}', [HocVienThiController::class, 'chiTiet'])->name('center.hv.exam.take');
    Route::post('thi/{id}/luu-nhap', [HocVienThiController::class, 'luuNhap'])->name('center.hv.exam.draft');
    Route::post('thi/{id}/nop', [HocVienThiController::class, 'nop'])->name('center.hv.exam.submit');
    Route::get('thi/attempt/{id}/review', [HocVienThiController::class, 'review'])->name('center.hv.exam.review');

    // === Khảo sát ===
    Route::get('khao-sat', [HocVienKhaoSatController::class, 'index'])->name('center.hv.survey');
    Route::get('khao-sat/{id}', [HocVienKhaoSatController::class, 'detail'])->name('center.hv.survey.detail');
    Route::post('khao-sat/{id}/nop', [HocVienKhaoSatController::class, 'submit'])->name('center.hv.survey.submit');

    // === Bảng xếp hạng ===
    Route::get('bang-xep-hang', 'TrungTam\CenterLeaderboardController@studentView')->name('center.hv.leaderboard');
    Route::get('phan-thuong', 'TrungTam\CenterLeaderboardController@studentRewards')->name('center.hv.rewards');

    // === Tiện ích học viên ===
    Route::get('bao-luu', [HocVienUtilController::class, 'baoLuu'])->name('center.hv.reservation');
    Route::get('don-xin-nghi', [HocVienDonNghiController::class, 'index'])->name('center.hv.leave.index');
    Route::get('don-xin-nghi/ajax-get-sessions', [HocVienDonNghiController::class, 'getSessions'])->name('center.hv.leave.get_sessions');
    Route::post('don-xin-nghi/gui', [HocVienDonNghiController::class, 'store'])->name('center.hv.leave.store');
    Route::post('don-xin-nghi/{id}/huy', [HocVienDonNghiController::class, 'cancel'])->name('center.hv.leave.cancel');

    // === Yêu cầu hỗ trợ (Support Requests) ===
    Route::get('ho-tro', [SupportRequestController::class, 'index'])->name('center.hv.support.index');
    Route::get('ho-tro/tao', [SupportRequestController::class, 'create'])->name('center.hv.support.create');
    Route::post('ho-tro/gui', [SupportRequestController::class, 'store'])->name('center.hv.support.store');

    Route::get('diem-danh', [HocVienUtilController::class, 'diemDanh'])->name('center.hv.attendance');
    Route::get('giao-dich', [HocVienUtilController::class, 'giaoDich'])->name('center.hv.transactions');
    Route::get('chung-chi', [HocVienUtilController::class, 'chungChi'])->name('center.hv.certificate');
    Route::get('chung-chi/{id}/in', [HocVienUtilController::class, 'inChungChi'])->name('center.hv.certificate.print');
    Route::get('chung-chi/{id}/tai', [HocVienUtilController::class, 'taiChungChi'])->name('center.hv.certificate.download');
    Route::get('thong-bao', [HocVienUtilController::class, 'thongBao'])->name('center.hv.notification');
    Route::get('thong-bao-preview', [HocVienUtilController::class, 'thongBaoPreview'])->name('center.hv.notification.preview');
    Route::post('thong-bao/doc-tat-ca', [HocVienUtilController::class, 'docTatCaThongBao'])->name('center.hv.notification.read_all');
    Route::post('thong-bao/{id}/doc', [HocVienUtilController::class, 'docThongBao'])->name('center.hv.notification.read');
    Route::get('ho-so', [HocVienUtilController::class, 'hoSo'])->name('center.hv.profile');
    Route::post('ho-so/cap-nhat', [HocVienUtilController::class, 'capNhatHoSo'])->name('center.hv.profile.update');
    Route::get('tkb-tuan', [HocVienUtilController::class, 'weeklyTimetable'])->name('center.hv.tkb.tuan');
    Route::get('classroom/{sessionId}', [SvClassroomController::class, 'join'])->name('sv.center.classroom.join');
    Route::post('classroom/{sessionId}/joined', [SvClassroomController::class, 'markJoined'])->name('sv.center.classroom.joined');
    Route::post('classroom/{sessionId}/left', [SvClassroomController::class, 'markLeft'])->name('sv.center.classroom.left');
    Route::post('classroom/{sessionId}/token', [WebRtcRoomController::class, 'issueToken'])->name('sv.center.classroom.token');
    Route::post('classroom/{sessionId}/end', [WebRtcRoomController::class, 'endForAll'])->name('sv.center.classroom.end');
    Route::prefix('classroom/{sessionId}/workspace')
        ->where(['sessionId' => '[0-9]+', 'materialId' => '[0-9]+', 'page' => '[0-9]+'])
        ->controller(ClassroomWorkspaceController::class)
        ->group(function () {
            Route::get('/', 'show')->name('center.hv.classroom.workspace.show')->defaults('workspace_role', 'student');
            Route::get('materials/{materialId}/download', 'download')->name('center.hv.classroom.workspace.download')->defaults('workspace_role', 'student');
            Route::get('annotations/{materialId}/{page}', 'annotation')->name('center.hv.classroom.workspace.annotation')->defaults('workspace_role', 'student');
            Route::post('annotations', 'saveAnnotation')->name('center.hv.classroom.workspace.annotation.save')->defaults('workspace_role', 'student');
            Route::post('notes', 'note')->name('center.hv.classroom.workspace.note')->defaults('workspace_role', 'student');
        });
    Route::prefix('classroom/{sessionId}/moderation')
        ->where(['sessionId' => '[0-9]+'])
        ->controller(ClassroomModerationController::class)
        ->group(function () {
            Route::get('/', 'show')->name('center.hv.classroom.moderation.show')->defaults('moderation_role', 'student');
            Route::post('screen-share/acquire', 'acquireScreenShare')->name('center.hv.classroom.moderation.acquire')->defaults('moderation_role', 'student');
            Route::post('screen-share/renew', 'renewScreenShare')->name('center.hv.classroom.moderation.renew')->defaults('moderation_role', 'student');
            Route::post('screen-share/release', 'releaseScreenShare')->name('center.hv.classroom.moderation.release')->defaults('moderation_role', 'student');
        });
    Route::get('recordings', [HocVienUtilController::class, 'recordingsIndex'])->name('center.hv.recordings.index');
    Route::get('recordings/stream/zoom/{id}', [HocVienUtilController::class, 'streamZoomRecording'])->where('id', '[0-9]+')->name('center.hv.recordings.stream.zoom');
    Route::get('recordings/{lhpId}', [HocVienUtilController::class, 'recordings'])->where('lhpId', '[0-9]+')->name('center.hv.recordings');
    Route::get('recordings/stream/{id}', [HocVienUtilController::class, 'streamRecording'])->where('id', '[0-9]+')->name('center.hv.recordings.stream');
    Route::get('mentor', [HocVienUtilController::class, 'mentor'])->name('center.hv.mentor');
    Route::post('mentor/message', [HocVienUtilController::class, 'mentorMessage'])->name('center.hv.mentor.message');
    Route::get('yeu-thich', [HocVienUtilController::class, 'yeuThich'])->name('center.hv.wishlist');
    Route::post('wishlist-toggle', [HocVienUtilController::class, 'wishlistToggle'])->name('center.hv.wishlist.toggle');
    Route::post('danh-gia', [HocVienUtilController::class, 'danhGia'])->name('center.hv.review.submit');
    Route::get('dang-xuat', [HocVienUtilController::class, 'dangXuat'])->name('center.hv.logout');

    // === E-Learning ===
    Route::get('hoc-tap', [HocVienUtilController::class, 'hocTap'])->name('center.hv.hoctap');
    Route::post('hoc-tap/progress', [HocVienUtilController::class, 'hocTapProgress'])->name('center.hv.hoctap.progress');
    Route::get('hoc-tap/{id}', [HocVienUtilController::class, 'hocTapPlayer'])->name('center.hv.hoctap.player');
    Route::prefix('peer-review')->group(function () {
        Route::get('/', [SvPeerReviewController::class, 'index'])->name('sv.peer_review.index');
        Route::get('{assignmentId}/lam', [SvPeerReviewController::class, 'show'])->name('sv.peer_review.show');
        Route::post('{assignmentId}/nop', [SvPeerReviewController::class, 'submit'])->name('sv.peer_review.submit');
        Route::get('ket-qua/{submissionId}', [SvPeerReviewController::class, 'myResult'])->name('sv.peer_review.result');
    });
};

$isCenter = (bool)config('app.is_center');

$hocVienGroup = Route::prefix('hoc-vien');

if (!$isCenter) {
    $hocVienGroup->name('hoc-vien.');
}
$hocVienGroup->middleware('center.student.activation')->group($centerHvRoutes);

$svGroup = Route::prefix('sv/center');

if ($isCenter) {
    $svGroup->name('sv.');
}
$svGroup->middleware('center.student.activation')->group($centerHvRoutes);
