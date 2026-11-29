<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\HoanthiHandler;
use Illuminate\Http\Request;
use App\DTO\Admin\Academic\ExamGradeQueryDTO;

class HoanthiController extends AbstractAdminController
{
    private $handler;

    public function __construct(HoanthiHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getcheckSV()
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailkhaothi') && null == session()->get('emailphutrach')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getCheckSVData();

        return view('admincp.hoanthi.checksv', $data);
    }

    public function postcheckSV(Request $req)
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailkhaothi') && null == session()->get('emailphutrach')) {
            return redirect()->to('/admincp');
        }

        $nh = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $data = $this->handler->getLHPForStudent(new ExamGradeQueryDTO(
            masv: $req->maSV,
            namhocId: $nh->id,
            hocky: $nh->hocky
        ));

        return view('admincp.hoanthi.list_lhp', $data);
    }

    public function ad_save_hoanthi()
    {
        $this->handler->saveHoanThi(ExamGradeQueryDTO::fromRequest(request()));

        return 1;
    }
}
