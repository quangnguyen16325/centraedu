<?php

/**
 * ═══════════════════════════════════════════════════════════════════════════
 * CENTER DOMAIN ROUTES — routes/center_domain.php
 * ═══════════════════════════════════════════════════════════════════════════
 *
 * Các route này CHỈ hoạt động trên center domain (vd: center.ig-sol.com).
 * Tất cả được bảo vệ bởi middleware 'center.domain.only' — abort(404)
 * nếu config('app.is_center') = false.
 *
 * Đây là "mirror" của các route /center/* trong web.php, nhưng KHÔNG có prefix /center.
 * Không dùng closure — toàn bộ logic nằm trong Controller.
 *
 * Included từ web.php:
 *   require __DIR__.'/center_domain.php';
 */

use App\Constants\CompanyPolicyConstants;
use App\Controller\Center\CenterAuthController;
use App\Controller\Center\CenterCartController;
use App\Controller\Center\CenterFrontendController;
use App\Controller\Center\MeetController;
use App\Controller\Center\CenterPaymentController;
use App\Controller\Center\CenterReviewController;

Route::get('meet/{sessionId}', MeetController::class)
    ->where('sessionId', '[0-9]+')
    ->name('center.meet');

Route::get('meeting/finished', [MeetController::class, 'finished'])
    ->name('center.meeting.finished');

Route::middleware('center.domain.only')->group(function () {
    Route::get('/', [CenterFrontendController::class, 'home']);

    // ─── Frontend Public ──────────────────────────────────────────────────
    Route::get('chuong-trinh',            [CenterFrontendController::class, 'programs']);
    Route::get('chuong-trinh/{id}',       [CenterFrontendController::class, 'programDetail'])->where('id', '[0-9]+');
    Route::get('khoa-hoc',                [CenterFrontendController::class, 'courses']);
    Route::get('khoa-hoc/{id}',           [CenterFrontendController::class, 'courseDetail'])->where('id', '[0-9]+');
    Route::get('khoa-hoc/{courseId}/bai-tap/{homeworkId}/xem-truoc', [CenterFrontendController::class, 'publicHomeworkPreview'])
        ->where(['courseId' => '[0-9]+', 'homeworkId' => '[0-9]+']);
    Route::get('khoa-hoc/{courseId}/de-thi/{examId}/thong-tin', [CenterFrontendController::class, 'publicExamInformation'])
        ->where(['courseId' => '[0-9]+', 'examId' => '[0-9]+']);
    Route::get('khoa-hoc/{courseId}/de-thi-cu/{examId}/thong-tin', [CenterFrontendController::class, 'publicLegacyExamInformation'])
        ->where(['courseId' => '[0-9]+', 'examId' => '[0-9]+']);
    Route::get('lop-hoc/{id}',            [CenterFrontendController::class, 'classDetail'])->where('id', '[0-9]+');
    Route::get('khoa-hoc-mien-phi',       [CenterFrontendController::class, 'freeCourses']);
    Route::get('khoa-hoc/{id}/xem-truoc', [CenterFrontendController::class, 'coursePreview'])->where('id', '[0-9]+');
    Route::get('test-online',             [CenterFrontendController::class, 'onlineTests']);
    foreach (['terms', 'term', 'dieu-khoan-su-dung'] as $uri) {
        Route::get($uri, [CenterFrontendController::class, 'policy'])
            ->defaults('type', CompanyPolicyConstants::TYPE_TERMS);
    }
    foreach (['chinh-sach-bao-mat', 'privacy'] as $uri) {
        Route::get($uri, [CenterFrontendController::class, 'policy'])
            ->defaults('type', CompanyPolicyConstants::TYPE_PRIVACY);
    }

    // ─── Auth ─────────────────────────────────────────────────────────────
    Route::get('dang-ky',  [CenterAuthController::class, 'registerForm']);
    Route::post('dang-ky', [CenterAuthController::class, 'register']);
    Route::get('dang-nhap',  [CenterAuthController::class, 'loginForm']);
    Route::post('dang-nhap', [CenterAuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('dang-xuat',  [CenterAuthController::class, 'logout']);
    Route::get('ho-so',   [CenterAuthController::class, 'profile']);
    Route::post('ho-so',  [CenterAuthController::class, 'updateProfile']);

    // ─── Cart & Orders ────────────────────────────────────────────────────
    Route::get('gio-hang',               [CenterCartController::class, 'cart']);
    Route::post('gio-hang/them/{id}',    [CenterCartController::class, 'addToCart'])->where('id', '[0-9]+');
    Route::post('gio-hang/xoa/{id}',     [CenterCartController::class, 'removeFromCart'])->where('id', '[0-9]+');
    Route::post('thanh-toan',            [CenterCartController::class, 'checkout']);
    Route::get('thanh-toan/{id}',        [CenterCartController::class, 'checkoutShow'])->where('id', '[0-9]+');
    Route::post('thanh-toan/upload/{id}',[CenterCartController::class, 'uploadProof'])->where('id', '[0-9]+');
    Route::get('don-hang',               [CenterCartController::class, 'orderHistory']);
    Route::post('coupon/validate',       [CenterCartController::class, 'validateCoupon']);
    Route::post('wishlist/toggle',       [CenterCartController::class, 'toggleWishlist']);
    Route::get('yeu-thich',              [CenterCartController::class, 'wishlistPage']);

    // ─── Free enrollment ──────────────────────────────────────────────────
    Route::post('khoa-hoc/{id}/dang-ky-mien-phi', [CenterCartController::class, 'enrollFree'])->where('id', '[0-9]+');

    // ─── Payment Gateways ─────────────────────────────────────────────────
    Route::get('thanh-toan/{id}/vnpay',  [CenterPaymentController::class, 'createVnpayPayment'])->where('id', '[0-9]+');
    Route::get('thanh-toan/vnpay-return',[CenterPaymentController::class, 'vnpayReturn']);
    Route::get('thanh-toan/{id}/momo',   [CenterPaymentController::class, 'createMomoPayment'])->where('id', '[0-9]+');
    Route::get('thanh-toan/momo-return', [CenterPaymentController::class, 'momoReturn']);

    // PayOS (VietQR)
    Route::get('thanh-toan/{id}/payos', [CenterPaymentController::class, 'createPayosPayment'])->where('id', '[0-9]+');
    Route::get('thanh-toan/payos-return', [CenterPaymentController::class, 'payosReturn']);
    Route::get('thanh-toan/thanh-cong', [CenterPaymentController::class, 'paymentSuccess']);
    Route::get('thanh-toan/{id}/payos-status', [CenterPaymentController::class, 'payosCheckStatus'])->where('id', '[0-9]+');

    // Guest Checkout
    Route::get('mua-hang', [CenterCartController::class, 'guestCheckoutPage']);
    Route::get('mua-hang/check-contact', [CenterCartController::class, 'checkGuestContact']);
    Route::post('mua-hang', [CenterCartController::class, 'guestCheckoutSubmit']);

    // Bank Transfer
    Route::get('thanh-toan/{id}/bank-transfer', [CenterPaymentController::class, 'bankTransferPage'])->where('id', '[0-9]+');

    // ─── Reviews ─────────────────────────────────────────────────────────
    Route::post('reviews', [CenterReviewController::class, 'store']);
});
