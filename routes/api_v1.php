<?php

use App\Controller\Api\V1\AuthController;
use App\Constants\HocVienAssessmentConstants;
use App\Controller\Api\V1\BbbRecordingController;
use App\Controller\Api\V1\CatalogController;
use App\Controller\Api\V1\CenterXpLeaderboardController;
use App\Controller\Api\V1\EngagementController;
use App\Controller\Api\V1\GiangVienController;
use App\Controller\Api\V1\HocVienController;
use App\Controller\Api\V1\HocVienExamController;
use App\Controller\Api\V1\HocVienLearningContentController;
use App\Controller\Api\V1\InfoController;
use App\Controller\Api\V1\LiveSessionController;
use App\Controller\Api\V1\NotificationController;
use App\Controller\Api\V1\PaymentController;
use App\Controller\Api\V1\QuizHomeworkController;
use App\Controller\Api\V1\HomeworkWebviewController;
use App\Controller\Api\V1\RecommendationController;
use App\Controller\Api\V1\StudentRequestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API V1 Routes — Mobile App (Flutter)
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    Route::middleware('throttle:api-auth')->group(function () {
        Route::post('auth/login', [AuthController::class, 'login']);
        Route::post('auth/social', [AuthController::class, 'socialLogin']);
        Route::post('auth/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('auth/verify-otp', [AuthController::class, 'verifyOtp']);
        Route::post('auth/reset-password', [AuthController::class, 'resetPassword']);
    });

    Route::middleware('auth:sanctum,sanctum_teacher')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::post('auth/refresh', [AuthController::class, 'refresh']);
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/device-token', [AuthController::class, 'storeDeviceToken']);
        Route::delete('auth/device-token', [AuthController::class, 'deleteDeviceToken']);
        Route::delete('auth/delete-account', [AuthController::class, 'deleteAccount']);

        Route::prefix('hv')->group(function () {
            Route::get('dashboard', [HocVienController::class, 'dashboard']);
            Route::get('khoa-hoc', [HocVienController::class, 'khoaHocList']);
            Route::get('khoa-hoc/{id}', [HocVienController::class, 'khoaHocDetail']);
            Route::get('lop-hoc', [HocVienController::class, 'lopHocList']);
            Route::get('lop-hoc/{id}', [HocVienController::class, 'classDetail']);
            Route::get('lop-hoc/{id}/vao-hoc', [HocVienController::class, 'vaoHoc']);
            Route::get('sessions/{sessionId}/materials/{materialId}/download', [HocVienController::class, 'downloadSessionMaterial'])
                ->name('api.v1.hv.session-material.download');
            Route::post('lessons/{id}/complete', [HocVienController::class, 'markLessonComplete']);
            Route::post('classes/{classId}/contents/{contentKey}/webview', [HocVienLearningContentController::class, 'previewIssue'])
                ->whereNumber('classId')->middleware('throttle:10,1,hv-docx-webview:');
            Route::post('classes/{classId}/contents/{contentKey}/playback', [HocVienLearningContentController::class, 'playback'])
                ->whereNumber('classId')->middleware('throttle:30,1,hv-video-playback:');
            Route::get('classes/{classId}/contents/{contentKey}/file', [HocVienLearningContentController::class, 'file'])->whereNumber('classId')->name('api.v1.hv.content.file');
            Route::post('classes/{classId}/contents/{contentKey}/complete', [HocVienLearningContentController::class, 'completeLesson'])->whereNumber('classId');
            Route::get('classes/{classId}/lessons', [HocVienLearningContentController::class, 'lessons']);
            Route::get('classes/{classId}/lessons/{contentKey}', [HocVienLearningContentController::class, 'lesson']);
            Route::post('classes/{classId}/lessons/{contentKey}/complete', [HocVienLearningContentController::class, 'completeLesson']);
            Route::get('classes/{classId}/materials', [HocVienLearningContentController::class, 'materials']);
            Route::get('classes/{classId}/materials/{contentKey}', [HocVienLearningContentController::class, 'material']);
            Route::get('classes/{classId}/materials/{contentKey}/download', [HocVienLearningContentController::class, 'materialDownload']);
            Route::get('assets/{assetId}/preview', [HocVienLearningContentController::class, 'assetPreview']);
            Route::get('exams/{examId}', [HocVienExamController::class, 'show']);
            Route::post('exams/{examId}/attempts', [HocVienExamController::class, 'start']);
            Route::get('exam-attempts/{attemptId}', [HocVienExamController::class, 'attempt']);
            Route::put('exam-attempts/{attemptId}/answers', [HocVienExamController::class, 'saveAnswers']);
            Route::post('exam-attempts/{attemptId}/submit', [HocVienExamController::class, 'submit']);
            Route::get('exam-attempts/{attemptId}/result', [HocVienExamController::class, 'result']);
            Route::get('lich-hoc', [HocVienController::class, 'lichHoc']);
            Route::get('notifications', [HocVienController::class, 'notifications']);
            Route::post('notifications/{id}/read', [HocVienController::class, 'markNotificationRead']);
            Route::get('profile', [HocVienController::class, 'profile']);

            Route::get('quizzes', [QuizHomeworkController::class, 'quizList']);
            Route::get('quizzes/attempts/{attemptId}', [QuizHomeworkController::class, 'quizAttempt']);
            Route::put('quizzes/attempts/{attemptId}/answers', [QuizHomeworkController::class, 'saveQuizAnswers']);
            Route::post('quizzes/attempts/{attemptId}/attachments', [QuizHomeworkController::class, 'uploadQuizAttachment']);
            Route::post('quizzes/attempts/{attemptId}/submit', [QuizHomeworkController::class, 'submitQuiz']);
            Route::get('quizzes/attempts/{attemptId}/result', [QuizHomeworkController::class, 'quizAttemptResult']);
            Route::get('quizzes/{id}', [QuizHomeworkController::class, 'quizDetail']);
            Route::post('quizzes/{id}/start', [QuizHomeworkController::class, 'startQuiz']);
            Route::get('quizzes/{id}/results', [QuizHomeworkController::class, 'quizResults']);

            Route::post('homework/{id}/webview', [HomeworkWebviewController::class, 'issue'])
                ->whereNumber('id')->middleware('throttle:10,1,hv-homework-webview:');
            Route::get('homework', [QuizHomeworkController::class, 'homeworkList']);
            Route::get('homework/{id}/files/{fileId}/preview', [QuizHomeworkController::class, 'assignmentPreview'])->whereNumber(['id', 'fileId'])->middleware('throttle:' . HocVienAssessmentConstants::HOMEWORK_PREVIEW_RATE_LIMITER)->name('api.hv.homework.assignment_preview');
            Route::get('homework/{id}', [QuizHomeworkController::class, 'homeworkDetail']);
            Route::put('homework/{id}/draft', [QuizHomeworkController::class, 'saveHomeworkDraft']);
            Route::post('homework/{id}/submit', [QuizHomeworkController::class, 'submitHomework']);

            Route::get('certificates', [HocVienController::class, 'certificates']);

            Route::post('khoa-hoc/{id}/review', [HocVienController::class, 'submitReview']);
            Route::delete('khoa-hoc/{id}/review', [HocVienController::class, 'deleteReview']);

            Route::get('wishlist', [HocVienController::class, 'wishlist']);
            Route::post('khoa-hoc/{id}/wishlist', [HocVienController::class, 'toggleWishlist']);

            Route::put('profile', [HocVienController::class, 'updateProfile']);
            Route::post('change-password', [HocVienController::class, 'changePassword']);
            Route::post('avatar', [HocVienController::class, 'uploadAvatar']);

            Route::get('search', [HocVienController::class, 'search']);
            Route::get('categories', [HocVienController::class, 'categories']);
            Route::get('popular-searches', [HocVienController::class, 'popularSearches']);

            Route::get('progress', [HocVienController::class, 'learningProgress']);

            Route::get('leave-requests/options', [StudentRequestController::class, 'leaveOptions']);
            Route::get('leave-requests', [StudentRequestController::class, 'leaveRequests']);
            Route::get('leave-requests/classes/{classId}/sessions', [StudentRequestController::class, 'leaveSessions']);
            Route::post('leave-requests', [StudentRequestController::class, 'storeLeaveRequest'])
                ->middleware('throttle:10,1');
            Route::delete('leave-requests/{id}', [StudentRequestController::class, 'cancelLeaveRequest']);

            Route::get('support-requests/options', [StudentRequestController::class, 'supportOptions']);
            Route::get('support-requests', [StudentRequestController::class, 'supportRequests']);
            Route::get('support-requests/{id}', [StudentRequestController::class, 'supportRequest']);
            Route::post('support-requests', [StudentRequestController::class, 'storeSupportRequest'])
                ->middleware('throttle:10,1');

            Route::get('lop-hoc/{id}/attendance', [HocVienController::class, 'attendanceHistory']);
            Route::post('lop-hoc/{id}/qr-checkin', [HocVienController::class, 'qrCheckin']);
            Route::get('lop-hoc/{id}/leaderboard', [HocVienController::class, 'leaderboard']);
            Route::get('grades', [HocVienController::class, 'finalGrades']);
            Route::post('lop-hoc/{id}/feedback', [HocVienController::class, 'submitFeedback']);

            Route::get('streak', [EngagementController::class, 'streak']);
            Route::post('streak/checkin', [EngagementController::class, 'checkin']);
            Route::get('achievements', [EngagementController::class, 'achievements']);
            Route::get('leaderboard', [EngagementController::class, 'leaderboard']);
            Route::get('leaderboard/xp', [CenterXpLeaderboardController::class, 'index'])->middleware('throttle:60,1');

            Route::get('notes', [EngagementController::class, 'notesList']);
            Route::post('notes', [EngagementController::class, 'createNote']);
            Route::put('notes/{id}', [EngagementController::class, 'updateNote']);
            Route::delete('notes/{id}', [EngagementController::class, 'deleteNote']);

            Route::get('bookmarks', [EngagementController::class, 'bookmarksList']);
            Route::post('bookmarks', [EngagementController::class, 'toggleBookmark']);

            Route::get('lop-hoc/{id}/discussions', [EngagementController::class, 'discussions']);
            Route::post('lop-hoc/{id}/discussions', [EngagementController::class, 'createDiscussion']);
            Route::get('discussions/{id}/replies', [EngagementController::class, 'replies']);
            Route::post('discussions/{id}/reply', [EngagementController::class, 'reply']);
            Route::post('discussions/vote', [EngagementController::class, 'vote']);

            Route::get('recommendations', [RecommendationController::class, 'recommendations']);
            Route::get('reviews/{id}', [RecommendationController::class, 'courseReviews']);

            Route::get('bbb-recordings/classes', [BbbRecordingController::class, 'getClasses']);
            Route::get('bbb-recordings/classes/{classId}', [BbbRecordingController::class, 'getByClass']);
            Route::get('bbb-recordings/{id}', [BbbRecordingController::class, 'show']);
            Route::get('bbb-recordings/{id}/play', [BbbRecordingController::class, 'play'])->name('api.v1.hv.bbb_recordings.play');
        });

        Route::prefix('gv')->group(function () {
            Route::get('dashboard', [GiangVienController::class, 'dashboard']);
            Route::get('classes', [GiangVienController::class, 'classesList']);
            Route::get('classes/{id}', [GiangVienController::class, 'classDetail']);
            Route::get('classes/{id}/attendance', [GiangVienController::class, 'attendance']);
            Route::post('classes/{id}/attendance', [GiangVienController::class, 'saveAttendance']);
            Route::post('classes/{id}/attendance/qr-generate', [GiangVienController::class, 'generateQrAttendance']);
            Route::get('classes/{id}/feedback', [GiangVienController::class, 'classFeedback']);
            Route::post('classes/{id}/teaching-content', [GiangVienController::class, 'saveTeachingContent']);
            Route::post('classes/{id}/zoom-link', [GiangVienController::class, 'updateZoomLink']);
            Route::get('lich-day', [GiangVienController::class, 'lichDay']);
            Route::get('profile', [GiangVienController::class, 'profile']);
            Route::put('profile', [GiangVienController::class, 'updateProfile']);
            Route::post('avatar', [GiangVienController::class, 'uploadAvatar']);
            Route::post('change-password', [GiangVienController::class, 'changePassword']);

            Route::get('homework', [GiangVienController::class, 'homeworkList']);
            Route::get('homework/{id}/submissions', [GiangVienController::class, 'homeworkSubmissions']);
            Route::post('submissions/{id}/grade', [GiangVienController::class, 'gradeSubmission']);

            Route::get('quizzes', [GiangVienController::class, 'quizMarkingList']);
            Route::get('quizzes/{id}/attempts', [GiangVienController::class, 'quizAttempts']);

            Route::get('classes/{id}/students', [GiangVienController::class, 'studentList']);
            Route::get('classes/{id}/stats', [GiangVienController::class, 'classStats']);
            Route::post('classes/{id}/final-score', [GiangVienController::class, 'updateFinalScore']);
            Route::post('classes/{id}/batch-attendance', [GiangVienController::class, 'batchAttendance']);

            Route::get('notifications', [GiangVienController::class, 'notifications']);
            Route::post('notifications', [GiangVienController::class, 'sendNotification']);

            Route::get('history', [GiangVienController::class, 'teachingHistory']);

            Route::get('classes/{id}/discussions', [GiangVienController::class, 'classDiscussions']);
            Route::post('discussions/{id}/pin', [GiangVienController::class, 'pinDiscussion']);
            Route::post('discussions/{id}/reply', [GiangVienController::class, 'replyDiscussion']);
            Route::post('replies/{id}/mark-answer', [GiangVienController::class, 'markAnswer']);
        });

        Route::prefix('shared')->group(function () {
            Route::get('sessions/{id}/join', [LiveSessionController::class, 'joinSession']);
            Route::get('sessions/{id}/config', [LiveSessionController::class, 'classroomConfig']);
            Route::post('sessions/{id}/token', [LiveSessionController::class, 'generateToken']);
            Route::post('sessions/{id}/joined', [LiveSessionController::class, 'markJoined']);
            Route::post('sessions/{id}/left', [LiveSessionController::class, 'markLeft']);
            Route::post('sessions/{id}/recording', [LiveSessionController::class, 'uploadRecording']);
            Route::get('sessions/{id}/recording', [LiveSessionController::class, 'sessionRecording']);
            Route::get('classes/{id}/recordings', [LiveSessionController::class, 'recordings']);
            Route::get('today-sessions', [LiveSessionController::class, 'todaySessions']);
        });

        Route::prefix('live-sessions')->group(function () {
            Route::get('{id}/join', [LiveSessionController::class, 'joinSession'])
                ->middleware('throttle:30,1')
                ->name('api.v1.live-sessions.join');
        });

        Route::prefix('notifications')->group(function () {
            Route::get('/', [NotificationController::class, 'index']);
            Route::post('{id}/read', [NotificationController::class, 'markRead']);
            Route::post('read-all', [NotificationController::class, 'markAllRead']);
            Route::get('unread-count', [NotificationController::class, 'unreadCount']);
            Route::post('test-push', [NotificationController::class, 'testPush']);
            Route::post('broadcast', [NotificationController::class, 'broadcast']);
            Route::get('stats', [NotificationController::class, 'stats']);
        });

        Route::prefix('payment')->group(function () {
            Route::get('cart', [PaymentController::class, 'cart']);
            Route::post('cart', [PaymentController::class, 'addToCart']);
            Route::delete('cart/{id}', [PaymentController::class, 'removeFromCart']);
            Route::post('coupon/apply', [PaymentController::class, 'applyCoupon']);
            Route::post('checkout', [PaymentController::class, 'checkout']);
            Route::get('orders', [PaymentController::class, 'orders']);
            Route::get('orders/{id}', [PaymentController::class, 'orderDetail']);
            Route::post('orders/{id}/cancel', [PaymentController::class, 'cancelOrder']);
        });
    });

    Route::prefix('catalog')->group(function () {
        Route::get('courses', [CatalogController::class, 'courses']);
        Route::get('courses/{id}', [CatalogController::class, 'courseDetail']);
    });

    Route::get('info/faq', [InfoController::class, 'faq']);
    Route::get('info/programs', [InfoController::class, 'programs']);
    Route::get('info/programs/{id}', [InfoController::class, 'programDetail']);
    Route::get('info/app', [InfoController::class, 'appInfo']);
    Route::get('info/policies', [InfoController::class, 'companyPolicies']);
    Route::get('info/policies/{typeOrId}', [InfoController::class, 'companyPolicyDetail']);
});
