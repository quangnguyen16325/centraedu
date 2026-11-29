<?php

namespace App\Controller\Center\HocVien;

use App\Controller\Controller;
use App\Handler\Center\HocVien\HocVienBaoCaoHandler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HocVienBaoCaoController extends Controller
{
    public function __construct(
        private readonly HocVienBaoCaoHandler $handler
    ) {
    }

    /**
     * Display visual learning progress report.
     *
     * @param Request $request
     *
     * @return RedirectResponse|View
     */
    public function index(Request $request): RedirectResponse|View
    {
        if (!session('is_center_sv')) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        $masv = (string)session('masv');
        $data = $this->handler->getReportData($masv, $request->boolean('all'));

        return view('trungtam.hocvien.bao_cao', $data);
    }
}
