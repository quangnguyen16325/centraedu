<?php

namespace App\Controller\Center\HocVien;

use App\Controller\Controller;
use App\Handler\Center\HocVien\HocVienDashboardHandler;
use Illuminate\Http\Request;

/**
 * HocVienDashboardController
 *
 * Xử lý trang chủ dashboard cho học viên Trung Tâm Đào Tạo.
 * Thay thế inline closure Route::get('/') trong $centerHvRoutes (web.php lines 2347–2510).
 *
 * Routes (đăng ký dưới cả 2 prefix: /hoc-vien và /sv/center):
 *   GET /  → index()  (as: center.hv.dashboard)
 */
class HocVienDashboardController extends Controller
{
    public function __construct(
        private readonly HocVienDashboardHandler $handler
    ) {}

    /**
     * Hiển thị trang dashboard học viên.
     *
     * Dữ liệu bao gồm: khóa học đang học, buổi học sắp tới, quiz đang chờ,
     * chứng chỉ, tiến độ học, streak, bài tập sắp đến hạn.
     */
    public function index(): \Illuminate\Http\RedirectResponse|\Illuminate\View\View
    {
        if (!session('is_center_sv')) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        $masv   = session('masv');
        $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';

        $data = $this->handler->getDashboardData($masv, $hvBase);

        return view('trungtam.hocvien.dashboard', $data);
    }
}
