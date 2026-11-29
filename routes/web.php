<?php

use App\Controller\Admin\Center\GoogleDriveController;
use App\Controller\Center\CenterRedirectController;
use App\Controller\Center\MeetController;
use App\Controller\FileController;
use App\Controller\HealthCheckController;
use App\Controller\SocialAccountController;
use Illuminate\Support\Facades\Route;

Route::get('{legacyImagePath}', 'Center\\CenterFrontendController@legacyImage')
    ->where('legacyImagePath', '(?:public/)?(?:' . implode('|', array_map(static fn (string $path): string => preg_quote($path, '#'), array_keys(config('site_assets.legacy', [])))) . ')')
    ->name('public.legacy_image');

Route::get('health', HealthCheckController::class)->name('health');

Route::get('.well-known/assetlinks.json', [MeetController::class, 'androidAppLinks'])
    ->name('bbb.public.android_app_links');
Route::get('.well-known/apple-app-site-association', [MeetController::class, 'iosUniversalLinks'])
    ->name('bbb.public.ios_universal_links');

Route::get('bbb/public/{sessionId}/{token}', [MeetController::class, 'showPublic'])
    ->whereNumber('sessionId')->where('token', '[a-f0-9]{64}')
    ->middleware('throttle:bbb-public-view')
    ->name('bbb.public.show');
Route::post('bbb/public/{sessionId}/{token}/join', [MeetController::class, 'joinPublic'])
    ->whereNumber('sessionId')->where('token', '[a-f0-9]{64}')
    ->middleware('throttle:bbb-public-join')
    ->name('bbb.public.join');

Route::get('prejoin/{token}', [MeetController::class, 'showPrejoin'])
    ->where('token', '[a-f0-9]{48}')
    ->middleware('throttle:bbb-prejoin-view')
    ->name('bbb.prejoin.show');
Route::post('prejoin/{token}/join', [MeetController::class, 'joinPrejoin'])
    ->where('token', '[a-f0-9]{48}')
    ->middleware('throttle:bbb-prejoin-join')
    ->name('bbb.prejoin.join');

Route::get('login/{social}', [SocialAccountController::class, 'redirectToProvider'])->name('login.social');
Route::get('callback/{social}', [SocialAccountController::class, 'handleProviderCallback'])->name('login.social.callback');

Route::get('sv/login/{social}', [SocialAccountController::class, 'redirectToProvider'])->name('sv.login.social');
Route::get('gv/login/{social}', [SocialAccountController::class, 'redirectToProvider'])->name('gv.login.social');
Route::get('admincp/login/{social}', [SocialAccountController::class, 'redirectToProvider'])->name('admincp.login.social');

// Google Drive Authorization flow for Classroom Recordings
// Phase 2 refactor: đã chuyển sang GoogleDriveController + GoogleDriveHandler
Route::middleware(['admin.session:emailadmin,emailtrungtam'])->group(function () {
    Route::get('google-drive-authorize', [GoogleDriveController::class, 'redirectToGoogle'])
        ->name('ad.center.classroom.drive_auth');
    Route::get('google-drive-callback', [GoogleDriveController::class, 'callback'])
        ->name('ad.center.classroom.drive_callback');
    Route::get('google-drive-test', [GoogleDriveController::class, 'test'])
        ->name('ad.center.classroom.drive_test');
    Route::get('google-drive-status', [GoogleDriveController::class, 'status'])
        ->name('ad.center.classroom.drive_status');
});

Route::group(['prefix' => 'sv'], function () {
    //NHAP VAI
    Route::get('quanlylop', ['as' => 'sv.quanlylop', 'uses' => 'Auth\SVLoginController@nhapvai']);

    //HOP LOP
    Route::prefix('hoplop')->group(function () {
        Route::get('danh-sach', 'SV\HopLopController@listHopLopIndex')->name('sv.hoplop.listhoplop');
        Route::get('lap-bien-ban', 'SV\HopLopController@taoBienBanIndex')->name('sv.hoplop.taobienban');
        Route::post('lap-bien-ban', 'SV\HopLopController@taoBienBanStore')->name('sv.hoplop.taobienban.store');

        Route::prefix('{id}')->group(function () {
            Route::get('sua-bien-ban', 'SV\HopLopController@suaBienBanIndex')->name('sv.hoplop.suabienban');
            Route::post('sua-bien-ban', 'SV\HopLopController@suaBienBanUpdate')->name('sv.hoplop.suabienban.update');
            Route::get('xem-bien-ban', 'SV\HopLopController@xemBienBanIndex')->name('sv.hoplop.xembienban');
            Route::get('in-ren-luyen', 'SV\HopLopController@inrenluyen')->name('sv.hoplop.inrenluyen');
            Route::get('duyet-bien-ban/{role}', 'SV\HopLopController@xacNhan')->name('sv.hoplop.xacnhan');
        });

        Route::get('diemdanh/{id}', ['as' => 'sv.getDSLop', 'uses' => 'SV\HopLopController@getDSLop']);
        Route::get('diemdanh-ajax', ['as' => 'sv.getDSSVLHPAjax', 'uses' => 'SV\HopLopController@getDSSVLHPAjax']);
        Route::get('diemdanh-ajax2', ['as' => 'sv.getDSSVLHPAjax2', 'uses' => 'SV\HopLopController@getDSSVLHPAjax2']);
    });

    Route::get('ly-lich/{masv}', 'SV\SvLyLichController@getLyLich')->name('sv.getlylich');
    Route::prefix('hoso')->group(function () {
        //Ho so
        Route::post('upload', 'SV\SvHoSoController@imgUpload')->name('upload');
        Route::get('suahoso', 'SV\SvHoSoController@suahosoIndex')->name('suahoso');
        Route::get('', 'SV\SvHoSoController@hosoIndex')->name('xemhoso');

        Route::get('xemhoso2', 'SV\SvHoSoController@hosoIndex2')->name('xemhoso2');
        Route::post('suahoso', 'SV\SvHoSoController@suahosoStore')->name('suahosoStore');
        Route::get('xuatpdf', 'SV\SvHoSoController@exportPDF')->name('sv.xuatlylich');
        //Ly Lich
    });

    Route::prefix('tam-tru')->group(function () {
        //Tam tru
        Route::get('/', 'SV\SvTamTruController@tamTruIndex')->name('sv.tamtru.index');
        Route::get('taotamtru', 'SV\SvTamTruController@taoTamTru')->name('taotamtru');
        Route::get('xoa/{id}', 'SV\SvTamTruController@xoa')->name('xoatamtru');
        Route::post('taotamtru', 'SV\SvTamTruController@taoTamTruStore')->name('taotamtru.store');
        //Get dia chi
        Route::get('get-xa-phuong', 'SV\SvTamTruController@getXaPhuong')->name('sv.tamtru.getxaphuong');
        Route::get('get-quan-huyen', 'SV\SvTamTruController@getQuanHuyen')->name('sv.tamtru.getquanhuyen');
    });

    Route::prefix('thu-tuc-mot-cua')->group(function () {
        // Tao don
        Route::get('danh-sach', 'SV\SvDonTuController@taoDonIndex')->name('sv.danhsachthutuc');
        Route::get('lam-thu-tuc/{maudon_id}', 'SV\SvDonTuController@chiTietThuTuc')->name('sv.chitietthutuc');
        Route::post('nop-don/{donid}', 'SV\SvDonTuController@nopdonStore')->name('nopdon.Store');
        Route::get('theo-doi-ho-so', 'SV\SvDonTuController@donDaNop')->name('sv.theodoidon');
        Route::get('theo-doi-ho-so/{don_id}', 'SV\SvDonTuController@donChiTiet')->name('sv.theodoidon.chitiet');
        Route::get('cap-nhat-don/{don_id}', 'SV\SvDonTuController@capNhatDon')->name('capnhatdon');
        Route::get('cap-nhat-don/{don_id}', 'SV\SvDonTuController@capNhatDon')->name('capnhatdon_v2');
        Route::post('cap-nhat-don/{don_id}', 'SV\SvDonTuController@capnhatdonStore')->name('capnhatdonStore');
    });

    // === SV NOTIFICATIONS ===
    Route::prefix('notification')->group(function () {
        Route::get('/', ['as' => 'sv.notification.index', 'uses' => 'SV\SvNotificationController@index']);
        Route::get('{id}/read', ['as' => 'sv.notification.read', 'uses' => 'SV\SvNotificationController@read']);
        Route::get('read-all', ['as' => 'sv.notification.readAll', 'uses' => 'SV\SvNotificationController@readAll']);
        Route::get('unread-count', ['as' => 'sv.notification.unreadCount', 'uses' => 'SV\SvNotificationController@unreadCount']);
    });

    // sv/quiz routes removed (legacy). Use /hoc-vien/vod-quiz/* instead.
    // === SV PROGRESS ===
    Route::get('progress', ['as' => 'sv.progress.index', 'uses' => 'SV\SvProgressController@index']);

    // === SV EXAM ===
    Route::prefix('exam')->group(function () {
        Route::get('/', ['as' => 'sv.exam.index', 'uses' => 'SV\SvExamController@index']);
        Route::get('session/{sessionId}', ['as' => 'sv.exam.showSession', 'uses' => 'SV\SvExamController@showSession']);
        Route::get('{id}', ['as' => 'sv.exam.show', 'uses' => 'SV\SvExamController@show']);
        Route::post('submit/{attemptId}', ['as' => 'sv.exam.submit', 'uses' => 'SV\SvExamController@submit']);
        Route::get('result/{attemptId}', ['as' => 'sv.exam.result', 'uses' => 'SV\SvExamController@result']);
    });

    // === SV FINAL EXAM (separate module) ===
    Route::prefix('exam-final')->group(function () {
        Route::get('/', ['as' => 'sv.examfinal.index', 'uses' => 'SV\SvExamFinalController@index']);
        Route::get('{sessionId}/take', ['as' => 'sv.examfinal.take', 'uses' => 'SV\SvExamFinalController@take']);
        Route::post('save-answer/{attemptId}', ['as' => 'sv.examfinal.saveAnswer', 'uses' => 'SV\SvExamFinalController@saveAnswer']);
        Route::post('submit/{attemptId}', ['as' => 'sv.examfinal.submit', 'uses' => 'SV\SvExamFinalController@submit']);
        Route::get('result/{attemptId}', ['as' => 'sv.examfinal.result', 'uses' => 'SV\SvExamFinalController@result']);
    });
    Route::prefix('cv')->group(function () {
        Route::get('taocv', 'SV\SvCvController@taoCvView')->name('taocvView');
        Route::post('taocv', 'SV\SvCvController@taoCvStore')->name('taocvStore');
        Route::get('xem/{masv}', 'SV\SvCvController@cvViewer')->name('cv.xem');
    });

    // === SV AUTH (email + password) ===
    Route::prefix('auth')->group(function () {
        Route::get('login', 'SV\SvAuthController@loginForm')->name('sv.auth.login');
        Route::post('login', 'SV\SvAuthController@login')->name('sv.auth.login.post');
        Route::get('activate/{token}', 'SV\SvAuthController@activateForm')->name('sv.auth.activate');
        Route::post('activate', 'SV\SvAuthController@activate')->name('sv.auth.activate.post');
        Route::get('forgot', 'SV\SvAuthController@forgotForm')->name('sv.auth.forgot');
        Route::post('forgot', 'SV\SvAuthController@forgot')->name('sv.auth.forgot.post');
        Route::get('reset/{token}', 'SV\SvAuthController@resetForm')->name('sv.auth.reset');
        Route::post('reset', 'SV\SvAuthController@reset')->name('sv.auth.reset.post');
    });
    Route::get('', ['as' => 'sv.getLoginsv', 'uses' => 'Auth\SVLoginController@getLoginsv']);
    Route::post('', ['as' => 'sv.postLoginsv', 'uses' => 'Auth\SVLoginController@postLoginsv']);
    Route::get('logout', ['as' => 'sv.logout', 'uses' => 'Auth\SVLoginController@logout']);
    Route::get('diem', ['as' => 'sv.getIndex', 'uses' => 'SV\MainController@getIndex']);

    //CAC MON CON CHUA HOC
    Route::get('tien-do-hoc-tap', ['as' => 'sv.getTienDoHocTap', 'uses' => 'SV\MainController@getTienDo']);
    Route::get('hoc-phan-con-lai', ['as' => 'sv.getHocPhanConLai', 'uses' => 'SV\MainController@getHocPhanConLai']);
    Route::get('chon', ['as' => 'sv.ChonNhom', 'uses' => 'SV\MainController@chonnhom']);
    Route::get('xem-chi-tiet', ['as' => 'sv.xemChiTiet', 'uses' => 'SV\MainController@xemChiTietLHP']);

    Route::get('lich-hoc', ['as' => 'sv.getTKB', 'uses' => 'SV\TKBController@getTKB']);
    Route::get('thoi-khoa-bieu', ['as' => 'sv.getTKBToanKhoa', 'uses' => 'SV\TKBController@getTKBToanKhoa']);
    Route::get('lich-thi', ['as' => 'sv.getTKBLichThi', 'uses' => 'SV\TKBController@getLichThi']);
    Route::get('tkb', ['as' => 'sv.getFullTKB', 'uses' => 'SV\TKBController@getFullTKB']);
    Route::get('dashboard', ['as' => 'sv.getDashboard', 'uses' => 'SV\DashboardController@get']);
    Route::get('toan-bo-tkb', ['as' => 'sv.getToanBoTKB', 'uses' => 'SV\TKBController@getToanBoTKB']);
    Route::get('ajax-tkb', ['as' => 'sv.getAjaxTKB', 'uses' => 'SV\TKBController@getAjaxTKB']);
    Route::get('noi-dung-hoc-tap/{id}', ['as' => 'sv.noiDungHocTap', 'uses' => 'SV\TKBController@getLichtrinh']);
    Route::get('lich-trinh-giang-day/{id}', function ($id) {
        return redirect("/sv/noi-dung-hoc-tap/{$id}");
    }); // backward compat

    // Bài kiểm tra sau buổi học (per-lesson quizzes)
    Route::get('exam', ['as' => 'sv.exam.index', 'uses' => 'SV\SvExamController@index']);
    Route::get('exam/{examId}', ['as' => 'sv.exam.showById', 'uses' => 'SV\SvExamController@show']);
    Route::post('exam/submit/{attemptId}', ['as' => 'sv.exam.submit', 'uses' => 'SV\SvExamController@submit']);
    Route::get('exam/result/{attemptId}', ['as' => 'sv.exam.result', 'uses' => 'SV\SvExamController@result']);

    // Avatar upload (pending approval)
    Route::post('avatar/upload', ['as' => 'sv.avatar.upload', 'uses' => 'SV\SvAvatarController@upload']);

    //BAI GIANG - Lesson Portal
    Route::get('bai-giang/{lhp_id}', ['as' => 'sv.baigiang', 'uses' => 'SV\SvBaiGiangController@index']);
    Route::get('bai-giang/{lhp_id}/{id}', ['as' => 'sv.baigiang.chitiet', 'uses' => 'SV\SvBaiGiangController@detail']);
    Route::post('bai-giang/hoan-thanh/{id}', ['as' => 'sv.baigiang.hoanthanh', 'uses' => 'SV\SvBaiGiangController@markComplete']);

    Route::get('lop-hoc-phan', ['as' => 'sv.getLHP', 'uses' => 'SV\TKBController@getLopHocPhan']);
    Route::get('ca-nhan', ['as' => 'sv.getInfo', 'uses' => 'SV\MainController@getInfo']);
    Route::get('lienheGV', ['as' => 'sv.getLienhe', 'uses' => 'SV\MainController@getLienhe']);
    Route::get('lienheSV', ['as' => 'sv.getLienheSV', 'uses' => 'SV\MainController@getLienheSV']);
    //Route::get('khoi-luong-dang-ky', ['as'=>'sv.getPhieudk','uses' => 'SV\MainController@getPhieudk']);
    Route::get('xac-nhan-hoc', ['as' => 'sv.xacnhanhoc', 'uses' => 'SV\HocphiController@xacnhanhoc']);

    Route::get('xac-nhan-ok', ['as' => 'sv.xacnhanok', 'uses' => 'SV\HocphiController@xacnhanok']);
    Route::get('khoi-luong-dang-ky', ['as' => 'sv.getPhieudk', 'uses' => 'SV\MainController@getPhieudk']);
    Route::get('do-an-cua-toi', ['as' => 'sv.getlistDoAn', 'uses' => 'SV\DoAnController@getList']);
    Route::get('cap-nhat-do-an-cua-toi/{id}', ['as' => 'sv.getDoAn', 'uses' => 'SV\DoAnController@getDetail']);
    Route::post('cap-nhat-do-an-cua-toi/{id}', ['as' => 'sv.capnhatDoAn', 'uses' => 'SV\DoAnController@update']);
    Route::post('cap-nhat-do-an-nhom-cua-toi/{id}', ['as' => 'sv.capnhatDoAnNhom', 'uses' => 'SV\DoAnController@updateGroup']);

    Route::get('cap-nhat-ket-qua-cua-toi/{id}', ['as' => 'sv.getDoAnKetQua', 'uses' => 'SV\DoAnController@getResult']);
    Route::post('cap-nhat-ket-qua-cua-toi/{id}', ['as' => 'sv.capnhatDoAnKetQua', 'uses' => 'SV\DoAnController@updateResult']);

    //DANG KY TIN CHI
    Route::get('dang-ky-tin-chi', ['as' => 'sv.dangkyTinChi', 'uses' => 'SV\DangKyTinChiController@dangkyTinChi']);
    Route::get('lich-su-dang-ky-tin-chi', ['as' => 'sv.lichSuDangkyTinChi', 'uses' => 'SV\DangKyTinChiController@lichSuDangkyTinChi']);
    Route::get('chon-nhom', ['as' => 'sv.dangkyTinChiChonNhom', 'uses' => 'SV\DangKyTinChiController@chonnhom']);
    Route::get('tin-chi-xem-chi-tiet', ['as' => 'sv.xemChiTietLHP', 'uses' => 'SV\DangKyTinChiController@xemChiTietLHP']);
    Route::get('dang-ky-tung-lophp', ['as' => 'sv.dangkytunglopHP', 'uses' => 'SV\DangKyTinChiController@dangKyTungLopHP']);
    Route::get('dang-ky-nhom-lophp', ['as' => 'sv.dangkynhomlopHP', 'uses' => 'SV\DangKyTinChiController@dangKyNhomLopHP']);
    Route::get('dang-ky-nhom-them-lophp', ['as' => 'sv.dangkynhomthemlopHP', 'uses' => 'SV\DangKyTinChiController@dangKyNhomThemLopHP']);
    Route::get('xoa-dang-ky-tung-lophp', ['as' => 'sv.xoadangkytunglopHP', 'uses' => 'SV\DangKyTinChiController@xoaDangKyTungLopHP']);
    Route::get('dang-ky-tin-chi-them', ['as' => 'sv.dangkyTinChiThem', 'uses' => 'SV\DangKyTinChiController@dangkyTinChiThem']);
    Route::get('phan-luong-dang-ky', ['as' => 'sv.phanluongdangky', 'uses' => 'SV\DangKyTinChiController@phanluong']);
    Route::get('dang-ky-hoc-ghep', ['as' => 'sv.dangkyKhaoSatHocGhep', 'uses' => 'SV\DangKyTinChiController@dangkyKhaoSatHocGhep']);

    //KHAO SAT
    Route::get('khao-sat', ['as' => 'sv.dangkyKhaoSat', 'uses' => 'SV\KhaoSatController@dangkyKhaoSat']);

    Route::get('khao-sat-mo-lop', ['as' => 'sv.dangkyKhaoSatMoLop', 'uses' => 'SV\KhaoSatController@dangkyKhaoSatMoLop']);

    Route::post('them-khao-sat/{id}', ['as' => 'sv.themKhaoSat', 'uses' => 'SV\KhaoSatController@addKhaoSat']);
    Route::post('xoa-khao-sat/{id}', ['as' => 'sv.xoaKhaoSat', 'uses' => 'SV\KhaoSatController@removeKhaoSat']);

    Route::get('khao-sat-hoc-phan', ['as' => 'sv.dangkyKhaoSatHocPhan', 'uses' => 'SV\KhaoSatController@dangkyKhaoSatHocPhan']);
    Route::get('cap-nhat-khao-sat-hoc-phan', ['as' => 'sv.capNhatKhaoSatHocPhan', 'uses' => 'SV\KhaoSatController@capNhatKhaoSatHocPhan']);
    Route::get('cap-nhat-ghi-chu-khao-sat-hoc-phan', ['as' => 'sv.capNhatGhiChuKhaoSatHocPhan', 'uses' => 'SV\KhaoSatController@capNhatGhiChuKhaoSatHocPhan']);
    Route::get('tong-hop-khao-sat-hoc-phan', ['as' => 'ad.tongHopKhaoSatHocPhan', 'uses' => 'SV\KhaoSatController@tongHopKhaoSatHocPhan']);

    Route::get('khao-sat-chuyen-nganh', ['as' => 'sv.dangkyKhaoSatChuyenNganh', 'uses' => 'SV\KhaoSatController@dangkyKhaoSatChuyenNganh']);
    //Route::get('dang-ky-chuyen-nganh', ['as'=>'sv.dangkyChuyenNganh','uses' => 'SV\KhaoSatController@dangkyChuyenNganh']);

    Route::get('khao-sat-viec-lam', ['as' => 'sv.getkhaosatvieclam', 'uses' => 'SV\KhaoSatController@getKhaosatvieclam']);
    Route::post('khao-sat-viec-lam', ['as' => 'sv.postkhaosatvieclam', 'uses' => 'SV\KhaoSatController@postKhaosatvieclam']);

    //KHAO SAT 2
    Route::prefix('khao-sat')->group(function () {
        Route::get('lam-khao-sat/{slug}', 'SV\SvKhaoSatController@lamKhaoSat')->name('sv.khaosat.lamkhaosat');
        Route::post('lam-khao-sat', 'SV\SvKhaoSatController@lamKhaoSatPost')->name('sv.khaosat.lamkhaosat.post');
    });

    Route::group(['prefix' => 'khao-sat'], function () {
        Route::get('cau-hoi-khao-sat/{id}', ['as' => 'sv.getCauhoikhaosat', 'uses' => 'SV\KhaosatController@getCauhoikhaosat']);
        Route::post('cau-hoi-khao-sat/{id}', ['as' => 'sv.postCauhoikhaosat', 'uses' => 'SV\KhaosatController@postCauhoikhaosat']);
    });

    //DANG KY CHUYEN NGANH
    Route::get('dang-ky-chuyen-nganh', ['as' => 'sv.getdangkychuyennganh', 'uses' => 'SV\DangKyChuyenNganhController@getdangkyChuyenNganh']);
    Route::post('dang-ky-chuyen-nganh', ['as' => 'sv.postdangkychuyennganh', 'uses' => 'SV\DangKyChuyenNganhController@postdangkyChuyenNganh']);
    Route::get('xac-nhan-dang-ky-chuyen-nganh', ['as' => 'sv.xacnhandangkychuyennganh', 'uses' => 'SV\DangKyChuyenNganhController@xacnhandangkychuyennganh']);
    Route::post('xac-nhan-dang-ky-chuyen-nganh', ['as' => 'sv.postxacnhandangkychuyennganh', 'uses' => 'SV\DangKyChuyenNganhController@postxacnhandangkychuyennganh']);
    Route::get('in-phieu-dang-ky-chuyen-nganh', ['as' => 'sv.inphieuDangKyChuyenNganh', 'uses' => 'SV\DangKyChuyenNganhController@InDiem']);

    Route::get('dang-ky-chuyen-nganh-gcp', ['as' => 'sv.getdangkychuyennganhGCP', 'uses' => 'SV\DangKyChuyenNganhController@getdangkyChuyenNganhGCP']);
    Route::post('dang-ky-chuyen-nganh-gcp', ['as' => 'sv.postdangkychuyennganhGCP', 'uses' => 'SV\DangKyChuyenNganhController@postdangkyChuyenNganhGCP']);
    Route::get('xac-nhan-dang-ky-chuyen-nganh-GCP', ['as' => 'sv.xacnhandangkychuyennganhGCP', 'uses' => 'SV\DangKyChuyenNganhController@xacnhandangkychuyennganhGCP']);
    Route::get('in-phieu-dang-ky-chuyen-nganh-GCP', ['as' => 'sv.inphieuDangKyChuyenNganhGCP', 'uses' => 'SV\DangKyChuyenNganhController@InDiemGCP']);

    //HOC PHI
    Route::get('hoc-phi', ['as' => 'sv.hocphidanop', 'uses' => 'SV\HocphiController@danop']);
    Route::get('hoc-phi-sap-nop', ['as' => 'sv.hpsapnop', 'uses' => 'SV\HocphiController@hpsapnop']);
    Route::get('chung-chi', ['as' => 'sv.getChungChi', 'uses' => 'SV\TotnghiepController@getchungchiSV']);

    //XET HOC VU
    Route::group(['prefix' => 'xet-hoc-vu'], function () {
        Route::get('lopSH', ['as' => 'sv.getlopSH', 'uses' => 'SV\XethocvuController@getlopSH']);
        Route::get('ky-hoc', ['as' => 'sv.getKyhoc', 'uses' => 'SV\XethocvuController@getKyhoc']);
        Route::get('nam-hoc/{id}', ['as' => 'sv.getNamhoc', 'uses' => 'SV\XethocvuController@getNamhoc']);
        Route::post('canh-bao-hoc-vu', ['as' => 'sv.getdscanhbao', 'uses' => 'SV\XethocvuController@getdscanhbao']);
        Route::get('tich-luy/{id}', ['as' => 'sv.getTichluy', 'uses' => 'SV\XethocvuController@getTichluy']);
        Route::post('tich-luy-yeu', ['as' => 'sv.getdstlyeu', 'uses' => 'SV\XethocvuController@getdstlyeu']);
    });

    //DOI
    Route::get('doi-hoc-ky', ['as' => 'sv.doihocky', 'uses' => 'GV\GiangvienController@doihocky']);

    //HOC PHI
    Route::get('xuathoadon', ['as' => 'sv.getXuatHoaDon', 'uses' => 'SV\HocphiController@getXuatHoaDon']);

    //DANH GIA REN LUYEN
    Route::get('danh-gia/api', 'SV\DanhGiaController@sinhVienGetDotDanhGiaHienTai');
    Route::get('danh-gia/api/dot-danh-gia', 'SV\DanhGiaController@sinhVienGetDotDanhGiaHienTai');

    Route::resource('danh-gia', 'SV\DanhGiaController');

    Route::get('canbolop-danh-gia/api/excel', 'SV\CBLQuanLyController@baoCaoExcelTheoLop');
    Route::get('canbolop-danh-gia/api/thong-ke', 'SV\CBLQuanLyController@thongKeTheoLop');
    Route::get('canbolop-danh-gia/api', 'SV\CBLQuanLyController@getDSDanhGia');

    // Route::get('canbolop-danh-gia/api/sinh-vien/{id}', 'GVCN\GVController@GVGetDotDanhGiaHienTai');
    Route::get('canbolop-danh-gia/api/sinh-vien/{id}', 'SV\CBLQuanLyController@sinhVienGetDotDanhGiaHienTai');
    Route::post('canbolop-danh-gia/api/sinh-vien/{id}', 'SV\CBLQuanLyController@sinhVienDanhGiaDotDanhGiaHienTai');
    Route::resource('canbolop-danh-gia', 'SV\CBLQuanLyController');
});

// API Routes for Student Profile (AJAX)
Route::group(['prefix' => 'api/sinhvien'], function () {
    Route::get('detail/{masv}', 'RestAPI\StudentProfileApiController@getDetail');
    Route::get('gpa/{masv}', 'RestAPI\StudentProfileApiController@getGpa');
    Route::get('hocphi/{masv}', 'RestAPI\StudentProfileApiController@getHocPhi');
    Route::get('gvcn/{masv}', 'RestAPI\StudentProfileApiController@getGvcn');
});

// API Routes for Student Academic Data (CTSV Access via AJAX)
Route::group(['prefix' => 'api/ctsv/sinhvien'], function () {
    Route::get('diem/{masv}', 'CTSV\StudentAcademicController@getDiem');
    Route::get('tien-do/{masv}', 'CTSV\StudentAcademicController@getTienDo');
    Route::get('hoc-phi/{masv}', 'CTSV\StudentAcademicController@getHocPhi');
    Route::get('chung-chi/{masv}', 'CTSV\StudentAcademicController@getChungChi');
});

Route::post('xac_nhan_hoc_ajax', ['uses' => 'SV\MainController@xac_nhan_hoc_ajax']);

Route::group(['prefix' => 'dbcl'], function () {
    //DANG NHAP
    Route::get('', ['as' => 'dbcl.getLogin', 'uses' => 'Auth\LoginController@getLogin']);
    Route::get('logout', ['as' => 'dbcl.logout', 'uses' => 'Auth\LoginController@logout']);

    //TRANG CHU
    Route::get('index', ['as' => 'dbcl.minhchung', 'uses' => 'DBCL\MinhChungController@minhchung']);
    Route::get('update/{id}', ['as' => 'dbcl.capnhatminhchung', 'uses' => 'DBCL\MinhChungController@capnhatminhchung']);
});

Route::group(['prefix' => 'khoa'], function () {
    //DANG NHAP
    Route::get('', ['as' => 'khoa.getLogin', 'uses' => 'Auth\LoginController@getLogin']);
    Route::get('login', ['as' => 'khoa.getLogin2', 'uses' => 'Auth\LoginController@getLogin2']);
    Route::post('', ['as' => 'khoa.postLogin', 'uses' => 'Auth\LoginController@postLogin']);

    Route::get('logout', ['as' => 'khoa.logout', 'uses' => 'Auth\LoginController@logout']);

    //TRANG CHU
    Route::get('index', ['as' => 'khoa.getIndex', 'uses' => 'MainController@getIndex']);

    Route::get('lhp-diem-danh', ['as' => 'khoa.getDSLopHPDiemdanh', 'uses' => 'Khoa\LophocphanController@getDSLopHPDiemdanh']);
    Route::get('sinh-vien-vang-hom-nay', ['as' => 'khoa.getDSSVVangHomNay', 'uses' => 'Khoa\LophocphanController@getDSVangHomNay']);
    Route::get('sinh-vien-vang', ['as' => 'khoa.getDSSVVang', 'uses' => 'Khoa\LophocphanController@getDSVang']);

    Route::get('danh-sach-lopSH', ['as' => 'khoa.getDSLop', 'uses' => 'Khoa\LophocphanController@getDSLop']);
    Route::get('danh-sach-lopHP', ['as' => 'khoa.getDSLopHP', 'uses' => 'Khoa\LophocphanController@getDSLopHP']);
});

Route::group(['prefix' => 'phuhuynh'], function () {
    //DANG NHAP
    Route::get('', ['as' => 'phuhuynh.getLogin', 'uses' => 'PhuHuynh\LoginController@getLogin']);
    Route::post('', ['as' => 'phuhuynh.postLogin', 'uses' => 'PhuHuynh\LoginController@postLogin']);
    Route::get('{masv}/{cccd}', ['as' => 'phuhuynh.getView', 'uses' => 'PhuHuynh\LoginController@getView']);
    //HOC PHI
    Route::get('{masv}/{cccd}/hoc-phi', ['as' => 'phuhuynh.hocphidanop', 'uses' => 'PhuHuynh\LoginController@danop']);
    Route::get('{masv}/{cccd}/hoc-phi-sap-nop', ['as' => 'phuhuynh.hpsapnop', 'uses' => 'PhuHuynh\LoginController@hpsapnop']);
});

Route::group(['prefix' => 'gv'], function () {
    //DANG NHAP
    Route::get('', ['as' => 'gv.getLogin', 'uses' => 'Auth\LoginController@getLogin']);
    Route::get('dang-nhap', ['as' => 'gv.getLoginAlias', 'uses' => 'Auth\LoginController@getLogin']);
    Route::get('login', function () {
        return redirect('/gv/dang-nhap');
    });
    Route::post('', ['as' => 'gv.postLogin', 'uses' => 'Auth\LoginController@postLogin']);

    // GV email+password auth
    Route::get('auth/login', function () {
        return redirect('/gv');
    });
    Route::post('auth/login', ['as' => 'gv.auth.login', 'uses' => 'Auth\GvAuthController@login']);

    Route::get('logout', ['as' => 'gv.logout', 'uses' => 'Auth\LoginController@logout']);

    //TRANG CHU
    Route::get('index', ['as' => 'gv.getIndex', 'uses' => 'MainController@getIndex']);

    //LIEN HE
    Route::get('lienheGV', ['as' => 'gv.getLienheGV', 'uses' => 'GV\LienheController@getlienheGV']);
    Route::get('lienheSV', ['as' => 'gv.getLienheSV', 'uses' => 'GV\LienheController@getlienheSV']);

    //DIEM DANH
    Route::get('diemdanh/', ['as' => 'gv.getLophocphan', 'uses' => 'GV\DiemdanhController@getLophocphan']);
    Route::get('diemdanh-sinhhoatlop/', ['as' => 'gv.getLopSinhHoat', 'uses' => 'GV\DiemdanhController@getLopSinhHoat']);
    Route::get('lhp-diemdanh/', ['as' => 'gv.getLophocphanDD', 'uses' => 'GV\DiemdanhController@getLophocphanDiemDanh']);

    Route::get('noidunggiangday/{id}', ['as' => 'gv.getNoiDungGiangDay', 'uses' => 'GV\DiemdanhController@getNoiDungGiangDay']);
    Route::post('noidunggiangday/{id}', ['as' => 'gv.postNoiDungGiangDay', 'uses' => 'GV\DiemdanhController@postNoiDungGiangDay']);
    Route::post('sua-noidunggiangday/{id}', ['as' => 'gv.postEditNoiDungGiangDay', 'uses' => 'GV\DiemdanhController@postEditNoiDungGiangDay']);

    Route::get('diemdanh/{id}', ['as' => 'gv.getDSSVLHP', 'uses' => 'GV\DiemdanhController@getDSSVLHP']);
    Route::get('diemdanh-ajax', ['as' => 'gv.getDSSVLHPAjax', 'uses' => 'GV\DiemdanhController@getDSSVLHPAjax']);
    Route::get('diemdanh-ajax2', ['as' => 'gv.getDSSVLHPAjax2', 'uses' => 'GV\DiemdanhController@getDSSVLHPAjax2']);
    Route::get('xoa-diem-danh/{id}', ['as' => 'gv.getXoaDiemDanh', 'uses' => 'GV\DiemdanhController@getXoaDiemDanh']);
    Route::get('tonghop-diemdanh/{id}', ['as' => 'gv.getTonghopDD', 'uses' => 'GV\DiemdanhController@getTonghopDD']);
    Route::get('khuyennghi-diemdanh/{id}', ['as' => 'gv.getKhuyenNghiChuyenCan', 'uses' => 'GV\DiemdanhController@getNhapdiemDiemDanh']);

    //THOI KHOA BIEU
    Route::get('tkb_full/', ['as' => 'gv.getTKBFull', 'uses' => 'GV\TKBController@getTKBFull']);
    Route::get('thoi-khoa-bieu', ['as' => 'gv.getTKBToanKhoa', 'uses' => 'GV\TKBController@getTKBToanKhoa']);
    Route::get('dangky_lichgap/', ['as' => 'gv.getTKBLichGap', 'uses' => 'GV\TKBController@getTKBLichGap']);
    Route::get('tkb/', ['as' => 'gv.getTKB', 'uses' => 'GV\TKBController@getTKB']);
    Route::get('tkb-ajax/', ['as' => 'gv.getTKBAjax', 'uses' => 'GV\TKBController@getTKBAjax']);
    Route::get('toan-bo-tkb', ['as' => 'gv.getToanBoTKB', 'uses' => 'GV\TKBController@getToanBoTKB']);

    //LOP HOC PHAN
    Route::get('sinhvien', ['as' => 'gv.getSinhvien', 'uses' => 'GV\LophocphanController@getSinhvien']);
    Route::get('nhapdiem/{id}', ['as' => 'gv.getNhapdiem', 'uses' => 'GV\LophocphanController@getNhapdiem']);
    Route::get('nhapdiem-hoanthi/{id}', ['as' => 'gv.getNhapdiemHoanThi', 'uses' => 'GV\LophocphanController@getNhapdiemHoanThi']);

    Route::get('lophp/', ['as' => 'gv.getDSLHP', 'uses' => 'GV\LophocphanController@getDSLHP']);
    Route::get('lophp-elearning/', ['as' => 'gv.getDSElearning', 'uses' => 'GV\LophocphanController@getDSElearning']);
    Route::get('lophp-hoclai/', ['as' => 'gv.getDSHocLai', 'uses' => 'GV\LophocphanController@getDSKiemTraHocLai']);

    Route::get('ajax-chuyen-email-to-masv/', ['as' => 'gv.getEmailToMaSV', 'uses' => 'GV\LophocphanController@getEmailToMaSV']);
    Route::get('ajax-chuyen-masv-to-email/', ['as' => 'gv.getMaSVToEmail', 'uses' => 'GV\LophocphanController@getMaSVToEmail']);

    Route::get('danh-sach-lop/{id}', ['as' => 'gv.danhSachLop', 'uses' => 'GV\DiemGVController@danhsachlop']);

    Route::get('danh-sach-lop-excel/{id}', ['as' => 'gv.danhSachLopExcel', 'uses' => 'GV\DiemGVController@danhsachlopExcel']);

    //BANG DIEM
    Route::get('bang-diem-giua-ky/{id}', ['as' => 'gv.bangDiemgiuaky', 'uses' => 'GV\DiemGVController@bangDiemgiuaky']);
    Route::get('bang-diem-cuoi-ky/{id}', ['as' => 'gv.bangDiemcuoiky', 'uses' => 'GV\DiemGVController@bangDiemcuoiky']);
    Route::get('bang-diem-giua-ky-qr/{id}', ['as' => 'gv.bangDiemgiuakyqr', 'uses' => 'GV\DiemGVController@bangDiemgiuakyQR']);
    Route::get('bang-diem-cuoi-ky-qr/{id}', ['as' => 'gv.bangDiemcuoikyqr', 'uses' => 'GV\DiemGVController@bangDiemcuoikyQR']);
    Route::get('bang-diem-cuoi-ky-hoan-thi/{id}', ['as' => 'gv.bangDiemcuoikyHoanThi', 'uses' => 'GV\DiemGVController@bangDiemcuoikyHoanThi']);
    Route::get('bang-diem-tong-hop/{id}', ['as' => 'gv.bangDiemtonghop', 'uses' => 'GV\DiemGVController@bangDiemtonghop']);
    Route::get('bang-du-thi-giua-ky/{id}', ['as' => 'gv.bangDiemDuThigiuaky', 'uses' => 'GV\DiemGVController@bangDiemgiuakyduthi']);
    Route::get('bang-du-thi-cuoi-ky/{id}', ['as' => 'gv.bangDiemDuThicuoiky', 'uses' => 'GV\DiemGVController@bangDiemcuoikyduthi']);
    Route::get('bang-diem-huong-dan-do-an/{id}', ['as' => 'gv.bangDiemhuongdandoan', 'uses' => 'GV\DiemGVController@bangDiemdoan']);
    Route::get('diem-hoc-phan/{id}', ['as' => 'ad.getDiemHocPhan', 'uses' => 'GV\LophocphanController@getDiemHocPhan']);

    Route::get('thong-ke-gio-giang', ['as' => 'gv.thongKeGioGiang', 'uses' => 'GV\GioGiangController@gioGiang']);
    Route::get('thong-ke-gio-giang-2', ['as' => 'gv.thongKeGioGiang2', 'uses' => 'GV\GioGiangController@gioGiang2']);

    Route::get('quan-ly-sinh-vien-lhp-doan/{id}', ['as' => 'gv.quanlySinhvienLHP', 'uses' => 'GV\DoAnController@quanlySVLHPDoAn']);
    Route::get('nhap-diem-do-an/{id}', ['as' => 'gv.nhapdiemdoan', 'uses' => 'GV\DoAnController@getNhapdiem']);
    Route::get('duyet-de-cuong-khong-dong-y/{id}', ['as' => 'gv.khongduyetdecuong', 'uses' => 'GV\DoAnController@khongduyetdecuong']);
    Route::get('duyet-de-cuong/{id}', ['as' => 'gv.duyetdecuong', 'uses' => 'GV\DoAnController@duyetdecuong']);
    Route::get('duyet-bao-cao-khong-dong-y/{id}', ['as' => 'gv.khongduyetbaocao', 'uses' => 'GV\DoAnController@khongduyetbaocao']);
    Route::get('duyet-bao-cao/{id}', ['as' => 'gv.duyetbaocao', 'uses' => 'GV\DoAnController@duyetbaocao']);
    Route::get('tai-de-cuong/{id}', ['as' => 'gv.taidecuong', 'uses' => 'GV\DoAnController@taidecuong']);

    Route::post('quan-ly-sinh-vien-lhp-doan/{id}', ['as' => 'gv.postQuanlySinhvienLHP', 'uses' => 'GV\DoAnController@postQuanlySVLHPDoAn']);
    Route::get('danh-sach-do-an', ['as' => 'gv.getDSLopHPDoAn', 'uses' => 'GV\DoAnController@getDSLopHPDoAn']);
    Route::get('vao-diem-do-an', ['as' => 'gv.getDSLopHPDoAnVaoDiem', 'uses' => 'GV\DoAnController@getDSLopHPDoAnVaoDiem']);
    Route::get('thong-do-an', ['as' => 'gv.getThongDoAn', 'uses' => 'GV\DoAnController@getDSLopHPDoAn']);
    Route::get('duyet-de-cuong-do-an', ['as' => 'gv.getDuyetDeCuongDoAn', 'uses' => 'GV\DoAnController@getDSLopHPDoAn']);
    Route::get('duyet-bao-cao-do-an', ['as' => 'gv.getBaoCaoDoAn', 'uses' => 'GV\DoAnController@getDSLopHPDoAn']);
    Route::post('email-do-an', ['as' => 'gv.sendmail', 'uses' => 'GV\DoAnController@sendmail']);

    Route::post('cap-nhat-do-an-cua-sv/{id}', ['as' => 'gv.capnhatDoAn', 'uses' => 'GV\DoAnController@capnhatDoAn']);
    Route::get('cap-nhat-do-an-cua-sv/{id}', ['as' => 'gv.getDoAn', 'uses' => 'GV\DoAnController@getDoAn']);

    Route::post('cap-nhat-do-an-nhom-cua-sv/{id}', ['as' => 'gv.capnhatDoAnNhom', 'uses' => 'GV\DoAnController@capnhatDoAnNhom']);

    Route::get('cap-nhat-ket-qua-cua-sv/{id}', ['as' => 'gv.getDoAnKetQua', 'uses' => 'GV\DoAnController@getDoAnKetQua']);
    Route::post('cap-nhat-ket-qua-cua-sv/{id}', ['as' => 'gv.capnhatDoAnKetQua', 'uses' => 'GV\DoAnController@capnhatDoAnKetQua']);

    Route::get('ket-qua-phan-bien/{id}', ['as' => 'gv.getDoAnKetQuaPhanBien', 'uses' => 'GV\DoAnController@getDoAnKetQuaPhanBien']);
    Route::get('in-phieu-cham-diem/{id}', ['as' => 'gv.getDoAnKetQuaChamDiem', 'uses' => 'GV\DoAnController@getDoAnKetQuaChamDiem']);
    Route::get('in-phieu-cham-diem-thanh-vien/{id}', ['as' => 'gv.getDoAnKetQuaChamDiemThanhVien', 'uses' => 'GV\DoAnController@getDoAnKetQuaChamDiemThanhVien']);

    Route::get('danh-sach-email/{id}', ['as' => 'gv.getDSEmail', 'uses' => 'GV\DoAnController@getDSEmail']);

    Route::get('danh-sach-dot-bao-ve', ['as' => 'gv.getDSDotBaoVe', 'uses' => 'GV\DoAnController@getDSDotBaoVe']);

    Route::get('danh-sach-hoi-dong/{id}', ['as' => 'gv.getDSHoiDong', 'uses' => 'GV\DoAnController@getDSHoiDong']);

    Route::get('xem-danh-sach-hoi-dong/{id}', ['as' => 'gv.getInDSHoiDong', 'uses' => 'Admin\LophocphanDoAnController@getXemDSHoiDong']);

    Route::get('nhap-diem-hoi-dong/{id}', ['as' => 'gv.getNhapDiemHoiDong', 'uses' => 'GV\DoAnController@nhapdiemhoidong']);
    Route::get('in-diem-hoi-dong/{id}', ['as' => 'gv.getInDiemHoiDong', 'uses' => 'GV\DoAnController@getInDSHoiDong4']);
    Route::get('in-danh-sach-hoi-dong/{id}', ['as' => 'gv.inDSHoiDongPrint', 'uses' => 'GV\DoAnController@getInDSHoiDong']);

    Route::get('in-xac-nhan-bao-ve-truc-tuyen', ['as' => 'gv.getXacNhanBaoVeTrucTuyen', 'uses' => 'GV\DoAnController@getXacNhanBaoVeTrucTuyen']);

    //BAO NGHI DAY BU
    Route::get('bao-nghi/', ['as' => 'gv.getDSBN', 'uses' => 'GV\BaoNghiDayBuController@getDsbn']);
    Route::post('bao-nghi/{id}', ['as' => 'gv.setBaoNghi', 'uses' => 'GV\BaoNghiDayBuController@setBaoNghi']);
    Route::get('huy-bao-nghi/{id}', ['as' => 'gv.setHuyBaoNghi', 'uses' => 'GV\BaoNghiDayBuController@setHuyBaoNghi']);
    Route::get('day-bu/', ['as' => 'gv.getDayBu', 'uses' => 'GV\BaoNghiDayBuController@getBaoDayBu']);
    Route::post('bao-bu/', ['as' => 'gv.setBaoBu', 'uses' => 'GV\BaoNghiDayBuController@setBaoBu']);
    Route::get('huy-bao-bu/{id}', ['as' => 'gv.setHuyBaoBu', 'uses' => 'GV\BaoNghiDayBuController@setHuyBaoBu']);
    Route::get('dang-ky-lich-huong-dan/', ['as' => 'gv.setDangKyLich', 'uses' => 'GV\BaoNghiDayBuController@getDK']);
    Route::post('dang-ky-lich-huong-dan/', ['as' => 'gv.setDangKyLichOK', 'uses' => 'GV\BaoNghiDayBuController@setDangKyLich']);
    Route::get('theo-doi-don/', ['as' => 'gv.getThongKeTheoDoiDon', 'uses' => 'GV\BaoNghiDayBuController@getTheoDoiDon']);

    Route::get('tang-cuong/', ['as' => 'gv.getTangCuong', 'uses' => 'GV\BaoNghiDayBuController@getBaoTangCuong']);

    Route::get('tim-phong-trong/', ['as' => 'gv.getTimPhongTrong', 'uses' => 'GV\BaoNghiDayBuController@getTimPhongTrong']);

    Route::get('doi-hoc-ky', ['as' => 'gv.doihocky', 'uses' => 'GV\GiangVienController@doihocky']);

    //KHAO SAT LOP HOC PHAN
    Route::get('/thongKeLopHocPhan', 'Admin\KhaoSatController@thongKeLopHocPhanGV')->name('gv.khaosat.thongKeLopHocPhan');
    Route::get('/diem-danh-gia/{id}', 'Admin\KhaoSatController@thongKeLopHocPhanGVChiTiet')->name('gv.khaosat.thongKeLopHocPhanChiTiet');
    Route::get('/tai-thongKeLopHocPhanChiTiet', 'Admin\KhaoSatController@taithongKeLopHocPhanGVChiTiet')->name('gv.khaosat.taithongKeLopHocPhanChiTiet');

    //Route::get('lophp/', ['as'=>'gv.getDSLHP','uses' => 'GV\LophocphanController@getDSLHP']);

    //NGHIEN CUU KHOA HOC
    Route::group(['prefix' => 'nckh'], function () {
        //Nghien cuu khoa hoc
        Route::get('', 'GV\NghienCuuKhoaHocController@ChonNamHocNckh');
        Route::get('chon-nam-hoc-nckh', 'GV\NghienCuuKhoaHocController@ChonNamHocNckh');
        Route::get('chon-nam-nghien-cuu-khoa-hoc/{id}', 'GV\NghienCuuKhoaHocController@ChonNamHocNckhSession');
        Route::get('nghien-cuu-khoa-hoc/', 'GV\NghienCuuKhoaHocController@index');
        Route::get('nghien-cuu-khoa-hoc/{id_namhoc}', 'GV\NghienCuuKhoaHocController@index');
        Route::get('them-moi-nghien-cuu-khoa-hoc/load-view/{view}/{id_hoatdong}/{id_namhoc}', 'GV\NghienCuuKhoaHocController@getThemDeTaiNghienCuuKhoaHoc');
        Route::post('them-moi-nghien-cuu-khoa-hoc-loai-1', 'GV\NghienCuuKhoaHocController@postThemDeTaiNCKHLoai1');
        Route::post('them-moi-nghien-cuu-khoa-hoc-loai-2', 'GV\NghienCuuKhoaHocController@postThemDeTaiNCKHLoai2');
        Route::post('them-moi-nghien-cuu-khoa-hoc-loai-3', 'GV\NghienCuuKhoaHocController@postThemDeTaiNCKHLoai3');
        Route::get('get-list-giang-vien', 'GV\NghienCuuKhoaHocController@getListGiangVien');
        Route::get('sua-nghien-cuu-khoa-hoc-loai-1/{id_hoatdong_loai1}/{id_namhoc}', 'GV\NghienCuuKhoaHocController@getSuaDeTaiNCKHLoai1');
        Route::post('sua-nghien-cuu-khoa-hoc-loai-1', 'GV\NghienCuuKhoaHocController@PostSuaDeTaiNCKHLoai1');
        Route::get('sua-nghien-cuu-khoa-hoc-loai-2/{id_hoatdong_loai2}/{id_namhoc}', 'GV\NghienCuuKhoaHocController@getSuaDeTaiNCKHLoai2');
        Route::post('sua-nghien-cuu-khoa-hoc-loai-2', 'GV\NghienCuuKhoaHocController@PostSuaDeTaiNCKHLoai2');
        Route::get('sua-nghien-cuu-khoa-hoc-loai-3/{id_hoatdong_loai3}/{id_namhoc}', 'GV\NghienCuuKhoaHocController@getSuaDeTaiNCKHLoai3');
        Route::post('sua-nghien-cuu-khoa-hoc-loai-3', 'GV\NghienCuuKhoaHocController@PostSuaDeTaiNCKHLoai3');

        Route::get('load-nckh-cuatoi', 'GV\NghienCuuKhoaHocController@load_nckh_cuatoi');

        Route::get('chon-nam-hoc-quan-ly-hoat-dong-nckh', 'GV\NghienCuuKhoaHocController@ChonNamHocQuanLyHoatDongNckh');
        Route::get('quan-ly-hoat-dong-nghien-cuu-khoa-hoc/{id_namhoc}', 'GV\NghienCuuKhoaHocController@QuanLyHoatDongNghienCuuKhoaHoc');
        Route::get('load-hoat-dong-nghien-cuu-khoa-hoc', 'GV\NghienCuuKhoaHocController@LoadHoatDongNghienCuuKhoaHoc');
        Route::get('sua-hoat-dong-nghien-cuu-khoa-hoc', 'GV\NghienCuuKhoaHocController@getSuaHoatDongNghienCuuKhoaHoc');
        Route::get('insert-sua-hoat-dong-nghien-cuu-khoa-hoc', 'GV\NghienCuuKhoaHocController@PostSuaHoatDongNghienCuuKhoaHoc');

        Route::get('insert-them-hoat-dong-nghien-cuu-khoa-hoc', 'GV\NghienCuuKhoaHocController@PostThemHoatDongNghienCuuKhoaHoc');

        Route::get('duyet-nghien-cuu-khoa-hoc/{id_namhoc}', 'GV\NghienCuuKhoaHocController@getDuyetNghienCuuKhoaHoc');
        Route::get('duyet-nckh-chi-tiet/{id_tacgia}/{id_namhoc}', 'GV\NghienCuuKhoaHocController@getDuyetNCKHChiTiet');

        Route::get('gui-xet-duyet-nckh', 'GV\NghienCuuKhoaHocController@getGuiXetDuyetNCKH');

        Route::get('xet-duyet-nckh', 'GV\NghienCuuKhoaHocController@getXetDuyetNCKH');
        Route::get('cho-duyet-nckh', 'GV\NghienCuuKhoaHocController@getChoDuyetNCKH');
        Route::get('sua-duyet-nckh', 'GV\NghienCuuKhoaHocController@getSuaDuyetNCKH');
        Route::get('xem-noi-dung-sua-duyet-nckh', 'GV\NghienCuuKhoaHocController@getXemNoiDungSuaDuyetNCKH');

        //Thong ke nghien cuu khoa hoc
        Route::get('chon-nam-hoc-thong-ke-nckh-cua-toi', 'GV\NghienCuuKhoaHocController@ChonNamHocThongKeNCKHCuaToi');
        Route::get('thong-ke-nghien-cuu-khoa-hoc-cua-toi/{id_namhoc}', 'GV\NghienCuuKhoaHocController@ThongKeNghienCuuKhoaHocCuaToi');
        Route::get('thong-ke-nghien-cuu-khoa-hoc-cua-toi', 'GV\NghienCuuKhoaHocController@ThongKeNghienCuuKhoaHocCuaToi');
    });

    //GIO CONG DONG
    Route::get('/gio-cong-dong', 'GV\GioCongDongController@get');

    //UTILITIES
    Route::post('/saveSign', 'GV\SignController@saveSign')->name('gv.sign.save');
});

// THONG TIN CA NHAN
Route::group(['prefix' => 'canhan'], function () {
    //GIANGVIEN
    Route::group(['prefix' => 'thongtin'], function () {
        Route::get('xem/{id}', ['as' => 'canbo.viewcanbo', 'uses' => 'Canbo\CanboController@viewcanbo']);
        Route::get('sua/{id}', ['as' => 'canbo.editcanbo', 'uses' => 'Canbo\CanboController@editcanbo']);
        Route::post('sua/{id}', ['as' => 'canbo.posteditcanbo', 'uses' => 'Canbo\CanboController@posteditcanbo']);
    });

    Route::get('lienheGV', ['as' => 'canbo.getLienhe', 'uses' => 'Canbo\CanBoController@getLienhe']);
});

//CTSV
Route::group(['prefix' => 'ctsv'], function () {
    //NO HOC PHI
    Route::get('nohp', ['as' => 'ctsv.getNoHP', 'uses' => 'CTSV\HocphiController@getNoHP']);

    //DIEM DANH THEO SV
    Route::get('diemdanhtheosv/{masv}', ['as' => 'ctsv.diemdanhtheosv', 'uses' => 'CTSV\HocphiController@getDiemDanhTheoSV']);
    Route::get('xoadiemdanh/{id}', ['as' => 'ctsv.xoadiemdanh', 'uses' => 'CTSV\HocphiController@xoadiemdanh']);

    //DANH GIA REN LUYEN
    Route::get('diem-ren-luyen/excel', ['as' => 'ctsv.diemrenluyen-excel', 'uses' => 'GVCN\GVController@index']);
    Route::get('diem-ren-luyen/api/thong-ke', 'CTSV\CommonController@thongKeTheoLop');
    Route::get('diem-ren-luyen/api/bao-cao-excel', 'CTSV\CommonController@baoCaoExcelTheoLop');

    Route::get('tkb', ['as' => 'ctsv.getFullTKB', 'uses' => 'Admin\DangKyTinChiController@getFullTKB']);
    Route::get('sinhvien', ['as' => 'ctsv.getSV', 'uses' => 'CTSV\SinhvienController@getSinhVien']);

    //ZALO
    Route::get('getzalotemp1', ['as' => 'ad.getzalotemp1', 'uses' => 'CTSV\ZaloController@getzalotemp1']);
    Route::get('getzalotemp2', ['as' => 'ctsv.getzalotemp2', 'uses' => 'CTSV\ZaloController@getzalotemp2']);

    Route::prefix('danhgiarenluyen')->group(function () {
        Route::get('/', 'CTSV\AdDanhGiaRenLuyenController@danhGiaRenLuyenView')->name('admin.danhgiarenluyen.index');
        Route::get('/xem/{lop_id}', 'CTSV\AdDanhGiaRenLuyenController@xemDiemRenluyen')->name('admin.danhgiarenluyen.xem');
        Route::post('import_excel', 'CTSV\AdDanhGiaRenLuyenController@getExcel')->name('admin.danhgiarenluyen.importexcel');
        Route::post('commit', 'CTSV\AdDanhGiaRenLuyenController@commitData')->name('admin.danhgiarenluyen.commit');
    });

    //HOP LOP
    Route::prefix('hop-lop')->group(function () {
        //Add-on route
        Route::get('get-link-bien-ban', 'CTSV\AdQuanLyHopLopController@getLinkBienBan')->name('ad.hoplop.linklistbienban');
        Route::get('get-link-phan-hoi', 'CTSV\AdQuanLyHopLopController@getLinkPhanHoi')->name('ad.hoplop.linklistphanhoi');
        Route::get('get-link-du-kien', 'CTSV\AdQuanLyHopLopController@getLinkDuKien')->name('ad.hoplop.linklistdukien');
        Route::post('cap-nhat-noi-dung-du-kien/{id}', 'CTSV\AdQuanLyHopLopController@duKienUpdate')->name('ad.hoplop.noidungdukien.capnhat');
        // Duyá»‡t cÃ³ sáºµn tham sá»‘
        Route::prefix('{namhoc}/{hocky}')->group(function () {
            Route::get('danh-sach', 'CTSV\AdQuanLyHopLopController@listHopLopIndex')->name('ad.hoplop.listhoplop');
            Route::get('tong-hop-phan-hoi', 'CTSV\AdQuanLyHopLopController@listPhanHoiIndex')->name('ad.hoplop.tonghopphanhoi');
            Route::get('noi-dung-du-kien', 'CTSV\AdQuanLyHopLopController@noiDungDeXuatIndex')->name('ad.hoplop.noidungdukien');
            Route::post('tao-noi-dung-du-kien', 'CTSV\AdQuanLyHopLopController@duKienStore')->name('ad.hoplop.noidungdukien.tao');
        });
        // Duyá»‡t chÆ°a cÃ³ tham sá»‘
        Route::get('danh-sach', 'CTSV\AdQuanLyHopLopController@listHopLopIndex')->name('ad.hoplop.listhoplop.nullable');
        Route::get('tong-hop-phan-hoi', 'CTSV\AdQuanLyHopLopController@listPhanHoiIndex')->name('ad.hoplop.tonghopphanhoi.nullable');
        Route::get('noi-dung-du-kien', 'CTSV\AdQuanLyHopLopController@noiDungDeXuatIndex')->name('ad.hoplop.noidungdukien.nullable');

        //Xá»­ lÃ½ biÃªn báº£n
        Route::prefix('bienban/{id}')->group(function () {
            Route::get('xem-bien-ban', 'CTSV\AdQuanLyHopLopController@xemBienBanIndex')->name('admin.hoplop.xembienban');
            Route::post('phan-hoi', 'CTSV\AdQuanLyHopLopController@phanHoi')->name('ad.hoplop.phanhoi');
            Route::post('khoa-phan-hoi', 'CTSV\AdQuanLyHopLopController@phanHoi2')->name('ad.hoplop.khoa_phanhoi');
            Route::post('truong-phan-hoi', 'CTSV\AdQuanLyHopLopController@phanHoi3')->name('ad.hoplop.truong_phanhoi');
            Route::prefix('duyet')->group(function () {
                Route::get('gvcn', 'CTSV\AdQuanLyHopLopController@duyetGvcn')->name('admin.hoplop.duyet.gvcn');
                Route::get('khoa', 'CTSV\AdQuanLyHopLopController@duyetKhoa')->name('admin.hoplop.duyet.khoa');
                Route::get('ctsv', 'CTSV\AdQuanLyHopLopController@duyetCTSV')->name('admin.hoplop.duyet.ctsv');
                Route::get('bgh', 'CTSV\AdQuanLyHopLopController@duyetBgh')->name('admin.hoplop.duyet.bgh');
            });
        });
    });

    Route::prefix('donthu')->group(function () {
        Route::prefix('mau')->group(function () {
            // CRUD
            Route::get('taomau', 'CTSV\AdDonTuController@themDonIndex')->name('themmau');
            Route::post('taomau', 'CTSV\AdDonTuController@maudonStore')->name('maudon.Store');
            Route::get('danhsach', 'CTSV\AdDonTuController@danhSachMauView')->name('danhsachmauView');
            Route::get('suamau/{mau_id}', 'CTSV\AdDonTuController@chiTietMauView')->name('chitietmauView');
            Route::post('suamau/{mau_id}', 'CTSV\AdDonTuController@maudonUpdate')->name('maudon.Update');
            Route::get('xoamau/{mau_id}', 'CTSV\AdDonTuController@xoaMau')->name('maudon.Delete');

            // AJAX
            Route::get('ajax/ajaxtruong', 'CTSV\AdDonTuController@ajaxTruong')->name('ajaxTruong');
            Route::get('ajax_truong', 'CTSV\AdDonTuController@ajaxSearchTruong')->name('ajax_searchtruong');
            // Truong don
            Route::prefix('truong')->group(function () {
                Route::post('store', 'CTSV\AdDonTuController@truongStore')->name('truong.Store');
                Route::post('delete', 'CTSV\AdDonTuController@truongStore')->name('truong.Delete');
            });
        });
        Route::prefix('hoso')->group(function () {
            Route::get('danhsachhoso', 'CTSV\AdDonTuController@danhSachHoSoIndex')->name('ds_hs');
            Route::get('ajaxdanhsachhs', 'CTSV\AdDonTuController@ajaxDsHoSo')->name('ajax_ds_hs');
            Route::get('chitiet/{don_id}', 'CTSV\AdDonTuController@xemHoSo')->name('xem_hs');
            // Ajax solve
            Route::get('tiepnhan/{don_id}', 'CTSV\AdDonTuController@tiepNhanHoSo')->name('admin.thutuc.tiepnhan');
            Route::post('chuyentiep/{don_id}', 'CTSV\AdDonTuController@chuyenTiep')->name('admin.thutuc.chuyentiep');
            Route::get('xuly/{don_id}', 'CTSV\AdDonTuController@duyet')->name('admin.thutuc.duyet');
            Route::post('xacnhan/{don_id}', 'CTSV\AdDonTuController@daXacNhan')->name('admin.thutuc.xacnhan');
            Route::get('nhan/{don_id}', 'CTSV\AdDonTuController@kinhanHoSo')->name('admin.thutuc.nhan');
            Route::get('tuchoi/{don_id}', 'CTSV\AdDonTuController@tuChoiHoSo')->name('admin.thutuc.tuchoi');
        });
        // Dashboard
        Route::get('dashboard', 'CTSV\AdDonTuController@thuTucDashboard')->name('admin.thutuc.dashboard');
    });
    Route::prefix('quan-ly-lop')->group(function () {
        Route::get('danh-sach', 'CTSV\AdQuanLyLop@danhSach')->name('admin.quanlylop.danhsach');
        Route::get('sv-chua-co-lop', 'CTSV\AdQuanLyLop@svChuaCoLopView')->name('admin.quanlylop.sv-chua-co-lop');
        Route::prefix('chi-tiet-lop/{lop_id}')->group(function () {
            Route::get('/', 'CTSV\AdQuanLyLop@chiTiet')->name('admin.quanlylop.chitietlop');
            Route::get('khen-thuong-ky-luat', 'CTSV\AdQuanLyLop@khenThuongKyLuat')->name('admin.quanlylop.khenthuongkyluat');
            Route::get('ban-can-su', 'CTSV\AdQuanLyLop@banCanSu')->name('admin.quanlylop.bancansu');
            Route::get('bo-nhiem-ban-can-su', 'CTSV\AdQuanLyLop@boNhiemBanCanSu')->name('admin.quanlylop.bonhiembancansu');
            Route::post('bo-nhiem-ban-can-su', 'CTSV\AdQuanLyLop@boNhiemBanCanSuStore')->name('admin.quanlylop.bonhiembancansu.store');
            Route::get('diem-ren-luyen', 'CTSV\AdQuanLyLop@diemRenLuyen')->name('admin.quanlylop.diemrenluyen');
        });
    });
    Route::prefix('quan-ly-sinh-vien')->group(function () {
        Route::get('danhsach', 'CTSV\AdQuanLySvController@danhSachSvView')->name('ad.danhsachsv');

        // === Import sinh viên ===
        Route::get('import', 'CTSV\AdQuanLySvController@importView')->name('ctsv.sinhvien.import');
        Route::post('import/store-one', 'CTSV\AdQuanLySvController@storeOne')->name('ctsv.sinhvien.store-one');
        Route::get('import/csv-template', 'CTSV\AdQuanLySvController@downloadCsvTemplate')->name('ctsv.sinhvien.csv-template');
        Route::post('import/upload', 'CTSV\AdQuanLySvController@uploadCsv')->name('ctsv.sinhvien.csv-upload');
        Route::get('import/preview', 'CTSV\AdQuanLySvController@previewImport')->name('ctsv.sinhvien.csv-preview');
        Route::post('import/confirm', 'CTSV\AdQuanLySvController@confirmImport')->name('ctsv.sinhvien.csv-confirm');

        Route::prefix('{masv}')->group(function () {
            Route::get('xem', 'CTSV\AdQuanLySvController@chiTietSinhVienView')->name('ad.chitietsv');
            Route::get('xuat-ly-lich', 'CTSV\AdQuanLySvController@xuatLyLich')->name('ctsv.xuatlylich');
            Route::prefix('chinhsua')->group(function () {
                //Sua thong tin ca nhan
                Route::get('canhan', 'CTSV\AdQuanLySvController@caNhanView')->name('ad.suasinhvien.canhan');
                Route::post('canhan', 'CTSV\AdQuanLySvController@caNhanStore')->name('ad.suasinhvien.canhan.store');

                //Sua thong tin tam tru
                Route::get('tam-tru', 'CTSV\AdQuanLySvController@tamTruView')->name('ad.suasinhvien.tamtru');
                Route::get('tam-tru/them', 'CTSV\AdQuanLySvController@taoTamTru')->name('ad.suasinhvien.themtamtru');
                Route::post('tam-tru/them', 'CTSV\AdQuanLySvController@taoTamTruPost')->name('ad.suasinhvien.themtamtrupost');
                Route::get('tam-tru/sua/{id}', 'CTSV\AdQuanLySvController@suaTamTru')->name('ad.suasinhvien.suatamtru');
                Route::post('tam-tru/sua/{id}', 'CTSV\AdQuanLySvController@suaTamTruPost')->name('ad.suasinhvien.suatamtrupost');
                Route::get('tam-tru/xoa/{id}', 'CTSV\AdQuanLySvController@xoaTamTru')->name('ad.suasinhvien.xoatamtru');

                //Anh va duyet anh
                Route::get('anh', 'CTSV\AdQuanLySvController@anhView')->name('ad.suasinhvien.anh');
                Route::get('duyetanh', 'CTSV\AdQuanLySvController@duyetAnh')->name('ad.duyetanh');
                //Khen thuong
                Route::get('khenthuong', 'CTSV\AdQuanLySvController@khenThuong')->name('ad.suasinhvien.khenthuong');
                Route::get('themkhenthuong', 'CTSV\AdQuanLySvController@themKhenThuongView')->name('ad.suasinhvien.khenthuong.themview'); //View them khen thuong
                Route::post('themkhenthuong', 'CTSV\AdQuanLySvController@khenThuongStore')->name('ad.suasinhvien.khenthuong.them'); //Store khenthuong
                Route::get('suakhenthuong/{id}', 'CTSV\AdQuanLySvController@suaKhenThuong')->name('ad.suasinhvien.suakhenthuong'); //View sua khen thuong
                Route::post('suakhenthuong/{id}', 'CTSV\AdQuanLySvController@suaKhenThuongStore')->name('ad.suasinhvien.suakhenthuong.store'); // Store sua khen thuong
                Route::get('xoakhenthuong/{id}', 'CTSV\AdQuanLySvController@xoaKhenThuong')->name('ad.suasinhvien.xoakhenthuong'); // Xoa khen thuong
                //Ky luat
                Route::get('kyluat', 'CTSV\AdQuanLySvController@kyLuat')->name('ad.suasinhvien.kyluat');
                Route::get('themkyluat', 'CTSV\AdQuanLySvController@themKyLuatView')->name('ad.suasinhvien.kyluat.themview');
                Route::post('themkyluat', 'CTSV\AdQuanLySvController@kyLuatStore')->name('ad.suasinhvien.kyluat.them');
                Route::get('suakyluat/{id}', 'CTSV\AdQuanLySvController@suaKyLuat')->name('ad.suasinhvien.suakyluat');
                Route::post('suakyluat/{id}', 'CTSV\AdQuanLySvController@suaKyLuatStore')->name('ad.suasinhvien.suakyluat.store');
                Route::get('xoakyluat/{id}', 'CTSV\AdQuanLySvController@xoaKyLuat')->name('ad.suasinhvien.xoakyluat');
            });
        });
    });
    Route::prefix('su-kien')->group(function () {
        Route::get('danh-sach', 'CTSV\AdSuKienController@suKienIndex')->name('ad.sukien.danhsach');
        Route::get('tao', 'CTSV\AdSuKienController@taoSuKienView')->name('ad.sukien.tao');
    });

    //DANH GIA REN LUYEN
    Route::get('DM_MauTieuChi/api', 'CTSV\DM_MauTieuChi_Controller@getData');

    Route::put('DM_MauTieuChi/{idMauTieuChi}/update-tieuchi', 'CTSV\DM_MauTieuChi_Controller@updateChiTiet');
    Route::get('DM_MauTieuChi/{idMauTieuChi}/tieuchi-chitiet', 'CTSV\DM_MauTieuChi_Controller@getTieuChiChiTiet');

    Route::resource('DM_MauTieuChi', 'CTSV\DM_MauTieuChi_Controller');

    Route::get('DM_DiemRenLuyen/api', 'CTSV\DM_DiemRenLuyen_Controller@danhSachDiemRenLuyenLop');
    Route::get('DM_DiemRenLuyen/api/danh-gia-sv/{id}', 'CTSV\DM_DiemRenLuyen_Controller@getDanhGiaSV');

    Route::resource('DM_DiemRenLuyen', 'CTSV\DM_DiemRenLuyen_Controller');

    Route::get('DM_LopHoc/api', 'CTSV\DM_LopHoc_Controller@getData');
    Route::resource('DM_LopHoc', 'CTSV\DM_LopHoc_Controller');

    Route::get('DM_DotDanhGia/api', 'CTSV\DM_HocKy_Controller@getData');
    Route::get('DM_DotDanhGia/api/hocky', 'CTSV\DM_HocKy_Controller@getHocKy');
    Route::put('DM_DotDanhGia/api/khoa/{id}', 'CTSV\DM_HocKy_Controller@updateKhoa');
    Route::put('DM_DotDanhGia/api/update-hienhanh/{id}', 'CTSV\DM_HocKy_Controller@updateHienHanh');

    Route::get('DM_DotDanhGia/api/sync-data', 'CTSV\DM_HocKy_Controller@syncHocKy');

    Route::resource('DM_DotDanhGia', 'CTSV\DM_HocKy_Controller');

    Route::resource('DM_GiangVien', 'CTSV\DM_GiangVien_Controller');

    Route::resource('DM_SinhVien', 'CTSV\DM_SinhVien_Controller');

    Route::get('nguoi-dung', function () {
        return view('admin.index');
    })->name('nguoi-dung.index');
    // TODO: UserController not found - needs to be created or routes removed
    // Route::put('user/change-role-sv/{id}', 'UserController@changeRuleSV');
    // Route::resource('user', UserController::class);
});

//DOAN THANH NIEN
Route::group(['prefix' => 'doanthanhnien'], function () {
    Route::get('ban-chap-hanh/{id}', ['as' => 'doanthanhnien.danhSachBanChapHanh', 'uses' => 'DoanThanhNien\BanChapHanhController@danhSach']);

    Route::get('cap-nhat-ban-chap-hanh/{id}-{idloptruong}', ['as' => 'doanthanhnien.capnhatBanChapHanh', 'uses' => 'DoanThanhNien\BanChapHanhController@capnhatBanChapHanh']);
});

//GVCN
Route::group(['prefix' => 'chunhiem'], function () {
    Route::get('tim-gvcn', ['as' => 'gvcn.getTimNhanh', 'uses' => 'GVCN\GVCNController@getTimNhanh']);
    Route::get('gvcn', ['as' => 'gvcn.getGVCN', 'uses' => 'GVCN\GVCNController@getGVCN']);
    Route::get('duyet-khoi-luong-hoc-tap', ['as' => 'gvcn.duyetkhoiluonghoctap', 'uses' => 'GVCN\GVCNController@duyetkhoiluonghoctap']);
    Route::get('bancansu', ['as' => 'gvcn.getBanCanSu', 'uses' => 'GVCN\GVCNController@getBanCanSu']);
    Route::get('hoplop', ['as' => 'gvcn.getHopLop', 'uses' => 'GVCN\GVCNController@getHopLop']);

    Route::get('gvcn/{id}', ['as' => 'gvcn.getDSSVLSH', 'uses' => 'GVCN\GVCNController@getDSSVLSH']);

    Route::get('chitiet/{id}', ['as' => 'gvcn.getChiTiet', 'uses' => 'GVCN\GVCNController@getChiTiet']);
    Route::get('diem/{id}', ['as' => 'gvcn.getdiem', 'uses' => 'GVCN\GVCNController@getAdDiem']);

    Route::get('lopcn-nohp', ['as' => 'gvcn.getGVCNNoHP', 'uses' => 'GVCN\GVCNController@getGVCNNoHP']);
    Route::get('lopcn-nohp/{id}', ['as' => 'gvcn.getDSSVLSHNoHP', 'uses' => 'GVCN\GVCNController@getDSSVLSHNoHP']);
    Route::get('nohp', ['as' => 'gvcn.getAllNoHP', 'uses' => 'GVCN\GVCNController@getAllNoHP']);

    //DOI GVCN
    Route::get('thaydoi-gvcn/{id}', ['as' => 'gvcn.doigvcn', 'uses' => 'GVCN\GVCNController@doigvcn']);
    Route::get('thaydoi-gvcn/{id}/{id_gv}', ['as' => 'gvcn.postdoigvcn', 'uses' => 'GVCN\GVCNController@postdoigvcn']);

    //XET HOC VU
    Route::group(['prefix' => 'xet-hoc-vu'], function () {
        Route::get('lopSH', ['as' => 'gvcn.getlopSH', 'uses' => 'GVCN\XethocvuController@getlopSH']);
        Route::get('ky-hoc/{id}', ['as' => 'gvcn.getKyhoc', 'uses' => 'GVCN\XethocvuController@getKyhoc']);
        Route::get('nam-hoc/{id}', ['as' => 'gvcn.getNamhoc', 'uses' => 'GVCN\XethocvuController@getNamhoc']);
        Route::post('canh-bao-hoc-vu', ['as' => 'gvcn.getdscanhbao', 'uses' => 'GVCN\XethocvuController@getdscanhbao']);
        Route::get('tich-luy/{id}', ['as' => 'gvcn.getTichluy', 'uses' => 'GVCN\XethocvuController@getTichluy']);
        Route::post('tich-luy-yeu', ['as' => 'gvcn.getdstlyeu', 'uses' => 'GVCN\XethocvuController@getdstlyeu']);
    });

    //CHU NHIEM
    Route::get('xac-nhan-hoc', ['as' => 'gvcn.xacnhanok', 'uses' => 'Admin\DangKyTinChiController@xacnhanok']);
    Route::get('lich-hoc', ['as' => 'gvcn.getTKB', 'uses' => 'Admin\DangKyTinChiController@getTKB']);
    Route::get('tkb', ['as' => 'gvcn.getTKB2', 'uses' => 'Admin\DangKyTinChiController@getFullTKB']);

    //CO VAN HOC TAP
    Route::get('dang-ky-khoi-luong/{id}', ['as' => 'covanhoctap.getDangKyKhoiLuong', 'uses' => 'GVCN\CoVanController@dangkykhoiluong']);
    Route::get('xuat-dang-ky-khoi-luong/{id}', ['as' => 'covanhoctap.getXuatDangKyKhoiLuong', 'uses' => 'GVCN\CoVanController@xuatdangkykhoiluong']);
    Route::get('save_check_xacnhan', 'GVCN\CoVanController@save_check_xacnhan');
    Route::get('save_check_khongxacnhan', 'GVCN\CoVanController@save_check_khongxacnhan');
    Route::get('lylich/{id}', ['as' => 'gvcn.lylich', 'uses' => 'GVCN\CoVanController@lylich']);
    Route::get('danh-sach-lop-excel/{id}', ['as' => 'gvcn.danhSachLopExcel', 'uses' => 'GVCN\CoVanController@danhsachlopExcel']);

    //BAN CAP SU - BAN CHAP HANH
    Route::get('ban-can-su/{id}', ['as' => 'gvcn.danhSachBanCanSu', 'uses' => 'GVCN\CoVanController@danhSachBanCanSu']);
    Route::get('cap-nhat-ban-can-su/{id}-{idloptruong}', ['as' => 'gvcn.capnhatBanCanSu', 'uses' => 'GVCN\CoVanController@capnhatBanCanSu']);

    //DIEM REN LUYEN

    Route::get('diem-ren-luyen/excel', ['as' => 'gvcn.diemrenluyen-excel', 'uses' => 'GVCN\GVController@index']);
    Route::get('diem-ren-luyen/api/khoa', 'GVCN\GVController@getDiemAllKhoa');
    Route::get('diem-ren-luyen/api/all-khoa', 'GVCN\GVController@getAllKhoa');
    Route::get('diem-ren-luyen/api/dot-danh-gia', 'GVCN\GVController@getAllDotDanhGia');
    Route::get('diem-ren-luyen/api/lop', 'GVCN\GVController@getLop');
    // Route::get('diem-ren-luyen/api/sinh-vien/{id}', 'GVCN\GVController@GVGetDotDanhGiaHienTai');
    Route::get('diem-ren-luyen/api/sinh-vien/{id}', 'SV\CBLQuanLyController@sinhVienGetDotDanhGiaHienTai');

    Route::put('diem-ren-luyen/api/nhan-xet/{id}', 'GVCN\GVController@nhanXetSV');
    Route::put('diem-ren-luyen/api/duyet/{id}', 'GVCN\GVController@duyetSV');
    Route::get('diem-ren-luyen/api', 'GVCN\GVController@danhSachDiemRenLuyenLop');

    Route::get('diem-ren-luyen-tat-ca', 'GVCN\GVController@danhSachDiemRenLuyenTatCa');

    Route::resource('diem-ren-luyen', 'GVCN\GVController');

    //HOP LOP
    Route::prefix('hoplop')->group(function () {
        //Add-on route
        Route::get('get-link-bien-ban', 'GVCN\QuanLyHopLopController@getLinkBienBan')->name('gvcn.hoplop.linklistbienban');
        Route::get('get-link-phan-hoi', 'GVCN\QuanLyHopLopController@getLinkPhanHoi')->name('gvcn.hoplop.linklistphanhoi');
        Route::get('get-link-du-kien', 'GVCN\QuanLyHopLopController@getLinkDuKien')->name('gvcn.hoplop.linklistdukien');
        Route::post('cap-nhat-noi-dung-du-kien/{id}', 'GVCN\QuanLyHopLopController@duKienUpdate')->name('gvcn.hoplop.noidungdukien.capnhat');
        // Duyá»‡t cÃ³ sáºµn tham sá»‘
        /*
        Route::prefix('{namhoc}/{hocky}')->group(function (){
            Route::get('danh-sach', 'GVCN\QuanLyHopLopController@listHopLopIndex')->name('gvcn.hoplop.listhoplop');
            Route::get('tong-hop-phan-hoi', 'GVCN\QuanLyHopLopController@listPhanHoiIndex')->name('gvcn.hoplop.tonghopphanhoi');
            Route::get('noi-dung-du-kien', 'GVCN\QuanLyHopLopController@noiDungDeXuatIndex')->name('gvcn.hoplop.noidungdukien');
            Route::post('tao-noi-dung-du-kien', 'GVCN\QuanLyHopLopController@duKienStore')->name('gvcn.hoplop.noidungdukien.tao');

        });
        */
        // Duyá»‡t chÆ°a cÃ³ tham sá»‘
        Route::get('danh-sach', 'GVCN\QuanLyHopLopController@listHopLopIndex')->name('gvcn.hoplop.listhoplop_v2');
        Route::get('tong-hop-phan-hoi', 'GVCN\QuanLyHopLopController@listPhanHoiIndex')->name('gvcn.hoplop.tonghopphanhoi.nullable');
        Route::get('noi-dung-du-kien', 'GVCN\QuanLyHopLopController@noiDungDeXuatIndex')->name('gvcn.hoplop.noidungdukien.nullable');

        //Xá»­ lÃ½ biÃªn báº£n
        Route::prefix('bienban/{id}')->group(function () {
            Route::get('xem-bien-ban', 'GVCN\QuanLyHopLopController@xemBienBanIndex')->name('gvcn.hoplop.xembienban');

            Route::post('phan-hoi', 'GVCN\QuanLyHopLopController@phanHoi')->name('gvcn.hoplop.phanhoi');
            Route::prefix('duyet')->group(function () {
                Route::get('gvcn', 'GVCN\QuanLyHopLopController@duyetGvcn')->name('gvcn.hoplop.duyet.gvcn');
            });
        });

        Route::get('lap-bien-ban', 'GVCN\QuanLyHopLopController@taoBienBanIndex')->name('gvcn.hoplop.taobienban');
        Route::post('lap-bien-ban', 'GVCN\QuanLyHopLopController@taoBienBanStore')->name('gvcn.hoplop.taobienban.store');

        Route::prefix('{id}')->group(function () {
            Route::get('sua-bien-ban', 'GVCN\QuanLyHopLopController@suaBienBanIndex')->name('gvcn.hoplop.suabienban');
            Route::post('sua-bien-ban', 'GVCN\QuanLyHopLopController@suaBienBanUpdate')->name('gvcn.hoplop.suabienban.update');
            //Route::get('xem-bien-ban', 'SV\QuanLyHopLopController@xemBienBanIndex')->name('gvcn.hoplop.xembienban_v2');
            Route::get('duyet-bien-ban/{role}', 'GVCN\QuanLyHopLopController@xacNhan')->name('gvcn.hoplop.xacnhan');
        });
    });
});

Route::group(['prefix' => 'admincp'], function () {
    //DANG NHAP
    Route::get('', ['as' => 'ad.getLoginAD', 'uses' => 'Auth\ADLoginController@getLoginAD']);
    Route::post('', ['as' => 'ad.postLoginAD', 'uses' => 'Auth\ADLoginController@postLoginAD']);

    Route::get('doi', ['as' => 'ad.doi', 'uses' => 'Auth\ADLoginController@doiemail'])
        ->middleware('admin.session:emailadmin');
    Route::get('nhapvai', ['as' => 'ad.nhapvai', 'uses' => 'Auth\ADLoginController@nhapvai'])
        ->middleware('admin.session:emailadmin,emailctsv,emailkhaothi');
    Route::get('nhapvaidangky', ['as' => 'ad.nhapvaidangky', 'uses' => 'Auth\ADLoginController@nhapvaidangky'])
        ->middleware('admin.session:emailadmin,emailctsv,emailkhaothi');
    Route::get('nhapvaidangky2', ['as' => 'ad.nhapvaidangky2', 'uses' => 'Auth\ADLoginController@nhapvaidangky2'])
        ->middleware('admin.session:emailadmin,emailctsv,emailkhaothi');
    Route::get('phuhuynh', ['as' => 'ad.phuhuynh', 'uses' => 'Auth\ADLoginController@phuhuynh'])
        ->middleware('admin.session:emailadmin,emailctsv,emailkhaothi');

    // ĐĂNG XUẤT — Phase 1 refactor: chuyển sang ADLoginController::logout()
    Route::get('dang-xuat', ['as' => 'ad.logout', 'uses' => 'Auth\ADLoginController@logout']);

    //DOI HOC KY
    Route::get('doi-hoc-ky', ['as' => 'ad.doihocky', 'uses' => 'GV\GiangVienController@doihocky']);

    //DASHBOARD
    Route::get('dashboard', ['as' => 'ad.dashboard', 'uses' => 'Admin\DashboardController@home']);

    //CMS PAGES
    Route::group(['prefix' => 'cms_page'], function () {
        Route::get('/', 'Admin\CmsPageController@index')->name('ad.cms_page.index');
        Route::get('/create', 'Admin\CmsPageController@create')->name('ad.cms_page.create');
        Route::post('/', 'Admin\CmsPageController@store')->name('ad.cms_page.store');
        Route::get('/{id}/edit', 'Admin\CmsPageController@edit')->name('ad.cms_page.edit');
        Route::put('/{id}', 'Admin\CmsPageController@update')->name('ad.cms_page.update');
        Route::delete('/{id}', 'Admin\CmsPageController@destroy')->name('ad.cms_page.destroy');
    });

    //CMS CATEGORIES
    Route::group(['prefix' => 'cms_category'], function () {
        Route::get('/', 'Admin\CmsCategoryController@index')->name('ad.cms_category.index');
        Route::get('/create', 'Admin\CmsCategoryController@create')->name('ad.cms_category.create');
        Route::post('/', 'Admin\CmsCategoryController@store')->name('ad.cms_category.store');
        Route::get('/{id}/edit', 'Admin\CmsCategoryController@edit')->name('ad.cms_category.edit');
        Route::put('/{id}', 'Admin\CmsCategoryController@update')->name('ad.cms_category.update');
        Route::delete('/{id}', 'Admin\CmsCategoryController@destroy')->name('ad.cms_category.destroy');
    });

    // DOUBLECHECK - Generic Table Browser
    Route::group(['prefix' => 'doublecheck'], function () {
        Route::get('/', ['as' => 'ad.doublecheck.index', 'uses' => 'Admin\GenericTableController@index']);
        Route::get('/{table}', ['as' => 'ad.doublecheck.browse', 'uses' => 'Admin\GenericTableController@browse']);
        Route::get('/{table}/create', ['as' => 'ad.doublecheck.create', 'uses' => 'Admin\GenericTableController@create']);
        Route::post('/{table}', ['as' => 'ad.doublecheck.store', 'uses' => 'Admin\GenericTableController@store']);
        Route::get('/{table}/{id}', ['as' => 'ad.doublecheck.show', 'uses' => 'Admin\GenericTableController@show']);
        Route::get('/{table}/{id}/edit', ['as' => 'ad.doublecheck.edit', 'uses' => 'Admin\GenericTableController@edit']);
        Route::post('/{table}/{id}', ['as' => 'ad.doublecheck.update', 'uses' => 'Admin\GenericTableController@update']);
        Route::delete('/{table}/{id}', ['as' => 'ad.doublecheck.destroy', 'uses' => 'Admin\GenericTableController@destroy']);
    });

    //USER PREFERENCES (AJAX)
    Route::post('preferences/set-namhoc', 'Admin\AdminPreferenceController@setNamHocPreference')->name('admin.preferences.setNamHoc');

    // Redirect for student profile export
    Route::get('xuat-ly-lich/{masv}', function ($masv) {
        return redirect()->route('ctsv.xuatlylich', ['masv' => $masv]);
    })->name('ad.xuatlylich');

    // ============================================================================
    // REFACTORED ADMIN ROUTES (Clean Architecture)
    // ============================================================================
    // ============================================================================
    // TEACHER MANAGEMENT
    // ============================================================================

    // NEW ROUTES (Clean Architecture):
    Route::group(['prefix' => 'teachers'], function () {
        Route::get('/', ['as' => 'admincp.teachers.index', 'uses' => 'Admin\Teacher\TeacherController@index']);
        Route::get('create', ['as' => 'admincp.teachers.create', 'uses' => 'Admin\Teacher\TeacherController@create']);
        Route::post('/', ['as' => 'admincp.teachers.store', 'uses' => 'Admin\Teacher\TeacherController@store']);
        Route::get('{id}/edit', ['as' => 'admincp.teachers.edit', 'uses' => 'Admin\Teacher\TeacherController@edit']);
        Route::put('{id}', ['as' => 'admincp.teachers.update', 'uses' => 'Admin\Teacher\TeacherController@update']);
        Route::delete('{id}', ['as' => 'admincp.teachers.destroy', 'uses' => 'Admin\Teacher\TeacherController@destroy']);
    });

    // Teacher Roles
    Route::group(['prefix' => 'teacher-roles'], function () {
        Route::get('/', ['as' => 'admincp.teacher-roles.index', 'uses' => 'Admin\Teacher\TeacherRoleController@index']);
        Route::get('{departmentSlug}', ['as' => 'admincp.teacher-roles.department', 'uses' => 'Admin\Teacher\TeacherRoleController@showByDepartment']);
        Route::get('{id}/edit', ['as' => 'admincp.teacher-roles.edit', 'uses' => 'Admin\Teacher\TeacherRoleController@edit']);
        Route::put('{id}', ['as' => 'admincp.teacher-roles.update', 'uses' => 'Admin\Teacher\TeacherRoleController@update']);
    });

    // BACKWARD COMPATIBILITY ALIASES (for old blade templates):
    // Old GiangvienController routes -> New TeacherController
    Route::get('giangvien', ['as' => 'ad.getgiangvien', 'uses' => 'Admin\Teacher\TeacherController@index']);
    Route::get('canbo', ['as' => 'ad.getcanbo', 'uses' => 'Admin\Teacher\TeacherController@index']); // Staff list
    Route::get('giangvien/them', ['as' => 'ad.themgiangvien', 'uses' => 'Admin\Teacher\TeacherController@create']);
    Route::post('giangvien/them', ['as' => 'ad.postgiangvien', 'uses' => 'Admin\Teacher\TeacherController@store']);
    Route::get('giangvien/sua/{id}', ['as' => 'ad.editgiangvien', 'uses' => 'Admin\Teacher\TeacherController@edit']);
    Route::post('giangvien/avatar/upload', ['as' => 'ad.giangvien.avatar.upload', 'uses' => 'Admin\Teacher\AvatarController@upload']);
    Route::post('giangvien/sua/{id}', ['as' => 'ad.posteditgiangvien', 'uses' => 'Admin\Teacher\TeacherController@update']);

    // Avatar moderation
    Route::get('avatar-moderation', ['as' => 'ad.avatar.moderation', 'uses' => 'Admin\AvatarModerationController@index']);
    Route::post('avatar-moderation/approve', ['as' => 'ad.avatar.approve', 'uses' => 'Admin\AvatarModerationController@approve']);
    Route::post('avatar-moderation/reject', ['as' => 'ad.avatar.reject', 'uses' => 'Admin\AvatarModerationController@reject']);

    // ============================================================================
    // QUẢN LÝ NGƯỜI DÙNG PHÂN CẤP (thay thế email cứng trong SocialAccountController)
    // ============================================================================
    Route::prefix('nguoidung')->group(function () {
        Route::get('/', ['as' => 'ad.nguoidung.index', 'uses' => 'Admin\UserPermissionController@index']);
        Route::get('them', ['as' => 'ad.nguoidung.create', 'uses' => 'Admin\UserPermissionController@create']);
        Route::post('them', ['as' => 'ad.nguoidung.store', 'uses' => 'Admin\UserPermissionController@store']);
        Route::get('{id}/sua', ['as' => 'ad.nguoidung.edit', 'uses' => 'Admin\UserPermissionController@edit']);
        Route::put('{id}/sua', ['as' => 'ad.nguoidung.update', 'uses' => 'Admin\UserPermissionController@update']);
        Route::delete('{id}', ['as' => 'ad.nguoidung.destroy', 'uses' => 'Admin\UserPermissionController@destroy']);
        Route::get('{id}/toggle', ['as' => 'ad.nguoidung.toggle', 'uses' => 'Admin\UserPermissionController@toggleActive']);
        Route::get('{id}/nhapvai', ['as' => 'ad.nguoidung.nhapvai', 'uses' => 'Admin\UserPermissionController@nhapVai']);
    });

    // ============================================================================
    // QUẢN LÝ LỜI MỜI KÍCH HOẠT TÀI KHOẢN
    // ============================================================================
    Route::prefix('invite')->group(function () {
        Route::get('/', ['as' => 'ad.invite.index', 'uses' => 'Admin\InviteController@index']);
        Route::get('create', ['as' => 'ad.invite.create', 'uses' => 'Admin\InviteController@create']);
        Route::post('store', ['as' => 'ad.invite.store', 'uses' => 'Admin\InviteController@store']);
        Route::get('{id}/resend', ['as' => 'ad.invite.resend', 'uses' => 'Admin\InviteController@resend']);
    });

    // ============================================================================
    // QUẢN LÝ ĐỀ THI / KIỂM TRA
    // ============================================================================
    Route::prefix('exam')->group(function () {
        Route::get('/', ['as' => 'ad.exam.index', 'uses' => 'Admin\ExamController@index']);
        Route::get('create', ['as' => 'ad.exam.create', 'uses' => 'Admin\ExamController@create']);
        Route::post('store', ['as' => 'ad.exam.store', 'uses' => 'Admin\ExamController@store']);
        Route::get('lhp/{id}', ['as' => 'ad.exam.lhpDetail', 'uses' => 'Admin\ExamController@lhpDetail']);
        Route::get('lessons/{hocphanId}', ['as' => 'ad.exam.getLessons', 'uses' => 'Admin\ExamController@getLessons']);
        Route::get('{id}/questions', ['as' => 'ad.exam.questions', 'uses' => 'Admin\ExamController@questions']);
        Route::post('{id}/questions', ['as' => 'ad.exam.storeQuestion', 'uses' => 'Admin\ExamController@storeQuestion']);
        Route::get('question/{id}/delete', ['as' => 'ad.exam.deleteQuestion', 'uses' => 'Admin\ExamController@deleteQuestion']);
        Route::get('{id}/toggle', ['as' => 'ad.exam.toggle', 'uses' => 'Admin\ExamController@toggleStatus']);
        Route::get('{id}/results', ['as' => 'ad.exam.results', 'uses' => 'Admin\ExamController@results']);
        Route::get('{id}/edit', ['as' => 'ad.exam.edit', 'uses' => 'Admin\ExamController@edit']);
        Route::post('{id}/update', ['as' => 'ad.exam.update', 'uses' => 'Admin\ExamController@update']);
        Route::get('{id}/delete', ['as' => 'ad.exam.delete', 'uses' => 'Admin\ExamController@destroy']);
        Route::get('grade/{attemptId}', ['as' => 'ad.exam.gradeEssay', 'uses' => 'Admin\ExamController@gradeEssay']);
        Route::post('grade/{attemptId}', ['as' => 'ad.exam.saveGrades', 'uses' => 'Admin\ExamController@saveGrades']);
    });

    // EXAM COURSE MANAGEMENT (Học phần + Nội dung + Bài thi)
    Route::get('exam-course', ['as' => 'ad.examcourse.index', 'uses' => 'Admin\ExamCourseController@index']);
    Route::get('exam-course/{hocphanId}', ['as' => 'ad.examcourse.detail', 'uses' => 'Admin\ExamCourseController@detail']);

    // EXAM SESSION MANAGEMENT (Đợt thi)
    Route::prefix('exam-session')->group(function () {
        Route::get('create/{examId}', ['as' => 'ad.examsession.create', 'uses' => 'Admin\ExamSessionController@create']);
        Route::post('store', ['as' => 'ad.examsession.store', 'uses' => 'Admin\ExamSessionController@store']);
        Route::get('{id}/edit', ['as' => 'ad.examsession.edit', 'uses' => 'Admin\ExamSessionController@edit']);
        Route::post('{id}/update', ['as' => 'ad.examsession.update', 'uses' => 'Admin\ExamSessionController@update']);
        Route::get('{id}/delete', ['as' => 'ad.examsession.delete', 'uses' => 'Admin\ExamSessionController@destroy']);
        Route::get('{id}/toggle', ['as' => 'ad.examsession.toggle', 'uses' => 'Admin\ExamSessionController@toggleStatus']);
        Route::get('{id}/students', ['as' => 'ad.examsession.students', 'uses' => 'Admin\ExamSessionController@students']);
    });

    Route::prefix('exam-final')->group(function () {
        Route::get('/', ['as' => 'ad.examfinal.index', 'uses' => 'Admin\ExamFinalController@index']);
        Route::get('{hocphanId}', ['as' => 'ad.examfinal.detail', 'uses' => 'Admin\ExamFinalController@detail']);
        Route::post('{hocphanId}/questions', ['as' => 'ad.examfinal.storeQuestion', 'uses' => 'Admin\ExamFinalController@storeQuestion']);
        Route::get('questions/{questionId}/delete', ['as' => 'ad.examfinal.deleteQuestion', 'uses' => 'Admin\ExamFinalController@deleteQuestion']);
        Route::post('{hocphanId}/import-csv', ['as' => 'ad.examfinal.importCsv', 'uses' => 'Admin\ExamFinalController@importCsv']);
        Route::post('{hocphanId}/create-exam', ['as' => 'ad.examfinal.createExam', 'uses' => 'Admin\ExamFinalController@createExam']);
        // Phase 2: Matrix, auto-generate, session
        Route::post('{hocphanId}/save-matrix', ['as' => 'ad.examfinal.saveMatrix', 'uses' => 'Admin\ExamFinalController@saveMatrix']);
        Route::post('{hocphanId}/auto-generate', ['as' => 'ad.examfinal.autoGenerate', 'uses' => 'Admin\ExamFinalController@autoGenerate']);
        Route::post('{hocphanId}/store-session', ['as' => 'ad.examfinal.storeSession', 'uses' => 'Admin\ExamFinalController@storeSession']);
        Route::get('session/{sessionId}/toggle', ['as' => 'ad.examfinal.toggleSession', 'uses' => 'Admin\ExamFinalController@toggleSession']);
        Route::get('session/{sessionId}/delete', ['as' => 'ad.examfinal.deleteSession', 'uses' => 'Admin\ExamFinalController@deleteSession']);
        Route::get('exam/{examId}/delete', ['as' => 'ad.examfinal.deleteExam', 'uses' => 'Admin\ExamFinalController@deleteExam']);
        Route::get('exam/{examId}/toggle', ['as' => 'ad.examfinal.toggleExam', 'uses' => 'Admin\ExamFinalController@toggleExam']);
        // Phase 4: Reports & Analytics
        Route::get('{hocphanId}/export-csv', ['as' => 'ad.examfinal.exportCsv', 'uses' => 'Admin\ExamFinalController@exportCsv']);
        Route::get('{hocphanId}/analytics', ['as' => 'ad.examfinal.analytics', 'uses' => 'Admin\ExamFinalController@analytics']);
        // Extended: Essay Grading
        Route::get('{hocphanId}/essay-grading', ['as' => 'ad.examfinal.essayGrading', 'uses' => 'Admin\ExamFinalController@essayGrading']);
        Route::post('essay-grade/{attemptId}', ['as' => 'ad.examfinal.saveEssayGrade', 'uses' => 'Admin\ExamFinalController@saveEssayGrade']);
        // Extended: Excel Export
        Route::get('{hocphanId}/export-excel', ['as' => 'ad.examfinal.exportExcel', 'uses' => 'Admin\ExamFinalController@exportExcel']);
        // Extended: SCORM Import
        Route::post('{hocphanId}/import-scorm', ['as' => 'ad.examfinal.importScorm', 'uses' => 'Admin\ExamFinalController@importScorm']);
        // Extended: Notify Students
        Route::get('session/{sessionId}/notify', ['as' => 'ad.examfinal.notifyStudents', 'uses' => 'Admin\ExamFinalController@notifyStudents']);
        // Extended: Khaothi Link
        Route::get('{hocphanId}/lich-thi', ['as' => 'ad.examfinal.getLichThi', 'uses' => 'Admin\ExamFinalController@getLichThi']);
        Route::post('{hocphanId}/create-from-khaothi', ['as' => 'ad.examfinal.createSessionFromKhaoThi', 'uses' => 'Admin\ExamFinalController@createSessionFromKhaoThi']);
    });

    // ============================================================================
    // THEO DÕI TIẾN ĐỘ HỌC VIÊN
    // ============================================================================
    Route::prefix('progress')->group(function () {
        Route::get('/', ['as' => 'ad.progress.index', 'uses' => 'Admin\ProgressController@index']);
        Route::get('{id}/detail', ['as' => 'ad.progress.detail', 'uses' => 'Admin\ProgressController@detail']);
        Route::get('{id}/sessions-json', ['as' => 'ad.progress.sessionsJson', 'uses' => 'Admin\ProgressController@sessionsJson']);
    });

    // ============================================================================
    // QUẢN LÝ THÔNG BÁO
    // ============================================================================
    Route::prefix('notification')->group(function () {
        Route::get('/', ['as' => 'ad.notification.index', 'uses' => 'Admin\NotificationController@index']);
        Route::get('create', ['as' => 'ad.notification.create', 'uses' => 'Admin\NotificationController@create']);
        Route::post('store', ['as' => 'ad.notification.store', 'uses' => 'Admin\NotificationController@store']);
        Route::get('reminders', ['as' => 'ad.notification.reminders', 'uses' => 'Admin\NotificationController@generateReminders']);
    });

    // ============================================================================
    // QUẢN LÝ QUIZ THEO BÀI HỌC
    // ============================================================================
    Route::prefix('quiz')->group(function () {
        Route::get('{lessonId}', ['as' => 'ad.quiz.index', 'uses' => 'Admin\QuizController@index']);
        Route::get('{lessonId}/create', ['as' => 'ad.quiz.create', 'uses' => 'Admin\QuizController@create']);
        Route::post('{lessonId}/store', ['as' => 'ad.quiz.store', 'uses' => 'Admin\QuizController@store']);
        Route::get('edit/{id}', ['as' => 'ad.quiz.edit', 'uses' => 'Admin\QuizController@edit']);
        Route::post('update/{id}', ['as' => 'ad.quiz.update', 'uses' => 'Admin\QuizController@update']);
        Route::get('delete/{id}', ['as' => 'ad.quiz.destroy', 'uses' => 'Admin\QuizController@destroy']);
        Route::get('toggle/{id}', ['as' => 'ad.quiz.toggle', 'uses' => 'Admin\QuizController@toggleStatus']);
        Route::get('questions/{id}', ['as' => 'ad.quiz.questions', 'uses' => 'Admin\QuizController@questions']);
        Route::post('questions/{id}/store', ['as' => 'ad.quiz.storeQuestion', 'uses' => 'Admin\QuizController@storeQuestion']);
        Route::get('questions/delete/{id}', ['as' => 'ad.quiz.deleteQuestion', 'uses' => 'Admin\QuizController@deleteQuestion']);
        Route::get('results/{id}', ['as' => 'ad.quiz.results', 'uses' => 'Admin\QuizController@results']);
    });

    // Teacher role management
    Route::get('chuc-nang', ['as' => 'ad.getchucnang', 'uses' => 'Admin\Teacher\TeacherRoleController@index']);
    Route::get('chuc-nang-phong/{slug}', ['as' => 'ad.teacher.getchucnangphong', 'uses' => 'Admin\Teacher\TeacherRoleController@showByDepartment']);

    // Additional backward compatibility: /admincp/gv/* paths (from old web.php)
    Route::group(['prefix' => 'gv'], function () {
        Route::get('danhsach', ['uses' => 'Admin\Teacher\TeacherController@index']);
        Route::get('danhsachgv', ['uses' => 'Admin\Teacher\TeacherController@index']);
        Route::get('them', ['uses' => 'Admin\Teacher\TeacherController@create']);
        Route::post('them', ['uses' => 'Admin\Teacher\TeacherController@store']);
        Route::get('sua/{id}', ['uses' => 'Admin\Teacher\TeacherController@edit']);
        Route::post('sua/{id}', ['uses' => 'Admin\Teacher\TeacherController@update']);
    });

    // ============================================================================
    // ATTENDANCE MANAGEMENT (Already in web.php lines 900-911, included here for reference)
    // ============================================================================

    // NEW ROUTES (Clean Architecture):
    Route::group(['prefix' => 'attendance'], function () {
        Route::get('summary/{id}', ['as' => 'admincp.attendance.summary', 'uses' => 'Admin\Attendance\AttendanceController@getClassSummary']);
        Route::get('statistics', ['as' => 'admincp.attendance.statistics', 'uses' => 'Admin\Attendance\AttendanceController@getStatistics']);
    });

    // BACKWARD COMPATIBILITY ALIASES (diem-danh with AttendanceSummaryController):
    Route::group(['prefix' => 'diem-danh'], function () {
        Route::get('tonghop/{id}', ['as' => 'admincp.diemdanh.tonghop', 'uses' => 'Admin\Attendance\AttendanceSummaryController@summary']);
        Route::get('thongke', ['as' => 'admincp.diemdanh.thongke', 'uses' => 'Admin\Attendance\AttendanceSummaryController@statistics']);
    });
    Route::get('tong-hop-diem/{id}', ['as' => 'ad.getTonghop', 'uses' => 'Admin\Attendance\AttendanceSummaryController@summary']);
    Route::get('thong-ke-bao-nghi-giang-day/', ['as' => 'ad.getThongKeGiangDay', 'uses' => 'Admin\Attendance\AttendanceSummaryController@statistics']);

    // ============================================================================
    // GRADE PRINTING (Already in web.php lines 913-928, included here for reference)
    // ============================================================================

    // NEW ROUTES (Clean Architecture):
    Route::group(['prefix' => 'in-diem'], function () {
        Route::get('/', ['as' => 'admincp.indiem.index', 'uses' => 'Admin\Grade\GradePrintController@index']);
        Route::post('/', ['as' => 'admincp.indiem.print', 'uses' => 'Admin\Grade\GradePrintController@print']);
    });

    // BACKWARD COMPATIBILITY ALIASES:
    Route::get('in-bang-diem/view', ['as' => 'ad.getInDiem', 'uses' => 'Admin\Grade\GradePrintController@index']);
    Route::post('in-bang-diem/post', ['as' => 'ad.postInDiem', 'uses' => 'Admin\Grade\GradePrintController@print']);

    // ============================================================================
    // SEARCH (Already in web.php lines 930-934, included here for reference)
    // ============================================================================

    // SEARCH ROUTES (Clean Architecture + Security Fix):
    Route::get('search-sv-ajax', ['as' => 'admincp.searchSvAjax', 'uses' => 'Admin\Search\SearchController@searchStudents']);
    Route::get('search-gv-ajax', ['as' => 'admincp.searchGvAjax', 'uses' => 'Admin\Search\SearchController@searchTeachers']);

    // ============================================================================
    // LEAVE REQUEST MANAGEMENT (Demo Pattern)
    // ============================================================================

    // NEW ROUTES (Clean Architecture):
    Route::group(['prefix' => 'leave-requests'], function () {
        Route::get('/', ['as' => 'admincp.leave.index', 'uses' => 'Admin\Leave\LeaveRequestController@index']);
        Route::get('create', ['as' => 'admincp.leave.create', 'uses' => 'Admin\Leave\LeaveRequestController@create']);
        Route::post('/', ['as' => 'admincp.leave.store', 'uses' => 'Admin\Leave\LeaveRequestController@store']);
    });

    // BACKWARD COMPATIBILITY ALIASES:
    // Map old BaoNghiDayBuController routes to new LeaveRequestController
    Route::get('bao-nghi', ['as' => 'ad.getDSBN', 'uses' => 'Admin\Leave\LeaveRequestController@index']);
    Route::post('bao-nghi/{id}', ['as' => 'ad.setBaoNghi', 'uses' => 'Admin\Leave\LeaveRequestController@store']);

    // ============================================================================
    // CACHE MANAGEMENT
    // ============================================================================

    // NEW ROUTES (Clean Architecture):
    Route::group(['prefix' => 'cache'], function () {
        // Main orchestrator
        Route::get('/', ['as' => 'admincp.cache.index', 'uses' => 'Admin\Cache\CacheOrchestratorController@index']);
        Route::post('rebuild-all', ['as' => 'admincp.cache.rebuild', 'uses' => 'Admin\Cache\CacheOrchestratorController@rebuildAll']);

        // Individual cache rebuilds
        Route::post('config', ['as' => 'admincp.cache.config', 'uses' => 'Admin\Cache\ConfigCacheController@rebuild']);
        Route::post('students', ['as' => 'admincp.cache.students', 'uses' => 'Admin\Cache\StudentCacheController@rebuild']);
        Route::post('courses', ['as' => 'admincp.cache.courses', 'uses' => 'Admin\Cache\CourseCacheController@rebuild']);
        Route::post('teachers', ['as' => 'admincp.cache.teachers', 'uses' => 'Admin\Cache\TeacherCacheController@rebuild']);
        Route::post('schedules', ['as' => 'admincp.cache.schedules', 'uses' => 'Admin\Cache\ScheduleCacheController@rebuild']);
    });

    // BACKWARD COMPATIBILITY ALIASES:
    Route::get('cache-manager', ['as' => 'ad.cache.index', 'uses' => 'Admin\Cache\CacheOrchestratorController@index']);
    Route::post('rebuild-cache', ['as' => 'ad.cache.rebuild', 'uses' => 'Admin\Cache\CacheOrchestratorController@rebuildAll']);

    // Legacy cache routes (from web.php) - using refactored controllers:
    Route::get('cache', ['as' => 'admincp.cache', 'uses' => 'Admin\Cache\CacheOrchestratorController@index']);
    Route::get('cache-option', ['as' => 'admincp.cacheoption', 'uses' => 'Admin\Cache\ConfigCacheController@cacheOptions']);
    Route::get('cache-tkb', ['as' => 'admincp.cachetkb', 'uses' => 'Admin\Cache\ScheduleCacheController@cacheClassSchedules']);
    Route::get('cache-all', ['as' => 'admincp.cacheall', 'uses' => 'Admin\Cache\CacheOrchestratorController@cacheAll']);
    Route::get('cache-siso', ['as' => 'admincp.cachesiso', 'uses' => 'Admin\Cache\CacheOrchestratorController@cacheAll']);
    Route::get('cache-home', ['as' => 'admincp.cachehome', 'uses' => 'Admin\CacheController@cacheHome']); // Not refactored yet (CMS data)
    Route::get('cache-lophocphan2', ['as' => 'admincp.cachelophocphan2', 'uses' => 'Admin\CacheController@cacheLopHocPhan2Route']);
    Route::get('backupdiem', ['as' => 'admincp.backupdiem', 'uses' => 'Admin\CacheController@show_backup']);

    // ============================================================================
    // SYSTEM SETTINGS
    // ============================================================================
    Route::group(['prefix' => 'settings'], function () {
        Route::get('/', ['as' => 'admin.settings.index', 'uses' => 'Admin\SettingController@index']);
        Route::put('/', ['as' => 'admin.settings.update', 'uses' => 'Admin\SettingController@update']);
    });

    // ============================================================================
    // EXAM POSTPONEMENT
    // ============================================================================

    // NEW ROUTES (Clean Architecture):
    Route::group(['prefix' => 'exam-postponement'], function () {
        Route::get('check', ['as' => 'admincp.exam.postponement.check', 'uses' => 'Admin\Exam\ExamPostponementController@checkForm']);
        Route::post('check', ['as' => 'admincp.exam.postponement.checkStudent', 'uses' => 'Admin\Exam\ExamPostponementController@checkStudent']);
        Route::post('save', ['as' => 'admincp.exam.postponement.save', 'uses' => 'Admin\Exam\ExamPostponementController@save']);
    });

    // BACKWARD COMPATIBILITY ALIASES (hoan-thi from web.php):
    Route::group(['prefix' => 'hoan-thi'], function () {
        Route::get('view', ['as' => 'ad.getcheckSV', 'uses' => 'Admin\Exam\ExamPostponementController@checkForm']);
        Route::post('post', ['as' => 'ad.postcheckSV', 'uses' => 'Admin\Exam\ExamPostponementController@checkStudent']);
        Route::post('ad_save_hoanthi', ['uses' => 'Admin\Exam\ExamPostponementController@save']);
    });

    // ============================================================================
    // ACADEMIC RESULTS STATISTICS (Hoc Vu)
    // ============================================================================

    // NEW ROUTES (Clean Architecture):
    Route::group(['prefix' => 'tk-hocvu'], function () {
        Route::get('chonthoigian', ['as' => 'ad.chonthoigian', 'uses' => 'Admin\HocvuketquaController@chonthoigian']);
        Route::post('thongkesolieu', ['as' => 'ad.thongkesolieu', 'uses' => 'Admin\HocvuketquaController@thongkesolieu']);
        Route::get('thongkesolieu', ['as' => 'ad.thongkesolieuGet', 'uses' => 'Admin\HocvuketquaController@thongkesolieu']);
        Route::get('quymo', ['as' => 'ad.quymo', 'uses' => 'Admin\HocvuketquaController@quymo']);
        Route::get('tong-quan', ['as' => 'ad.quymotongquan', 'uses' => 'Admin\HocvuketquaController@quymoTongQuan']);
        Route::get('quymo-namhoc', ['as' => 'ad.quymonamhoc', 'uses' => 'Admin\HocvuketquaController@quymonamhoc']);
        Route::get('ketqua', ['as' => 'ad.ketquahocvu', 'uses' => 'Admin\HocvuketquaController@getketqua']);
    });

    // ============================================================================
    // END OF REFACTORED ROUTES

    // ============================================================================

    // ============================================================================
    // THOI KHOA BIEU MANAGEMENT (Restored from legacy routes)
    // ============================================================================

    Route::get('thoi-khoa-bieu', ['as' => 'ad.getTKBToanKhoa', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBToanKhoa']);
    Route::get('lich-gap-lop-chu-nhiem', ['as' => 'ad.getTKBGVCN', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBLopChuNhiem']);
    Route::get('lich-seminar', ['as' => 'ad.getTKBSeminar', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBSeminar']);
    Route::get('thoi-khoa-bieu-gv', ['as' => 'ad.getTKBGV', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBGV']);
    Route::get('thoi-khoa-bieu-nmn', ['as' => 'ad.getTKBNMN', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBNMN']);
    Route::get('noi-dung-giang-day/{id}', ['as' => 'ad.getNoiDungGiangDay', 'uses' => 'Admin\ThoiKhoaBieuController@getNoiDungGiangDay']);
    Route::get('tinh-hinh-su-dung-phong-may', ['as' => 'ad.getTinhHinhPhongMay', 'uses' => 'Admin\ThoiKhoaBieuController@getTinhHinhPhongMay']);
    Route::post('api/check-attendance', ['as' => 'ad.api.checkAttendance', 'uses' => 'Admin\ThoiKhoaBieuController@checkAttendanceStatus']);

    // ============================================================================
    // GIO GIANG MANAGEMENT (Restored from legacy routes)
    // ============================================================================

    Route::get('thong-ke-gio-giang', ['as' => 'ad.thongKeGioGiang', 'uses' => 'GV\GioGiangController@gioGiangAdmin']);
    Route::get('thong-ke-giang-vien', ['as' => 'ad.thongKeGiangVien', 'uses' => 'GV\GioGiangController@getGiangVien']);

    // ============================================================================
    // DE CUONG CHI TIET - QUAN LY (Restored from legacy routes)
    // ============================================================================

    Route::group(['prefix' => 'quan-ly'], function () {
        Route::get('quan-ly-po/{id_nganh}', 'Admin\DeCuongChiTiet@getQuanLyPO');
        Route::get('quan-ly-pdf/{id_nganh}', 'Admin\DeCuongChiTiet@getQuanLyPDF');
        Route::get('quan-ly-plo/{id_nganh}', 'Admin\DeCuongChiTiet@getQuanLyPLO');
        Route::post('quan-ly-pdf/{id_nganh}', 'Admin\DeCuongChiTiet@postQuanLyPLO');
    });

    // ============================================================================
    // TIM SINH VIEN / SEARCH (Restored from legacy routes)
    // ============================================================================

    Route::get('tim-sinh-vien', ['as' => 'ad.timsinhvien', 'uses' => 'Admin\DangKyTinChiController@timsinhvien']);
    Route::get('tim-sinh-vien-ajax', function () {
        return view('admincp.lophocphan.timsinhvien_ajax');
    });
    Route::get('search-sv-ajax', ['as' => 'admincp.searchSvAjax', 'uses' => 'Admin\Search\SearchController@searchStudents']);
    Route::get('search-gv-ajax', ['as' => 'admincp.searchGvAjax', 'uses' => 'Admin\Search\SearchController@searchTeachers']);

    // ============================================================================
    // LOP HOC PHAN MANAGEMENT (Refactored to Handler)
    // ============================================================================

    // Lophocphan Routes
    Route::get('diem-hoc-phan/{id}', ['as' => 'ad.getDiemHocPhanAdmin', 'uses' => 'GV\LophocphanController@getDiemHocPhan']);
    Route::get('diem-danh/{id}', ['as' => 'ad.getDiemdanh', 'uses' => 'Admin\LophocphanController@getDiemdanh']);
    Route::get('diemdanh/{masv}', ['as' => 'ad.getDiemdanhSV', 'uses' => 'Admin\LophocphanController@getDiemdanhSV']);
    Route::get('lhp-diem-danh', ['as' => 'ad.getDSLopHPDiemdanh', 'uses' => 'Admin\LophocphanController@getDSLopHPDiemdanh']);

    // API for class details (AJAX)
    Route::get('api/lophocphan/{id}/details', ['as' => 'ad.api.getClassDetails', 'uses' => 'Admin\LophocphanController@getClassDetails']);

    Route::get('sinh-vien-vang-hom-nay', ['as' => 'ad.getDSSVVangHomNay', 'uses' => 'Admin\LophocphanController@getDSVangHomNay']);
    Route::get('sinh-vien-vang-tuan-nay', ['as' => 'ad.getDSSVVangTuanNay', 'uses' => 'Admin\LophocphanController@getDSVangTuanNay']);
    Route::get('sinh-vien-vang', ['as' => 'ad.getDSSVVang', 'uses' => 'Admin\LophocphanController@getDSVang']);

    Route::get('danh-sach-lopSH', ['as' => 'ad.getDSLop', 'uses' => 'Admin\LophocphanController@getDSLop']);
    Route::get('danh-sach-lopHP', ['as' => 'ad.getDSLopHP', 'uses' => 'Admin\LophocphanController@getDSLopHP']);
    Route::get('danh-sach-lopHP-report', ['as' => 'ad.getDSLopHPReport', 'uses' => 'Admin\LophocphanController@getDSLopHPReport']);
    Route::get('danh-sach-lopHP-report2', ['as' => 'ad.getDSLopHPReport2', 'uses' => 'Admin\LophocphanController@getDSLopHPReport2']);

    Route::get('danh-sach-lopHP-report-excel', ['as' => 'ad.getDSLopHPReportExcel', 'uses' => 'Admin\LophocphanController@getDSLopHPReportExcel']);
    Route::get('danh-sach-lopHPTiengAnh', ['as' => 'ad.getDSLopHPTiengAnh', 'uses' => 'Admin\LophocphanController@getDSLopTiengAnh']);
    Route::get('lopHPTiengAnh/{id}', ['as' => 'ad.getChoDiemLopHPTiengAnh', 'uses' => 'Admin\LophocphanController@chodiemDSLopTiengAnh']);
    Route::get('danh-sach-lopGDPG', ['as' => 'ad.getDSLoplopGDPG', 'uses' => 'Admin\LophocphanController@getDSlopGDPG']);
    Route::get('danh-sach-lopGDTC', ['as' => 'ad.getDSLoplopGDTC', 'uses' => 'Admin\LophocphanController@getDSlopGDTC']);
    Route::get('danh-sach-email/{id}', ['as' => 'ad.getDSEmail', 'uses' => 'Admin\LophocphanController@getDSEmail']);
    Route::get('danh-sach-email-public/{id}', ['as' => 'ad.getDSEmailPublic', 'uses' => 'Admin\LophocphanController@getDSEmailPublic']);

    Route::get('danh-sach-masv/{id}', ['as' => 'ad.getDSMaSV', 'uses' => 'Admin\LophocphanController@getDSMaSV']);
    Route::get('trong-so/{id}', ['as' => 'gv.getTrongso', 'uses' => 'Admin\LophocphanController@getTrongso']);
    Route::post('trong-so/{id}', ['as' => 'gv.postTrongso', 'uses' => 'Admin\LophocphanController@postTrongso']);
    Route::get('them-sinh-vien-lhp/{id}', ['as' => 'ad.themSinhvienLHP', 'uses' => 'Admin\LophocphanController@getThemSVLHP']);
    Route::post('them-sinh-vien-lhp/{id}', ['as' => 'ad.themPostSinhvienLHP', 'uses' => 'Admin\LophocphanController@postThemSVLHP']);
    Route::get('xoa-sinh-vien-lhp/{id}', ['as' => 'ad.xoaSinhvienLHP', 'uses' => 'Admin\LophocphanController@postXoaSVLHP']);
    Route::get('xoa-het-sinh-vien-lhp/{id}', ['as' => 'ad.xoaAllSinhvienLHP', 'uses' => 'Admin\LophocphanController@XoaAllSVLHP']);

    Route::get('chuyen-sinh-vien-lhp/{id}', ['as' => 'ad.chuyenSinhvienLHP', 'uses' => 'Admin\LophocphanController@getChuyenSVLHP']);
    Route::post('chuyen-sinh-vien-lhp/{id}', ['as' => 'ad.postChuyenSinhvienLHP', 'uses' => 'Admin\LophocphanController@postChuyenSVLHP']);

    Route::get('lanhoc/{chuoi}', ['as' => 'ad.updatelanhoc', 'uses' => 'Admin\LophocphanController@lanhoc']);

    Route::group(['prefix' => 'lop-hoc-phan'], function () {
        Route::get('them-lop-hp', ['as' => 'ad.getThemLopHP', 'uses' => 'Admin\LophocphanController@getAddLHP']);
        Route::get('them-lop-hp-tkb', ['as' => 'ad.getThemLopHPTKB', 'uses' => 'Admin\LophocphanController@getAddLHPTKB']);
        Route::get('them-lop-hp-tkb2', ['as' => 'ad.getThemLopHPTKB2', 'uses' => 'Admin\LophocphanController@getAddLHPTKB2']);
        Route::get('them-lop-hp-tkb3', ['as' => 'ad.getThemLopHPTKB3', 'uses' => 'Admin\LophocphanController@getAddLHPTKB3']);

        Route::get('them-lop-hp-tkb-ajax', ['as' => 'ad.getThemLopHPTKBAjax', 'uses' => 'Admin\LophocphanController@getAddLHPTKB_ajax']);
        Route::get('them-lop-hp-tkb-ajax2', ['as' => 'ad.getThemLopHPTKBAjax2', 'uses' => 'Admin\LophocphanController@getAddLHPTKB_ajax2']);
        Route::post('them-lop-hp', ['as' => 'ad.postThemLopHP', 'uses' => 'Admin\LophocphanController@postAddLHP']);
        Route::get('sua-lop-hp/{id}', ['as' => 'ad.getSuaLopHP', 'uses' => 'Admin\LophocphanController@getEditLHP']);
        Route::post('sua-lop-hp/{id}', ['as' => 'ad.postSuaLopHP', 'uses' => 'Admin\LophocphanController@postEditLHP']);
        Route::get('ajax-lop-thuc-hanh/{id}', ['as' => 'ad.ajaxLopThucHanh', 'uses' => 'Admin\LophocphanController@ajaxLopThucHanh']);

        Route::get('them-muon-phong', ['as' => 'ad.getThemMuonPhong', 'uses' => 'Admin\LophocphanController@getAddMuonPhong']);
        Route::post('them-muon-phong', ['as' => 'ad.postThemMuonPhong', 'uses' => 'Admin\LophocphanController@postAddMuonPhong']);
        Route::get('sua-muon-phong/{id}', ['as' => 'ad.getSuaMuonPhong', 'uses' => 'Admin\LophocphanController@getEditMuonPhong']);
        Route::post('sua-muon-phong/{id}', ['as' => 'ad.postSuaMuonPhong', 'uses' => 'Admin\LophocphanController@postEditMuonPhong']);
    });

    // ============================================================================
    // DANG KY TIN CHI MANAGEMENT (Refactored to Handler)
    // ============================================================================

    //dot dang ky
    Route::get('dot-dang-ky-tin-chi', ['as' => 'ad.getDotDKTC', 'uses' => 'Admin\DangKyTinChiController@getDot']);
    Route::get('dot-dang-ky-tin-chi/{id}', ['as' => 'ad.getDotDKTCChiTiet', 'uses' => 'Admin\DangKyTinChiController@getDotChiTiet']);

    Route::get('chinh-dot-dang-ky-tin-chi/{id}', ['as' => 'ad.getChinhDotDKTCChiTiet', 'uses' => 'Admin\DangKyTinChiController@getChinhDotChiTiet']);

    Route::post('chinh-dot-dang-ky-tin-chi/{id}', ['as' => 'ad.postChinhDotDKTCChiTiet', 'uses' => 'Admin\DangKyTinChiController@postChinhDotChiTiet']);

    Route::get('tim-hoc-phan-tu-chon/{khoahoc_id}-{nganh_id}', ['as' => 'ad.timhocphan', 'uses' => 'Admin\DangKyTinChiController@timhocphantuchon']);

    Route::get('can-doi-server-dang-ky/{id}', ['as' => 'ad.candoiserver', 'uses' => 'Admin\DangKyTinChiController@candoiserver']);
    Route::get('bieudoserver/{id}', ['as' => 'ad.bieudoserver', 'uses' => 'Admin\DangKyTinChiController@bieudoserver']);
    Route::get('bieudo-test/{khoa}-{nganh}', ['as' => 'ad.bieudotest', 'uses' => 'Admin\DangKyTinChiController@khoanganh']);
    Route::get('khoa-phan-luong/{trangthai}', ['as' => 'ad.khoaphanluong', 'uses' => 'Admin\DangKyTinChiController@khoaphanluong']);

    Route::get('xac-nhan-hoc', ['as' => 'ad.xacnhanhoc', 'uses' => 'Admin\DangKyTinChiController@xacnhanhoc']);
    Route::get('xoa-xac-nhan', ['as' => 'ad.xoaxacnhan', 'uses' => 'Admin\DangKyTinChiController@xoaxacnhan']);
    Route::get('sv-mien-hoc-phi', ['as' => 'ad.svmienhocphi', 'uses' => 'Admin\DangKyTinChiController@svmienhocphi']);
    Route::get('xoa-lop-hoc-phan', ['as' => 'ad.xoalophocphan', 'uses' => 'Admin\DangKyTinChiController@xoalophocphan']);
    Route::get('dang-ky-tin-chi', ['as' => 'ad.dangkytinchi', 'uses' => 'Admin\DangKyTinChiController@dangkytinchi']);

    Route::get('tim-sinh-vien', ['as' => 'ad.timsinhvien', 'uses' => 'Admin\DangKyTinChiController@timsinhvien']);

    Route::get('tim-sinh-vien-ajax', ['uses' => 'Admin\DangKyTinChiController@timSinhVienAjaxView']);

    Route::get('xac-nhan-ok', ['as' => 'ad.xacnhanok', 'uses' => 'Admin\DangKyTinChiController@xacnhanok']);
    Route::get('lich-hoc', ['as' => 'ad.getTKB', 'uses' => 'Admin\DangKyTinChiController@getTKB']);
    Route::get('tkb', ['as' => 'ad.getFullTKB', 'uses' => 'Admin\DangKyTinChiController@getFullTKB']);
    Route::get('lich-hoc-chi-tiet', ['as' => 'ad.getAjaxDetailTKB', 'uses' => 'Admin\DangKyTinChiController@getAjaxDetailTKB']);

    //REPORT BAO CAO
    Route::get('getKhoiLuong', ['as' => 'ad.getKhoiLuong', 'uses' => 'Admin\DangKyTinChiController@getKhoiLuong']);
    Route::get('getKhoiLuong2', ['as' => 'ad.getKhoiLuong2', 'uses' => 'Admin\DangKyTinChiController@getKhoiLuong2']);
    Route::get('getKhoiLuongTong', ['as' => 'ad.getKhoiLuongTong', 'uses' => 'Admin\DangKyTinChiController@getKhoiLuongTong']);
    Route::get('getKhoiLuongTong_Excel', ['as' => 'ad.getKhoiLuongTongExcel', 'uses' => 'Admin\DangKyTinChiController@getKhoiLuongTongExcel']);

    Route::get('getKhoiLuongTong2', ['as' => 'ad.getKhoiLuongTong2', 'uses' => 'Admin\DangKyTinChiController@getKhoiLuongTong2']);
    Route::get('getKhoiLuongTong_Excel2', ['as' => 'ad.getKhoiLuongTongExcel2', 'uses' => 'Admin\DangKyTinChiController@getKhoiLuongTongExcel2']);

    Route::get('tong-hop-dang-ky-khoi-luong', ['as' => 'ad.getSVDaDangKy', 'uses' => 'Admin\DangKyTinChiController@getDKKL']);
    Route::get('thong-ke-dang-ky-hoc-ghep', ['as' => 'ad.dangkytinchi.getThongKeHocGhep', 'uses' => 'Admin\DangKyTinChiController@getThongKeHocGhep']);
    Route::get('tim-sv-chua-dang-ky', ['as' => 'ad.dangkytinchi.getSVChuaDangKy', 'uses' => 'Admin\DangKyTinChiController@timsvchuadangky']);
    Route::get('thong-ke-dang-ky-thieu', ['as' => 'ad.dangkythieu', 'uses' => 'Admin\DangKyTinChiController@thongkedangkythieu']);

    Route::get('lich-su-dang-ky/{id}', ['as' => 'ad.getLichSuDangKy', 'uses' => 'Admin\DangKyTinChiController@getLichSuDangKy']);

    //KIEM TRA DANG KY TIN CHI
    Route::get('kiem-tra-dang-ky', ['as' => 'ad.getKiemTraDangKy', 'uses' => 'Admin\DangKyTinChiController@kiemtradangky']);
    Route::get('kiem-tra-lop-hoc-phan', ['as' => 'ad.getKiemTraLopHocPhan', 'uses' => 'Admin\DangKyTinChiController@kiemtralophocphan']);
    Route::get('kiem-tra-sv-dang-ky-trung', ['as' => 'ad.getKiemTraLSVDangKyTrung', 'uses' => 'Admin\DangKyTinChiController@kiemtrasvdangkytrung']);
    Route::get('kiem-tra-sv-dang-ky-roadmap', ['as' => 'ad.getKiemTraLSVRoadmap', 'uses' => 'Admin\DangKyTinChiController@kiemtraroadmap']);
    Route::get('kiem-tra-hoc-phan-thay-the', ['as' => 'ad.getKiemTraLThayThe', 'uses' => 'Admin\DangKyTinChiController@kiemtrathaythe']);

    // ============================================================================
    // BAO NGHI DAY BU MANAGEMENT (Refactored to Handler)
    // ============================================================================

    Route::get('bao-nghi-day-bu/', ['as' => 'ad.getDSBN', 'uses' => 'Admin\BaoNghiDayBuController@getDSBN']);
    Route::get('bao-nghi/', ['as' => 'ad.getBaoNghi', 'uses' => 'Admin\BaoNghiDayBuController@getBaoNghi']);
    Route::get('tim-ngay-trong/', ['as' => 'ad.getTimNgayTrong', 'uses' => 'Admin\BaoNghiDayBuController@getTimNgayTrong']);
    Route::get('tim-lich-trong/', ['as' => 'ad.getTimLichTrong', 'uses' => 'Admin\BaoNghiDayBuController@getTimLichTrong']);
    Route::post('bao-nghi/{id}', ['as' => 'ad.setBaoNghi', 'uses' => 'Admin\BaoNghiDayBuController@setBaoNghi']);
    Route::get('bao-dau/', ['as' => 'ad.getDayBu', 'uses' => 'Admin\BaoNghiDayBuController@getBaoDayBu']);
    Route::get('thong-ke-bao-nghi-day-bu/', ['as' => 'ad.getThongKeBaoNghi', 'uses' => 'Admin\BaoNghiDayBuController@getThongKe']);
    Route::get('ghi-nhan-don/{id}', ['as' => 'ad.ghinhandon', 'uses' => 'Admin\BaoNghiDayBuController@ghinhandon']);

    Route::get('day-bu/{id}', ['as' => 'ad.getDayBuGV', 'uses' => 'Admin\BaoNghiDayBuController@daybu']);
    Route::get('thong-ke-day-du-day-bu/', ['as' => 'gv.getDayBu2', 'uses' => 'Admin\BaoNghiDayBuController@getBaoDayBuFull']);
    Route::post('themminhchung/{id}', ['as' => 'ad.themminhchung', 'uses' => 'Admin\BaoNghiDayBuController@themminhchung']);

    Route::get('theo-doi-don/', ['as' => 'ad.getThongKeTheoDoiDon', 'uses' => 'Admin\BaoNghiDayBuController@getTheoDoiDon']);

    // ============================================================================
    // HOC PHAN MANAGEMENT (Refactored to Handler)
    // ============================================================================

    Route::group(['prefix' => 'hoc-phan'], function () {
        Route::get('danh-sach-hoc-phan', ['as' => 'ad.getDSHocPhan', 'uses' => 'HocphanController@getDSHocPhan']);
        Route::get('them-hoc-phan', ['as' => 'ad.getThemHocPhan', 'uses' => 'HocphanController@getThemHocPhan']);
        Route::get('sua-ma/{id}-{mahp}', ['as' => 'ad.sua-ma', 'uses' => 'HocphanController@suaMa']);
        Route::get('unique-mahp/{mahp}', ['as' => 'ad.checkUniqueMaHocPhan', 'uses' => 'HocphanController@checkUniqueMaHocPhan']);
        Route::post('them-hoc-phan', ['as' => 'ad.postThemHocPhan', 'uses' => 'HocphanController@postThemHocPhan']);
        Route::get('thong-ke', ['as' => 'ad.getHPhaThongKe', 'uses' => 'HocphanController@getThongKe']);
        Route::get('thong-ke-lop', ['as' => 'ad.getThongKeHocPhan', 'uses' => 'HocphanController@getThongKeLopHocPhan']);

        //NOI DUNG GIANG DAY
        Route::get('danh-sach-noi-dung/{id}', ['as' => 'ad.getDSHocPhanNoiDung', 'uses' => 'HocphanController@getDSHocPhanNoiDung']);
        Route::post('danh-sach-noi-dung/{id}', ['as' => 'ad.postDSHocPhanNoiDung', 'uses' => 'HocphanController@postDSHocPhanNoiDung']);
        Route::post('reorder-noi-dung/{id}', ['as' => 'ad.reorderHocPhanNoiDung', 'uses' => 'HocphanController@reorderLessonContent']);
        Route::delete('xoa-tailieu/{id}', ['as' => 'ad.xoaTaiLieuNoiDung', 'uses' => 'HocphanController@deleteLessonAttachment']);
    });

    // ============================================================================
    // LOP HOC PHAN DO AN MANAGEMENT (Refactored to Handler)
    // ============================================================================

    Route::get('danh-sach-do-an', ['as' => 'ad.getDSLopHPDoAn', 'uses' => 'Admin\LophocphanDoAnController@getDSLopHPDoAnTongHop']);
    Route::get('doi-do-an', ['as' => 'ad.getDoiDoAn', 'uses' => 'Admin\LophocphanDoAnController@getDoiDoAn']);
    Route::get('danh-sach-do-an-raw', ['as' => 'ad.getDSLopHPDoAnRaw', 'uses' => 'Admin\LophocphanDoAnController@getDSLopHPDoAnRaw']);
    Route::get('danh-sach-do-an/{id}', ['as' => 'ad.getDSLopHPDoAnChiTiet', 'uses' => 'Admin\LophocphanDoAnController@getDSLopHPDoAn']);

    Route::get('danh-sach-do-an-raw/{id}', ['as' => 'ad.getDSLopHPDoAnChiTietRaw', 'uses' => 'Admin\LophocphanDoAnController@getDSLopHPDoAnRaw']);

    Route::get('tai-de-cuong-do-an', ['as' => 'ad.taidecuongdoan', 'uses' => 'Admin\LophocphanDoAnController@taidecuongdoan']);
    Route::get('tai-de-cuong-do-an/{id}', ['as' => 'ad.taidecuongdoanchitiet', 'uses' => 'Admin\LophocphanDoAnController@taidecuongdoanchitiet']);

    Route::get('them-lop-do-an', ['as' => 'ad.getThemLopHPDoAn', 'uses' => 'Admin\LophocphanDoAnController@getAddLHPDoAn']);
    Route::post('them-lop-do-an', ['as' => 'ad.postThemLopHPDoAn', 'uses' => 'Admin\LophocphanDoAnController@postAddLHPDoAn']);
    Route::get('sua-lop-do-an/{id}', ['as' => 'ad.getSuaLopHPDoAn', 'uses' => 'Admin\LophocphanDoAnController@getEditLHPDoAn']);
    Route::post('sua-lop-do-an/{id}', ['as' => 'ad.postSuaLopHPDoAn', 'uses' => 'Admin\LophocphanDoAnController@postEditLHPDoAn']);

    Route::get('them-sinh-vien-lhp-doan/{id}', ['as' => 'ad.themSinhvienLHPDoAn', 'uses' => 'Admin\LophocphanDoAnController@getThemSVLHPDoAn']);
    Route::post('them-sinh-vien-lhp-doan/{id}', ['as' => 'ad.postThemSinhvienLHPDoAn', 'uses' => 'Admin\LophocphanDoAnController@postThemSVLHPDoAn']);
    Route::get('them-sinh-vien-lhp-doan-chitiet/{id}', ['as' => 'ad.themSinhvienLHPDoAnChiTiet', 'uses' => 'Admin\LophocphanDoAnController@themSVLHPDoAnChiTiet']);
    Route::get('duyet-de-cuong-khong-dong-y/{id}', ['as' => 'ad.khongduyetdecuong', 'uses' => 'Admin\LophocphanDoAnController@khongduyetdecuong']);
    Route::get('duyet-de-cuong/{id}', ['as' => 'ad.duyetdecuong', 'uses' => 'Admin\LophocphanDoAnController@duyetdecuong']);
    Route::get('do-an-chi-tiet/{id}', ['as' => 'gv.doanchitiet', 'uses' => 'Admin\LophocphanDoAnController@getDoAnChiTiet']);
    Route::get('xoa-lop-do-an/{id}', ['as' => 'ad.getXoaLopHPDoAn', 'uses' => 'Admin\LophocphanDoAnController@getXoaLHPDoAn']);

    Route::get('danh-sach-khong-cho-bao-ve', ['as' => 'ad.getDAKhongBaoVe', 'uses' => 'Admin\LophocphanDoAnController@getDAKhongBaoVe']);
    Route::get('danh-sach-khong-cho-bao-ve/{id}', ['as' => 'ad.getDAKhongBaoVeChiTiet', 'uses' => 'Admin\LophocphanDoAnController@getDAKhongBaoVe']);

    Route::group(['prefix' => 'hoi-dong'], function () {
        Route::get('them-hoi-dong', ['as' => 'ad.getThemHoiDong', 'uses' => 'Admin\LophocphanDoAnController@getAddHoiDong']);
        Route::post('them-hoi-dong', ['as' => 'ad.postThemHoiDong', 'uses' => 'Admin\LophocphanDoAnController@postAddHoiDong']);

        Route::get('sua-hoi-dong/{id}', ['as' => 'ad.getSuaHoiDong', 'uses' => 'Admin\LophocphanDoAnController@getEditHoiDong']);
        Route::get('xoa-hoi-dong/{id}', ['as' => 'ad.getXoaHoiDong', 'uses' => 'Admin\LophocphanDoAnController@getXoaHoiDong']);
        Route::post('sua-hoi-dong/{id}', ['as' => 'ad.postSuaHoiDong', 'uses' => 'Admin\LophocphanDoAnController@postEditHoiDong']);

        Route::get('danh-sach-dot-bao-ve', ['as' => 'ad.getDSDotBaoVe', 'uses' => 'Admin\LophocphanDoAnController@getDSDotBaoVe']);
        Route::get('them-dot-bao-ve', ['as' => 'ad.getThomDotBaoVe', 'uses' => 'Admin\LophocphanDoAnController@getThemDotBaoVe']);
        Route::post('them-dot-bao-ve', ['as' => 'ad.postThomDotBaoVe', 'uses' => 'Admin\LophocphanDoAnController@postThemDotBaoVe']);

        Route::get('sua-dot-bao-ve/{id}', ['as' => 'ad.editDotBaoVe', 'uses' => 'Admin\LophocphanDoAnController@getSuaDotBaoVe']);
        Route::get('xoa-dot-bao-ve/{id}', ['as' => 'ad.xoaDotBaoVe', 'uses' => 'Admin\LophocphanDoAnController@xoaSuaDotBaoVe']);
        Route::post('sua-dot-bao-ve', ['as' => 'ad.postSuaDotBaoVe', 'uses' => 'Admin\LophocphanDoAnController@postSuaDotBaoVe']);

        Route::get('danh-sach-hoi-dong/{id}', ['as' => 'ad.getDSHoiDong', 'uses' => 'Admin\LophocphanDoAnController@getDSHoiDong']);
        Route::get('in-danh-sach-hoi-dong/{id}', ['as' => 'ad.getInDSHoiDong', 'uses' => 'Admin\LophocphanDoAnController@getInDSHoiDong']);
        Route::get('in-danh-sach-hoi-dong2/{id}', ['as' => 'ad.getInDSHoiDong2', 'uses' => 'Admin\LophocphanDoAnController@getInDSHoiDong2']);
        Route::get('xem-diem/{id}', ['as' => 'ad.getXemDiemHoiDong', 'uses' => 'Admin\LophocphanDoAnController@getXemDiemHoiDong']);
        Route::get('nhap-diem/{id}', ['as' => 'ad.getNhapDiemHoiDong', 'uses' => 'Admin\LophocphanDoAnController@nhapdiemhoidong']);
        Route::get('in-diem/{id}', ['as' => 'ad.getInDiemHoiDong', 'uses' => 'Admin\LophocphanDoAnController@getInDSHoiDong4']);
        Route::get('in-diem-tong-ket/{id}', ['as' => 'ad.getInDiemHoiDongTongKet', 'uses' => 'Admin\LophocphanDoAnController@getInDSHoiDong6']);
        Route::get('in-danh-sach-hoi-dong3/{id}', ['as' => 'ad.getInDSHoiDong3', 'uses' => 'Admin\LophocphanDoAnController@getInDSHoiDong3']);
        Route::get('in-danh-sach-hoi-dong4/{id}', ['as' => 'ad.getInDSHoiDong5', 'uses' => 'Admin\LophocphanDoAnController@getInDSHoiDong5']);
        Route::post('them-sinh-vien/{id}', ['as' => 'ad.themSinhvienVaoHoiDong', 'uses' => 'Admin\LophocphanDoAnController@postThemSVVaoHoiDong']);
        Route::get('xoa-sinh-vien/{id}', ['as' => 'ad.xoaSinhvienVaoHoiDong', 'uses' => 'Admin\LophocphanDoAnController@xoaSV']);

        Route::get('sokhop/{id}', ['as' => 'ad.sokhopdoan', 'uses' => 'KhaoThi\SoKhopController@khoasokhopdoan']);
        Route::get('mokhoa/{id}', ['as' => 'ad.mokhoadoan', 'uses' => 'KhaoThi\SoKhopController@mokhoadoan']);
    });

    Route::get('danh-sach-lopHPThucTap', ['as' => 'ad.getDSLopHPThucTap', 'uses' => 'Admin\LopHocPhanDoAnController@getDSLopHPThucTap']);

    // ============================================================================
    // ELEARNING MANAGEMENT (Refactored to Handler)
    // ============================================================================

    Route::get('danh-sach-lopHP-elearning', ['as' => 'ad.getDSLopHPElearning', 'uses' => 'Admin\ElearningController@getDSLopHP2']);
    Route::get('danh-sach-email-elearning/{id}', ['as' => 'ad.getDSEmailPublicElearning', 'uses' => 'Admin\ElearningController@getDSEmailPublicElearning']);
    Route::get('danh-sach-getElearningThieu', ['as' => 'ad.getElearningThieu', 'uses' => 'Admin\ElearningController@getElearningThieu']);
    Route::get('cap-nhat-giang-vien-elearning/{id}', ['as' => 'ad.getCapNhatGiangVienElearning', 'uses' => 'Admin\ElearningController@capNhatGiangVien']);
    Route::get('xoa-elearning/{id}', ['as' => 'ad.getXoa', 'uses' => 'Admin\ElearningController@xoathanhvien']);
    Route::get('check-elearning/{id}', ['as' => 'ad.getCheckNhanhElearning', 'uses' => 'Admin\ElearningController@getCheckStatus']);
    Route::get('update-elearning/{id}', ['as' => 'ad.updateElearning', 'uses' => 'Admin\ElearningController@mappingElearning']);
    Route::get('ajax-elearning/', ['as' => 'ad.ajaxElearning', 'uses' => 'Admin\ElearningController@ajaxPost']);

    // ============================================================================
    // KHUNG CHUONG TRINH & DE CUONG (Refactored Groups)
    // ============================================================================

    // Outside 'quan-ly' prefix
    Route::get('chuong-trinh-dao-tao', ['as' => 'ad.getChuongTrinhDaoTao', 'uses' => 'Admin\KhungChuongTrinhController@getChuongTrinhDaoTao']);
    Route::get('chuong-trinh-dao-tao/{id}.html', ['as' => 'ad.getKhungChuongTrinh', 'uses' => 'Admin\KhungChuongTrinhController@getKhung']);
    Route::get('chuong-trinh-dao-tao/khung-chuong-trinh/{id}.html', ['as' => 'ad.getKhungChuongTrinhChiTiet', 'uses' => 'Admin\KhungChuongTrinhController@getKhungChiTiet']);

    // Inside 'quan-ly' prefix
    Route::group(['prefix' => 'quan-ly'], function () {
        // Thiet lap quan he hoc phan
        Route::get('/thiet-lap-moi-quan-he-hoc-phan/{id_khung}/{id_hocphan}', 'Admin\ThietLapQuanHeHocPhan@getThietLapMoiQuanHe');
        Route::get('add-moi-quan-he-hoc-phan', 'Admin\DeCuongAjax@add_moiquanhe_hocphan');
        Route::get('delete-moi-quan-he-hoc-phan', 'Admin\DeCuongAjax@delete_moiquanhe_hocphan');
        Route::get('load-moi-quan-he-hoc-phan', 'Admin\DeCuongAjax@load_moiquanhe_hocphan');

        // Quan ly chuong trinh dao tao
        Route::get('chuong-trinh-dao-tao/{id_khung}', 'Admin\KhungChuongTrinhController@quanly_chuongtrinhdaotao');
        Route::get('load-hoc-phan-khung-chuong-trinh', 'Admin\DeCuongAjax@load_hocphan_khungchuongtrinh');
        Route::get('load-hoc-phan-khung-chuong-trinh-theo-nhom-hoc-phan', 'Admin\DeCuongAjax@load_hocphan_khungchuongtrinh_theonhomhocphan');

        // Sua hoc phan khung chuong trinh
        Route::get('sua-hoc-phan-khung-chuong-trinh/{id_hocphan}/{id_khung}', 'Admin\KhungChuongTrinhController@getSuaHocPhanKhungChuongTrinh');
        Route::post('sua-hoc-phan-khung-chuong-trinh', 'Admin\KhungChuongTrinhController@postSuaHocPhanKhungChuongTrinh');

        // Them khoi luong kien thuc khung chuong trinh
        Route::get('them-khoi-luong-kien-thuc-khung-chuong-trinh/{id_hocphan}', 'Admin\KhungChuongTrinhController@getThemKhoiLuongKienThucKhungChuongTrinh');
        Route::get('load-list-khoi-luong-kien-thuc', 'Admin\DeCuongAjax@load_list_khoiluongkienthuc');
        Route::get('load-khoi-luong-kien-thuc-cua-khung', 'Admin\DeCuongAjax@load_khoiluongkienthuc_cuakhung');
        Route::get('add-khoi-luong-kien-thuc-cua-khung', 'Admin\DeCuongAjax@add_khoiluongkienthuc_cuakhung');
        Route::get('delete-khoi-luong-kien-thuc-cua-khung', 'Admin\DeCuongAjax@delete_khoiluongkienthuc_cuakhung');
        Route::get('cap-nhat-khoi-luong-kien-thuc-cua-khung', 'Admin\DeCuongAjax@capnhat_khoiluongkienthuc_cuakhung');

        Route::get('load-danh-sach-hoc-phan-khoi-luong-kien-thuc', 'Admin\DeCuongAjax@load_danhsachhocphan_khoiluongkienthuc');
        Route::get('load-danh-sach-hoc-phan-khoi-luong-kien-thuc-chuyen-nganh', 'Admin\DeCuongAjax@load_danhsachhocphan_khoiluongkienthucchuyennganh');
        Route::get('khoi-luong-kien-thuc-hoc-phan', 'Admin\DeCuongAjax@khoiluongkienthuc_hocphan');
        Route::get('sua-khoi-luong-kien-thuc-hoc-phan', 'Admin\DeCuongAjax@sua_khoiluongkienthuc_hocphan');
        Route::get('load-danh-sach-hoc-phan-chua-them-khoi-luong-kien-thuc', 'Admin\DeCuongAjax@load_danhsachhocphan_chuathem_khoiluongkienthuc');
        Route::get('load-them-khoi-luong-kien-thuc-chuyen-nganh-hoc-phan', 'Admin\DeCuongAjax@load_them_khoiluongkienthucchuyennganh_hocphan');
        Route::get('load-them-khoi-luong-kien-thuc-hoc-phan', 'Admin\DeCuongAjax@load_them_khoiluongkienthuc_hocphan');
        Route::get('them-khoi-luong-kien-thuc-hoc-phan', 'Admin\DeCuongAjax@them_khoiluongkienthuc_hocphan');

        // chuyennganh
        Route::get('them-khoi-luong-kien-thuc-chuyen-nganh-khung-chuong-trinh/{id_hocphan}', 'Admin\KhungChuongTrinhController@getThemKhoiLuongKienThucChuyenNganhKhungChuongTrinh');
        Route::get('load-khoi-luong-kien-thuc-chuyen-nganh-cua-khung', 'Admin\DeCuongAjax@load_khoiluongkienthucchuyennganh_cuakhung');
        Route::get('load-list-khoi-luong-kien-thuc-chuyen-nganh', 'Admin\DeCuongAjax@load_list_khoiluongkienthucchuyennganh');

        Route::post('them-khoi-luong-kien-thuc-chuyen-nganh', 'Admin\DeCuongAjax@them_khoiluongkienthucchuyennganh');

        Route::get('delete-khoi-luong-kien-thuc-chuyen-nganh', 'Admin\DeCuongAjax@delete_khoiluongkienthucchuyennganh');

        Route::get('khoi-luong-kien-thuc-chuyen-nganh', 'Admin\DeCuongAjax@khoiluongkienthuc_chuyennganh');
        Route::get('sua-khoi-luong-kien-thuc-chuyen-nganh', 'Admin\DeCuongAjax@sua_khoiluongkienthuc_chuyennganh');

        // Khung chuong trinh
        Route::get('khung-chuong-trinh/{id_khung}', 'Admin\KhungChuongTrinh@QuanLyKhungChuongTrinh');
        Route::get('get-modal-sua-de-cuong', 'Admin\KhungChuongTrinh@getModalSuaDeCuong');
        Route::get('get-modal-nhan-ban-de-cuong', 'Admin\KhungChuongTrinh@getModalNhanBanDeCuong');

        Route::get('check-tiep-tuc-sao-chep-cac-hang-muc-khung-chuong-trinh', 'Admin\KhungChuongTrinhController@getTiepTucSaoChepCacHangMucKhungChuongTrinh');
        Route::get('tien-hanh-sao-chep-cac-hang-muc-khung-chuong-trinh', 'Admin\KhungChuongTrinhController@getTienHanhSaoChepCacHangMucKhungChuongTrinh');

        Route::get('xoa-noi-dung-ctdt', 'Admin\KhungChuongTrinhController@getXoaNoiDungCTDT');

        Route::get('xoa-ctdt', 'Admin\KhungChuongTrinhController@getXoaCTDT');
    });

    // DE CUONG CHI TIET (Refactored Batch 8)
    Route::group([], function () {
        //De cuong chi tiet
        Route::get('them-moi-de-cuong/{id_hocphan}/{id_khung}', 'Admin\DeCuongChiTiet@getThemMoiDeCuong');
        Route::get('get-ten-hoc-phan-de-cuong', 'Admin\DeCuongChiTiet@getTenHocPhanDeCuong');
        Route::get('get-giang-vien-phu-trach-de-cuong', 'Admin\DeCuongChiTiet@getGiangVienPhuTrachDeCuong');
        Route::get('get-giang-vien-day-cung-de-cuong', 'Admin\DeCuongChiTiet@getGiangVienDayCungDeCuong');
        Route::get('chon-nganh-de-cuong', 'Admin\DeCuongChiTiet@chonNganhDeCuong');
        Route::post('them-moi-de-cuong', 'Admin\DeCuongChiTiet@postThemMoiDeCuong');
        Route::get('sua-de-cuong/{id_decuong}', 'Admin\DeCuongChiTiet@getSuaDeCuong');
        Route::post('sua-de-cuong/{id_decuong}', 'Admin\DeCuongChiTiet@postSuaDeCuong');

        //CLO
        Route::get('add-clo', 'Admin\DeCuongChiTiet@addclo');
        Route::get('edit-clo', 'Admin\DeCuongChiTiet@editclo');
        Route::get('delete-clo', 'Admin\DeCuongChiTiet@deleteclo');
        Route::get('load-clo', 'Admin\DeCuongChiTiet@loadclo');
        Route::get('add-moilienhe-clo-plo', 'Admin\DeCuongChiTiet@add_moilienhecloplo');
        Route::get('edit-moilienhe-clo-plo-cdr', 'Admin\DeCuongChiTiet@edit_moilienhecloplo_cdr');
        Route::get('edit-moilienhe-clo-plo-mucdo', 'Admin\DeCuongChiTiet@edit_moilienhecloplo_mucdo');
        Route::get('delete-moilienhe-clo-plo', 'Admin\DeCuongChiTiet@delete_moilienhecloplo');

        //De cuong chi tiet moi
        Route::get('them-moi-de-cuong-moi/{id_hocphan}/{id_khung}', 'Admin\DeCuongChiTiet@getThemMoiDeCuongMoi');
        Route::get('chon-nganh-de-cuong-moi', 'Admin\DeCuongChiTiet@chonNganhDeCuongMoi');
        Route::get('add-moilienhe-clo-pi', 'Admin\DeCuongChiTiet@add_moilienheclopi');
        Route::get('delete-moilienhe-clo-pi', 'Admin\DeCuongChiTiet@delete_moilienheclopi');
        Route::get('edit-moilienhe-clo-pi-cdr', 'Admin\DeCuongChiTiet@edit_moilienheclopi_cdr');
        Route::get('edit-moilienhe-clo-pi-mucdo', 'Admin\DeCuongChiTiet@edit_moilienheclopi_mucdo');
        Route::get('sua-de-cuong-moi/{id_decuong}', 'Admin\DeCuongChiTiet@getSuaDeCuongMoi');

        //PO
        Route::get('quan-ly-po/{id_nganh}', 'Admin\DeCuongChiTiet@getQuanLyPO');
        Route::get('load-po', 'Admin\DeCuongChiTiet@getLoadPO');
        Route::get('them-po', 'Admin\DeCuongChiTiet@getThemPO');
        Route::get('load-sua-po', 'Admin\DeCuongChiTiet@getLoadSuaPO');
        Route::get('sua-po', 'Admin\DeCuongChiTiet@getSuaPO');
        Route::get('xoa-po', 'Admin\DeCuongChiTiet@getXoaPO');

        Route::get('load-moilienhe-po-plo', 'Admin\DeCuongChiTiet@getLoadMoiLienHePoPlo');
        Route::get('them-moilienhe-po-plo', 'Admin\DeCuongChiTiet@getThemMoiLienHePoPlo');
        Route::get('sua-moilienhe-po-plo', 'Admin\DeCuongChiTiet@getSuaMoiLienHePoPlo');
        Route::get('xoa-moilienhe-po-plo', 'Admin\DeCuongChiTiet@getXoaMoiLienHePoPlo');

        //PLO
        Route::get('quan-ly-pdf/{id_nganh}', 'Admin\DeCuongChiTiet@getQuanLyPDF');
        Route::get('quan-ly-plo/{id_nganh}', 'Admin\DeCuongChiTiet@getQuanLyPLO');
        Route::post('quan-ly-pdf/{id_nganh}', 'Admin\DeCuongChiTiet@postQuanLyPLO');
        Route::get('load-plo', 'Admin\DeCuongChiTiet@getLoadPLO');
        Route::get('them-plo', 'Admin\DeCuongChiTiet@getThemPLO');
        Route::get('load-sua-plo', 'Admin\DeCuongChiTiet@getLoadSuaPLO');
        Route::get('sua-plo', 'Admin\DeCuongChiTiet@getSuaPLO');
        Route::get('xoa-plo', 'Admin\DeCuongChiTiet@getXoaPLO');
        Route::get('check-xoa-plo', 'Admin\DeCuongChiTiet@getCheckXoaPLO');

        //PI
        Route::get('load-pi', 'Admin\DeCuongChiTiet@getLoadPI');
        Route::get('them-pi', 'Admin\DeCuongChiTiet@getThemPI');
        Route::get('load-sua-pi', 'Admin\DeCuongChiTiet@getLoadSuaPI');
        Route::get('sua-pi', 'Admin\DeCuongChiTiet@getSuaPI');
        Route::get('xoa-pi', 'Admin\DeCuongChiTiet@getXoaPI');

        //Danh gia hoc phan De cuong
        Route::get('them-danh-gia-hoc-phan/{id_decuong}', 'Admin\DeCuongChiTiet@getThemDanhGiaHocPhan');
        Route::post('them-danh-gia-hoc-phan/{id_decuong}', 'Admin\DeCuongChiTiet@postThemDanhGiaHocPhan');
        Route::get('sua-danh-gia-hoc-phan/{id_decuong}', 'Admin\DeCuongChiTiet@getSuaDanhGiaHocPhan');
        Route::post('sua-danh-gia-hoc-phan/{id_decuong}', 'Admin\DeCuongChiTiet@postSuaDanhGiaHocPhan');

        Route::get('them-ke-hoach-giang-day/{id_decuong}', 'Admin\DeCuongChiTiet@getThemKeHoachGiangDay');
        Route::post('them-ke-hoach-giang-day/{id_decuong}', 'Admin\DeCuongChiTiet@postThemKeHoachGiangDay');
        Route::get('sua-ke-hoach-giang-day/{id_decuong}', 'Admin\DeCuongChiTiet@getSuaKeHoachGiangDay');
        Route::post('sua-ke-hoach-giang-day/{id_decuong}', 'Admin\DeCuongChiTiet@postSuaKeHoachGiangDay');

        //Chinh sua nhan ban de cuong
        Route::get('nhan-ban-de-cuong/{id_decuong}/{id_khung}', 'Admin\DeCuongChiTiet@getNhanBanDeCuong');
        Route::post('nhan-ban-de-cuong', 'Admin\DeCuongChiTiet@postNhanBanDeCuong');

        //Chinh sua nhan ban de cuong moi
        Route::get('nhan-ban-de-cuong-moi/{id_decuong}/{id_khung}', 'Admin\DeCuongChiTiet@getNhanBanDeCuongMoi');

        //Xoa de cuong
        Route::get('xoa-de-cuong/{id_decuong}', 'Admin\DeCuongChiTiet@xoaDeCuong');

        //Xem de cuong
        Route::get('xem-de-cuong/{id_decuong}', 'Admin\DeCuongChiTiet@xemDeCuong');
        Route::get('xem-de-cuong-moi/{id_decuong}', 'Admin\DeCuongChiTiet@xemDeCuongMoi');
        Route::get('edit-de-cuong/{id_decuong}', 'Admin\DeCuongChiTiet@getSuaDeCuong');

        Route::get('ma-tran-lien-ket-plo-pi-hp/{id_khung}', 'Admin\DeCuongChiTiet@getMaTranLienKetPloPiHp');
        Route::get('ma-tran-lien-ket-plo-pi-clo/{id_khung}/{id_hocphan}', 'Admin\DeCuongChiTiet@getMaTranLienKetPloPiClo');
        Route::get('ma-tran-lien-ket-po-plo/{id_khung}', 'Admin\DeCuongChiTiet@getMaTranLienKetPoPlo');

        //Khung chuong trinh
        Route::get('them-khung-chuong-trinh', 'Admin\DeCuongChiTiet@getThemKhungChuongTrinh');
        Route::post('them-khung-chuong-trinh', 'Admin\DeCuongChiTiet@postThemKhungChuongTrinh');

        Route::get('sua-khung-chuong-trinh/{id_khung}', 'Admin\DeCuongChiTiet@getSuaKhungChuongTrinh');
        Route::post('sua-khung-chuong-trinh/{id_khung}', 'Admin\DeCuongChiTiet@postSuaKhungChuongTrinh');

        Route::get('nhan-ban-khung-chuong-trinh/{id_khung}', 'Admin\DeCuongChiTiet@getNhanBanKhungChuongTrinh');

        // Tai Lieu Tham Khao (New routes to support Refactoring)
        Route::get('get-tai-lieu-tham-khao-giao-trinh', 'Admin\DeCuongChiTiet@getTaiLieuThamKhaoGiaoTrinh');
        Route::get('get-thong-tin-tai-lieu-tham-khao-giao-trinh', 'Admin\DeCuongChiTiet@getThongTinTaiLieuThamKhaoGiaoTrinh');
    });

    // ============================================================================
    // DIEM & KHAO THI (Refactored Groups)
    // ============================================================================

    // IN DS THI
    Route::get('chonbangdiem/{id}', ['as' => 'ad.chonbangdiem', 'uses' => 'Admin\DiemDTController@xuatDanhsachthi']);
    Route::get('chonbangdiem2/{id}', ['as' => 'ad.chonbangdiem2', 'uses' => 'Admin\DiemDTController@xuatDanhsachthi2']);
    Route::post('danh-sach-thi/{id}', ['as' => 'ad.bangDiemgiuaky', 'uses' => 'Admin\DiemDTController@bangDiemgiuaky']);
    Route::post('danh-sach-thi2/{id}', ['as' => 'ad.bangDiemcuoiky2', 'uses' => 'Admin\DiemDTController@bangDiemcuoiky2']);
    Route::get('in-danh-sach-thi/{id}', ['as' => 'ad.inDSthi', 'uses' => 'Admin\DiemDTController@indsthi']);
    Route::get('rut-danh-sach-thi/{id}', ['as' => 'ad.rutDSthi', 'uses' => 'Admin\DiemDTController@rutdanhsach']);
    Route::get('xoa-danh-sach/{id}', ['as' => 'ad.xoathi', 'uses' => 'Admin\DiemDTController@xoadanhsach']);

    // ============================================================================
    // XET HOC VU & TOT NGHIEP (Refactored Groups)
    // ============================================================================

    // XET HOC VU
    Route::group(['prefix' => 'xet-hoc-vu'], function () {
        Route::get('lopSH', ['as' => 'ad.getlopSH', 'uses' => 'Admin\XethocvuController@getlopSH']);
        Route::get('ky-hoc/{id}', ['as' => 'ad.getKyhoc', 'uses' => 'Admin\XethocvuController@getKyhoc']);
        Route::get('nam-hoc/{id}', ['as' => 'ad.getNamhoc', 'uses' => 'Admin\XethocvuController@getNamhoc']);
        Route::post('canh-bao-hoc-vu', ['as' => 'ad.getdscanhbao', 'uses' => 'Admin\XethocvuController@getdscanhbao']);
        Route::get('tich-luy/{id}', ['as' => 'ad.getTichluy', 'uses' => 'Admin\XethocvuController@getTichluy']);
        Route::post('tich-luy-yeu', ['as' => 'ad.getdstlyeu', 'uses' => 'Admin\XethocvuController@getdstlyeu']);
        Route::post('update_ds', ['uses' => 'Admin\XethocvuController@update_ds']);
    });

    // XET TOT NGHIEP
    Route::group(['prefix' => 'xet-tot-nghiep'], function () {
        Route::get('danh-sach', ['as' => 'ad.getDanhsach', 'uses' => 'Admin\TotnghiepController@getDanhsach']);
        Route::get('ds-lop-SH', ['as' => 'ad.getDSLoptotnghiep', 'uses' => 'Admin\TotnghiepController@getDSLoptotnghiep']);
        Route::get('check-sotc/{id}', ['as' => 'ad.getCheckTC', 'uses' => 'Admin\TotnghiepController@getCheckTC']);
        Route::get('check-sotc-chitiet/{id}-{bb}-{bbcs}-{cs}-{bbcn}-{cn}-{tn}', ['as' => 'ad.getCheckTCChitiet', 'uses' => 'Admin\TotnghiepController@getCheckTCChitiet']);
        Route::get('chung-chi/{id}', ['as' => 'ad.chungchi', 'uses' => 'Admin\TotnghiepController@getchungchi']);
        Route::get('chung-chi-excel/{id}', ['as' => 'ad.chungchi2', 'uses' => 'Admin\TotnghiepController@getchungchi2']);
        Route::post('ad_save_chungchi', ['uses' => 'Admin\TotnghiepController@ad_save_chungchi']);
        Route::post('update_ds', ['uses' => 'Admin\TotnghiepController@update_ds']);
        Route::get('bang_diem/{id}', ['as' => 'ad.bangdiemsv', 'uses' => 'Admin\TotnghiepController@bangdiemsv']);
    });

    // ============================================================================
    // GVCN & LOP SINH HOAT
    // ============================================================================

    // GVCN
    Route::get('gvcn', ['as' => 'ad.getGVCN', 'uses' => 'Admin\GVCNController@getAdGVCN']);
    Route::get('gvcn/{id}', ['as' => 'ad.getDSSVLSH', 'uses' => 'Admin\GVCNController@getAdDSSVLSH']);
    Route::get('chi-tiet/{id}', ['as' => 'ad.getChitiet', 'uses' => 'Admin\GVCNController@getChitiet']);
    Route::get('danh-sach-sv/{id}', ['as' => 'ad.getDSSV', 'uses' => 'Admin\GVCNController@getDSSV']);
    Route::get('diem/{id}', ['as' => 'ad.getdiem', 'uses' => 'Admin\GVCNController@getAdDiem']);
    Route::get('diem/{id}/{emailsv}', ['as' => 'ad.gvcn.getdiem', 'uses' => 'Admin\GVCNController@getAdDiem']);

    // LOPSINHHOAT
    Route::group(['prefix' => 'lopsh'], function () {
        Route::get('danhsach', ['as' => 'ad.dslopsh', 'uses' => 'LopsinhhoatController@dslopsh']);
        Route::get('them', ['as' => 'ad.themlopsh', 'uses' => 'LopsinhhoatController@themlopsh']);
        Route::post('them', ['as' => 'ad.postthemlopsh', 'uses' => 'LopsinhhoatController@postthemlopsh']);
        Route::get('sua/{id}', ['as' => 'ad.editlopsh', 'uses' => 'LopsinhhoatController@editlopsh']);
        Route::post('sua/{id}', ['as' => 'ad.posteditlopsh', 'uses' => 'LopsinhhoatController@posteditlopsh']);
    });

    // HOCVU (Legacy)
    Route::group(['prefix' => 'lop-hoc-phan'], function () {
        Route::get('sv-lop-hoc-phan', ['as' => 'ad.dssvlhp', 'uses' => 'HocvuController@dssvlhp']);
        Route::post('get_ajax_dssvlhp', ['uses' => 'HocvuController@get_ajax_dssvlhp']);
        Route::get('excelds', ['as' => 'ad.excelds', 'uses' => 'HocvuController@excelds']);
    });

    Route::group(['prefix' => 'cms'], function () {
        Route::get('/list', 'Admin\CmsController@getList')->name('ad.cms.get.list');
        Route::post('/list', 'Admin\CmsController@postList')->name('ad.cms.post.list');
        Route::get('/create', 'Admin\CmsController@getCreate')->name('ad.cms.get.create');
        Route::post('/create', 'Admin\CmsController@postCreate')->name('ad.cms.post.create');
        Route::get('/edit/{id}', 'Admin\CmsController@getEdit')->name('ad.cms.get.edit');
        Route::post('/edit/{id}', 'Admin\CmsController@postEdit')->name('ad.cms.post.edit');
        Route::get('/delete/{id}', 'Admin\CmsController@getDelete')->name('ad.cms.get.delete');
        Route::post('/upload-image', 'Admin\CmsController@uploadImage')->name('ad.cms.post.upload_image');
    });

    // DONVI
    Route::group(['prefix' => 'donvi'], function () {
        Route::get('danhsach', ['as' => 'ad.dsdonvi', 'uses' => 'DonviController@dsdonvi']);
        Route::get('them', ['as' => 'ad.themdonvi', 'uses' => 'DonviController@themdonvi']);
        Route::post('them', ['as' => 'ad.postthemdonvi', 'uses' => 'DonviController@postthemdonvi']);
        Route::get('sua/{id}', ['as' => 'ad.editdonvi', 'uses' => 'DonviController@editdonvi']);
        Route::post('sua/{id}', ['as' => 'ad.posteditdonvi', 'uses' => 'DonviController@posteditdonvi']);
        Route::get('vohieuhoa/{id}', ['as' => 'ad.getDVDelete', 'uses' => 'DonviController@getDVDelete']);
        Route::get('thongke/{id}', ['as' => 'ad.getThongKe', 'uses' => 'DonviController@getThongKe']);
    });

    // CHUC NANG NHIEM VU (GiangvienController - Function/Role Management)
    Route::group(['prefix' => 'chucnang'], function () {
        Route::get('danhsach', ['as' => 'ad.getchucnangnhiemvu', 'uses' => 'Admin\GiangvienController@getchucnang']);
        Route::get('danhsach/{slug}', ['as' => 'ad.getchucnangnhiemvuphong', 'uses' => 'Admin\GiangvienController@getchucnangphong']);
        Route::get('them/{id}', ['as' => 'ad.themchucnangnhiemvu', 'uses' => 'Admin\GiangvienController@themchucnangnhiemvu']);
        Route::post('them/{id}', ['as' => 'ad.postchucnangnhiemvu', 'uses' => 'Admin\GiangvienController@postchucnangnhiemvu']);
        Route::get('sua/{id}', ['as' => 'ad.editchucnangnhiemvu', 'uses' => 'Admin\GiangvienController@editchucnangnhiemvu']);
        Route::post('sua/{id}', ['as' => 'ad.posteditchucnangnhiemvu', 'uses' => 'Admin\GiangvienController@posteditchucnangnhiemvu']);
    });

    //PHONG HOC - Refactored Batch 5
    Route::group(['prefix' => 'phong-hoc'], function () {
        Route::get('dashboard', ['as' => 'ad.csvc.dashboard', 'uses' => 'CSVC\PhongHocController@dashboard']);
        Route::get('thongke', ['as' => 'ad.dsphonghoc', 'uses' => 'CSVC\PhongHocController@thongke']);
        Route::get('danhsach/{id?}', ['as' => 'ad.dsphong', 'uses' => 'CSVC\PhongHocController@danhsach']);
        Route::get('danhsach-hienthi/{id}', ['as' => 'ad.dsphongHienThi', 'uses' => 'CSVC\PhongHocController@danhsachHienThi']);

        Route::get('danh-muc-thiet-bi', ['as' => 'ad.danhmucthietbi', 'uses' => 'CSVC\ThietBiController@danhmuc']);

        Route::get('phan-hoi', ['as' => 'ad.csvc.phanHoiList', 'uses' => 'CSVC\PhongHocController@phanHoiList']);
        Route::post('phan-hoi', ['as' => 'ad.csvc.storePhanHoi', 'uses' => 'CSVC\PhongHocController@storePhanHoi']);
    });

    //QUAN LY PHONG
    Route::group(['prefix' => 'quan-ly-phong'], function () {
        Route::get('/', ['as' => 'ad.phong.index', 'uses' => 'Admin\PhongController@index']);
        Route::get('/them', ['as' => 'ad.phong.create', 'uses' => 'Admin\PhongController@create']);
        Route::post('/them', ['as' => 'ad.phong.store', 'uses' => 'Admin\PhongController@store']);
        Route::get('/sua/{id}', ['as' => 'ad.phong.edit', 'uses' => 'Admin\PhongController@edit']);
        Route::post('/sua/{id}', ['as' => 'ad.phong.update', 'uses' => 'Admin\PhongController@update']);
        Route::delete('/xoa/{id}', ['as' => 'ad.phong.destroy', 'uses' => 'Admin\PhongController@destroy']);
        Route::get('/loai-phong', ['as' => 'ad.phong.loaiPhongList', 'uses' => 'Admin\PhongController@loaiPhongList']);
        Route::post('/loai-phong', ['as' => 'ad.phong.storeLoaiPhong', 'uses' => 'Admin\PhongController@storeLoaiPhong']);
    });

    //HOCPHI & THIET LAP - Refactored Batch 5
    Route::group(['prefix' => 'hoc-phi'], function () {
        Route::get('', ['as' => 'ad.getForm', 'uses' => 'TaiVu\HocphiController@getForm']);
        Route::get('sinhvien', ['as' => 'ad.getHPSV', 'uses' => 'TaiVu\HocphiController@getHPSV']);
        Route::get('tra-cuu-bien-lai', ['as' => 'ad.getBienLai', 'uses' => 'TaiVu\HocphiController@getBienLai']);
        Route::get('thuhocphi', ['as' => 'ad.postThuHocPhi', 'uses' => 'TaiVu\HocphiController@postThuHocPhi']);
        // BankController routes remain in legacy for now
        // Route::get('thuhocphi_agri', ['as' => 'ad.thuhocphi_agri', 'uses' => 'TaiVu\BankController@postThuHocPhiAgri']);

        Route::get('xuathoadon', ['as' => 'ad.getXuatHoaDon', 'uses' => 'TaiVu\HocphiController@getXuatHoaDon']);
        Route::post('xuathoadon', ['as' => 'ad.postXuatHoaDon', 'uses' => 'TaiVu\HocphiController@postXuatHoaDon']);
        Route::get('suahoadon', ['as' => 'ad.getSuaHoaDon', 'uses' => 'TaiVu\HocphiController@getSuaHoaDon']);
        Route::get('xuathoadonkhac', ['as' => 'ad.getXuatHoaDonKhac', 'uses' => 'TaiVu\HocphiController@postXuatHoaDonKhac']);

        Route::post('updatehoadon', ['as' => 'ad.postSuaHoaDon', 'uses' => 'TaiVu\HocphiController@postSuaHoaDon']);
        Route::get('thongke', ['as' => 'ad.getHPThongKe', 'uses' => 'TaiVu\HocphiController@getHPThongKe']);
        Route::get('thongkeHocMoi', ['as' => 'ad.getHPThongKeHocMoi', 'uses' => 'TaiVu\HocphiController@getHPThongKeHocMoi']);
        Route::get('thongkeHocLai', ['as' => 'ad.getHPThongKeHocLai', 'uses' => 'TaiVu\HocphiController@getHPThongKeHocLai']);
        Route::get('thongkeGDQP', ['as' => 'ad.getHPThongKeGDQP', 'uses' => 'TaiVu\HocphiController@getHPThongKeGDQP']);
        Route::get('thongkeBHYT', ['as' => 'ad.getHPThongKeBHYT', 'uses' => 'TaiVu\HocphiController@getHPThongKeBHYT']);
        Route::get('thongkeGDTC', ['as' => 'ad.getHPThongKeGDTC', 'uses' => 'TaiVu\HocphiController@getHPThongKeGDTC']);

        Route::get('thongkeTuyenSinhRieng', ['as' => 'ad.getTuyenSinhRieng', 'uses' => 'TaiVu\HocphiController@getTuyenSinhRieng']);
        Route::get('thongkeMienGiamHocPhi', ['as' => 'ad.getMienGiamHocPhi', 'uses' => 'TaiVu\HocphiController@getThongKeMienGiam']);
        Route::get('getGiam', ['as' => 'ad.getGiam', 'uses' => 'TaiVu\HocphiController@getGiam']);
        Route::get('thongkeGiaHanHocPhi', ['as' => 'ad.getMienGiamGiaHan', 'uses' => 'TaiVu\HocphiController@getThongKeGiaHan']);

        Route::get('xoaGiaHanHocPhi', ['as' => 'ad.getxoaGiamGiaHan', 'uses' => 'TaiVu\HocphiController@getXoaGiaHan']);
        Route::get('themGiaHanHocPhi', ['as' => 'ad.getthemGiamGiaHan', 'uses' => 'TaiVu\HocphiController@getThemXoaGiaHan']);

        // New gia hạn import page with tabs (single + batch CSV)
        Route::get('them-gia-han', ['as' => 'ad.getThemGiaHan', 'uses' => 'TaiVu\HocphiController@getThemGiaHan']);
        Route::post('them-gia-han', ['as' => 'ad.postThemGiaHanSingle', 'uses' => 'TaiVu\HocphiController@postThemGiaHanSingle']);
        Route::post('them-gia-han-batch', ['as' => 'ad.postThemGiaHanBatch', 'uses' => 'TaiVu\HocphiController@postThemGiaHanBatch']);
        Route::get('them-gia-han-check-sv', ['as' => 'ad.postThemGiaHanCheckSV', 'uses' => 'TaiVu\HocphiController@checkSVExists']);

        Route::get('thongkeHPTrucTrac', ['as' => 'ad.thongkeHPTrucTrac', 'uses' => 'TaiVu\HocphiController@thongkeHPTrucTrac']);
        Route::get('thongkeHPTrucTrac2', ['as' => 'ad.thongkeHPTrucTrac2', 'uses' => 'TaiVu\HocphiController@thongkeHPTrucTrac2']);
        Route::get('khacPhucTrucTrac', ['as' => 'ad.khacPhucTrucTrac', 'uses' => 'TaiVu\HocphiController@khacPhucTrucTrac']);
        Route::get('thongkeNoHP', ['as' => 'ad.thongkeNoHP', 'uses' => 'TaiVu\HocphiController@thongkeNoHP']);
        Route::get('thongkeNoHPExcel', ['as' => 'ad.thongkeNoHPExcel', 'uses' => 'TaiVu\HocphiController@thongkeNoHP_Excel']);
        Route::get('luu_cache', ['as' => 'ad.luu_cache_hocphi', 'uses' => 'TaiVu\HocphiController@cacheNo']);
        Route::get('ajax_cache', ['as' => 'ad.ajax_luu_cache_hocphi', 'uses' => 'TaiVu\HocphiController@ajaxCacheNo']);

        Route::get('nohocphi', ['as' => 'ad.getNoHocPhi', 'uses' => 'TaiVu\HocphiController@getNoHocPhi']);
        Route::get('notong', ['as' => 'ad.getNoHocPhiTong', 'uses' => 'TaiVu\HocphiController@getNoHocPhiTong']);
        Route::get('notongsv', ['as' => 'ad.getNoHocPhiTongSV', 'uses' => 'TaiVu\HocphiController@getNoHocPhiTongSV']);
        Route::post('camthihocphi', ['as' => 'ad.postCamThiDoHocPhi', 'uses' => 'TaiVu\HocphiController@postCamThiDoHocPhi']);
        Route::get('xoahoadon', ['as' => 'ad.getXoaHoaDon', 'uses' => 'TaiVu\HocphiController@xoaHoaDon']);

        Route::get('kiemtratructrac', ['as' => 'ad.getTrucTrac', 'uses' => 'TaiVu\HocphiController@kiemtratructrac']);
        Route::get('kiemtratructrac_all', ['as' => 'ad.getTrucTracAll', 'uses' => 'TaiVu\HocphiController@kiemtratructrac_all']);

        //CAP NHAT DON GIA - ThietLapController
        Route::get('capnhat_dongia', ['as' => 'ad.capnhat_dongia', 'uses' => 'TaiVu\ThietLapController@capnhatDongia']);
        Route::get('thoigiannop', ['as' => 'ad.getThietLap', 'uses' => 'TaiVu\ThietLapController@getThietLap']);
        Route::post('thoigiannop', ['as' => 'ad.postThietLap', 'uses' => 'TaiVu\ThietLapController@postThietLap']);

        Route::get('xemdongia_ds/{id_khoahoc}-{linhvuc}', ['as' => 'ad.getDonGiaDS', 'uses' => 'TaiVu\ThietLapController@xemdongiaDS']);
        Route::get('xemdongia_hinhthuc', ['as' => 'ad.getDonGiaHinhThuc', 'uses' => 'TaiVu\ThietLapController@xemdongiaHinhThuc']);
        Route::get('xemdongia_khoahoc', ['as' => 'ad.getDonGiaKhoaHoc', 'uses' => 'TaiVu\ThietLapController@xemdongiaKhoaHoc']);
        Route::get('xemdongia', ['as' => 'ad.getDonGia', 'uses' => 'TaiVu\ThietLapController@xemdongia']);

        Route::get('updategiam/{id}', ['as' => 'ad.updategiam', 'uses' => 'TaiVu\ThietLapController@updateGiam']);
        Route::get('updategiam2/{id}', ['as' => 'ad.updategiam2', 'uses' => 'TaiVu\ThietLapController@updateGiam2']);
    });

    //THOI KHOA BIEU - Refactored Batch 6
    Route::get('thoi-khoa-bieu', ['as' => 'ad.getTKBToanKhoa', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBToanKhoa']);
    Route::get('lich-gap-lop-chu-nhiem', ['as' => 'ad.getTKBGVCN', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBLopChuNhiem']);
    Route::get('lich-seminar', ['as' => 'ad.getTKBSeminar', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBSeminar']);
    Route::get('thoi-khoa-bieu-gv', ['as' => 'ad.getTKBGV', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBGV']);
    Route::get('thoi-khoa-bieu-nmn', ['as' => 'ad.getTKBNMN', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBNMN']);
    Route::get('noi-dung-giang-day/{id}', ['as' => 'ad.getNoiDungGiangDay', 'uses' => 'Admin\ThoiKhoaBieuController@getNoiDungGiangDay']);
    Route::get('tinh-hinh-su-dung-phong-may', ['as' => 'ad.getTinhHinhPhongMay', 'uses' => 'Admin\ThoiKhoaBieuController@getTinhHinhPhongMay']);

    //KHAO SAT & MAU KHAO SAT - Refactored Batch 6
    Route::group(['prefix' => 'khao-sat'], function () {
        Route::get('/thongkeHocGhep', 'Admin\KhaoSatController@getThongKeHocGhep')->name('ad.khaosat.getThongKeHocGhep');
        Route::get('/thongkeHocGhep/{id}', 'Admin\KhaoSatController@getThongKeHocGhepChiTiet')->name('ad.khaosat.getThongKeHocGhepChiTiet');
        Route::get('/thongkeMoLop', 'Admin\KhaoSatController@getThongKeMoLop')->name('ad.khaosat.getThongKeMoLop');

        Route::get('/thongkeMoLop2', 'Admin\KhaoSatController@getThongKeMoLop2')->name('ad.khaosat.getThongKeMoLop2');
        Route::get('/thongKeLopHocPhan', 'Admin\KhaoSatController@thongKeLopHocPhan')->name('ad.khaosat.thongKeLopHocPhan');
        Route::get('/thongKeLopHocPhanChiTiet', 'Admin\KhaoSatController@thongKeLopHocPhanChiTiet')->name('ad.khaosat.thongKeLopHocPhanChiTiet');
        Route::get('/thongKeLopHocPhanChiTiet2', 'Admin\KhaoSatController@thongKeLopHocPhanChiTiet2')->name('ad.khaosat.thongKeLopHocPhanChiTiet2');
        Route::get('/thongKeLopHocPhanChiTiet3', 'Admin\KhaoSatController@thongKeLopHocPhanChiTiet3')->name('ad.khaosat.thongKeLopHocPhanChiTiet3');
        Route::get('/thongKeLopHocPhanAdminChiTiet', 'Admin\KhaoSatController@thongKeLopHocPhanAdminChiTiet')->name('ad.khaosat.thongKeLopHocPhanAdminChiTiet');

        Route::get('khao-sat-hoc-phan', ['as' => 'ad.getKhaoSatLHP', 'uses' => 'Admin\KhaoSatController@getKhaoSatLHP']);
        Route::get('khao-sat-hoc-phan-chi-tiet', ['as' => 'ad.getKhaoSatLHPChiTiet', 'uses' => 'Admin\KhaoSatController@getKhaoSatLHPChiTiet']);

        Route::get('thong-ke-khao-sat-viec-lam', ['as' => 'ad.thongkekhaosatvieclam', 'uses' => 'Admin\KhaoSatController@adthongkeKhaosatvieclam']);
        Route::get('/thong-ke-khai-bao-y-te', ['as' => 'ad.getKhaiBaoYTe', 'uses' => 'Admin\KhaoSatController@getKhaiBaoYTe']);

        Route::get('/list', 'Admin\KhaoSatController@getList')->name('ad.khaosat.get.list');
        Route::post('/list', 'Admin\KhaoSatController@postList')->name('ad.khaosat.post.list');
        Route::get('/create', 'Admin\KhaoSatController@getCreate')->name('ad.khaosat.get.create');
        Route::post('/create', 'Admin\KhaoSatController@postCreate')->name('ad.khaosat.post.create');
        Route::get('/edit/{id}', 'Admin\KhaoSatController@getEdit')->name('ad.khaosat.get.edit');
        Route::post('/edit/{id}', 'Admin\KhaoSatController@postEdit')->name('ad.khaosat.post.edit');
        Route::get('/delete/{id}', 'Admin\KhaoSatController@getDelete')->name('ad.khaosat.get.delete');

        Route::get('danh-sach-masv/{id}', ['as' => 'ad.getDSKhaoSatMaSV', 'uses' => 'Admin\KhaoSatController@getDSMaSV']);
        Route::get('danh-sach-yeu-cau-excel/{id}', ['as' => 'ad.danhSachLopExcel', 'uses' => 'Admin\KhaoSatController@danhsachlopExcel']);
        Route::get('bat-trang-thai/{id}', ['as' => 'ad.batTrangThaiKhaoSat', 'uses' => 'Admin\KhaoSatController@batTrangThaiKhaoSat']);
        Route::get('tim-thoi-gian/{id}', ['as' => 'ad.getTimThoiGian', 'uses' => 'Admin\KhaoSatController@getTimThoiGian']);

        Route::get('danh-sach-mau', 'Admin\MauKhaoSatController@danhSachMau')->name('admin.khaosat.danhsachmau');
        Route::get('tao-mau', 'Admin\MauKhaoSatController@taoKhaoSat')->name('admin.khaosat.taokhaosat');
        Route::post('tao-mau', 'Admin\MauKhaoSatController@taoKhaoSatPost')->name('admin.khaosat.taokhaosat.post');
        Route::get('sua-mau/{id}', 'Admin\MauKhaoSatController@suaKhaoSat')->name('admin.khaosat.suakhaosat');
        Route::post('sua-mau/{id}', 'Admin\MauKhaoSatController@suaKhaoSatPost')->name('admin.khaosat.suakhaosat.post');
        Route::get('xoa-mau/{id}', 'Admin\MauKhaoSatController@getXoaKhaoSat')->name('admin.khaosat.xoakhaosat');
        Route::get('bao-cao/{id}', 'Admin\MauKhaoSatController@getBaoCao')->name('admin.khaosat.baocao');
        Route::get('bao-cao2/{id}', 'Admin\MauKhaoSatController@getBaoCao2')->name('admin.khaosat.baocao2');
    });

    //GIO GIANG - Refactored Batch 6
    Route::get('thong-ke-gio-giang', ['as' => 'ad.thongKeGioGiang', 'uses' => 'GV\GioGiangController@gioGiangAdmin']);
    Route::get('thong-ke-giang-vien', ['as' => 'ad.thongKeGiangVien', 'uses' => 'GV\GioGiangController@getGiangVien']);

    //DIEM DANH - Refactored Batch 6
    Route::get('tuan-diem-danh', ['as' => 'ad.getTuandiemdanh', 'uses' => 'Admin\DiemdanhController@getTuandiemdanh']);

    // ============================================================================
    // LEGACY ADMIN ROUTES (Not Yet Refactored)
    // ============================================================================

    //DANG KY CHUYEN NGANH
    Route::get('thong-ke-dang-ky-chuyen-nganh', ['as' => 'ad.thongkedangkychuyennganh', 'uses' => 'SV\DangKyChuyenNganhController@thongkedangkychuyennganh']);
    Route::get('xuat-dang-ky-chuyen-nganh', ['as' => 'ad.xuatdangkychuyennganh', 'uses' => 'SV\DangKyChuyenNganhController@xuatdangkychuyennganh']);
    Route::get('thong-ke-dang-ky-ky-su-toan-cau', ['as' => 'ad.thongkedangkytoancau', 'uses' => 'SV\DangKyChuyenNganhController@thongkedangkychuyennganhGCP']);

    //THOI KHOA BIEU
    Route::get('thoi-khoa-bieu', ['as' => 'ad.getTKBToanKhoa', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBToanKhoa']);
    Route::get('lich-gap-lop-chu-nhiem', ['as' => 'ad.getTKBGVCN', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBLopChuNhiem']);
    Route::get('lich-seminar', ['as' => 'ad.getTKBSeminar', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBSeminar']);
    Route::get('thoi-khoa-bieu-gv', ['as' => 'ad.getTKBGV', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBGV']);
    Route::get('thoi-khoa-bieu-nmn', ['as' => 'ad.getTKBNMN', 'uses' => 'Admin\ThoiKhoaBieuController@getTKBNMN']);
    Route::get('noi-dung-giang-day/{id}', ['as' => 'ad.getNoiDungGiangDay', 'uses' => 'Admin\ThoiKhoaBieuController@getNoiDungGiangDay']);

    //CO SO VAT CHAT
    Route::get('tinh-hinh-su-dung-phong-may', ['as' => 'ad.getTinhHinhPhongMay', 'uses' => 'Admin\ThoiKhoaBieuController@getTinhHinhPhongMay']);

    Route::get('diem-danh/{id}', ['as' => 'ad.getDiemdanh', 'uses' => 'Admin\LophocphanController@getDiemdanh']);
    Route::get('diemdanh/{masv}', ['as' => 'ad.getDiemdanhSV', 'uses' => 'Admin\LophocphanController@getDiemdanhSV']);
    Route::get('lhp-diem-danh', ['as' => 'ad.getDSLopHPDiemdanh', 'uses' => 'Admin\LophocphanController@getDSLopHPDiemdanh']);
    //
    // // API for class details (AJAX)
    Route::post('api/check-attendance', ['as' => 'ad.api.checkAttendance', 'uses' => 'Admin\ThoiKhoaBieuController@checkAttendanceStatus']);
    Route::get('danh-sach-lopHP-check', ['as' => 'ad.getDSLopHPCheck', 'uses' => 'Admin\LophocphanController@getDSLopHPCheck']);
    Route::get('danh-sach-lopHP-report', ['as' => 'ad.getDSLopHPReport', 'uses' => 'Admin\LophocphanController@getDSLopHPReport']);
    Route::get('danh-sach-lopHP-report2', ['as' => 'ad.getDSLopHPReport2', 'uses' => 'Admin\LophocphanController@getDSLopHPReport2']);
    Route::get('danh-sach-lopHPTiengAnh', ['as' => 'ad.getDSLopHPTiengAnh', 'uses' => 'Admin\LophocphanController@getDSLopTiengAnh']);
    Route::get('lopHPTiengAnh/{id}', ['as' => 'ad.getChoDiemLopHPTiengAnh', 'uses' => 'Admin\LophocphanController@chodiemDSLopTiengAnh']);
    Route::get('danh-sach-email/{id}', ['as' => 'ad.getDSEmail', 'uses' => 'Admin\LophocphanController@getDSEmail']);
    Route::get('danh-sach-email-public/{id}', ['as' => 'ad.getDSEmailPublic', 'uses' => 'Admin\LophocphanController@getDSEmailPublic']);
    Route::post('trong-so/{id}', ['as' => 'gv.postTrongso', 'uses' => 'Admin\LophocphanController@postTrongso']);
    Route::get('them-sinh-vien-lhp/{id}', ['as' => 'ad.themSinhvienLHP', 'uses' => 'Admin\LophocphanController@getThemSVLHP']);
    Route::post('them-sinh-vien-lhp/{id}', ['as' => 'ad.themPostSinhvienLHP', 'uses' => 'Admin\LophocphanController@postThemSVLHP']);

    //============================================
    // REFACTORED CONTROLLERS - CLEAN ARCHITECTURE
    // NOTE: These routes are now registered via web_refactored_admin.php (line 835)
    //============================================

    Route::group(['prefix' => 'lop-hoc-phan'], function () {
        // Route::get('them-lop-hp', ['as' => 'ad.getThemLopHP', 'uses' => 'Admin\LophocphanController@getAddLHP']);
        // Route::get('them-lop-hp-tkb', ['as' => 'ad.getThemLopHPTKB', 'uses' => 'Admin\LophocphanController@getAddLHPTKB']);
        // Route::get('them-lop-hp-tkb2', ['as' => 'ad.getThemLopHPTKB2', 'uses' => 'Admin\LophocphanController@getAddLHPTKB2']);
        // Route::get('them-lop-hp-tkb3', ['as' => 'ad.getThemLopHPTKB3', 'uses' => 'Admin\LophocphanController@getAddLHPTKB3']);
        //
        // Route::get('them-lop-hp-tkb-ajax', ['as' => 'ad.getThemLopHPTKBAjax', 'uses' => 'Admin\LophocphanController@getAddLHPTKB_ajax']);
        // Route::get('them-lop-hp-tkb-ajax2', ['as' => 'ad.getThemLopHPTKBAjax', 'uses' => 'Admin\LophocphanController@getAddLHPTKB_ajax2']);
        // Route::post('them-lop-hp', ['as' => 'ad.postThemLopHP', 'uses' => 'Admin\LophocphanController@postAddLHP']);
        // Route::get('sua-lop-hp/{id}', ['as' => 'ad.getSuaLopHP', 'uses' => 'Admin\LophocphanController@getEditLHP']);
        // Route::post('sua-lop-hp/{id}', ['as' => 'ad.postSuaLopHP', 'uses' => 'Admin\LophocphanController@postEditLHP']);
        // Route::get('ajax-lop-thuc-hanh/{id}', ['as' => 'ad.ajaxLopThucHanh', 'uses' => 'Admin\LophocphanController@ajaxLopThucHanh']);
        //
        // Route::get('them-muon-phong', ['as' => 'ad.getThemMuonPhong', 'uses' => 'Admin\LophocphanController@getAddMuonPhong']);
        // Route::post('them-muon-phong', ['as' => 'ad.postThemMuonPhong', 'uses' => 'Admin\LophocphanController@postAddMuonPhong']);
        // Route::get('sua-muon-phong/{id}', ['as' => 'ad.getSuaMuonPhong', 'uses' => 'Admin\LophocphanController@getEditMuonPhong']);
        // Route::post('sua-muon-phong/{id}', ['as' => 'ad.postSuaMuonPhong', 'uses' => 'Admin\LophocphanController@postEditMuonPhong']);

        Route::get('sv-lop-hoc-phan', ['as' => 'ad.dssvlhp', 'uses' => 'HocvuController@dssvlhp']);
        Route::post('get_ajax_dssvlhp', ['uses' => 'HocvuController@get_ajax_dssvlhp']);
        Route::get('excelds', ['as' => 'ad.excelds', 'uses' => 'HocvuController@excelds']);

        /*
    Route::get('them',['as'=>'ad.getAddLHP','uses' => 'HocvuController@getAddLHP']);
    Route::post('them', ['as'=>'ad.postAddLHP','uses' => 'HocvuController@postAddLHP']);
    Route::get('xoa/{id}',['as'=>'ad.getLHPDelete','uses'=>'HocvuController@getLHPDelete']);
    Route::get('sua/{id}',['as'=>'ad.getLHPEdit','uses'=>'HocvuController@getLHPEdit']);
    Route::post('sua/{id}',['as'=>'ad.postLHPEdit','uses'=>'HocvuController@postLHPEdit']);
        */
    });

    //KHUNG CHUONG TRINH
    Route::get('chuong-trinh-dao-tao', ['as' => 'ad.getChuongTrinhDaoTao', 'uses' => 'Admin\KhungChuongTrinhController@getChuongTrinhDaoTao']);
    Route::get('chuong-trinh-dao-tao/{id}.html', ['as' => 'ad.getKhungChuongTrinh', 'uses' => 'Admin\KhungChuongTrinhController@getKhung']);
    Route::get('chuong-trinh-dao-tao/khung-chuong-trinh/{id}.html', ['as' => 'ad.getKhungChuongTrinhChiTiet', 'uses' => 'Admin\KhungChuongTrinhController@getKhungChiTiet']);

    Route::group(['prefix' => 'quan-ly'], function () {
        //Thiet lap quan he hoc phan
        Route::get('/thiet-lap-moi-quan-he-hoc-phan/{id_khung}/{id_hocphan}', 'Admin\ThietLapQuanHeHocPhan@getThietLapMoiQuanHe');
        Route::get('add-moi-quan-he-hoc-phan', 'Admin\DeCuongAjax@add_moiquanhe_hocphan');
        Route::get('delete-moi-quan-he-hoc-phan', 'Admin\DeCuongAjax@delete_moiquanhe_hocphan');
        Route::get('load-moi-quan-he-hoc-phan', 'Admin\DeCuongAjax@load_moiquanhe_hocphan');

        //new

        //Quan ly chuong trinh dao tao
        Route::get('chuong-trinh-dao-tao/{id_khung}', 'Admin\KhungChuongTrinhController@quanly_chuongtrinhdaotao');
        Route::get('load-hoc-phan-khung-chuong-trinh', 'Admin\DeCuongAjax@load_hocphan_khungchuongtrinh');
        Route::get('load-hoc-phan-khung-chuong-trinh-theo-nhom-hoc-phan', 'Admin\DeCuongAjax@load_hocphan_khungchuongtrinh_theonhomhocphan');
        Route::post('get-hoc-phan-kcthp', 'Admin\DeCuongAjax@get_hocphan_kcthp');

        //Sua hoc phan khung chuong trinh
        Route::get('sua-hoc-phan-khung-chuong-trinh/{id_hocphan}/{id_khung}', 'Admin\KhungChuongTrinhController@getSuaHocPhanKhungChuongTrinh');
        Route::post('sua-hoc-phan-khung-chuong-trinh', 'Admin\KhungChuongTrinhController@postSuaHocPhanKhungChuongTrinh');

        //Them khoi luong kien thuc khung chuong trinh
        Route::get('them-khoi-luong-kien-thuc-khung-chuong-trinh/{id_hocphan}', 'Admin\KhungChuongTrinhController@getThemKhoiLuongKienThucKhungChuongTrinh');
        Route::get('load-list-khoi-luong-kien-thuc', 'Admin\DeCuongAjax@load_list_khoiluongkienthuc');
        Route::get('load-khoi-luong-kien-thuc-cua-khung', 'Admin\DeCuongAjax@load_khoiluongkienthuc_cuakhung');
        Route::get('add-khoi-luong-kien-thuc-cua-khung', 'Admin\DeCuongAjax@add_khoiluongkienthuc_cuakhung');
        Route::get('delete-khoi-luong-kien-thuc-cua-khung', 'Admin\DeCuongAjax@delete_khoiluongkienthuc_cuakhung');
        Route::get('cap-nhat-khoi-luong-kien-thuc-cua-khung', 'Admin\DeCuongAjax@capnhat_khoiluongkienthuc_cuakhung');

        Route::get('load-danh-sach-hoc-phan-khoi-luong-kien-thuc', 'Admin\DeCuongAjax@load_danhsachhocphan_khoiluongkienthuc');
        Route::get('load-danh-sach-hoc-phan-khoi-luong-kien-thuc-chuyen-nganh', 'Admin\DeCuongAjax@load_danhsachhocphan_khoiluongkienthucchuyennganh');
        Route::get('khoi-luong-kien-thuc-hoc-phan', 'Admin\DeCuongAjax@khoiluongkienthuc_hocphan');
        Route::get('sua-khoi-luong-kien-thuc-hoc-phan', 'Admin\DeCuongAjax@sua_khoiluongkienthuc_hocphan');
        Route::get('load-danh-sach-hoc-phan-chua-them-khoi-luong-kien-thuc', 'Admin\DeCuongAjax@load_danhsachhocphan_chuathem_khoiluongkienthuc');
        Route::get('load-them-khoi-luong-kien-thuc-chuyen-nganh-hoc-phan', 'Admin\DeCuongAjax@load_them_khoiluongkienthucchuyennganh_hocphan');
        Route::get('load-them-khoi-luong-kien-thuc-hoc-phan', 'Admin\DeCuongAjax@load_them_khoiluongkienthuc_hocphan');
        Route::get('them-khoi-luong-kien-thuc-hoc-phan', 'Admin\DeCuongAjax@them_khoiluongkienthuc_hocphan');

        //chuyennganh
        Route::get('them-khoi-luong-kien-thuc-chuyen-nganh-khung-chuong-trinh/{id_hocphan}', 'Admin\KhungChuongTrinhController@getThemKhoiLuongKienThucChuyenNganhKhungChuongTrinh');
        Route::get('load-khoi-luong-kien-thuc-chuyen-nganh-cua-khung', 'Admin\DeCuongAjax@load_khoiluongkienthucchuyennganh_cuakhung');
        Route::get('load-list-khoi-luong-kien-thuc-chuyen-nganh', 'Admin\DeCuongAjax@load_list_khoiluongkienthucchuyennganh');

        Route::post('them-khoi-luong-kien-thuc-chuyen-nganh', 'Admin\DeCuongAjax@them_khoiluongkienthucchuyennganh');

        Route::get('delete-khoi-luong-kien-thuc-chuyen-nganh', 'Admin\DeCuongAjax@delete_khoiluongkienthucchuyennganh');

        Route::get('khoi-luong-kien-thuc-chuyen-nganh', 'Admin\DeCuongAjax@khoiluongkienthuc_chuyennganh');
        Route::get('sua-khoi-luong-kien-thuc-chuyen-nganh', 'Admin\DeCuongAjax@sua_khoiluongkienthuc_chuyennganh');

        //Khung chuong trinh
        Route::get('khung-chuong-trinh/{id_khung}', 'Admin\KhungChuongTrinh@QuanLyKhungChuongTrinh');
        Route::get('get-modal-sua-de-cuong', 'Admin\KhungChuongTrinh@getModalSuaDeCuong');
        Route::get('get-modal-nhan-ban-de-cuong', 'Admin\KhungChuongTrinh@getModalNhanBanDeCuong');

        //De cuong chi tiet
        Route::get('them-moi-de-cuong/{id_hocphan}/{id_khung}', 'Admin\DeCuongChiTiet@getThemMoiDeCuong');
        Route::get('get-ten-hoc-phan-de-cuong', 'Admin\DeCuongChiTiet@getTenHocPhanDeCuong');
        Route::get('get-giang-vien-phu-trach-de-cuong', 'Admin\DeCuongChiTiet@getGiangVienPhuTrachDeCuong');
        Route::get('get-giang-vien-day-cung-de-cuong', 'Admin\DeCuongChiTiet@getGiangVienDayCungDeCuong');
        Route::get('chon-nganh-de-cuong', 'Admin\DeCuongChiTiet@chonNganhDeCuong');
        Route::post('them-moi-de-cuong', 'Admin\DeCuongChiTiet@postThemMoiDeCuong');
        Route::get('sua-de-cuong/{id_decuong}', 'Admin\DeCuongChiTiet@getSuaDeCuong');
        Route::post('sua-de-cuong/{id_decuong}', 'Admin\DeCuongChiTiet@postSuaDeCuong');

        //CLO
        Route::get('add-clo', 'Admin\DeCuongChiTiet@addclo');
        Route::get('edit-clo', 'Admin\DeCuongChiTiet@editclo');
        Route::get('delete-clo', 'Admin\DeCuongChiTiet@deleteclo');
        Route::get('load-clo', 'Admin\DeCuongChiTiet@loadclo');
        Route::get('add-moilienhe-clo-plo', 'Admin\DeCuongChiTiet@add_moilienhecloplo');
        Route::get('edit-moilienhe-clo-plo-cdr', 'Admin\DeCuongChiTiet@edit_moilienhecloplo_cdr');
        Route::get('edit-moilienhe-clo-plo-mucdo', 'Admin\DeCuongChiTiet@edit_moilienhecloplo_mucdo');
        Route::get('delete-moilienhe-clo-plo', 'Admin\DeCuongChiTiet@delete_moilienhecloplo');

        //De cuong chi tiet moi
        Route::get('them-moi-de-cuong-moi/{id_hocphan}/{id_khung}', 'Admin\DeCuongChiTiet@getThemMoiDeCuongMoi');
        Route::get('chon-nganh-de-cuong-moi', 'Admin\DeCuongChiTiet@chonNganhDeCuongMoi');
        Route::get('add-moilienhe-clo-pi', 'Admin\DeCuongChiTiet@add_moilienheclopi');
        Route::get('delete-moilienhe-clo-pi', 'Admin\DeCuongChiTiet@delete_moilienheclopi');
        Route::get('edit-moilienhe-clo-pi-cdr', 'Admin\DeCuongChiTiet@edit_moilienheclopi_cdr');
        Route::get('edit-moilienhe-clo-pi-mucdo', 'Admin\DeCuongChiTiet@edit_moilienheclopi_mucdo');
        Route::get('sua-de-cuong-moi/{id_decuong}', 'Admin\DeCuongChiTiet@getSuaDeCuongMoi');

        //PO
        Route::get('quan-ly-po/{id_nganh}', 'Admin\DeCuongChiTiet@getQuanLyPO');
        Route::get('load-po', 'Admin\DeCuongChiTiet@getLoadPO');
        Route::get('them-po', 'Admin\DeCuongChiTiet@getThemPO');
        Route::get('load-sua-po', 'Admin\DeCuongChiTiet@getLoadSuaPO');
        Route::get('sua-po', 'Admin\DeCuongChiTiet@getSuaPO');
        Route::get('xoa-po', 'Admin\DeCuongChiTiet@getXoaPO');

        Route::get('load-moilienhe-po-plo', 'Admin\DeCuongChiTiet@getLoadMoiLienHePoPlo');
        Route::get('them-moilienhe-po-plo', 'Admin\DeCuongChiTiet@getThemMoiLienHePoPlo');
        Route::get('sua-moilienhe-po-plo', 'Admin\DeCuongChiTiet@getSuaMoiLienHePoPlo');
        Route::get('xoa-moilienhe-po-plo', 'Admin\DeCuongChiTiet@getXoaMoiLienHePoPlo');

        //PLO
        Route::get('quan-ly-pdf/{id_nganh}', 'Admin\DeCuongChiTiet@getQuanLyPDF');
        Route::get('quan-ly-plo/{id_nganh}', 'Admin\DeCuongChiTiet@getQuanLyPLO');
        Route::post('quan-ly-pdf/{id_nganh}', 'Admin\DeCuongChiTiet@postQuanLyPLO');
        Route::get('load-plo', 'Admin\DeCuongChiTiet@getLoadPLO');
        Route::get('them-plo', 'Admin\DeCuongChiTiet@getThemPLO');
        Route::get('load-sua-plo', 'Admin\DeCuongChiTiet@getLoadSuaPLO');
        Route::get('sua-plo', 'Admin\DeCuongChiTiet@getSuaPLO');
        Route::get('xoa-plo', 'Admin\DeCuongChiTiet@getXoaPLO');
        Route::get('check-xoa-plo', 'Admin\DeCuongChiTiet@getCheckXoaPLO');

        //PI
        Route::get('load-pi', 'Admin\DeCuongChiTiet@getLoadPI');
        Route::get('them-pi', 'Admin\DeCuongChiTiet@getThemPI');
        Route::get('load-sua-pi', 'Admin\DeCuongChiTiet@getLoadSuaPI');
        Route::get('sua-pi', 'Admin\DeCuongChiTiet@getSuaPI');
        Route::get('xoa-pi', 'Admin\DeCuongChiTiet@getXoaPI');

        //Danh gia hoc phan De cuong
        Route::get('them-danh-gia-hoc-phan/{id_decuong}', 'Admin\DeCuongChiTiet@getThemDanhGiaHocPhan');
        Route::post('them-danh-gia-hoc-phan/{id_decuong}', 'Admin\DeCuongChiTiet@postThemDanhGiaHocPhan');
        Route::get('sua-danh-gia-hoc-phan/{id_decuong}', 'Admin\DeCuongChiTiet@getSuaDanhGiaHocPhan');
        Route::post('sua-danh-gia-hoc-phan/{id_decuong}', 'Admin\DeCuongChiTiet@postSuaDanhGiaHocPhan');

        Route::get('them-ke-hoach-giang-day/{id_decuong}', 'Admin\DeCuongChiTiet@getThemKeHoachGiangDay');
        Route::post('them-ke-hoach-giang-day/{id_decuong}', 'Admin\DeCuongChiTiet@postThemKeHoachGiangDay');
        Route::get('sua-ke-hoach-giang-day/{id_decuong}', 'Admin\DeCuongChiTiet@getSuaKeHoachGiangDay');
        Route::post('sua-ke-hoach-giang-day/{id_decuong}', 'Admin\DeCuongChiTiet@postSuaKeHoachGiangDay');

        //Chinh sua nhan ban de cuong
        Route::get('nhan-ban-de-cuong/{id_decuong}/{id_khung}', 'Admin\DeCuongChiTiet@getNhanBanDeCuong');
        Route::post('nhan-ban-de-cuong', 'Admin\DeCuongChiTiet@postNhanBanDeCuong');

        //Chinh sua nhan ban de cuong moi
        Route::get('nhan-ban-de-cuong-moi/{id_decuong}/{id_khung}', 'Admin\DeCuongChiTiet@getNhanBanDeCuongMoi');

        //Xoa de cuong
        Route::get('xoa-de-cuong/{id_decuong}', 'Admin\DeCuongChiTiet@xoaDeCuong');

        //Xem de cuong
        Route::get('xem-de-cuong/{id_decuong}', 'Admin\DeCuongChiTiet@xemDeCuong');
        Route::get('xem-de-cuong-moi/{id_decuong}', 'Admin\DeCuongChiTiet@xemDeCuongMoi');

        Route::get('ma-tran-lien-ket-plo-pi-hp/{id_khung}', 'Admin\DeCuongChiTiet@getMaTranLienKetPloPiHp');
        Route::get('ma-tran-lien-ket-plo-pi-clo/{id_khung}/{id_hocphan}', 'Admin\DeCuongChiTiet@getMaTranLienKetPloPiClo');
        Route::get('ma-tran-lien-ket-po-plo/{id_khung}', 'Admin\DeCuongChiTiet@getMaTranLienKetPoPlo');

        //Khung chuong trinh
        Route::get('them-khung-chuong-trinh', 'Admin\DeCuongChiTiet@getThemKhungChuongTrinh');
        Route::post('them-khung-chuong-trinh', 'Admin\DeCuongChiTiet@postThemKhungChuongTrinh');

        Route::get('sua-khung-chuong-trinh/{id_khung}', 'Admin\DeCuongChiTiet@getSuaKhungChuongTrinh');
        Route::post('sua-khung-chuong-trinh/{id_khung}', 'Admin\DeCuongChiTiet@postSuaKhungChuongTrinh');

        Route::get('nhan-ban-khung-chuong-trinh/{id_khung}', 'Admin\DeCuongChiTiet@getNhanBanKhungChuongTrinh');

        Route::get('check-tiep-tuc-sao-chep-cac-hang-muc-khung-chuong-trinh', 'Admin\KhungChuongTrinhController@getTiepTucSaoChepCacHangMucKhungChuongTrinh');
        Route::get('tien-hanh-sao-chep-cac-hang-muc-khung-chuong-trinh', 'Admin\KhungChuongTrinhController@getTienHanhSaoChepCacHangMucKhungChuongTrinh');

        Route::get('xoa-noi-dung-ctdt', 'Admin\KhungChuongTrinhController@getXoaNoiDungCTDT');

        Route::get('xoa-ctdt', 'Admin\KhungChuongTrinhController@getXoaCTDT');
    });

    // NOTE: ELEARNING routes already defined above (lines ~1223-1230). Duplicate block removed.
    // NOTE: DKTC routes already defined above (lines ~1063-1116). Duplicate block removed.

    // NOTE: LOP HOC PHAN DO AN block removed here because it is a duplicate of the one around line 1170.

    //DIEM DANH - REFACTORED
    Route::get('tuan-diem-danh', ['as' => 'ad.getTuandiemdanh', 'uses' => 'Admin\DiemdanhController@getTuandiemdanh']);

    //IN DS THI
    Route::get('chonbangdiem/{id}', ['as' => 'ad.chonbangdiem', 'uses' => 'Admin\DiemDTController@xuatDanhsachthi']);
    Route::get('chonbangdiem2/{id}', ['as' => 'ad.chonbangdiem2', 'uses' => 'Admin\DiemDTController@xuatDanhsachthi2']);
    Route::post('danh-sach-thi/{id}', ['as' => 'ad.bangDiemgiuaky', 'uses' => 'Admin\DiemDTController@bangDiemgiuaky']);
    Route::post('danh-sach-thi2/{id}', ['as' => 'ad.bangDiemcuoiky2', 'uses' => 'Admin\DiemDTController@bangDiemcuoiky2']);
    // NOTE: Duplicate or disabled routes removed.
    Route::get('phieu-dang-ky-khoi-luong/{masv}', ['as' => 'ad.getPhieu', 'uses' => 'Admin\LophocphanController@getPhieu']);
    Route::get('phieu-dang-ky-lop-sinh-hoat/{id}', ['as' => 'ad.getAllPhieu', 'uses' => 'Admin\LophocphanController@getAllPhieu']);
    // NOTE: Duplicate getDiemHocPhan removed.

    // NOTE: Duplicate GVCN block removed here.

    // NOTE: Duplicate DONVI, PHONG HOC, CHUC NANG NHIEM VU, LOPSINHHOAT blocks removed here.

    // NOTE: Duplicate BAO NGHI DAY BU block removed here.
    // NOTE: Removed massive duplicate block of legacy routes (HOCPHAN, HOCPHI, XET HOC VU, XET TOT NGHIEP, CMS, KHAO SAT, GIO GIANG) that were copied here by accident and caused route naming conflicts.
    //quan ly chat luong de cuong
    Route::group(['prefix' => 'decuong'], function () {
        Route::get('/', 'KhaoThi\KhungChuongTrinhController@chuongtrinhdaotao_layout');
        Route::get('/chuong-trinh-dao-tao', 'KhaoThi\KhungChuongTrinhController@chuongtrinhdaotao_layout');
        Route::get('/chuong-trinh-dao-tao/nganh/{id_khoa}', 'KhaoThi\KhungChuongTrinhController@nganh_chuongtrinhdaotao');

        Route::get('danh-sach-de-cuong/{id_khoa}/{khungchuongtrinh}', 'KhaoThi\DeCuongController@danhsachdecuong');
        Route::get('them-de-cuong/{id_khungchuongtrinh}', 'KhaoThi\DeCuongController@danhsachdecuongthem');
        Route::get('chinh-sua-them-moi-de-cuong/{id_decuong}', 'KhaoThi\DeCuongController@chinhsuathemmoi');
        Route::post('insert-chinh-sua-them-moi-de-cuong', 'KhaoThi\DeCuongController@insert_chinhsuathemmoi');

        Route::get('them-moi-de-cuong-admin', 'KhaoThi\DeCuongController@themdecuongadmin');
        Route::get('them-moi-de-cuong/{id_hocphan}/{id_khung}', 'KhaoThi\DeCuongController@themdecuong');

        //Ajax
        Route::get('dc-ten-hoc-phan', 'KhaoThi\DeCuongAjax@ajtenhocphan');
        Route::get('dc-giang-vien-phu-trach', 'KhaoThi\DeCuongAjax@ajgiangvienphutrach');
        Route::get('dc-giang-vien-day-cung', 'KhaoThi\DeCuongAjax@ajgiangviendaycung');
        Route::get('select-nganh-aj', 'KhaoThi\DeCuongAjax@ajselectnganh');
        Route::get('tim-kiem-de-cuong', 'KhaoThi\DeCuongAjax@timkiemdecuong');
        Route::get('tim-kiem-de-cuong-them-moi', 'KhaoThi\DeCuongAjax@timkiemdecuongthemmoi');

        //CLO
        Route::get('add-clo', 'KhaoThi\DeCuongAjax@addclo');
        Route::get('edit-clo', 'KhaoThi\DeCuongAjax@editclo');
        Route::get('delete-clo', 'KhaoThi\DeCuongAjax@deleteclo');
        Route::get('load-clo', 'KhaoThi\DeCuongAjax@loadclo');
        Route::get('add-moilienhe-clo-plo', 'KhaoThi\DeCuongAjax@add_moilienhecloplo');
        Route::get('edit-moilienhe-clo-plo-cdr', 'KhaoThi\DeCuongAjax@edit_moilienhecloplo_cdr');
        Route::get('edit-moilienhe-clo-plo-mucdo', 'KhaoThi\DeCuongAjax@edit_moilienhecloplo_mucdo');
        Route::get('delete-moilienhe-clo-plo', 'KhaoThi\DeCuongAjax@delete_moilienhecloplo');

        Route::post('them-moi-de-cuong', 'KhaoThi\DeCuongController@tao_decuong');

        Route::get('edit-de-cuong/{id_decuong}', 'KhaoThi\DeCuongController@editdecuong');
        Route::post('sua-de-cuong/{id_decuong}', 'KhaoThi\DeCuongController@sua_decuong');

        Route::get('delete-de-cuong/{id_decuong}', 'KhaoThi\DeCuongController@xoa_decuong');

        Route::get('danh-gia-hoc-phan/{id_decuong}', 'KhaoThi\DeCuongController@danh_gia_hoc_phan');
        Route::post('danh-gia-hoc-phan/{id_decuong}', 'KhaoThi\DeCuongController@insert_danh_gia_hoc_phan');
        Route::get('edit-danh-gia-hoc-phan/{id_decuong}', 'KhaoThi\DeCuongController@edit_danh_gia_hoc_phan');
        Route::post('edit-danh-gia-hoc-phan/{id_decuong}', 'KhaoThi\DeCuongController@insert_edit_danh_gia_hoc_phan');

        Route::get('ke-hoach-giang-day/{id_decuong}', 'KhaoThi\DeCuongController@ke_hoach_giang_day');
        Route::post('ke-hoach-giang-day/{id_decuong}', 'KhaoThi\DeCuongController@insert_ke_hoach_giang_day');
        Route::get('edit-ke-hoach-giang-day/{id_decuong}', 'KhaoThi\DeCuongController@edit_ke_hoach_giang_day');
        Route::post('edit-ke-hoach-giang-day/{id_decuong}', 'KhaoThi\DeCuongController@insert_edit_ke_hoach_giang_day');

        Route::get('xem-de-cuong/{id_decuong}', 'KhaoThi\DeCuongController@xem_de_cuong');

        //chuan dau ra chung
        Route::get('danh-sach-chuan-dau-ra-chung/{id_nganh}', 'KhaoThi\DeCuongController@chuan_dau_ra_chung');
        Route::get('sua-chuan-dau-ra-chung', 'KhaoThi\DeCuongAjax@sua_chuan_dau_ra_chung');
        Route::get('xoa-chuan-dau-ra-chung', 'KhaoThi\DeCuongAjax@xoa_chuan_dau_ra_chung');
        Route::get('them-chuan-dau-ra-chung', 'KhaoThi\DeCuongAjax@them_chuan_dau_ra_chung');

        //Ke hoach giang day
        Route::get('up-khgd', 'KhaoThi\DeCuongAjax@up_khgd');
        Route::get('down-khgd', 'KhaoThi\DeCuongAjax@down_khgd');

        //khung chuong trinh
        Route::get('khung-chuong-trinh/{id_khungchuongtrinh}', 'KhaoThi\DeCuongController@khungchuongtrinh');
        Route::get('de-cuong-khung-chuong-trinh', 'KhaoThi\DeCuongAjax@decuong_khungchuongtrinh');
        Route::get('nhan-ban-de-cuong-khung-chuong-trinh', 'KhaoThi\DeCuongAjax@nhanban_decuong_khungchuongtrinh');
        Route::get('tim-kiem-hoc-phan-khung-chuong-trinh', 'KhaoThi\DeCuongAjax@timkiem_hocphan_khungchuongtrinh');
        Route::get('them-ke-hoach-giang-day-thu-gon/{id_hocphan}/{id_khung}', 'KhaoThi\DeCuongController@them_kehoachgiangday_thugon');
        Route::post('them-ke-hoach-giang-day-thu-gon', 'KhaoThi\DeCuongController@insert_them_kehoachgiangday_thugon');
        Route::get('sua-ke-hoach-giang-day-thu-gon/{id_hocphan}/{id_khung}', 'KhaoThi\DeCuongController@sua_kehoachgiangday_thugon');
        Route::post('sua-ke-hoach-giang-day-thu-gon', 'KhaoThi\DeCuongController@insert_sua_kehoachgiangday_thugon');
        Route::get('khgd-khung-chuong-trinh/{id_khungchuongtrinh}', 'KhaoThi\DeCuongController@khgd_khungchuongtrinh');

        //khung chuong trinh hoc phan
        Route::get('danh-sach-khung-chuong-trinh-hoc-phan/{id_khungchuongtrinh}', 'KhaoThi\DeCuongController@khungchuongtrinhhocphan');
        Route::get('them-hoc-phan-khung-chuong-trinh', 'KhaoThi\DeCuongController@themhocphankhungchuongtrinh');
        Route::post('them-hoc-phan-khung-chuong-trinh', 'KhaoThi\DeCuongController@insert_themhocphankhungchuongtrinh');
        Route::post('get-hoc-phan-kcthp', 'KhaoThi\DeCuongAjax@get_hocphan_kcthp');
        Route::get('sua-hoc-phan-khung-chuong-trinh/{id_kct_hp}', 'KhaoThi\DeCuongController@suahocphankhungchuongtrinh');
        Route::post('sua-hoc-phan-khung-chuong-trinh/{id_kct_hp}', 'KhaoThi\DeCuongController@insert_suahocphankhungchuongtrinh');
        Route::get('xoa-hoc-phan-khung-chuong-trinh/{id_kct_hp}/{id_khung}', 'KhaoThi\DeCuongController@xoahocphankhungchuongtrinh');
        Route::get('up-kct-hp', 'KhaoThi\DeCuongAjax@up_kct_hp');
        Route::get('down-kct-hp', 'KhaoThi\DeCuongAjax@down_kct_hp');
        Route::get('khoi-kien-thuc/{id_khung}', 'KhaoThi\DeCuongController@khoikienthuc');

        //ma tran
        Route::get('ma-tran-chuan-dau-ra/{id_nganh}', 'KhaoThi\DeCuongController@matran_chuandaura');

        //THONG KE
        Route::get('thong-ke-khung', 'KhaoThi\DeCuongController@thongkekhung');
        Route::get('thong-ke-khung-chi-tiet/{id_khung}', 'KhaoThi\DeCuongController@thongkekhungchitiet');
    });
});

// ═══════════════════════════════════════════════════
// TRUNG TÂM ĐÀO TẠO — FRONTEND PUBLIC
// ═══════════════════════════════════════════════════
Route::get('center', 'Center\CenterFrontendController@home');
Route::get('center/chuong-trinh', 'Center\CenterFrontendController@programs');
Route::get('center/chuong-trinh/{id}', 'Center\CenterFrontendController@programDetail')->where('id', '[0-9]+');
Route::get('center/khoa-hoc', 'Center\CenterFrontendController@courses');
Route::get('center/khoa-hoc/{id}', 'Center\CenterFrontendController@courseDetail')->where('id', '[0-9]+');
Route::get('center/khoa-hoc/{courseId}/bai-tap/{homeworkId}/xem-truoc', 'Center\CenterFrontendController@publicHomeworkPreview')
    ->where(['courseId' => '[0-9]+', 'homeworkId' => '[0-9]+']);
Route::get('center/khoa-hoc/{courseId}/de-thi/{examId}/thong-tin', 'Center\CenterFrontendController@publicExamInformation')
    ->where(['courseId' => '[0-9]+', 'examId' => '[0-9]+']);
Route::get('center/khoa-hoc/{courseId}/de-thi-cu/{examId}/thong-tin', 'Center\CenterFrontendController@publicLegacyExamInformation')
    ->where(['courseId' => '[0-9]+', 'examId' => '[0-9]+']);
Route::get('center/lop-hoc/{id}', 'Center\CenterFrontendController@classDetail')->where('id', '[0-9]+');
Route::get('center/khoa-hoc-mien-phi', 'Center\CenterFrontendController@freeCourses');
Route::get('center/khoa-hoc/{id}/xem-truoc', 'Center\CenterFrontendController@coursePreview')->where('id', '[0-9]+');
Route::get('center/test-online', 'Center\CenterFrontendController@onlineTests');
Route::post('center/test-online/{id}/check-access', 'Center\HocVien\PublicExamController@accessCheck')->where('id', '[0-9]+')->middleware('throttle:10,1')->name('center.hv.public_exam.access');
Route::get('center/test-online/{id}', 'Center\HocVien\PublicExamController@show')->where('id', '[0-9]+')->name('center.hv.public_exam.web_show');
Route::post('center/test-online/{id}/bat-dau', 'Center\HocVien\PublicExamController@guestStartWeb')->where('id', '[0-9]+')->middleware('throttle:10,1')->name('center.hv.public_exam.web_start');
Route::post('center/test-online/attempt/{attemptId}/luu-nhap', 'Center\HocVien\PublicExamController@saveDraft')->where('attemptId', '[0-9]+')->name('center.hv.public_exam.draft');
Route::post('center/test-online/attempt/{attemptId}/nop', 'Center\HocVien\PublicExamController@submitWeb')->where('attemptId', '[0-9]+')->name('center.hv.public_exam.web_submit');
Route::get('center/test-online/attempt/{attemptId}/review', 'Center\HocVien\PublicExamController@reviewWeb')->where('attemptId', '[0-9]+')->name('center.hv.public_exam.web_review');

// Center Placement Test (Kiểm tra đầu vào)
Route::get('kiem-tra-dau-vao/{token}', 'Center\HocVien\PlacementTestPublicController@show')->name('center.placement_test.show');
Route::post('kiem-tra-dau-vao/{token}/bat-dau', 'Center\HocVien\PlacementTestPublicController@start')->middleware('throttle:5,1')->name('center.placement_test.start');
Route::get('kiem-tra-dau-vao/{token}/lam-bai/{attemptId}', 'Center\HocVien\PlacementTestPublicController@take')->where('attemptId', '[0-9]+')->name('center.placement_test.take');
Route::post('kiem-tra-dau-vao/{token}/luu-nhap/{attemptId}', 'Center\HocVien\PlacementTestPublicController@draft')->where('attemptId', '[0-9]+')->name('center.placement_test.draft');
Route::post('kiem-tra-dau-vao/{token}/nop/{attemptId}', 'Center\HocVien\PlacementTestPublicController@submit')->where('attemptId', '[0-9]+')->name('center.placement_test.submit');
Route::get('kiem-tra-dau-vao/{token}/ket-qua/{attemptId}', 'Center\HocVien\PlacementTestPublicController@result')->where('attemptId', '[0-9]+')->name('center.placement_test.result');

Route::get('center/kiem-tra-dau-vao/{token}', 'Center\HocVien\PlacementTestPublicController@show');
Route::post('center/kiem-tra-dau-vao/{token}/bat-dau', 'Center\HocVien\PlacementTestPublicController@start')->middleware('throttle:5,1');
Route::get('center/kiem-tra-dau-vao/{token}/lam-bai/{attemptId}', 'Center\HocVien\PlacementTestPublicController@take')->where('attemptId', '[0-9]+');
Route::post('center/kiem-tra-dau-vao/{token}/luu-nhap/{attemptId}', 'Center\HocVien\PlacementTestPublicController@draft')->where('attemptId', '[0-9]+');
Route::post('center/kiem-tra-dau-vao/{token}/nop/{attemptId}', 'Center\HocVien\PlacementTestPublicController@submit')->where('attemptId', '[0-9]+');
Route::get('center/kiem-tra-dau-vao/{token}/ket-qua/{attemptId}', 'Center\HocVien\PlacementTestPublicController@result')->where('attemptId', '[0-9]+');

// Center Auth (prefix /center)
Route::get('center/dang-ky', 'Center\CenterAuthController@registerForm');
Route::post('center/dang-ky', 'Center\CenterAuthController@register');
Route::get('center/dang-nhap', 'Center\CenterAuthController@loginForm');
Route::post('center/dang-nhap', 'Center\CenterAuthController@login')->middleware('throttle:5,1');
Route::get('center/dang-xuat', 'Center\CenterAuthController@logout');
Route::get('center/ho-so', 'Center\CenterAuthController@profile');
Route::post('center/ho-so', 'Center\CenterAuthController@updateProfile');

// Center Cart & Orders (prefix /center)
Route::get('center/gio-hang', 'Center\CenterCartController@cart');
Route::post('center/gio-hang/them/{id}', 'Center\CenterCartController@addToCart')->where('id', '[0-9]+');
Route::post('center/gio-hang/xoa/{id}', 'Center\CenterCartController@removeFromCart')->where('id', '[0-9]+');
Route::post('center/coupon/validate', 'Center\CenterCartController@validateCoupon');
Route::post('center/thanh-toan', 'Center\CenterCartController@checkout');
Route::get('center/thanh-toan/{id}', 'Center\CenterCartController@checkoutShow')->where('id', '[0-9]+');
Route::post('center/thanh-toan/upload/{id}', 'Center\CenterCartController@uploadProof')->where('id', '[0-9]+');
Route::get('center/don-hang', 'Center\CenterCartController@orderHistory');
Route::post('center/wishlist/toggle', 'Center\CenterCartController@toggleWishlist');
Route::get('center/yeu-thich', 'Center\CenterCartController@wishlistPage');

// ═══════════════════════════════════════════════════
// Redirect old paths → dynamic prefix
// Legacy redirect: /center/hocvien/* → /hoc-vien/* (center domain) | /sv/center/* (university)
Route::get('center/hocvien/{any?}', [CenterRedirectController::class, 'hocVienRedirect'])
    ->where('any', '.*')
    ->name('center.hv.dashboard_unique');
Route::get('admincp/center/hocvien/{any?}', [CenterRedirectController::class, 'hocVienRedirect'])->where('any', '.*');

// ═══════════════════════════════════════════════════
// TRUNG TÂM ĐÀO TẠO — CÁC MODULE (đã tách file)
// ═══════════════════════════════════════════════════
require __DIR__ . '/center_hv.php';    // Cổng học viên (/hoc-vien & /sv/center)
require __DIR__ . '/center_gv.php';    // Cổng giảng viên (/gv/center)
require __DIR__ . '/center_admin.php'; // Cổng quản trị (/admincp/center)

//THANH TRA
Route::group(['prefix' => 'thanhtra'], function () {
    Route::get('/', 'Admin\ThanhTraController@hienthi')->name('ad.thanhtra.get.list');
    Route::post('/themditre', 'Admin\ThanhTraController@themditre')->name('ad.thanhtra.post.ditre');
    Route::get('/xoaditre', 'Admin\ThanhTraController@xoa')->name('ad.thanhtra.post.xoa');
    //Route::get('/xuatdulieu','Admin\ThanhtraController@xoa')->name('ad.thanhtra.post.xoa_v2');
});

//KHAO THI
Route::group(['prefix' => 'khaothi'], function () {
    //LICH THI

    Route::get('tim-sinh-vien', ['as' => 'khaothi.timsinhvien', 'uses' => 'KhaoThi\TimKiemController@timsinhvien']);
    Route::get('khoa-diem', ['as' => 'khaothi.getkhoadiem', 'uses' => 'KhaoThi\SoKhopController@getkhoadiem']);
    Route::post('khoa-diem', ['as' => 'khaothi.khoadiem', 'uses' => 'KhaoThi\SoKhopController@khoadiem']);

    Route::group(['prefix' => 'lichthi'], function () {
        Route::get('danh-sach-thi-lai', ['as' => 'khaothi.getDSLichThiLai', 'uses' => 'KhaoThi\LichThiController@getDSLai']);
        Route::get('danh-sach', ['as' => 'khaothi.getDSLichThi', 'uses' => 'KhaoThi\LichThiController@getDS']);
        Route::get('add-lich-thi', ['as' => 'khaothi.getAddLichThi', 'uses' => 'KhaoThi\LichThiController@getThemLichThi']);
        Route::post('add-lich-thi', ['as' => 'khaothi.postAddLichThi', 'uses' => 'KhaoThi\LichThiController@postThemLichThi']);
        Route::get('edit-lich-thi/{id}', ['as' => 'khaothi.getEditLichThi', 'uses' => 'KhaoThi\LichThiController@getSuaLichThi']);
        Route::post('edit-lich-thi/{id}', ['as' => 'khaothi.postEditLichThi', 'uses' => 'KhaoThi\LichThiController@postSuaLichThi']);
        Route::get('danh-sach-phong-thi/{id}', ['as' => 'khaothi.getDSPhongThi', 'uses' => 'KhaoThi\LichThiController@getDSPhongThi']);
        Route::get('them-phong-thi/{id}', ['as' => 'khaothi.themPhongThi', 'uses' => 'KhaoThi\LichThiController@getThemPhong']);
        Route::post('them-phong-thi/{id}', ['as' => 'khaothi.postThemPhong', 'uses' => 'KhaoThi\LichThiController@postThemPhong']);

        Route::get('sua-phong-thi/{id}', ['as' => 'khaothi.suaPhongThi', 'uses' => 'KhaoThi\LichThiController@getSuaPhong']);
        Route::post('sua-phong-thi/{id}', ['as' => 'khaothi.postsuaPhong', 'uses' => 'KhaoThi\LichThiController@postSuaPhong']);

        //THEM LICH THI, SUA XOA MON THI

        // THEM SUA XOA CAC  PHONG THI

        //THEM SV VAO CAC SUAT THI
    });

    //KHAO THI

    Route::get('danh-sach-lop/{id}', ['as' => 'khaothi.danhSachLop', 'uses' => 'KhaoThi\LophocphanController@danhsachlop']);
    Route::get('danh-sach-lopHP', ['as' => 'khaothi.getDSLopHP', 'uses' => 'KhaoThi\LophocphanController@getDSLopHP']);
    Route::get('danh-sach-HP/{id}', ['as' => 'khaothi.getDSHP', 'uses' => 'KhaoThi\LophocphanController@getDSHP']);
    Route::get('danh-sach-lopDoan', ['as' => 'khaothi.getDSLopDoan', 'uses' => 'KhaoThi\LophocphanController@getDSLopDoan']);

    Route::group(['prefix' => 'nhanbangdiem'], function () {
        Route::get('xem-tat-ca', ['as' => 'khaothi.viewall_nhanbangdiem', 'uses' => 'KhaoThi\NhanBangDiemController@viewall']);
        Route::get('xem/{id}', ['as' => 'khaothi.viewnhanbangdiem', 'uses' => 'KhaoThi\NhanBangDiemController@view']);
        Route::get('sua/{id}', ['as' => 'khaothi.editnhanbangdiem', 'uses' => 'KhaoThi\NhanBangDiemController@edit']);
        Route::post('sua/{id}', ['as' => 'khaothi.posteditnhanbangdiem', 'uses' => 'KhaoThi\NhanBangDiemController@postedit']);

        Route::get('sokhop/{id}', ['as' => 'khaothi.sokhop', 'uses' => 'KhaoThi\SoKhopController@khoasokhop']);
        Route::get('mokhoa/{id}', ['as' => 'khaothi.mokhoa', 'uses' => 'KhaoThi\SoKhopController@mokhoa']);
        Route::get('mokhoakhaothi/{id}', ['as' => 'khaothi.mokhoakhaothi', 'uses' => 'KhaoThi\SoKhopController@mokhoakhaothi']);

        Route::get('bang-diem-giua-ky/{id}', ['as' => 'khaothi.checkbangDiemgiuaky', 'uses' => 'GV\DiemGVController@check_bangDiemgiuaky']);
        Route::get('bang-diem-cuoi-ky/{id}', ['as' => 'khaothi.checkbangDiemcuoiky', 'uses' => 'GV\DiemGVController@check_bangDiemcuoiky']);
    });

    Route::group(['prefix' => 'bandiem'], function () {
        Route::get('giangvien', ['as' => 'khaothi.gettinhtrangnhapdiemgv', 'uses' => 'KhaoThi\NopDiemController@viewallgv']);
        Route::get('xemtatca', ['as' => 'khaothi.gettinhtrangnhapdiem', 'uses' => 'KhaoThi\NopDiemController@viewall']);
        Route::get('xem/{id}', ['as' => 'khaothi.viewbandiem', 'uses' => 'KhaoThi\NopDiemController@view']);
        Route::get('sua/{id}', ['as' => 'khaothi.editbandiem', 'uses' => 'KhaoThi\NopDiemController@edit']);
        Route::post('sua/{id}', ['as' => 'khaothi.posteditbandiem', 'uses' => 'KhaoThi\NopDiemController@postedit']);

        Route::get('luungay/{loai}-{id}', ['as' => 'khaothi.luungaycapnhat', 'uses' => 'KhaoThi\NopDiemController@luungay']);
    });

    //THONG KE DIEM
    Route::get('thong-ke-diem-hoc-phan', ['as' => 'khaothi.phodiem', 'uses' => 'KhaoThi\LophocphanController@getDiemHocPhan']);
    Route::get('thong-ke-diem-hoc-phan-excel', ['as' => 'khaothi.phodiemExcel', 'uses' => 'KhaoThi\LophocphanController@getDiemHocPhanExcel']);
});

//QUAN LY DH
Route::group(['prefix' => 'congvan'], function () {
    Route::resource('/tasks', 'TCHC\TasksController');
    Route::get('/congvandi', [\App\Controller\TCHC\CongVanLegacyController::class, 'congVanDi']);

    //TIM KIEM
    Route::get('/search', [\App\Controller\TCHC\CongVanLegacyController::class, 'search']);

    // QUAN LY CHUYEN TIEP
    Route::group(['middleware' => 'highmanager'], function () {
        Route::post('/lichcongtac/{id}/accept', [\App\Controller\TCHC\CongVanLegacyController::class, 'acceptLichCongTac'])->middleware('csrf');

        Route::resource('/congvan', 'TCHC\DocumentariesController');

        // DISABLED: LEGACY (Controller removed) -         Route::get('/nhanvien', 'StaffsController@index');

        Route::post('/api/docs/{id}/send', [\App\Controller\TCHC\DocumentariesController::class, 'send'])->middleware('csrf');

        // DISABLED: Missing controller (TypesController) -         Route::resource('/loaicongvan', 'TCHC\TypesController');
        // DISABLED: Missing controller (BasesController) -         Route::resource('/noibanhanh', 'TCHC\BasesController');

        Route::get('/excel/upload', 'TCHC\ExcelController@view');
        Route::post('/excel/upload', 'TCHC\ExcelController@store')->middleware('csrf');

        // DISABLED: LEGACY (Controller removed) -         Route::resource('/donvi', 'DepartmentsController');
        // DISABLED: LEGACY (Controller removed) -         Route::resource('/nhanvien', 'StaffsController');

        Route::get('/profile/{id}/edit', [\App\Controller\TCHC\CongVanLegacyController::class, 'editProfile']);
        Route::put('/profile/{id}/edit', [\App\Controller\TCHC\CongVanLegacyController::class, 'updateProfile'])->middleware('csrf');
    });

    Route::get('/congvanden/create', 'TCHC\DocumentariesController@create');
    Route::get('/congvanden', 'TCHC\DocumentariesController@index');
    Route::get('/congvanden/{id}', 'TCHC\DocumentariesController@show')->name('accessfromemail');

    // DISABLED: LEGACY (Controller removed) -     Route::get('/nhanvien/{id}', 'StaffsController@show');

    //CSRF protection
    Route::group(['before' => 'csrf'], function () {
        //CHUYEN TIEP
        Route::post('/api/docs/{id}/forward', "TCHC\DocumentariesController@forward");

        Route::get('/api/download/{id}', "TCHC\DocumentariesController@download");
    });

    Route::get('/quickview/{id}', "TCHC\DocumentariesController@quickview");
});

//AJAX
Route::get('get_ajax_tiet_ranh', 'GV\LophocphanController@getAjaxTietRanh');
Route::get('get_ajax_tiet_ranh2', 'GV\LophocphanController@getAjaxTietRanh2');
Route::get('save_check_vatmat', 'GV\LophocphanController@saveCheckVangMat');
Route::get('save_check_comat', 'GV\LophocphanController@saveCheckCoMat');
Route::get('save_check_phep', 'GV\LophocphanController@saveCheckPhep');
Route::get('save_check_ditre', 'GV\LophocphanController@saveCheckDiTre');
Route::get('save_check_hoplop_vatmat', 'GV\LophocphanController@saveCheckHopLopVangMat');
Route::get('save_check_hoplop_comat', 'GV\LophocphanController@saveCheckHopLopCoMat');

Route::post('get_ajax_hocky', ['uses' => 'GV\LophocphanController@getAjaxHocKy']);
Route::post('get_ajax_namhoc', ['uses' => 'GV\LophocphanController@getAjaxNamHoc']);
Route::post('get_ajax_hocky_admin', ['uses' => 'GV\LophocphanController@getAjaxHocKyAdmin']);
Route::post('get_ajax_namhoc_admin', ['uses' => 'GV\LophocphanController@get_ajax_namhoc_admin']);
Route::post('save_diem_lophocphan', ['uses' => 'GV\LophocphanController@saveDiemLophocphan']);
Route::get('save_diem_lophocphan_sv', ['uses' => 'GV\LophocphanController@saveDiemLophocphanSv']);
Route::post('save_diem_lophocphan_diemdanh', ['uses' => 'GV\LophocphanController@saveDiemLophocphanDiemdanh']);

Route::post('save_note_gvhd', ['uses' => 'GV\DoAnController@saveNote']);
Route::post('save_note_gv', ['uses' => 'GV\DoAnController@saveNoteGv']);
Route::get('save_noi_ban_hanh', ['uses' => 'DBCL\MinhChungController@save_noi_ban_hanh']);

Route::post('save_note_sinhvien', ['uses' => 'GVCN\GVCNController@save_note']);
Route::post('save_note_khaothi', ['uses' => 'GVCN\GVCNController@save_khaothi']);

// ═══════════════════════════════════════════════════
// CENTER DOMAIN ROUTES (for center.ig-sol.com — no /center prefix)
// Xem routes/center_domain.php — bảo vệ bởi middleware 'center.domain.only'
// ═══════════════════════════════════════════════════
require __DIR__ . '/center_domain.php';

// ═══ FRONTEND — Reviews ═══
// POST /center/reviews — dùng trên university domain (có prefix /center), POST /reviews trên center domain
Route::post('center/reviews', [\App\Controller\Center\CenterReviewController::class, 'store']);

// ═══ Center Frontend — Payment Gateway Routes ═══
// Free course instant enrollment
// ═══ Center Frontend — Payment Gateway Routes (/center prefix — university domain) ═══
Route::post('center/khoa-hoc/{id}/dang-ky-mien-phi', 'Center\CenterCartController@enrollFree')->where('id', '[0-9]+');
// Center domain mirror: POST /khoa-hoc/{id}/dang-ky-mien-phi → center_domain.php

// VNPay
Route::get('center/thanh-toan/{id}/vnpay', 'Center\CenterPaymentController@createVnpayPayment')->where('id', '[0-9]+');
Route::get('center/thanh-toan/vnpay-return', 'Center\CenterPaymentController@vnpayReturn');
// Center domain mirror: /thanh-toan/{id}/vnpay, /thanh-toan/vnpay-return → center_domain.php

// MoMo
Route::get('center/thanh-toan/{id}/momo', 'Center\CenterPaymentController@createMomoPayment')->where('id', '[0-9]+');
Route::get('center/thanh-toan/momo-return', 'Center\CenterPaymentController@momoReturn');
// Center domain mirror: /thanh-toan/{id}/momo, /thanh-toan/momo-return → center_domain.php

// IPN endpoints (no auth, no CSRF — server-to-server)
Route::post('api/center/vnpay-ipn', 'Center\CenterPaymentController@vnpayIPN');
Route::post('api/center/momo-ipn', 'Center\CenterPaymentController@momoIPN');

// PayOS (VietQR)
Route::get('center/thanh-toan/{id}/payos', 'Center\CenterPaymentController@createPayosPayment')->where('id', '[0-9]+');
Route::get('center/thanh-toan/payos-return', 'Center\CenterPaymentController@payosReturn');
Route::get('center/thanh-toan/thanh-cong', 'Center\CenterPaymentController@paymentSuccess');
Route::get('center/thanh-toan/{id}/payos-status', 'Center\CenterPaymentController@payosCheckStatus')->where('id', '[0-9]+');

// PayOS Webhook (no auth, no CSRF — server-to-server)
Route::post('api/center/payos-webhook', 'Center\CenterPaymentController@payosWebhook');
Route::post('api/center/zoom-webhook', 'Center\ZoomWebhookController@handle');

// Guest Checkout (no auth required)
Route::get('center/mua-hang', 'Center\CenterCartController@guestCheckoutPage');
Route::get('center/mua-hang/check-contact', 'Center\CenterCartController@checkGuestContact');
Route::post('center/mua-hang', 'Center\CenterCartController@guestCheckoutSubmit');

// Bank Transfer (Internet Banking / VietQR)
Route::get('center/thanh-toan/{id}/bank-transfer', 'Center\CenterPaymentController@bankTransferPage')->where('id', '[0-9]+');

//HOMEPAGE
Route::get('/', 'HomeController@index');

// University-only routes — blocked on center domain
Route::middleware('block.on.center')->group(function () {
    Route::get('/quy-trinh-sinh-vien', 'HomeController@quytrinh_sinhvien');
    Route::get('/ke-hoach-nam', 'HomeController@kehoachnam');
    Route::get('/policy', 'HomeController@policy');
    Route::get('/danh-muc-mon-hoc', 'HomeController@danhmucmonhoc');
    Route::get('/vku-{cSlug}/{Slug}-{id}.html', 'HomeController@compactdetail')->where('Slug', '.*');
    Route::get('/{cSlug}/{Slug}-{id}.html', 'HomeController@detail')->name('home.cms.detail')->where('Slug', '.*');
    Route::get('/vku-{cSlug}', 'HomeController@category')->where('Slug', '.*');

    //CHUONG TRINH DAO Tao
    Route::get('chuong-trinh-dao-tao', ['as' => 'home.getChuongTrinhDaoTao', 'uses' => 'Home\KhungChuongTrinhController@getChuongTrinhDaoTao']);
    Route::get('chuong-trinh-dao-tao/{id}.html', ['as' => 'home.getKhungChuongTrinh', 'uses' => 'Home\KhungChuongTrinhController@getKhung']);
    Route::get('chuong-trinh-dao-tao/khung-chuong-trinh/{id}.html', ['as' => 'home.getKhungChuongTrinhChiTiet', 'uses' => 'Home\KhungChuongTrinhController@getKhungChiTiet']);

    Route::get('chuong-trinh-dao-tao/{id_khung}', 'Home\KhungChuongTrinhController@quanly_chuongtrinhdaotao');
    Route::get('chuong-trinh-dao-tao/gioi-thieu-khung-{id_khung}', 'Home\KhungChuongTrinhController@quanly_chuongtrinhdaotao_mota');
    Route::get('load-hoc-phan-khung-chuong-trinh', 'Admin\DeCuongAjax@load_hocphan_khungchuongtrinh');
    Route::get('load-hoc-phan-khung-chuong-trinh-theo-nhom-hoc-phan', 'Admin\DeCuongAjax@load_hocphan_khungchuongtrinh_theonhomhocphan');

    //LICH THOI KHOAI BIEU
    Route::get('/thoi-khoa-bieu', 'HomeController@TKBTheoNgay');
    Route::get('/lich-sinh-hoat-lop', 'HomeController@TKBSinhHoatLop');
    Route::get('/lich-seminar', 'HomeController@TKBSeminar');

    Route::get('/thoi-khoa-bieu/thoi-gian-trong', 'HomeController@TKBThoiGianTrong');
    Route::get('/thoi-khoa-bieu/chon-gv-tim-thoi-gian-trong', 'HomeController@setGVThoiGianTrong');

    //BIEU DO THOI GIAN DAY CUA GIANG VIEN
    Route::get('/bieu-do-giang-day', ['as' => 'home.getTKBGV', 'uses' => 'HomeController@getTKBGV']);
    Route::get('/bieu-do-phong-hoc', ['as' => 'home.getTKBPhong', 'uses' => 'HomeController@getTKBPhong']);
});

//TRUNG TAM CNTT
Route::get('cntt', ['as' => 'ad.trungtamcntt', 'uses' => 'TrungTam\TrungTamController@dashboard']);
Route::get('cntt-bieu-do', ['as' => 'home.getTKBPhongThucHanh', 'uses' => 'TrungTam\TrungTamController@getTKBPhongThucHanh']);

//LICH THI
Route::get('lich-thi', ['as' => 'home.getDSLichThi', 'uses' => 'KhaoThi\LichThiController@getDSLichThiHome']);
Route::get('lich-thi/danh-sach-thi/{id}', ['as' => 'home.DSthi', 'uses' => 'Admin\DiemDTController@indsthiHome']);

//LICH TRINH GIANG DAY
Route::get('noidunggiangday/{id}', ['uses' => 'HomeController@getNoiDungGiangDay']);
Route::get('noidunggiangday-hocphan/{id}', ['uses' => 'HomeController@getNoiDungGiangDayHocPhan']);

// TAO PHONG THI
Route::post('get_ajax_create_roomtest_admincp', ['uses' => 'AjaxAdminController@get_ajax_create_roomtest_admincp']);

// SO KHOP
Route::group(['prefix' => 'daotao'], function () {
    // DISABLED: LEGACY (Controller removed) -     Route::get('sokhop/{id}', ['as' => 'daotao.sokhop', 'uses' => 'DaotaoController@getNhapdiem']);
});

//DANH SACH DO AN
Route::get('danh-sach-khong-cho-bao-ve/{id}', ['as' => 'home.getDAKhongBaoVeChiTiet', 'uses' => 'Admin\LophocphanDoAnController@getDAKhongBaoVeHome']);
Route::get('ajax-danh-sach-khong-cho-bao-ve/{id}', ['as' => 'home.getAjaxDAKhongBaoVeChiTiet', 'uses' => 'Admin\LophocphanDoAnController@getAjaxDAKhongBaoVeHome']);

//DANH SACH LOP SINH HOAT
Route::get('danh-sach-lop-sinh-hoat-k21', ['as' => 'home.getLopSinhHoatK21', 'uses' => 'HomeController@getLopSinhHoat']);
Route::get('danh-sach-lop-sinh-hoat', ['as' => 'home.getLopSinhHoat', 'uses' => 'HomeController@getLopSinhHoat']);
Route::get('email-lop-sinh-hoat/{id}', ['as' => 'home.getEmailLopSinhHoat', 'uses' => 'HomeController@getEmailLopSinhHoat']);
Route::get('tim-lop-sinh-hoat', ['as' => 'home.timLopSinhHoat', 'uses' => 'HomeController@getTimSinhHoatChiTiet']);
Route::get('danh-sach-lop-sinh-hoat-chi-tiet/{id}', ['as' => 'home.getLopSinhHoatChiTiet', 'uses' => 'HomeController@getLopSinhHoatChiTiet']);

Route::get('danh-sach-cho-bao-ve/{id}', ['as' => 'home.getDABaoVeChiTiet', 'uses' => 'Admin\LophocphanDoAnController@getDABaoVeHome']);
Route::get('ajax-danh-sach-cho-bao-ve/{id}', ['as' => 'home.getAjaxDABaoVeChiTiet', 'uses' => 'Admin\LophocphanDoAnController@getAjaxDABaoVeHome']);

Route::get('hoi-dong/{id}', ['as' => 'home.getDSHoiDong', 'uses' => 'Admin\LophocphanDoAnController@getDSHoiDong']);
Route::get('danh-sach-hoi-dong/{id}', ['as' => 'home.getInDSHoiDong', 'uses' => 'Admin\LophocphanDoAnController@getInDSHoiDongHome']);

// XET HOC VU
Route::post('xethocvu', ['uses' => 'Admin\XethocvuController@postxethocvu']);
Route::post('tichluy', ['uses' => 'Admin\XethocvuController@posttichluy']);

Route::post('get_ajax_hocvu_ds', ['uses' => 'Admin\XethocvuController@get_ajax_hocvu_hocky']);
Route::post('get_ajax_hocvu_report', ['uses' => 'Admin\XethocvuController@get_ajax_hocvu_report']);
Route::post('get_ajax_tichluy_ds', ['uses' => 'Admin\XethocvuController@get_ajax_tichluy_ds']);
Route::post('get_ajax_tichluy_report', ['uses' => 'Admin\XethocvuController@get_ajax_tichluy_report']);

// AUTO
Route::get('get_email', ['uses' => 'RestAPI\AutoController@getEmail']);
Route::get('tkb', ['uses' => 'RestAPI\AutoController@thoikhoabieu']);
Route::get('baimoinhat', ['uses' => 'RestAPI\AutoController@baimoinhat']);
Route::get('thongbaonghi', ['uses' => 'RestAPI\AutoController@thongbaonghi']);
Route::get('thongbaobu', ['uses' => 'RestAPI\AutoController@thongbaobu']);
Route::get('thong-ke-day-du-day-bu', ['as' => 'home.getDayBu2', 'uses' => 'HomeController@getBaoDayBuFull']);
Route::get('thong-ke-day-bu', ['as' => 'home.getDayBu3', 'uses' => 'HomeController@getBaoDayBuFull2']);

Route::get('thong-ke-dang-ky-chuyen-nganh', ['as' => 'home.xuatdangkychuyennganh', 'uses' => 'SV\DangKyChuyenNganhController@homethongkedangkychuyennganh']);
Route::get('thong-ke-dang-ky-ky-su-toan-cau', ['as' => 'home.xuatdangkychuyennganhGCP', 'uses' => 'SV\DangKyChuyenNganhController@homethongkedangkychuyennganhGCP']);

Route::get('listgv', ['uses' => 'RestAPI\AutoController@getgiangvien']);
Route::get('uid', ['uses' => 'RestAPI\AutoController@getgiangvien']);
Route::get('canhbaodiem', ['uses' => 'Admin\AutoController@canhbaodiem']);
Route::get('sv_canhbao', ['uses' => 'Admin\AutoController@sv_canhbao']);

//KET QUA KHAO SAT
Route::get('khao-sat-chuyen-nganh', ['as' => 'home.khaosatchuyennganh', 'uses' => 'SV\KhaoSatController@getKetQua']);
Route::get('khao-sat-hoc-phan', ['as' => 'sv.getKhaoSatLHP', 'uses' => 'HocphanController@getKhaoSatLHP']);
Route::get('khao-sat-hoc-phan-chi-tiet', ['as' => 'sv.getKhaoSatLHPChiTiet', 'uses' => 'HocphanController@getKhaoSatLHPChiTiet']);

Route::get('ket-qua-khai-bao-y-te', ['as' => 'home.khaibaoyte', 'uses' => 'SV\KhaoSatController@getKhaiBaoYTe']);

Route::get('diem-danh-email', ['as' => 'ad.getDSLopHPDiemdanhEmail', 'uses' => 'Admin\AutoController@getDSLopHPDiemdanhAuto']);
Route::get('diem-danh-danh-sach-theo-ngay', ['as' => 'ad.getDSLopHPDiemdanhTheoNgay', 'uses' => 'Admin\AutoController@getDSLopHPDiemdanhTheoNgay']);
Route::get('kiem-tra-phong-theo-ngay', ['as' => 'ad.getPhongTheoTheoNgay', 'uses' => 'Admin\AutoController@getPhongTheoNgay']);

Route::get('diem-danh-danh-sach-theo-ngay-phong/{phong}', ['as' => 'ad.getDSLopHPDiemdanhTheoNgayPhong', 'uses' => 'Admin\AutoController@getDSLopHPDiemdanhTheoNgayPhong']);
Route::get('diem-danh-danh-sach-theo-ngay/{id}', ['as' => 'ad.getDSLopHPDiemdanhTheoNgayID', 'uses' => 'Admin\AutoController@getDSLopHPDiemdanhTheoNgayID']);
Route::get('diem-danh-danh-sach-theo-ngay-phong-realtime/{phong}', ['as' => 'ad.getDSLopHPDiemdanhTheoNgayPhongRealTime', 'uses' => 'Admin\AutoController@getDSLopHPDiemdanhTheoNgayPhongRealTime']);
Route::get('diem-danh-danh-sach-theo-ngay-phong-realtime-full/{phong}', ['as' => 'ad.getDSLopHPDiemdanhTheoNgayPhongRealTimeFull', 'uses' => 'Admin\AutoController@getDSLopHPDiemdanhTheoNgayPhongRealTimeFull']);
Route::get('phong-ranh-theo-thu/{tuan}/{thu}/{tiet}', ['as' => 'ad.getDSLopHPDiemdanhTheoThu', 'uses' => 'Admin\AutoController@getPhongRanhTheoThu']);
Route::get('phong-ranh/{ngay}/{tiet}', ['as' => 'ad.getPhongRanh', 'uses' => 'Admin\AutoController@getPhongRanh']);
Route::get('phong-ranh-do-an/{ngay}/{tiet}', ['as' => 'ad.getDSLopHPDiemdanhDoAnTheoNgay', 'uses' => 'Admin\AutoController@getPhongRanhDoAn']);
Route::get('phong-ranh/{ngay}/{tiet}/{id}', ['as' => 'ad.getPhongRanhID', 'uses' => 'Admin\AutoController@getPhongRanhID']);

Route::post('bao-day-bu-email', ['as' => 'ad.sendmail', 'uses' => 'Admin\AutoController@sendmail']);

//SV HOC PHI
Route::get('sv/danop', 'SV\HocphiController@danop');
Route::get('sv/xacnhanhoc', 'SV\HocphiController@xacnhanhoc');
Route::post('sv/xacnhanok', 'SV\HocphiController@xacnhanok');
Route::any('sv/xac_nhan_hoc_ajax', 'SV\HocphiController@xacNhanHocAjax');
Route::get('sv/xuathoadon', 'SV\HocphiController@getXuatHoaDon');
Route::get('sv/hpsapnop', 'SV\HocphiController@hpsapnop');

//SV DO AN - Refactored
Route::get('sv/listdoan', ['as' => 'sv.listdoan', 'uses' => 'SV\DoAnController@getList']);
Route::get('sv/doan/{id}', ['as' => 'sv.doandetail', 'uses' => 'SV\DoAnController@getDetail']);
Route::post('sv/doan/capnhat/{id}', ['as' => 'sv.doanupdate', 'uses' => 'SV\DoAnController@update']);
Route::get('sv/doan/ketqua/{id}', ['as' => 'sv.doanketqua', 'uses' => 'SV\DoAnController@getResult']);
Route::post('sv/doan/ketqua/{id}', ['as' => 'sv.doanupdateketqua', 'uses' => 'SV\DoAnController@updateResult']);
Route::post('sv/doan/capnhatnhom/{id}', ['as' => 'sv.doanupdatenhom', 'uses' => 'SV\DoAnController@updateGroup']);

//CTSV
//KE HOACH TAI CHINH
Route::get('nohp', ['as' => 'gvcn.getAllNoHPHome', 'uses' => 'GVCN\GVCNController@getAllNoHPHome']);

//REST WEB SERVICE
//@ HOC PHI
Route::get('ThongTinSV', ['as' => 'bank.query', 'uses' => 'TaiVu\BankController@query']);
Route::get('DongHocPhi', ['as' => 'bank.query2', 'uses' => 'TaiVu\BankController@query2']);

Route::get('ThongTinBHYT', ['as' => 'bank.bhyt', 'uses' => 'TaiVu\BankController@bhyt']);
Route::get('DongBHYT', ['as' => 'bank.bhyt2', 'uses' => 'TaiVu\BankController@bhyt2']);

Route::get('e', ['as' => 'ad.getElearningE', 'uses' => 'Admin\ElearningController@getDSLopHP']);

//@ CALL KY TUC XA
Route::get('api/get_namhochocky', ['as' => 'cstv.getNamhocHocky', 'uses' => 'CTSV\RestController@getNamHocHocKy']);

Route::get('api/diem_sv', ['as' => 'cstv.getDiem', 'uses' => 'CTSV\RestController@getDiem']);

Route::get('api/diem_sv_t4', ['as' => 'cstv.getDiemT4', 'uses' => 'CTSV\RestController@getDiemT4']);

Route::get('api/diem_sv_t10', ['as' => 'cstv.getDiemT10', 'uses' => 'CTSV\RestController@getDiemT10']);

Route::get('api/gvcn_list', ['as' => 'ctsv.getGVCN', 'uses' => 'CTSV\RestController@getListGVCN']);

Route::get('api/gvcn_list/{id}', ['as' => 'ctsv.getDSSVLSH', 'uses' => 'CTSV\RestController@getListDSSVLSH']);

Route::get('api/gvcn_info/{id}', ['as' => 'ctsv.getGVCNInfo', 'uses' => 'CTSV\RestController@getGVCNInfo']);

Route::get('api/sv/{email}', ['as' => 'ctsv.api.getSVByEmail', 'uses' => 'CTSV\RestController@getDetailSV']);

Route::get('api/sv/masv/{masv}', ['as' => 'ctsv.api.getSVByMasv', 'uses' => 'CTSV\RestController@getDetailSV2']);

Route::get('api/sv', ['as' => 'ctsv.getfullSV', 'uses' => 'CTSV\RestController@getFullSV']);

Route::get('api/login', ['as' => 'ctsv.login', 'uses' => 'CTSV\RestController@login']);

//ZALO API
//HOCPHI
Route::get('api/hocphi/{masv}', ['as' => 'zalo.getHocPhi', 'uses' => 'CTSV\RestController@getHocPhi']);
//HOCVU
Route::get('api/hocvu/{masv}', ['as' => 'zalo.getHocVu', 'uses' => 'CTSV\RestController@getHocVu']);
//TKB
Route::get('api/tkb/{masv}', ['as' => 'zalo.getTKB', 'uses' => 'CTSV\RestController@getTkb']);
Route::get('api/tkb-daily/{masv}', ['as' => 'zalo.getTKBNgay', 'uses' => 'CTSV\RestController@getTkbNgay']);
Route::get('api/tkb-weekly/{masv}', ['as' => 'zalo.getTKBTuan', 'uses' => 'CTSV\RestController@getTkbTuan']);

//do-an-cua-toi
Route::get('api/doan/{masv}', ['as' => 'zalo.getDoAn', 'uses' => 'CTSV\RestController@getDoAn']);
Route::get('api/doanchitiet/{masv}', ['as' => 'zalo.getDoAnChiTiet', 'uses' => 'CTSV\RestController@getDoAnChiTiet']);
Route::get('api/doantatca/{masv}', ['as' => 'zalo.getDoAnTatCa', 'uses' => 'CTSV\RestController@getDoAnTatCa']);

//DANH BA
Route::get('api/danhbasinhvien/{masv}', ['as' => 'zalo.getDanhBaSinhVien', 'uses' => 'CTSV\RestController@getDanhBaSinhVien']);
Route::get('api/danhbagiangvien', ['as' => 'zalo.getDanhBaGiangVien', 'uses' => 'CTSV\RestController@getDanhBaGiangVien']);

//CHECK SO DIEN THOAI
Route::get('api/check-phone/{phone}', ['as' => 'zalo.getPhone', 'uses' => 'CTSV\RestController@checkPhone']);
Route::get('api/get-masv/{zalo_id}', ['as' => 'zalo.getMaSV', 'uses' => 'CTSV\RestController@checkMaSV']);

//UPDATE ZALO ID
Route::get('api/insert-api/{masv}-{user_id}', ['as' => 'zalo.insertAPI', 'uses' => 'CTSV\RestController@insertAPI']);
Route::get('api/update-api/{masv}-{user_id}', ['as' => 'zalo.updateAPI', 'uses' => 'CTSV\RestController@updateAPI']);

//CHI TIET HOC TAP
Route::get('api/hoctap/{masv}', ['as' => 'zalo.getHocTap', 'uses' => 'CTSV\RestController@getHocTap']);

//LICH TRINH GIANG DAY
Route::get('api/lichtrinhgiangday/{id}', ['as' => 'zalo.getDSHocPhanNoiDung', 'uses' => 'CTSV\RestController@getLichTrinh']);

Route::get('api/lichtrinh_giangday/{id}', ['as' => 'zalo.getDSHocPhanNoiDung2', 'uses' => 'CTSV\RestController@getLichTrinh2']);

//KHUNG CHUONG TRINH
Route::get('api/chuong-trinh-dao-tao', ['as' => 'zalo.getChuongTrinhDaoTao', 'uses' => 'Home\KhungChuongTrinhController@getChuongTrinhDaoTaoAPI']);

Route::get('api/chuong-trinh-dao-tao/{id}.html', ['as' => 'zalo.getKhungChuongTrinh', 'uses' => 'Admin\KhungChuongTrinhController@getKhungAPI']);

//LY Lich
Route::get('api/hoso/{masv}', 'SV\SvHoSoController@hosoAPI');

//HOC PHI
Route::get('api/danop/{masv}', ['as' => 'zalo.getDaNop', 'uses' => 'CTSV\RestController@getDaNop']);

Route::get('api/namhoc', ['as' => 'zalo.getNamHoc', 'uses' => 'CTSV\RestController@getNamHoc']);

//TIN TUC

Route::get('api/tin-tuc', ['as' => 'zalo.tintuc', 'uses' => 'CTSV\RestController@getTinTuc']);
Route::get('api/tintucchitiet/{id}', ['as' => 'zalo.tintucchitiet', 'uses' => 'CTSV\RestController@getTinTucChiTiet']);

//TOOL
Route::post('get-list-email', ['as' => 'admincp.getlistemail', 'uses' => 'Admin\AutoController@getlistemail']);
Route::get('get-gv', ['as' => 'admincp.getgv', 'uses' => 'Admin\AutoController@getgv']);
Route::post('get-gv', ['as' => 'admincp.postgv', 'uses' => 'Admin\AutoController@postgv']);

Route::get('get-lhp', ['as' => 'admincp.getlhp', 'uses' => 'Admin\AutoController@getlhp']);
Route::post('get-lhp', ['as' => 'admincp.postlhp', 'uses' => 'Admin\AutoController@postlhp']);

Route::get('get-lhp-by-masv', ['as' => 'admincp.getlhpbymasv', 'uses' => 'Admin\AutoController@getlhpbymasv']);
Route::post('get-lhp-by-masv', ['as' => 'admincp.postlhpbymasv', 'uses' => 'Admin\AutoController@postlhpmymasv']);

Route::post('get-hp', ['as' => 'admincp.gethp', 'uses' => 'Admin\AutoController@posthp']);

// DK TIN CHI
Route::get('dktc', ['as' => 'admincp.gedktc', 'uses' => 'Admin\AutoController@dktc']);

Route::get('get-sv', ['as' => 'admincp.getsv', 'uses' => 'Admin\AutoController@getsv']);
Route::get('get-hoc-vu', ['as' => 'admincp.gethocvu', 'uses' => 'Admin\AutoController@gethocvu']);

Route::get('code', ['as' => 'home.code', 'uses' => 'Admin\AutoController@code']);

// VERSION CHECK CACHE
Route::get('cache-version', ['as' => 'home.cacheVersion', 'uses' => 'Admin\AutoController@cacheversion']);

// DOWN-TMEPLATE-CAUHOIDON
Route::get('/download-template', [FileController::class, 'downloadTemplate'])->name('download.template');
