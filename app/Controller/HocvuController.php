<?php

namespace App\Controller;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\HocvuHandler;
use Illuminate\Support\Facades\Auth;
use App\DTO\Admin\Academic\AcademicQueryDTO;

class HocvuController extends AbstractAdminController
{
    private $handler;

    public function __construct(HocvuHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getDiemCanhanSV($masv)
    {
        $data = $this->handler->getPersonalGrade($masv);

        return view('admincp.diem.diem.ad_diemcanhan', $data);
    }

    public function get_lhp($hocky, $namhoc, $page)
    {
        $dto = new AcademicQueryDTO($namhoc, $hocky, null, $page);
        return $this->handler->getHocPhanList($dto);
    }

    public function getAddLHP()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/admincp/');
        }

        $this->handler->getAddClassData(); // Logic moved, though seemingly unused variable in original

        return view('admincp.lophocphan.ad_add_lophocphan');
    }

    public function dssvlhp()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getSvLopHocPhanViewData();

        return view('admincp.lophocphan.ad_svlophocphan', $data);
    }

    public function get_ajax_dssvlhp()
    {
        $dto = AcademicQueryDTO::fromRequest(request());

        return $this->handler->getAjaxSvLopHocPhan($dto);
    }

    public function excelds()
    {
        $dto = AcademicQueryDTO::fromRequest(request());

        $output = $this->handler->downloadExcel($dto);

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment; filename = chitiet_khoiluong_dangky_hk1_2021-2022.xls');
        echo $output;
    }
}
