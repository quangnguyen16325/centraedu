<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\HocvuketquaHandler;
use App\DTO\Admin\Academic\AcademicStatsQueryDTO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class HocvuketquaController extends AbstractAdminController
{
    private $handler;

    public function __construct(HocvuketquaHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Quy mô sinh viên - all cohorts
     */
    public function quymo(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getQuyMoData();
        ini_set('max_execution_time', '0');

        return view('admincp.thongke.hocvu.thongke_quymo', $data);
    }

    /**
     * Quy mô sinh viên - Chart/visual view
     */
    public function quymoTongQuan(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getQuyMoData();
        ini_set('max_execution_time', '0');

        return view('admincp.thongke.hocvu.thongke_quymo_chart', $data);
    }

    /**
     * Kết quả xét học vụ
     */
    public function getketqua(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $nhData = $this->handler->getNamhocData();
        $namhoc = $nhData['namhoc'];
        $nhHienhanh = \App\Helpers\NamHocHelper::getPreferredNamHoc();

        $dto = new AcademicStatsQueryDTO(
            namhocId: (int) ($nhHienhanh['id'] ?? null),
            hocky: (int) ($nhHienhanh['hocky'] ?? null)
        );

        $ketqua = $this->handler->getKetQua($dto);

        return view('admincp.xethocvu.ketqua', compact('ketqua', 'nhHienhanh', 'namhoc'));
    }

    /**
     * Quy mô năm học hiện hành
     */
    public function quymonamhoc(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getQuyMoNamHocData();

        return view('admincp.thongke.hocvu.thongke_namhoc', $data);
    }

    /**
     * Chọn thời gian thống kê
     */
    public function chonthoigian(): View
    {
        $nhData = $this->handler->getNamhocData();
        $namhoc = $nhData['namhoc'];

        return view('admincp.thongke.hocvu.chonthoigian', compact('namhoc'));
    }

    /**
     * Thống kê số liệu học vụ theo khóa
     */
    public function thongkesolieu(Request $req): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $data = $this->handler->getThongKeSoLieu(AcademicStatsQueryDTO::fromRequest($req));

        return view('admincp.thongke.hocvu.thongke_solieu_hocvu', $data);
    }
}
